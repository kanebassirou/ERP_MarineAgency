<?php
namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\Facture;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class DevisController extends Controller
{
    // Afficher la vue avec tous les devis
    public function index()
    {
        $devis = Devis::orderBy('created_at', 'desc')->get();

        // Récupérer les factures Pro Forma liées aux devis
        $facturesProForma = Facture::where('type', 'Pro Forma')
                                  ->with('devis')
                                  ->orderBy('created_at', 'desc')
                                  ->get();

        return view('vent-module', compact('devis', 'facturesProForma'));
    }

    // Afficher le formulaire de création
    public function create()
    {
    // Charger la liste des services pour le sélecteur
    $services = Service::orderBy('nom')->get();
    return view('devis.create', compact('services'));
    }

    // Ajouter un devis (traitement du formulaire)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client'    => 'required|string|max:255',
            'montant'   => 'required|numeric',
            'devise'    => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'date'      => 'required|date',
            'statut'    => 'nullable|string|max:50',
            'services' => 'nullable|array',
            'services.*.service_id' => 'required_with:services|exists:services,id',
            'services.*.quantite' => 'required_with:services|numeric|min:1',
            'services.*.prix' => 'nullable|numeric|min:0',
        ]);

        // Générer automatiquement le numéro de devis séquentiel
        $validated['numero'] = Devis::genererNumero();

        // Créer le devis
        $devis = Devis::create($validated);

        // Attacher les services si fournis
        if ($request->filled('services')) {
            $attachData = [];
            foreach ($request->input('services') as $s) {
                $attachData[$s['service_id']] = [
                    'quantite' => Arr::get($s, 'quantite', 1),
                    'prix' => Arr::get($s, 'prix', null),
                ];
            }
            $devis->services()->sync($attachData);
        }

        // Créer automatiquement une facture Pro Forma pour ce devis
        try {
            $factureProForma = Facture::creerProForma($devis);

            $message = "Devis ajouté avec succès. Facture Pro Forma {$factureProForma->numero_facture} créée automatiquement.";
        } catch (\Exception $e) {
            $message = "Devis ajouté avec succès, mais erreur lors de la création de la facture Pro Forma : " . $e->getMessage();
        }

        return redirect()->route('vent-module')->with('success', $message);
    }

    // Afficher un devis spécifique
    public function show($id)
    {
        $devis = Devis::findOrFail($id);
        return view('devis.show', compact('devis'));
    }

    // Afficher le formulaire d'édition
    public function edit($id)
    {
        $devis = Devis::findOrFail($id);
        return view('devis.edit', compact('devis'));
    }

    // Mettre à jour un devis
    public function update(Request $request, $id)
    {
        $devis = Devis::findOrFail($id);

        $validated = $request->validate([
            'client'    => 'required|string|max:255',
            'montant'   => 'required|numeric',
            'devise'    => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'date'      => 'required|date',
            'statut'    => 'nullable|string|max:50',
        ]);

        $devis->update($validated);

        return redirect()->route('vent-module')->with('success', 'Devis mis à jour avec succès');
    }

    // Supprimer un devis
    public function destroy($id)
    {
        $devis = Devis::findOrFail($id);
            $devis->delete();
        return redirect()->route('vent-module')->with('success', 'Devis supprimé avec succès');
    }

    // Facturer un devis
    public function facturer($id)
    {
        $devis = Devis::findOrFail($id);

        // Mettre à jour le statut du devis
        $devis->update(['statut' => 'Validé']);

        // Générer un numéro de facture
        $numeroFacture = 'FACT' . date('YmdHis') . rand(100, 999);
        $dateFacture = date('d/m/Y');

        // Retourner la vue de facture
        return view('devis.facture', compact('devis', 'numeroFacture', 'dateFacture'));
    }
}
