<?php

namespace App\Http\Controllers;

use App\Models\CourrierEntrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CourrierEntrantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CourrierEntrant::query();

        // Filtrage par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filtrage par expéditeur
        if ($request->filled('expediteur')) {
            $query->where('nom_expediteur', 'like', '%' . $request->expediteur . '%');
        }

        // Filtrage par période
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }

        // Tri par date de réception (plus récent en premier)
        $courriers = $query->orderBy('date_reception', 'desc')->paginate(15);

        // Statistiques pour le dashboard
        $stats = [
            'total' => CourrierEntrant::count(),
            'nouveaux' => CourrierEntrant::where('statut', 'nouveau')->count(),
            'en_cours' => CourrierEntrant::where('statut', 'en_cours')->count(),
            'traites' => CourrierEntrant::where('statut', 'traite')->count(),
        ];

        return view('courriers-entrants.index', compact('courriers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $numeroReference = CourrierEntrant::generateNumeroReference();
        
        return view('courriers-entrants.create', compact('numeroReference'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_reception' => 'required|date',
            'nom_expediteur' => 'required|string|max:255',
            'coordonnees_expediteur' => 'nullable|string|max:1000',
            'objet_courrier' => 'required|string|max:255',
            'type_courrier' => ['required', Rule::in(array_keys(CourrierEntrant::TYPE_COURRIER))],
            'mode_reception' => ['required', Rule::in(array_keys(CourrierEntrant::MODE_RECEPTION))],
            'service_destinataire' => 'required|string|max:255',
            'reference_expediteur' => 'nullable|string|max:255',
            'statut' => ['required', Rule::in(array_keys(CourrierEntrant::STATUT))],
            'observations' => 'nullable|string|max:2000',
            'pieces_jointes.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,txt'
        ]);

        // Génération automatique du numéro de référence
        $validated['numero_reference'] = CourrierEntrant::generateNumeroReference();

        // Gestion des pièces jointes
        $piecesJointes = [];
        if ($request->hasFile('pieces_jointes')) {
            foreach ($request->file('pieces_jointes') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('courriers-entrants', $filename, 'public');
                $piecesJointes[] = [
                    'nom' => $file->getClientOriginalName(),
                    'path' => $path,
                    'taille' => $file->getSize(),
                    'type' => $file->getClientMimeType()
                ];
            }
        }

        $validated['pieces_jointes'] = $piecesJointes;

        CourrierEntrant::create($validated);

        return redirect()->route('courriers-entrants.index')
            ->with('success', 'Courrier entrant enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CourrierEntrant $courriersEntrant)
    {
        return view('courriers-entrants.show', compact('courriersEntrant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourrierEntrant $courriersEntrant)
    {
        return view('courriers-entrants.edit', compact('courriersEntrant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CourrierEntrant $courriersEntrant)
    {
        $validated = $request->validate([
            'date_reception' => 'required|date',
            'nom_expediteur' => 'required|string|max:255',
            'coordonnees_expediteur' => 'nullable|string|max:1000',
            'objet_courrier' => 'required|string|max:255',
            'type_courrier' => ['required', Rule::in(array_keys(CourrierEntrant::TYPE_COURRIER))],
            'mode_reception' => ['required', Rule::in(array_keys(CourrierEntrant::MODE_RECEPTION))],
            'service_destinataire' => 'required|string|max:255',
            'reference_expediteur' => 'nullable|string|max:255',
            'statut' => ['required', Rule::in(array_keys(CourrierEntrant::STATUT))],
            'observations' => 'nullable|string|max:2000',
            'pieces_jointes.*' => 'nullable|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,txt'
        ]);

        // Gestion des nouvelles pièces jointes
        $piecesJointesExistantes = $courriersEntrant->pieces_jointes ?? [];
        
        if ($request->hasFile('pieces_jointes')) {
            foreach ($request->file('pieces_jointes') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('courriers-entrants', $filename, 'public');
                $piecesJointesExistantes[] = [
                    'nom' => $file->getClientOriginalName(),
                    'path' => $path,
                    'taille' => $file->getSize(),
                    'type' => $file->getClientMimeType()
                ];
            }
        }

        $validated['pieces_jointes'] = $piecesJointesExistantes;

        $courriersEntrant->update($validated);

        return redirect()->route('courriers-entrants.index')
            ->with('success', 'Courrier entrant modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourrierEntrant $courriersEntrant)
    {
        // Supprimer les fichiers associés
        if ($courriersEntrant->pieces_jointes) {
            foreach ($courriersEntrant->pieces_jointes as $piece) {
                if (Storage::disk('public')->exists($piece['path'])) {
                    Storage::disk('public')->delete($piece['path']);
                }
            }
        }

        $courriersEntrant->delete();

        return redirect()->route('courriers-entrants.index')
            ->with('success', 'Courrier entrant supprimé avec succès.');
    }

    /**
     * Supprimer une pièce jointe spécifique
     */
    public function supprimerPieceJointe(CourrierEntrant $courriersEntrant, $index)
    {
        $piecesJointes = $courriersEntrant->pieces_jointes ?? [];
        
        if (isset($piecesJointes[$index])) {
            // Supprimer le fichier du stockage
            if (Storage::disk('public')->exists($piecesJointes[$index]['path'])) {
                Storage::disk('public')->delete($piecesJointes[$index]['path']);
            }
            
            // Retirer de la liste
            unset($piecesJointes[$index]);
            $piecesJointes = array_values($piecesJointes); // Réindexer
            
            $courriersEntrant->update(['pieces_jointes' => $piecesJointes]);
        }

        return back()->with('success', 'Pièce jointe supprimée avec succès.');
    }

    /**
     * Télécharger une pièce jointe
     */
    public function telechargerPieceJointe(CourrierEntrant $courriersEntrant, $index)
    {
        $piecesJointes = $courriersEntrant->pieces_jointes ?? [];
        
        if (isset($piecesJointes[$index]) && Storage::disk('public')->exists($piecesJointes[$index]['path'])) {
            return Storage::disk('public')->download(
                $piecesJointes[$index]['path'], 
                $piecesJointes[$index]['nom']
            );
        }

        return abort(404, 'Fichier non trouvé');
    }

    /**
     * Changer le statut d'un courrier
     */
    public function changerStatut(Request $request, CourrierEntrant $courriersEntrant)
    {
        $request->validate([
            'statut' => ['required', Rule::in(array_keys(CourrierEntrant::STATUT))]
        ]);

        $courriersEntrant->update(['statut' => $request->statut]);

        return back()->with('success', 'Statut modifié avec succès.');
    }
}