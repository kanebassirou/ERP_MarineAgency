<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\ServicesAchatController;
use App\Http\Controllers\NoteFraisController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\TypeDepenseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AgendaController;
use Illuminate\Support\Facades\Mail;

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

// Routes pour les employés
Route::middleware(['auth'])->group(function () {
    Route::resource('employes', EmployeController::class);
    Route::patch('/employes/{employe}/toggle-status', [EmployeController::class, 'toggleStatus'])->name('employes.toggle-status');
});

// Routes pour les types de dépenses
Route::middleware(['auth'])->group(function () {
    Route::resource('types-depenses', TypeDepenseController::class);
    Route::patch('/types-depenses/{typeDepense}/toggle-status', [TypeDepenseController::class, 'toggleStatus'])->name('types-depenses.toggle-status');
    Route::get('types-depenses/{id}', [TypeDepenseController::class, 'show']);
Route::get('types-depenses/{id}/edit', [TypeDepenseController::class, 'edit']);
});

// Routes pour les notes de frais
    // Routes CRUD de base
    // Route::resource('notes-frais', NoteFraisController::class);
    
   // Routes pour les notes de frais
    Route::prefix('notes-frais')->name('notes-frais.')->group(function () {
        Route::get('/', [NoteFraisController::class, 'index'])->name('index');
        Route::get('/create', [NoteFraisController::class, 'create'])->name('create');
        Route::post('/', [NoteFraisController::class, 'store'])->name('store');
        Route::get('/{noteFrai}', [NoteFraisController::class, 'show'])->name('show');
        Route::get('/{noteFrai}/edit', [NoteFraisController::class, 'edit'])->name('edit');
        Route::put('/{noteFrai}', [NoteFraisController::class, 'update'])->name('update');
        Route::delete('/{noteFrai}', [NoteFraisController::class, 'destroy'])->name('destroy');
         Route::get('depenses/{depense}/justificatif/voir', [NoteFraisController::class, 'voirJustificatif'])
        ->name('depenses.voir-justificatif');
    
        // Actions spéciales
        Route::post('/{noteFrais}/soumettre', [NoteFraisController::class, 'soumettre'])->name('soumettre');
        Route::post('/{noteFrais}/valider', [NoteFraisController::class, 'valider'])->name('valider');
        Route::post('/{noteFrais}/refuser', [NoteFraisController::class, 'refuser'])->name('refuser');
        Route::post('/{noteFrais}/rembourser', [NoteFraisController::class, 'rembourser'])->name('rembourser');
        
    });

    Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/count', [NotificationController::class, 'countNonLues'])->name('count');
    Route::get('/{notification}/marquer-lue', [NotificationController::class, 'marquerLue'])->name('marquer-lue');
    Route::patch('/toutes-lues', [NotificationController::class, 'toutesLues'])->name('toutes-lues');
    Route::delete('/{notification}', [NotificationController::class, 'supprimer'])->name('supprimer');
    Route::delete('/lues/supprimer', [NotificationController::class, 'supprimerToutesLues'])->name('supprimer-lues');
});
    // Routes AJAX pour les formulaires dynamiques
    Route::get('/api/employes/search', function(Request $request) {
        $employes = \App\Models\Employe::where('actif', true)
            ->where(function($query) use ($request) {
                $query->where('nom', 'like', '%' . $request->q . '%')
                      ->orWhere('prenom', 'like', '%' . $request->q . '%')
                      ->orWhere('numero_employe', 'like', '%' . $request->q . '%');
            })
            ->limit(10)
            ->get()
            ->map(function($employe) {
                return [
                    'id' => $employe->id,
                    'text' => $employe->nom_complet . ' (' . $employe->numero_employe . ')',
                    'email' => $employe->email,
                    'poste' => $employe->poste
                ];
            });
        
        return response()->json($employes);
    })->name('api.employes.search');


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



// Routes pour l'agenda des tâches
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Routes agenda avec préfixe
    Route::prefix('agenda')->name('agenda.')->group(function () {
        Route::get('/', [AgendaController::class, 'index'])->name('index');
        Route::post('/taches', [AgendaController::class, 'store'])->name('store');
        Route::get('/taches/{tache}', [AgendaController::class, 'show'])->name('show');
        Route::patch('/taches/{tache}/statut', [AgendaController::class, 'updateStatut'])->name('updateStatut');
        Route::delete('/taches/{tache}', [AgendaController::class, 'destroy'])->name('destroy');
    });
    
    // Routes API pour les notifications (optionnel)
    Route::prefix('api/agenda')->name('api.agenda.')->group(function () {
        Route::get('/notifications/{userId}', [AgendaController::class, 'getNotifications'])->name('notifications');
        Route::patch('/notifications/{notification}/lire', [AgendaController::class, 'marquerNotificationLue'])->name('notification.lire');
        
        // Statistiques temps réel
        Route::get('/stats', function() {
            return response()->json([
                'total' => \App\Models\Tache::count(),
                'en_attente' => \App\Models\Tache::where('statut', 'en_attente')->count(),
                'en_cours' => \App\Models\Tache::where('statut', 'en_cours')->count(),
                'terminee' => \App\Models\Tache::where('statut', 'terminee')->count(),
            ]);
        })->name('stats');
    });
});


// Routes de test pour les emails (à supprimer en production)
Route::middleware(['auth'])->group(function () {
    
    // Test email basique
    Route::get('/test-email-basique', function() {
        try {
            Mail::raw('Test email basique depuis Laravel ERP - ' . now(), function ($message) {
                $message->to(auth()->user()->email)
                        ->subject('Test Email ERP');
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Email de test envoyé à ' . auth()->user()->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    });
    
    // Test email tâche assignée
    Route::get('/test-email-assignation', [AgendaController::class, 'testEmailAssignation']);
    
    // Test email tâche terminée
    Route::get('/test-email-terminee', [AgendaController::class, 'testEmailTerminee']);
    
    // Test complet création + terminaison
    Route::get('/test-email-complet', function() {
        try {
            $user = auth()->user();
            $employe = \App\Models\Employe::where('actif', true)->whereNotNull('email')->first();
            
            if (!$employe) {
                return response()->json([
                    'error' => 'Aucun employé actif avec email trouvé'
                ]);
            }
            
            // Créer tâche
            $tache = \App\Models\Tache::create([
                'titre' => 'Test Complet ' . time(),
                'description' => 'Test complet des emails',
                'employe_id' => $employe->id,
                'assigneur_id' => $user->id,
                'priorite' => 'normale',
                'statut' => 'en_attente',
                'date_assignation' => now()
            ]);
            
            $tache->load(['employe', 'assigneur']);
            
            // Email 1: Assignation
            Mail::to($tache->employe->email)->send(new \App\Mail\TacheAssignee($tache));
            
            // Marquer comme terminée
            $tache->update([
                'statut' => 'terminee',
                'date_completion' => now()
            ]);
            
            // Email 2: Terminée
            Mail::to($tache->assigneur->email)->send(new \App\Mail\TacheTerminee($tache));
            
            // Nettoyer
            $tache->delete();
            
            return response()->json([
                'success' => true,
                'message' => "Test complet réussi. Emails envoyés à {$employe->email} et {$user->email}"
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    });
});

Route::get('/rh-paie', [RhPaieController::class, 'index'])->name('rh.paid.index');

require __DIR__ . '/auth.php';


