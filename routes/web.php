<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AchatController;

use App\Http\Controllers\FactureController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\BonDeCommandeController;
use App\Http\Controllers\FactureAvoirController;
use App\Http\Controllers\PourboireController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.register');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');


use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Route de test pour l'ajout d'achat (sans authentification pour tester)
Route::get('/test-achat', function () {
    $fournisseurs = \App\Models\Fournisseur::orderBy('nom')->get();
    $achats = \App\Models\Achat::with('fournisseur')->orderBy('created_at', 'desc')->get();
    return view('achats.test', compact('fournisseurs', 'achats'));
})->name('test.achat');

// Route de test simple pour l'ajout d'achat
Route::post('/test-achat-store', function (Illuminate\Http\Request $request) {
    try {
        // Validation simple
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'produit' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|in:FCFA,EUR,USD',
            'date_demande' => 'required|date',
        ]);

        // Créer l'achat
        $achat = \App\Models\Achat::create([
            'numero' => 'DP' . str_pad(\App\Models\Achat::count() + 1, 3, '0', STR_PAD_LEFT),
            'fournisseur_id' => $request->fournisseur_id,
            'fournisseur' => $request->produit,
            'montant' => $request->montant,
            'devise' => $request->devise,
            'date' => $request->date_demande,
            'statut' => 'En attente',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Achat créé avec succès',
            'achat' => $achat
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Erreur: ' . $e->getMessage()
        ], 500);
    }
})->name('test.achat.store');

Route::get('/gestion-stock', [StockController::class, 'index'])->middleware(['auth', 'verified'])->name('gestion-stock');

Route::get('/vent-module', [DevisController::class, 'index'])->middleware(['auth', 'verified'])->name('vent-module');

Route::get('/achats', [App\Http\Controllers\AchatController::class, 'index'])->middleware(['auth', 'verified'])->name('achats.index');

