<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdvancesController;
use App\Http\Controllers\ChequierController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractTypeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeavesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\ServicesAchatController;

use App\Http\Controllers\FactureController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\BonDeCommandeController;

use App\Http\Controllers\FactureAvoirController;
use App\Http\Controllers\PourboireController;

use App\Http\Controllers\RhPaieController;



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

//Route::get('/', function () {
//    return view('auth.register');
//});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

//Route::get('/register', function () {
//    return view('auth.register');
//})->name('register');


use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/employe', function () {
    return view('employe');
})->middleware(['auth', 'verified'])->name('employe');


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

    // Routes pour la gestion des services_achat
    Route::prefix('services-achat')->name('services-achat.')->group(function () {
        Route::get('/', [ServicesAchatController::class, 'index'])->name('index');
        Route::get('/achats', [ServicesAchatController::class, 'achats'])->name('achats'); // Nouvelle route
        // Route::get('/create', [ServicesAchatController::class, 'create'])->name('create');
        // ... autres routes
        Route::get('/create', [ServicesAchatController::class, 'create'])->name('create');
        Route::post('/', [ServicesAchatController::class, 'store'])->name('store');
        Route::get('/{serviceAchat}', [ServicesAchatController::class, 'show'])->name('show');
        Route::get('/{serviceAchat}/edit', [ServicesAchatController::class, 'edit'])->name('edit');
        Route::put('/{serviceAchat}', [ServicesAchatController::class, 'update'])->name('update');
        Route::delete('/{serviceAchat}', [ServicesAchatController::class, 'destroy'])->name('destroy');
    });



    // Routes pour le module Achats
    // Route::resource('achats', AchatController::class);
    Route::prefix('achats')->name('achats.')->group(function () {

        // Route principale du module avec onglets
        Route::get('/', [AchatController::class, 'module'])->name('module');

        // Routes CRUD classiques
        Route::get('/liste', [AchatController::class, 'index'])->name('index');
        Route::get('/create', [AchatController::class, 'create'])->name('create');
        Route::post('/', [AchatController::class, 'store'])->name('store');
        Route::get('/{achat}', [AchatController::class, 'show'])->name('show');
        Route::get('/{achat}/edit', [AchatController::class, 'edit'])->name('edit');
        Route::put('/{achat}', [AchatController::class, 'update'])->name('update');
        Route::delete('/{achat}', [AchatController::class, 'destroy'])->name('destroy');

        // Routes d'actions spécifiques
        Route::post('/achats/{achat}/valider', [AchatController::class, 'validerAchat'])->name('achats.valider');

        Route::patch('/{achat}/cancel', [AchatController::class, 'cancel'])->name('cancel');

        // Route AJAX pour récupérer les services par fournisseur
        Route::get('/ajax/services-by-fournisseur', [AchatController::class, 'getServicesByFournisseur'])
            ->name('services-by-fournisseur');

        // Routes pour les rapports et statistiques
        Route::get('/reports/expired', [AchatController::class, 'expired'])->name('expired');
        Route::get('/reports/generate', [AchatController::class, 'report'])->name('report');
    });


    // Routes pour le module Achats
    // Route::resource('achats', AchatController::class);
Route::prefix('achats')->name('achats.')->group(function() {

    // Route principale du module avec onglets
    Route::get('/', [AchatController::class, 'module'])->name('module');

    // Routes CRUD classiques
    Route::get('/liste', [AchatController::class, 'index'])->name('index');
    Route::get('/create', [AchatController::class, 'create'])->name('create');
    Route::post('/', [AchatController::class, 'store'])->name('store');
    Route::get('/{achat}', [AchatController::class, 'show'])->name('show');
    Route::get('/{achat}/edit', [AchatController::class, 'edit'])->name('edit');
    Route::put('/{achat}', [AchatController::class, 'update'])->name('update');
    Route::delete('/{achat}', [AchatController::class, 'destroy'])->name('destroy');

    // Routes d'actions spécifiques
  Route::post('/achats/{achat}/valider', [AchatController::class, 'validerAchat'])->name('achats.valider');

    Route::patch('/{achat}/cancel', [AchatController::class, 'cancel'])->name('cancel');

    // Route AJAX pour récupérer les services par fournisseur
    Route::get('/ajax/services-by-fournisseur', [AchatController::class, 'getServicesByFournisseur'])
         ->name('services-by-fournisseur');

    // Routes pour les rapports et statistiques
    Route::get('/reports/expired', [AchatController::class, 'expired'])->name('expired');
    Route::get('/reports/generate', [AchatController::class, 'report'])->name('report');

});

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



// Routes pour la gestion des navires
Route::get('/gestion-navires', function () {
    return view('navires.index');
})->name('gestion-navires');

