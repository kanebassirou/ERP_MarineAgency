<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Mouvement;
use App\Models\ShipChandlerEntry;
use App\Models\BonSortie; // ajout
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Stock::query();

        // Filtrage par catégorie
        if ($request->has('categorie') && $request->categorie != '') {
            $query->where('categorie', $request->categorie);
        }

        // Filtrage par statut
        if ($request->has('statut') && $request->statut != '') {
            if ($request->statut == 'rupture') {
                $query->where('quantite_actuelle', 0);
            } elseif ($request->statut == 'stock_faible') {
                $query->whereColumn('quantite_actuelle', '<=', 'quantite_min')
                      ->where('quantite_actuelle', '>', 0);
            } elseif ($request->statut == 'normal') {
                $query->whereColumn('quantite_actuelle', '>', 'quantite_min');
            }
        }

        // Filtre produits expirant dans N jours
        if ($request->filled('expirant')) {
            $jours = (int) $request->get('expirant', 60);
            $limite = now()->addDays(max(1, $jours));
            $query->whereNotNull('date_expiration')
                  ->whereDate('date_expiration', '<=', $limite);
        }

        // Recherche
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom_produit', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $stocks = $query->orderBy('nom_produit')->paginate(20);
        $categories = Stock::distinct()->pluck('categorie');

        // Ajout des données pour les onglets
        $derniersMovements = Mouvement::with(['stock', 'user'])->orderBy('created_at', 'desc')->limit(10)->get();
        $derniersBons = \App\Models\BonDeCommande::with('user')->orderBy('created_at', 'desc')->limit(5)->get();

        // Statistiques des mouvements
        $statsMovements = [
            'entrees_aujourdhui' => Mouvement::where('type', 'entree')->whereDate('created_at', today())->count(),
            'sorties_aujourdhui' => Mouvement::where('type', 'sortie')->whereDate('created_at', today())->count(),
            'total_aujourdhui' => Mouvement::whereDate('created_at', today())->count(),
        ];

        // Statistiques des bons de commande
        $statsBons = [
            'en_attente' => \App\Models\BonDeCommande::where('statut', 'en_attente')->count(),
            'valide' => \App\Models\BonDeCommande::where('statut', 'valide')->count(),
            'expedie' => \App\Models\BonDeCommande::where('statut', 'expedie')->count(),
            'livre' => \App\Models\BonDeCommande::where('statut', 'livre')->count(),
        ];

        // Calcul de la valorisation par emplacement
        $valorisationData = $this->calculateValorisationByEmplacement();

        $shipEntries = ShipChandlerEntry::orderByDesc('created_at')->paginate(10);
        $bonsSortie = BonSortie::orderByDesc('created_at')->paginate(10);

        return view('stocks.index', compact(
            'stocks', 'categories', 'derniersMovements', 'derniersBons', 'statsMovements', 'statsBons', 'valorisationData',
            'shipEntries', 'bonsSortie'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stocks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_article' => 'nullable|string|max:100',
            'code_douanier' => 'nullable|string|max:100',
            'nom_produit' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'required|string|max:100',
            'unite' => 'required|string|max:50',
            'quantite_actuelle' => 'required|integer|min:0',
            'quantite_attendue' => 'nullable|integer|min:0',
            'quantite_recue' => 'nullable|integer|min:0',
            'quantite_min' => 'required|integer|min:0',
            'quantite_max' => 'nullable|integer|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'valeur_totale_achat' => 'nullable|numeric|min:0',
            'fournisseur' => 'nullable|string|max:255',
            'numero_bl' => 'nullable|string|max:255',
            'numero_manifeste' => 'nullable|string|max:255',
            'emplacement' => 'nullable|string|max:255',
            'date_expiration' => 'nullable|date|after:today',
            'date_fabrication' => 'nullable|date|before_or_equal:today',
            'volume_m3' => 'nullable|numeric|min:0',
            'poids_brut' => 'nullable|numeric|min:0',
            'poids_net' => 'nullable|numeric|min:0',
            'numero_lot' => 'nullable|string|max:100',
            'numero_serie' => 'nullable|string|max:100',
            'monnaie' => 'nullable|string|max:10',
            'origine_produit' => 'nullable|string|max:100',
            'observations' => 'nullable|string',
        ]);

        // Générer un code unique si vide
        $validated['code'] = $this->generateUniqueCode($validated['nom_produit']);

        // Calcul valeur totale d'achat si possible
        if (empty($validated['valeur_totale_achat']) && isset($validated['prix_achat'], $validated['quantite_actuelle'])) {
            $validated['valeur_totale_achat'] = (float)$validated['prix_achat'] * (int)$validated['quantite_actuelle'];
        }

        Stock::create($validated);

        return redirect()->route('stocks.index')
                        ->with('success', 'Produit ajouté au stock avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stock $stock)
    {
        return view('stocks.show', compact('stock'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stock $stock)
    {
        return view('stocks.edit', compact('stock'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'nom_produit' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie' => 'required|string|max:100',
            'unite' => 'required|string|max:50',
            'quantite_actuelle' => 'required|integer|min:0',
            'quantite_min' => 'required|integer|min:0',
            'quantite_max' => 'nullable|integer|min:0',
            'prix_unitaire' => 'required|numeric|min:0',
            'prix_achat' => 'nullable|numeric|min:0',
            'fournisseur' => 'nullable|string|max:255',
            'numero_bl' => 'nullable|string|max:255',
            'numero_manifeste' => 'nullable|string|max:255',
            'emplacement' => 'nullable|string|max:255',
            'date_expiration' => 'nullable|date|after:today',
            'statut' => 'required|in:actif,inactif,rupture',
        ]);

        // Recalculer la valeur totale d'achat si fournie ou calculable
        if (empty($validated['valeur_totale_achat']) && isset($validated['prix_achat'], $validated['quantite_actuelle'])) {
            $validated['valeur_totale_achat'] = (float)$validated['prix_achat'] * (int)$validated['quantite_actuelle'];
        }

        $stock->update($validated);

        return redirect()->route('stocks.index')
                        ->with('success', 'Produit mis à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()->route('stocks.index')
                        ->with('success', 'Produit supprimé du stock avec succès!');
    }

    /**
     * Générer un code unique pour le produit
     */
    private function generateUniqueCode($nomProduit)
    {
        $prefix = strtoupper(substr(Str::slug($nomProduit), 0, 3));
        $number = 1;

        do {
            $code = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
            $number++;
        } while (Stock::where('code', $code)->exists());

        return $code;
    }

    /**
     * Mettre à jour la quantité d'un produit
     */
    public function updateQuantite(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'type' => 'required|in:entree,sortie',
            'quantite' => 'required|integer|min:1',
            'motif' => 'required|string|max:255',
        ]);

        if ($validated['type'] == 'entree') {
            $stock->quantite_actuelle += $validated['quantite'];
        } else {
            if ($stock->quantite_actuelle < $validated['quantite']) {
                return back()->with('error', 'Quantité insuffisante en stock!');
            }
            $stock->quantite_actuelle -= $validated['quantite'];
        }

        $stock->save();

        // Créer un enregistrement de mouvement de stock
        Mouvement::create([
            'stock_id' => $stock->id,
            'type' => $validated['type'],
            'quantite' => $validated['quantite'],
            'motif' => $validated['motif'],
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Mouvement de stock enregistré avec succès!');
    }

    /**
     * Obtenir l'historique des mouvements pour un stock
     */
    public function historique(Stock $stock)
    {
        $mouvements = Mouvement::where('stock_id', $stock->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('stocks.historique', compact('stock', 'mouvements'));
    }

    /**
     * Calculer la valorisation par emplacement
     */
    private function calculateValorisationByEmplacement()
    {
        // Définir les emplacements par défaut
        $emplacements = [
            'Magasin Principal' => 'magasin-principal',
            'Magasin' => 'magasin',
            'Annexe' => 'annexe',
            'Magasin Cassé' => 'magasin-casse'
        ];

        $valorisation = [];
        $totalValeur = 0;
        $totalArticles = 0;

        foreach ($emplacements as $nomEmplacement => $codeEmplacement) {
            // Calculer pour chaque emplacement
            $stocks = Stock::where('emplacement', $codeEmplacement)
                          ->orWhere('emplacement', $nomEmplacement)
                          ->orWhere('emplacement', 'LIKE', "%{$codeEmplacement}%")
                          ->get();

            $valeurEmplacement = $stocks->sum(function($stock) {
                return $stock->quantite_actuelle * $stock->prix_unitaire;
            });

            $articlesEmplacement = $stocks->count();

            $valorisation[$codeEmplacement] = [
                'nom' => $nomEmplacement,
                'valeur' => $valeurEmplacement,
                'articles' => $articlesEmplacement
            ];

            $totalValeur += $valeurEmplacement;
            $totalArticles += $articlesEmplacement;
        }

        // Gérer les stocks sans emplacement ou avec un emplacement non défini
        $stocksSansEmplacement = Stock::whereNull('emplacement')
                                    ->orWhere('emplacement', '')
                                    ->orWhereNotIn('emplacement', array_merge(array_keys($emplacements), array_values($emplacements)))
                                    ->get();

        if ($stocksSansEmplacement->count() > 0) {
            $valeurSansEmplacement = $stocksSansEmplacement->sum(function($stock) {
                return $stock->quantite_actuelle * $stock->prix_unitaire;
            });

            $valorisation['autres'] = [
                'nom' => 'Autres emplacements',
                'valeur' => $valeurSansEmplacement,
                'articles' => $stocksSansEmplacement->count()
            ];

            $totalValeur += $valeurSansEmplacement;
            $totalArticles += $stocksSansEmplacement->count();
        }

        // Ajouter le total
        $valorisation['total'] = [
            'valeur' => $totalValeur,
            'articles' => $totalArticles
        ];

        return $valorisation;
    }
}
