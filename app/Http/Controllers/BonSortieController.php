<?php

namespace App\Http\Controllers;

use App\Models\BonSortie;
use Illuminate\Http\Request;

class BonSortieController extends Controller
{
    public function index()
    {
        $bons = BonSortie::orderByDesc('created_at')->paginate(15);
        return view('bons-sortie.index', compact('bons'));
    }

    public function create()
    {
        return view('bons-sortie.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_emission' => 'nullable|date',
            'heure_emission' => 'nullable|date_format:H:i',
            'type_sortie' => 'nullable|string|max:100',
            'destination_finale' => 'nullable|string|max:255',
            'adresse_destination' => 'nullable|string|max:255',
            'destinataire_nom' => 'nullable|string|max:255',
            'reference_commande_client' => 'nullable|string|max:100',
            'numero_facture_associee' => 'nullable|string|max:100',
            'transporteur_externe' => 'nullable|string|max:255',
            'chauffeur_nom' => 'nullable|string|max:255',
            'plaque_immatriculation' => 'nullable|string|max:50',
            'heure_depart' => 'nullable|date_format:H:i',
            'statut' => 'required|in:en_preparation,valide,en_cours,cloture',
            'type_emballage' => 'nullable|string|max:100',
            'nombre_colis' => 'nullable|integer|min:0',
            'numeros_colis_scelles' => 'nullable|string',
            'quai_chargement' => 'nullable|string|max:100',
            'moyen_chargement' => 'nullable|string|max:100',
            'heure_chargement' => 'nullable|date_format:H:i',
            // Items
            'items' => 'required|array|min:1',
            'items.*.designation' => 'required|string|max:255',
            'items.*.unite' => 'nullable|string|max:50',
            'items.*.quantite' => 'required|integer|min:1',
        ]);

        $bon = BonSortie::create($validated);

        // Créer les items
        if ($request->filled('items')) {
            foreach ($request->input('items') as $row) {
                $bon->items()->create([
                    'code_article' => $row['code_article'] ?? null,
                    'designation' => $row['designation'],
                    'unite' => $row['unite'] ?? null,
                    'quantite' => (int) $row['quantite'],
                ]);
            }
        }
        // Rediriger vers l'onglet sorties de Ship Chandler si présent, sinon vers l'index par défaut
        $target = request('from') === 'ship-chandler'
            ? route('ship-chandler.index', ['tab' => 'sorties'])
            : route('bons-de-sortie.index');
        return redirect($target)->with('success', 'Bon de sortie créé avec succès.');
    }

    public function show(BonSortie $bons_de_sortie)
    {
        // Paramètre correspond au nom de ressource; utiliser type-hint + param name mapping si nécessaire
            $bon = $bons_de_sortie;
            $items = $bon->items()->orderByDesc('created_at')->paginate(15);
            $totalQuantite = $bon->items()->sum('quantite');
            return view('bons-sortie.show', compact('bon','items','totalQuantite'));
    }

    public function edit(BonSortie $bons_de_sortie)
    {
        $bon = $bons_de_sortie;
        return view('bons-sortie.edit', compact('bon'));
    }

    public function update(Request $request, BonSortie $bons_de_sortie)
    {
        $validated = $request->validate([
            'date_emission' => 'nullable|date',
            'heure_emission' => 'nullable|date_format:H:i',
            'type_sortie' => 'nullable|string|max:100',
            'destination_finale' => 'nullable|string|max:255',
            'adresse_destination' => 'nullable|string|max:255',
            'destinataire_nom' => 'nullable|string|max:255',
            'reference_commande_client' => 'nullable|string|max:100',
            'numero_facture_associee' => 'nullable|string|max:100',
            'transporteur_externe' => 'nullable|string|max:255',
            'chauffeur_nom' => 'nullable|string|max:255',
            'plaque_immatriculation' => 'nullable|string|max:50',
            'heure_depart' => 'nullable|date_format:H:i',
            'statut' => 'required|in:en_preparation,valide,en_cours,cloture',
            'type_emballage' => 'nullable|string|max:100',
            'nombre_colis' => 'nullable|integer|min:0',
            'numeros_colis_scelles' => 'nullable|string',
            'quai_chargement' => 'nullable|string|max:100',
            'moyen_chargement' => 'nullable|string|max:100',
            'heure_chargement' => 'nullable|date_format:H:i',
        ]);

        $bons_de_sortie->update($validated);
        $target = request('from') === 'ship-chandler'
            ? route('ship-chandler.index', ['tab' => 'sorties'])
            : route('bons-de-sortie.index');
        return redirect($target)->with('success', 'Bon de sortie mis à jour.');
    }

    public function destroy(BonSortie $bons_de_sortie)
    {
        $bons_de_sortie->delete();
        $target = request('from') === 'ship-chandler'
            ? route('ship-chandler.index', ['tab' => 'sorties'])
            : route('bons-de-sortie.index');
        return redirect($target)->with('success', 'Bon de sortie supprimé.');
    }
}