// Routes pour les sous-modules des navires (placeholders pour les CRUD)
Route::prefix('navires')->name('navires.')->group(function () {
    // Routes pour les fiches navires avec données de démonstration
    Route::get('/fiches', function () {
        // Données de démonstration pour le développement
        $navires = collect([
            (object) [
                'id' => 1,
                'nom' => 'Atlantic Explorer',
                'type' => 'Cargo',
                'port_immatriculation' => 'Dakar',
                'pavillon' => 'Sénégal',
                'indicatif_appel' => 'ATL001',
                'numero_omi' => '1234567',
                'mmsi' => '987654321',
                'numero_officiel' => 'SN-2025-001',
                'loa' => '125.5',
                'nom_capitaine' => 'Capitaine Diallo',
                'email_capitaine' => 'diallo@atlantic.sn',
                'telephone_capitaine' => '+221 77 123 45 67',
                'soutes' => '450',
                'fo' => '320',
                'do' => '45',
                'fw' => '85',
                'drafts_av' => '8.2',
                'drafts_aft' => '8.5',
                'cargaison_totale' => '2500',
                'cargaison_decharger' => '1800',
            ],
            (object) [
                'id' => 2,
                'nom' => 'Sahel Maritime',
                'type' => 'Pétrolier',
                'port_immatriculation' => 'Nouakchott',
                'pavillon' => 'Mauritanie',
                'indicatif_appel' => 'SAH002',
                'numero_omi' => '2345678',
                'mmsi' => '876543210',
                'numero_officiel' => 'MR-2025-002',
                'loa' => '180.3',
                'nom_capitaine' => 'Capitaine Ould Sid',
                'email_capitaine' => 'ouldsid@sahel.mr',
                'telephone_capitaine' => '+222 36 789 012',
                'soutes' => '680',
                'fo' => '520',
                'do' => '75',
                'fw' => '120',
                'drafts_av' => '12.1',
                'drafts_aft' => '12.8',
                'cargaison_totale' => '4200',
                'cargaison_decharger' => '3500',
            ]
        ]);

        return view('navires.fiches.index', compact('navires'));
    })->name('fiches.index');

    // Routes placeholder pour les autres sous-modules
    Route::get('/fiches/create', function () {
        return view('navires.fiches.create');
    })->name('fiches.create');

    Route::get('/fiches/{id}', function ($id) {
        return view('navires.fiches.show', compact('id'));
    })->name('fiches.show');

    Route::get('/fiches/{id}/edit', function ($id) {
        return view('navires.fiches.edit', compact('id'));
    })->name('fiches.edit');

    Route::get('/horaires', function () {
        return view('navires.horaires.index');
    })->name('horaires.index');

    Route::get('/horaires/create', function () {
        return view('navires.horaires.create');
    })->name('horaires.create');

    Route::post('/horaires', function (Illuminate\Http\Request $request) {
        // Placeholder pour traitement des données
        // Plus tard, ceci sera géré par un contrôleur
        return redirect()->route('navires.horaires.index')->with('success', 'Fiche horaire créée avec succès');
    })->name('horaires.store');

    Route::get('/observations', function () {
        return view('navires.observations.index');
    })->name('observations.index');

    Route::get('/observations/create', function () {
        return view('navires.observations.create');
    })->name('observations.create');

    Route::post('/observations', function (Illuminate\Http\Request $request) {
        // Placeholder pour traitement des données
        return redirect()->route('navires.observations.index')->with('success', 'Observations/Remarques créées avec succès');
    })->name('observations.store');

    Route::get('/observations/{id}/edit', function ($id) {
        return view('navires.observations.edit', compact('id'));
    })->name('observations.edit');

    Route::put('/observations/{id}', function (Illuminate\Http\Request $request, $id) {
        // Placeholder pour mise à jour des données
        return redirect()->route('navires.observations.index')->with('success', 'Observations/Remarques mises à jour avec succès');
    })->name('observations.update');

    Route::delete('/observations/{id}', function ($id) {
        // Placeholder pour suppression des données
        return redirect()->route('navires.observations.index')->with('success', 'Observations/Remarques supprimées avec succès');
    })->name('observations.destroy');

    // Daily Status Report routes
    Route::get('/daily-status', function () {
        return view('navires.daily-status.index');
    })->name('daily-status.index');

    Route::get('/daily-status/create', function () {
        return view('navires.daily-status.create');
    })->name('daily-status.create');

    Route::post('/daily-status', function (Illuminate\Http\Request $request) {
        // Placeholder pour traitement des données
        return redirect()->route('navires.daily-status.index')->with('success', 'Rapport journalier créé avec succès');
    })->name('daily-status.store');

    Route::get('/daily-status/{id}/edit', function ($id) {
        return view('navires.daily-status.edit', compact('id'));
    })->name('daily-status.edit');

    Route::put('/daily-status/{id}', function (Illuminate\Http\Request $request, $id) {
        // Placeholder pour mise à jour des données
        return redirect()->route('navires.daily-status.index')->with('success', 'Rapport journalier mis à jour avec succès');
    })->name('daily-status.update');

    Route::delete('/daily-status/{id}', function ($id) {
        // Placeholder pour suppression des données
        return redirect()->route('navires.daily-status.index')->with('success', 'Rapport journalier supprimé avec succès');
    })->name('daily-status.destroy');
});

