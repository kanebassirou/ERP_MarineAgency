<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NoteFrais;
use App\Models\Depense;
use App\Models\TypeDepense;
use App\Models\User;
use App\Models\NotificationNoteFrais;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreNoteFraisRequest;
use Carbon\Carbon;

class NoteFraisController extends Controller
{
    public function index()
    {
        $notesFrais = NoteFrais::with(['employe', 'depenses.typeDepense'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // CORRECTION: Utilisation de User au lieu d'Employee
        $employes = User::where('statut', true)->get();

        $typesDepenses = TypeDepense::where('actif', true)->paginate(10);

        // Statistiques pour les types de dépenses
        $total = TypeDepense::count();
        $actifs = TypeDepense::where('actif', true)->count();
        $avecTva = TypeDepense::where('avec_tva_obligatoire', true)->count();
        $avecPlafond = TypeDepense::whereNotNull('plafond_montant')->count();

        return view('notes-frais.index', compact(
            'notesFrais',
            'employes',
            'typesDepenses',
            'total',
            'actifs',
            'avecTva',
            'avecPlafond',
        ));
    }

    public function store(Request $request)
    {
        // Gérer les actions d'ajout/suppression de dépenses AVANT la validation complète
        if ($request->action === 'add_depense') {
            return $this->handleAddDepense($request);
        }

        if ($request->action === 'remove_depense') {
            return $this->handleRemoveDepense($request);
        }

        // Validation des données
        $validated = $this->validateNoteRequest($request);

        DB::beginTransaction();
        try {
            // Créer la note de frais avec description composée
            $description = $this->creerDescriptionNote($validated);

            $statut = $request->action === 'submit' ? 'soumise' : 'brouillon';

            $noteFrais = NoteFrais::create([
                'numero' => $this->genererNumero(),
                'employe_id' => $validated['employe_id'],
                'date' => $validated['date'],
                'objet' => $validated['objet'],
                'description' => $description,
                'statut' => $statut,
                'createur_id' => Auth::id(),
                'date_soumission' => $statut === 'soumise' ? now() : null,
            ]);

            // Traiter chaque dépense
            foreach ($validated['depenses'] as $index => $depenseData) {
                $this->creerDepense($noteFrais, $depenseData, $request, $index);
            }

            // Créer la notification pour l'admin si la note est soumise
            if ($statut === 'soumise') {
                $this->creerNotificationAdmin($noteFrais, 'soumission');
            }

            DB::commit();

            $message = $request->action === 'submit'
                ? 'Note de frais créée et soumise avec succès!'
                : 'Note de frais sauvegardée en brouillon.';

            return redirect()->route('notes-frais.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur création note de frais: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('show_modal', true)
                ->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }

  public function show($id)
{
    $noteFrais = \App\Models\NoteFrais::with('employe')->findOrFail($id);

    return view('notes-frais.show', compact('noteFrais'));
}


    public function edit(NoteFrais $noteFrais)
    {
        if ($noteFrais->statut !== 'brouillon') {
            return redirect()->route('notes-frais.index')
                ->with('error', 'Seules les notes en brouillon peuvent être modifiées.');
        }

        $noteFrais->load(['employe', 'depenses.typeDepense']);

        // CORRECTION: Utilisation de User au lieu d'Employee
        $employes = User::where('statut', true)->get();
        $typesDepenses = TypeDepense::where('actif', true)->get();

        return view('notes-frais.edit', compact('noteFrais', 'employes', 'typesDepenses'));
    }

    public function update(Request $request, NoteFrais $noteFrais)
    {
        if ($noteFrais->statut !== 'brouillon') {
            return redirect()->route('notes-frais.index')
                ->with('error', 'Seules les notes en brouillon peuvent être modifiées.');
        }

        $validated = $this->validateNoteRequest($request);

        DB::beginTransaction();
        try {
            // Supprimer les anciennes dépenses
            $noteFrais->depenses()->delete();

            // Mettre à jour la note de frais
            $description = $this->creerDescriptionNote($validated);
            $statut = $request->action === 'submit' ? 'soumise' : 'brouillon';

            $updateData = [
                'employe_id' => $validated['employe_id'],
                'date' => $validated['date'],
                'objet' => $validated['objet'],
                'description' => $description,
                'statut' => $statut,
            ];

            // Si on passe de brouillon à soumise, ajouter la date de soumission
            if ($statut === 'soumise' && $noteFrais->statut === 'brouillon') {
                $updateData['date_soumission'] = now();
            }

            $noteFrais->update($updateData);

            // Recréer les dépenses
            foreach ($validated['depenses'] as $index => $depenseData) {
                $this->creerDepense($noteFrais, $depenseData, $request, $index);
            }

            // Créer la notification pour l'admin si la note est soumise
            if ($statut === 'soumise' && $noteFrais->statut === 'brouillon') {
                $this->creerNotificationAdmin($noteFrais, 'soumission');
            }

            DB::commit();

            $message = $request->action === 'submit'
                ? 'Note de frais mise à jour et soumise avec succès!'
                : 'Note de frais mise à jour.';

            return redirect()->route('notes-frais.show', $noteFrais)->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur mise à jour note de frais: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }

    public function soumettre(NoteFrais $noteFrais)
    {
        if ($noteFrais->statut !== 'brouillon') {
            return back()->withErrors(['error' => 'Seules les notes en brouillon peuvent être soumises.']);
        }

        DB::beginTransaction();
        try {
            $noteFrais->update([
                'statut' => 'soumise',
                'date_soumission' => now()
            ]);

            // Créer la notification pour l'admin
            $this->creerNotificationAdmin($noteFrais, 'soumission');

            DB::commit();

            return back()->with('success', 'Note de frais soumise pour validation.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Erreur lors de la soumission: ' . $e->getMessage()]);
        }
    }

    public function valider($id)
    {
        try {
            $note = NoteFrais::findOrFail($id);

            if ($note->statut !== 'soumise') {
                return back()->withErrors("Seules les notes soumises peuvent être validées. Statut actuel : {$note->statut}");
            }

            DB::beginTransaction();

            $note->update([
                'statut' => 'validee',
                'validateur_id' => auth()->id(),
                'date_validation' => now(),
                'commentaire_validation' => request('commentaire')
            ]);

            // Enregistrer l'écriture comptable
            $accountingService = app(\App\Services\AccountingService::class);
            $accountingService->enregistrerNoteDeFrais($note);

            DB::commit();

            return back()->with('success', 'Note de frais validée avec succès et enregistrée en comptabilité.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur validation note de frais: ' . $e->getMessage());
            return back()->withErrors("Erreur lors de la validation : " . $e->getMessage());
        }
    }

    public function refuser(Request $request, NoteFrais $noteFrais)
    {
        $request->validate([
            'motif_refus' => 'required|string|max:1000'
        ]);

        // Debug pour voir le statut actuel
        \Log::info('Tentative de refus - Statut actuel: ' . $noteFrais->statut);

        if ($noteFrais->statut !== 'soumise') {
            return back()->withErrors(['error' => 'Seules les notes soumises peuvent être refusées. Statut actuel: ' . $noteFrais->statut]);
        }

        DB::beginTransaction();
        try {
            $noteFrais->update([
                'statut' => 'refusee',
                'motif_refus' => $request->motif_refus,
                'validateur_id' => Auth::id()
            ]);

            // Créer la notification pour l'employé
            $this->creerNotificationEmploye($noteFrais, 'refus');

            DB::commit();

            return back()->with('success', 'Note de frais refusée.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Erreur lors du refus: ' . $e->getMessage()]);
        }
    }

    public function rembourser(NoteFrais $noteFrais)
    {
        if ($noteFrais->statut !== 'validee') {
            return back()->withErrors(['error' => 'Seules les notes validées peuvent être remboursées.']);
        }

        DB::beginTransaction();
        try {
            $noteFrais->update([
                'statut' => 'remboursee',
                'date_remboursement' => now(),
            ]);

            // Enregistrer le remboursement en comptabilité
            $accountingService = app(\App\Services\AccountingService::class);
            $accountingService->enregistrerRemboursementNoteFrais($noteFrais);

            // Créer la notification pour l'employé
            $this->creerNotificationEmploye($noteFrais, 'remboursement');

            DB::commit();

            return back()->with('success', 'Note de frais remboursée et enregistrée en comptabilité.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Erreur remboursement note de frais: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur lors du remboursement: ' . $e->getMessage()]);
        }
    }

    public function telechargerJustificatif(Depense $depense)
    {
        if (!$depense->justificatif || !Storage::disk('public')->exists($depense->justificatif)) {
            abort(404, 'Justificatif non trouvé');
        }

        $filename = basename($depense->justificatif);
        $path = storage_path('app/public/' . $depense->justificatif);

        return response()->download($path, $filename);
    }

    /**
     * Afficher un justificatif dans le navigateur
     */
    public function voirJustificatif(Depense $depense)
    {
        if (!$depense->justificatif || !Storage::disk('public')->exists($depense->justificatif)) {
            abort(404, 'Justificatif non trouvé');
        }

        $path = storage_path('app/public/' . $depense->justificatif);
        $mimeType = mime_content_type($path);

        return response()->file($path, [
            'Content-Type' => $mimeType,
        ]);
    }

    // Méthodes privées helpers

    private function creerDescriptionNote(array $validated)
    {
        $descriptions = [];
        foreach ($validated['depenses'] as $depense) {
            $typeDepense = TypeDepense::find($depense['type_depense_id']);
            $descriptions[] = $typeDepense->nom . ': ' . $depense['description'];
        }

        return implode(' | ', $descriptions);
    }

    private function handleAddDepense(Request $request)
    {
        $currentCount = (int) $request->input('depense_count', 1);
        $newCount = $currentCount + 1;

        $input = $request->except(['_token', 'action']);
        $input['depense_count'] = $newCount;

        return redirect()
            ->route('notes-frais.index')
            ->with('show_modal', true)
            ->withInput($input);
    }

    private function handleRemoveDepense(Request $request)
    {
        $currentCount = (int) $request->input('depense_count', 1);
        $newCount = max(1, $currentCount - 1);

        $input = $request->except(['_token', 'action']);

        if (isset($input['depenses'][$currentCount])) {
            unset($input['depenses'][$currentCount]);
        }

        $input['depense_count'] = $newCount;

        return redirect()
            ->route('notes-frais.index')
            ->with('show_modal', true)
            ->withInput($input);
    }

    private function creerDepense(NoteFrais $noteFrais, array $depenseData, Request $request, int $index)
    {
        $typeDepense = TypeDepense::find($depenseData['type_depense_id']);

        // Utiliser le plafond du type de dépense comme montant HT
        $montantHT = $typeDepense->plafond_montant ?? (float) $depenseData['montant_ht'];
        $tauxTva = (float) ($typeDepense->taux_tva_defaut ?? 0);

        $montantTVA = ($montantHT * $tauxTva / 100);
        $montantTTC = $montantHT + $montantTVA;

        // Gérer le justificatif
        $justificatifPath = null;
        if ($request->hasFile("depenses.{$index}.justificatif")) {
            $file = $request->file("depenses.{$index}.justificatif");
            $filename = time() . '_' . $index . '_' . $file->getClientOriginalName();
            $justificatifPath = $file->storeAs('justificatifs', $filename, 'public');
        }

        return Depense::create([
            'note_frais_id' => $noteFrais->id,
            'type_depense_id' => $depenseData['type_depense_id'],
            'date_depense' => $depenseData['date_depense'],
            'description' => $depenseData['description'],
            'montant_ht' => $montantHT,
            'taux_tva' => $tauxTva,
            'montant_tva' => $montantTVA,
            'montant_ttc' => $montantTTC,
            'avec_tva' => $tauxTva > 0,
            'moyen_paiement' => $depenseData['moyen_paiement'],
            'justificatif' => $justificatifPath,
        ]);
    }

       private function validateNoteRequest(Request $request)
    {
        $rules = [
            'employe_id' => 'required|exists:users,id', // Changé de employees à users
            'date' => 'required|date',
            'objet' => 'nullable|string|max:1000',
            'depenses' => 'required|array|min:1',
        ];

        $depenseCount = (int) $request->input('depense_count', 1);

        for ($i = 1; $i <= $depenseCount; $i++) {
            $rules["depenses.$i.type_depense_id"] = 'required|exists:types_depenses,id';
            $rules["depenses.$i.date_depense"] = 'required|date';
            $rules["depenses.$i.description"] = 'required|string|max:500';
            $rules["depenses.$i.montant_ht"] = 'nullable|numeric|min:0.01';
            $rules["depenses.$i.taux_tva"] = 'nullable|numeric|min:0|max:100';
            $rules["depenses.$i.avec_tva"] = 'nullable|in:0,1';
            $rules["depenses.$i.moyen_paiement"] = 'required|in:especes,carte_bancaire,virement,cheque,autre';
            $rules["depenses.$i.justificatif"] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
        }

        return $request->validate($rules, [
            'employe_id.required' => 'Veuillez sélectionner un employé.',
            'employe_id.exists' => 'L\'employé sélectionné n\'existe pas.',
            'date.required' => 'La date est obligatoire.',
            'depenses.required' => 'Au moins une dépense est requise.',
            'depenses.*.type_depense_id.required' => 'Le type de dépense est obligatoire.',
            'depenses.*.date_depense.required' => 'La date de la dépense est obligatoire.',
            'depenses.*.description.required' => 'La description est obligatoire.',
            'depenses.*.moyen_paiement.required' => 'Le moyen de paiement est obligatoire.',
            'depenses.*.justificatif.max' => 'Le fichier justificatif ne peut pas dépasser 5MB.',
        ]);
    }


    private function genererNumero()
    {
        $year = date('Y');
        $lastNote = NoteFrais::where('numero', 'like', "NF{$year}%")
            ->orderBy('numero', 'desc')
            ->first();

        if ($lastNote) {
            $lastNumber = (int) substr($lastNote->numero, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "NF{$year}" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    private function creerNotificationAdmin(NoteFrais $noteFrais, string $type)
    {
        // Comme il n'y a qu'un utilisateur, on prend le premier utilisateur
        $admins = User::take(1)->get();

        $messages = [
            'soumission' => 'Une nouvelle note de frais a été soumise pour validation',
            'creation'   => 'Une nouvelle note de frais a été créée'
        ];

        foreach ($admins as $admin) {
            NotificationNoteFrais::create([
                'note_frais_id' => $noteFrais->id,
                'utilisateur_id' => $admin->id,
                'type'          => $type,
                'titre'         => 'Note de frais N°' . $noteFrais->numero,
                'message'       => $messages[$type] . ' par ' . $noteFrais->employe->nom_complet,
                'lue'           => false
            ]);
        }
    }

    private function creerNotificationEmploye(NoteFrais $noteFrais, string $type)
    {
        // L'employé est maintenant directement un User
        $user = User::find($noteFrais->employe_id);

        if ($user) {
            $messages = [
                'validation' => 'Votre note de frais a été validée',
                'refus' => 'Votre note de frais a été refusée',
                'remboursement' => 'Votre note de frais a été marquée comme remboursée'
            ];

            NotificationNoteFrais::create([
                'note_frais_id' => $noteFrais->id,
                'utilisateur_id' => $user->id,
                'type' => $type,
                'titre' => 'Note de frais N°' . $noteFrais->numero,
                'message' => $messages[$type],
                'lue' => false
            ]);
        }
    }
}
