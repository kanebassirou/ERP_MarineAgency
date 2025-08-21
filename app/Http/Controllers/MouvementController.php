<?php

namespace App\Http\Controllers;

use App\Models\Mouvement;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MouvementController extends Controller
{
    public function index(Request $request)
    {
        $query = Mouvement::with(['stock', 'user'])
            ->orderBy('created_at', 'desc');

        // Filtre par recherche de produit
        if ($request->filled('search')) {
            $query->whereHas('stock', function ($q) use ($request) {
                $q->where('nom_produit', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        // Filtre par type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filtre par date début
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        // Filtre par date fin
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $mouvements = $query->paginate(20);

        return view('mouvements.index', compact('mouvements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stock_id' => 'required|exists:stocks,id',
            'type' => 'required|in:entree,sortie',
            'quantite' => 'required|integer|min:1',
            'motif' => 'required|string|max:255',
        ]);

        $stock = Stock::findOrFail($request->stock_id);

        // Vérifier si on a assez de stock pour une sortie
        if ($request->type === 'sortie' && $stock->quantite_actuelle < $request->quantite) {
            return back()->withErrors([
                'quantite' => 'Quantité insuffisante en stock. Stock actuel: ' . $stock->quantite_actuelle
            ]);
        }

        // Créer le mouvement
        $mouvement = Mouvement::create([
            'stock_id' => $request->stock_id,
            'type' => $request->type,
            'quantite' => $request->quantite,
            'motif' => $request->motif,
            'user_id' => Auth::id(),
        ]);

        // Mettre à jour la quantité du stock
        if ($request->type === 'entree') {
            $stock->quantite_actuelle += $request->quantite;
        } else {
            $stock->quantite_actuelle -= $request->quantite;
        }
        $stock->save();

        return back()->with('success', 'Mouvement de stock enregistré avec succès.');
    }

    public function show(Mouvement $mouvement)
    {
        $mouvement->load(['stock', 'user']);
        return view('mouvements.show', compact('mouvement'));
    }

    public function destroy(Mouvement $mouvement)
    {
        // Annuler le mouvement en inversant l'effet sur le stock
        $stock = $mouvement->stock;

        if ($mouvement->type === 'entree') {
            $stock->quantite_actuelle -= $mouvement->quantite;
        } else {
            $stock->quantite_actuelle += $mouvement->quantite;
        }
        $stock->save();

        $mouvement->delete();

        return back()->with('success', 'Mouvement annulé avec succès.');
    }

    /**
     * Obtenir l'historique des mouvements pour un stock spécifique
     */
    public function getHistoriqueStock($stockId)
    {
        $stock = Stock::findOrFail($stockId);
        $mouvements = Mouvement::where('stock_id', $stockId)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'stock' => $stock,
            'mouvements' => $mouvements
        ]);
    }
}