Route::prefix('rh-paie')->group(function () {
    Route::get('/employee', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employee', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employee/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/employee/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/employee/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
});

Route::prefix('rh-paie')->group(function () {
    Route::get('/salaire', [AdvancesController::class, 'indexAdmin'])->name('advances.admin.index');
    Route::put('/salaire/confirm/{id}', [AdvancesController::class, 'confirmAdmin'])->name('advances.admin.confirm');
    Route::put('/salaire/reject/{id}', [AdvancesController::class, 'rejectAdmin'])->name('advances.admin.reject');
    Route::put('/salaire/refund/{id}', [AdvancesController::class, 'refund'])->name('advances.refund');
});

Route::prefix('rh-paie')->group(function () {
    Route::get('/congé', [LeavesController::class, 'indexAdmin'])->name('leave.admin.index');
    Route::put('/congé/confirm/{id}', [LeavesController::class, 'confirmAdmin'])->name('leave.admin.confirm');
    Route::put('/congé/reject/{id}', [LeavesController::class, 'rejectAdmin'])->name('leave.admin.reject');
});

Route::prefix('rh-paie')->group(function () {
    Route::get('/type-contrat', [ContractTypeController::class, 'index'])->name('type.contrat.index');
    Route::get('/type-contrat/create', [ContractTypeController::class, 'create'])->name('type.contrat.create');
    Route::post('/type-contrat', [ContractTypeController::class, 'store'])->name('type.contrat.store');
    Route::get('/type-contrat/{type}/edit', [ContractTypeController::class, 'edit'])->name('type.contrat.edit');
    Route::put('/type-contrat/{type}', [ContractTypeController::class, 'update'])->name('type.contrat.update');
    Route::delete('/type-contrat/{type}', [ContractTypeController::class, 'destroy'])->name('type.contrat.destroy');
});

Route::prefix('rh-paie')->group(function () {
    Route::get('/contrat', [ContractController::class, 'index'])->name('contrat.index');
    Route::get('/contrat/create', [ContractController::class, 'create'])->name('contrat.create');
    Route::post('/contrat', [ContractController::class, 'store'])->name('contrat.store');
    Route::get('/contrat/{contrat}/edit', [ContractController::class, 'edit'])->name('contrat.edit');
    Route::put('/contrat/{contrat}', [ContractController::class, 'update'])->name('contrat.update');
    Route::delete('/contrat/{contrat}', [ContractController::class, 'destroy'])->name('contrat.destroy');
});

Route::prefix('chequier')->group(function () {
    Route::get('/', [ChequierController::class, 'index'])->name('check.index');
    Route::get('/cheque', [ChequierController::class, 'create'])->name('check.create');
    Route::post('/cheque', [ChequierController::class, 'store'])->name('check.store');
    Route::get('/cheque/{check}/edit', [ChequierController::class, 'edit'])->name('check.edit');
    Route::put('/cheque/{check}', [ChequierController::class, 'update'])->name('check.update');
    Route::delete('/cheque/{check}', [ChequierController::class, 'destroy'])->name('check.destroy');
});

Route::prefix('demande')->group(function () {
    Route::get('/avance', [AdvancesController::class, 'index'])->name('advance.index');
    Route::get('/avance-sur-salaire', [AdvancesController::class, 'create'])->name('advance.create');
    Route::post('/avance-sur-salaire', [AdvancesController::class, 'store'])->name('advance.store');
    Route::get('/avance-sur-salaire/{advance}/edit', [AdvancesController::class, 'edit'])->name('advance.edit');
    Route::put('/avance-sur-salaire/{advance}', [AdvancesController::class, 'update'])->name('advance.update');
    Route::delete('/avance-sur-salaire/{advance}', [AdvancesController::class, 'destroy'])->name('advance.destroy');
});

Route::prefix('congé')->group(function () {
    Route::get('/congé', [LeavesController::class, 'index'])->name('leave.index');
    Route::get('/demande-de-congé', [LeavesController::class, 'create'])->name('leave.create');
    Route::post('/demande-de-congé', [LeavesController::class, 'store'])->name('leave.store');
    Route::get('/demande-de-congé/{leave}/edit', [LeavesController::class, 'edit'])->name('leave.edit');
    Route::put('/demande-de-congé/{leave}', [LeavesController::class, 'update'])->name('leave.update');
    Route::delete('/demande-de-congé/{leave}', [LeavesController::class, 'destroy'])->name('leave.destroy');
});

Route::prefix('account')->group(function () {
    Route::get('/mot-de-passe', [AccountController::class, 'index'])->name('account.index');
    Route::put('/update-password', [AccountController::class, 'updatePassword'])->name('account.update-password');


});


require __DIR__ . '/auth.php';












require __DIR__.'/auth.php';

