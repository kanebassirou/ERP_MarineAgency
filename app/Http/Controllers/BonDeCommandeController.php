<?php

namespace App\Http\Controllers;

use App\Models\BonDeCommande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BonDeCommandeController extends Controller
{
    public function index(Request $request)
    {
        $query = BonDeCommande::with('user');

        // Filtrage par statut
        if ($request->has('statut') && $request->statut != '') {
            $query->where('statut', $request->statut);
        }

        // Recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero', 'like', "%{$search}%")
                  ->orWhere('fournisseur', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $bonsDeCommande = $query->orderBy('created_at', 'desc')->paginate(20);
        $statuts = ['en_attente', 'valide', 'expedie', 'livre', 'annule'];

        return view('bons-de-commande.index', compact('bonsDeCommande', 'statuts'));
    }

    public function create()
    {
        return view('bons-de-commande.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fournisseur' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_commande' => 'required|date',
            'date_livraison_prevue' => 'nullable|date|after_or_equal:date_commande',
            'montant_total' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        BonDeCommande::create($validated);

        return redirect()->route('bons-de-commande.index')
                        ->with('success', 'Bon de commande créé avec succès.');
    }

    public function show(BonDeCommande $bonDeCommande)
    {
        $bonDeCommande->load('user');
        return view('bons-de-commande.show', compact('bonDeCommande'));
    }

    public function edit(BonDeCommande $bonDeCommande)
    {
        return view('bons-de-commande.edit', compact('bonDeCommande'));
    }

    public function update(Request $request, BonDeCommande $bonDeCommande)
    {
        $validated = $request->validate([
            'fournisseur' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_commande' => 'required|date',
            'date_livraison_prevue' => 'nullable|date|after_or_equal:date_commande',
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,valide,expedie,livre,annule',
            'notes' => 'nullable|string',
        ]);

        $bonDeCommande->update($validated);

        return redirect()->route('bons-de-commande.show', $bonDeCommande)
                        ->with('success', 'Bon de commande mis à jour avec succès.');
    }

    public function destroy(BonDeCommande $bonDeCommande)
    {
        $bonDeCommande->delete();

        return redirect()->route('bons-de-commande.index')
                        ->with('success', 'Bon de commande supprimé avec succès.');
    }

    /**
     * Changer le statut d'un bon de commande
     */
    public function updateStatut(Request $request, BonDeCommande $bonDeCommande)
    {
        $validated = $request->validate([
            'statut' => 'required|in:en_attente,valide,expedie,livre,annule'
        ]);

        $bonDeCommande->update(['statut' => $validated['statut']]);

        return back()->with('success', 'Statut mis à jour avec succès.');
    }
}