Route::get('/billetterie', function () {
    return view('billetterie');
})->middleware(['auth', 'verified'])->name('billetterie');






Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Routes pour les devis
    // Routes pour les devis (CRUD complet)

    Route::get('/devis', [DevisController::class, 'index'])->name('devis.index');
    Route::get('/devis/create', [DevisController::class, 'create'])->name('devis.create');
    Route::post('/devis', [DevisController::class, 'store'])->name('devis.store');
    Route::get('/devis/{id}', [DevisController::class, 'show'])->name('devis.show');
    Route::get('/devis/{id}/edit', [DevisController::class, 'edit'])->name('devis.edit');
    Route::put('/devis/{id}', [DevisController::class, 'update'])->name('devis.update');
    Route::delete('/devis/{id}', [DevisController::class, 'destroy'])->name('devis.destroy');
    Route::get('/devis/{id}/facturer', [DevisController::class, 'facturer'])->name('devis.facturer');


    // Routes pour les fournisseurs
    // Import/Export/Template avant les routes dynamiques du resource pour éviter les conflits
    Route::post('/fournisseurs/import', [FournisseurController::class, 'import'])->name('fournisseurs.import');
    Route::get('/fournisseurs/template', [FournisseurController::class, 'template'])->name('fournisseurs.template');
    Route::get('/fournisseurs/export', [FournisseurController::class, 'export'])->name('fournisseurs.export');
    Route::resource('fournisseurs', FournisseurController::class);
    Route::get('/fournisseurs-api', [FournisseurController::class, 'getFournisseurs'])->name('fournisseurs.api');

    // Routes pour les achats
    Route::resource('achats', AchatController::class);
    Route::patch('/achats/{achat}/valider', [AchatController::class, 'valider'])->name('achats.valider');
    Route::patch('/achats/{achat}/annuler', [AchatController::class, 'annuler'])->name('achats.annuler');
    Route::get('/achats/{achat}/creer-facture', [AchatController::class, 'creerFacture'])->name('achats.creer-facture');

    // Routes pour les factures
    Route::resource('factures', FactureController::class);
    Route::patch('/factures/{facture}/marquer-payee', [FactureController::class, 'marquerPayee'])->name('factures.marquer-payee');
    Route::patch('/factures/{facture}/marquer-retard', [FactureController::class, 'marquerEnRetard'])->name('factures.marquer-retard');
    Route::get('/factures/{facture}/telecharger', [FactureController::class, 'telecharger'])->name('factures.telecharger');

    // Nouvelles routes pour la facturation depuis devis
    Route::post('/factures/creer-depuis-devis/{devis}', [FactureController::class, 'creerDepuisDevis'])->name('factures.creer-depuis-devis');
    Route::post('/factures/creer-pro-forma/{devis}', [FactureController::class, 'creerProForma'])->name('factures.creer-pro-forma');
    Route::patch('/factures/{facture}/changer-statut', [FactureController::class, 'changerStatut'])->name('factures.changer-statut');
    Route::post('/factures/{facture}/envoyer-email', [FactureController::class, 'envoyerEmail'])->name('factures.envoyer-email');
    Route::get('/factures/type/{type}', [FactureController::class, 'parType'])->name('factures.par-type');

    // Routes pour le workflow avancé de facturation
    Route::post('/factures/{facture}/enregistrer-paiement', [FactureController::class, 'enregistrerPaiement'])->name('factures.enregistrer-paiement');
    Route::get('/factures/{facture}/historique', [FactureController::class, 'historique'])->name('factures.historique');
    Route::get('/factures/{facture}/statuts-possibles', [FactureController::class, 'getStatutsPossibles'])->name('factures.statuts-possibles');
    Route::post('/factures/marquer-retard-auto', [FactureController::class, 'marquerFacturesEnRetard'])->name('factures.marquer-retard-auto');

    // Routes pour les avoirs
    Route::get('/factures/{facture}/creer-avoir', [FactureController::class, 'creerAvoir'])->name('factures.creer-avoir');
    Route::post('/factures/{facture}/store-avoir', [FactureController::class, 'storeAvoir'])->name('factures.store-avoir');    // Autres routes
    Route::get('/gestion-stock', function () {
        return view('gestion-stock');
    })->name('gestion-stock');

    Route::get('/vent-module', [DevisController::class, 'index'])->name('vent-module');

    Route::get('/fournisseurs', function () {
        $fournisseurs = \App\Models\Fournisseur::orderBy('created_at', 'desc')->get();
        $villes = \App\Models\Fournisseur::whereNotNull('ville')->distinct()->pluck('ville')->sort()->values();
        return view('fournisseurs', compact('fournisseurs', 'villes'));
    })->name('fournisseurs');

    // Route pour la page achats (vue principale avec onglets)
    Route::get('/achats-module', function () {
        $achats = \App\Models\Achat::with('fournisseur')->orderBy('created_at', 'desc')->get();
        $fournisseurs = \App\Models\Fournisseur::orderBy('nom')->get();
        $factures = \App\Models\Facture::with(['achat', 'fournisseur'])->orderBy('created_at', 'desc')->get();

        return view('achats', compact('achats', 'fournisseurs', 'factures'));
    })->name('achats.module');

    // Routes pour les achats (CRUD complet)
    Route::get('/achats', [AchatController::class, 'index'])->name('achats.index');
    Route::get('/achats/create', [AchatController::class, 'create'])->name('achats.create');
    Route::post('/achats', [AchatController::class, 'store'])->name('achats.store');
    Route::get('/achats/{id}', [AchatController::class, 'show'])->name('achats.show');
    Route::get('/achats/{id}/edit', [AchatController::class, 'edit'])->name('achats.edit');
    Route::put('/achats/{id}', [AchatController::class, 'update'])->name('achats.update');
    Route::delete('/achats/{id}', [AchatController::class, 'destroy'])->name('achats.destroy');

    // Routes pour les stocks (CRUD complet)
    Route::resource('stocks', StockController::class);
    Route::post('/stocks/{stock}/update-quantite', [StockController::class, 'updateQuantite'])->name('stocks.update-quantite');
    Route::get('/stocks/{stock}/historique', [StockController::class, 'historique'])->name('stocks.historique');

    // Routes pour les mouvements de stock
    Route::resource('mouvements', MouvementController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::get('/stocks/{stock}/historique-json', [MouvementController::class, 'getHistoriqueStock'])->name('stocks.historique-json');

    // Routes pour les bons de commande (CRUD complet)
    Route::resource('bons-de-commande', BonDeCommandeController::class)->parameters([
        'bons-de-commande' => 'bonDeCommande'
    ]);
    Route::patch('/bons-de-commande/{bonDeCommande}/statut', [BonDeCommandeController::class, 'updateStatut'])->name('bons-de-commande.update-statut');

    // Routes pour les services (onglet "Service" dans vent-module)
    Route::get('/services', [App\Http\Controllers\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [App\Http\Controllers\ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [App\Http\Controllers\ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [App\Http\Controllers\ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [App\Http\Controllers\ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [App\Http\Controllers\ServiceController::class, 'destroy'])->name('services.destroy');

    // API simple pour récupérer les services (AJAX)
    Route::get('/api/services', [App\Http\Controllers\ServiceController::class, 'apiIndex'])->name('api.services');

    // Routes pour les factures et avoirs
    Route::get('/facture-avoirs', [FactureAvoirController::class, 'index'])->name('facture_avoirs.index');
    Route::get('/facture-avoirs/create', [FactureAvoirController::class, 'create'])->name('facture_avoirs.create');
    Route::post('/facture-avoirs', [FactureAvoirController::class, 'store'])->name('facture_avoirs.store');
    Route::get('/facture-avoirs/{avoir}', [FactureAvoirController::class, 'show'])->name('facture_avoirs.show');
    Route::get('/facture-avoirs/{avoir}/edit', [FactureAvoirController::class, 'edit'])->name('facture_avoirs.edit');
    Route::put('/facture-avoirs/{avoir}', [FactureAvoirController::class, 'update'])->name('facture_avoirs.update');
    Route::delete('/facture-avoirs/{avoir}', [FactureAvoirController::class, 'destroy'])->name('facture_avoirs.destroy');
    Route::get('/facture-avoirs/{avoir}/pdf', [FactureAvoirController::class, 'generatePdf'])->name('facture_avoirs.generate-pdf');

    // Routes pour les rapports de vente
    Route::get('/rapports-vente/json', [App\Http\Controllers\RapportVenteController::class, 'exportJson'])->name('rapports.vente.json');

    // Routes pour les pourboires (entité indépendante liée aux factures)
    Route::resource('pourboires', PourboireController::class)->only(['index','create','store','show','destroy']);




});

require __DIR__.'/auth.php';









