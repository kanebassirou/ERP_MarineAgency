<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdvancesController;
use App\Http\Controllers\ChequierController;
use App\Http\Controllers\CompteComptableController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractTypeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeavesController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DevisController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AchatController;
use App\Http\Controllers\ServicesAchatController;
use App\Http\Controllers\NoteFraisController;

use App\Http\Controllers\TypeDepenseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AgendaController;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\FactureController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ShipChandlerEntryController;
use App\Http\Controllers\MouvementController;
use App\Http\Controllers\BonDeCommandeController;
use App\Http\Controllers\NavireController;
use App\Http\Controllers\HoraireController;
use App\Http\Controllers\ObservationController;
use App\Http\Controllers\DailyStatusController;
use App\Http\Controllers\AdministrateurController;
use App\Http\Controllers\DocumentsOfficielsController;


use App\Http\Controllers\FactureAvoirController;
use App\Http\Controllers\PourboireController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\FactureAchatController;
use App\Http\Controllers\TransfertController;
use App\Http\Controllers\RapportActivitesController;
use App\Http\Controllers\CourrierEntrantController;
use App\Http\Controllers\CourrierSortantController;
use App\Http\Controllers\CourrierNormalController;
use App\Http\Controllers\PointageController;



use App\Http\Controllers\RhPaieController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
use App\Http\Controllers\AccountingController;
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

        // CrÃ©er l'achat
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
            'message' => 'Achat crÃ©Ã© avec succÃ¨s',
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






Route::middleware('auth')->group(function ()

 {
    // Pointages (prÃ©sences)
    Route::prefix('pointages')->name('pointages.')->group(function () {
        Route::get('/', [PointageController::class, 'index'])->name('index');
        Route::post('/pointer-arrivee', [PointageController::class, 'pointerArrivee'])->name('pointer-arrivee');
        Route::post('/pointer-depart', [PointageController::class, 'pointerDepart'])->name('pointer-depart');
        Route::post('/pointer-toggle', [PointageController::class, 'pointerToggle'])->name('pointer-toggle');
        Route::get('/export', [PointageController::class, 'export'])->name('export');
    });

    // ComptabilitÃ©
    Route::get('/comptabilite', [AccountingController::class, 'index'])->name('comptabilite.index');
    Route::get('/comptabilite/grand-livre', [App\Http\Controllers\EtatsComptablesController::class, 'grandLivre'])->name('comptabilite.grand-livre');
    Route::get('/comptabilite/balance', [App\Http\Controllers\EtatsComptablesController::class, 'balance'])->name('comptabilite.balance');
    Route::get('/comptabilite/journal-general', [App\Http\Controllers\EtatsComptablesController::class, 'journalGeneral'])->name('comptabilite.journal-general');
    Route::get('/comptabilite/bilan', [App\Http\Controllers\EtatsComptablesController::class, 'bilan'])->name('comptabilite.bilan');
    Route::get('/comptabilite/compte-resultat', [App\Http\Controllers\EtatsComptablesController::class, 'compteResultat'])->name('comptabilite.compte-resultat');

    // Routes Export Excel
    Route::get('/comptabilite/export/journal-excel', [AccountingController::class, 'exportJournalExcel'])->name('comptabilite.export.journal-excel');
    Route::get('/comptabilite/export/grand-livre-excel', [AccountingController::class, 'exportGrandLivreExcel'])->name('comptabilite.export.grand-livre-excel');
    Route::get('/comptabilite/export/balance-excel', [AccountingController::class, 'exportBalanceExcel'])->name('comptabilite.export.balance-excel');
    Route::get('/comptabilite/export/compte-resultat-excel', [AccountingController::class, 'exportCompteResultatExcel'])->name('comptabilite.export.compte-resultat-excel');
    Route::get('/comptabilite/export/bilan-excel', [AccountingController::class, 'exportBilanExcel'])->name('comptabilite.export.bilan-excel');
    Route::get('/comptabilite/export/tous-etats-excel', [AccountingController::class, 'exportTousEtatsExcel'])->name('comptabilite.export.tous-etats-excel');

    // Rapports
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/activites', [RapportActivitesController::class, 'index'])->name('activites');
        Route::get('/activites/export/excel', [RapportActivitesController::class, 'exportExcel'])->name('activites.export.excel');
    });

    // Gestion des Comptes Comptables
    Route::resource('comptes-comptables', CompteComptableController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Routes pour les employÃ©s
Route::middleware(['auth'])->group(function () {
    Route::resource('employes', EmployeeController::class);
    Route::patch('/employes/{employe}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employes.toggle-status');
});

// Routes pour les types de dÃ©penses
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

        // Actions spÃ©ciales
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
        $employes = \App\Models\Employee::where('actif', true)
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

    // Courriers entrants
    Route::prefix('courriers-entrants')->name('courriers-entrants.')->group(function () {
        Route::get('/', [CourrierEntrantController::class, 'index'])->name('index');
        Route::get('/create', [CourrierEntrantController::class, 'create'])->name('create');
        Route::post('/', [CourrierEntrantController::class, 'store'])->name('store');
        Route::get('/{courriersEntrant}', [CourrierEntrantController::class, 'show'])->name('show');
        Route::get('/{courriersEntrant}/edit', [CourrierEntrantController::class, 'edit'])->name('edit');
        Route::put('/{courriersEntrant}', [CourrierEntrantController::class, 'update'])->name('update');
        Route::delete('/{courriersEntrant}', [CourrierEntrantController::class, 'destroy'])->name('destroy');
        Route::delete('/{courriersEntrant}/pieces/{index}', [CourrierEntrantController::class, 'supprimerPieceJointe'])->name('pieces.supprimer');
        Route::get('/{courriersEntrant}/pieces/{index}/download', [CourrierEntrantController::class, 'telechargerPieceJointe'])->name('pieces.telecharger');
        Route::patch('/{courriersEntrant}/changer-statut', [CourrierEntrantController::class, 'changerStatut'])->name('changer-statut');
    });

    // Courriers sortants
    Route::prefix('courriers-sortants')->name('courriers-sortants.')->group(function () {
        Route::get('/', [CourrierSortantController::class, 'index'])->name('index');
        Route::get('/create', [CourrierSortantController::class, 'create'])->name('create');
        Route::post('/', [CourrierSortantController::class, 'store'])->name('store');
        Route::get('/{courriersSortant}', [CourrierSortantController::class, 'show'])->name('show');
        Route::get('/{courriersSortant}/edit', [CourrierSortantController::class, 'edit'])->name('edit');
        Route::put('/{courriersSortant}', [CourrierSortantController::class, 'update'])->name('update');
        Route::delete('/{courriersSortant}', [CourrierSortantController::class, 'destroy'])->name('destroy');
        Route::get('/{courriersSortant}/pdf', [CourrierSortantController::class, 'generatePdf'])->name('pdf');
        Route::get('/{courriersSortant}/preview', [CourrierSortantController::class, 'preview'])->name('preview');
    });

    // Courriers normaux (gÃ©nÃ©riques avec templates)
    Route::prefix('courriers-normaux')->name('courriers-normaux.')->group(function () {
        Route::get('/', [CourrierNormalController::class, 'index'])->name('index');
        Route::get('/create', [CourrierNormalController::class, 'create'])->name('create');
        Route::post('/', [CourrierNormalController::class, 'store'])->name('store');
        Route::get('/{courriersNormaux}', [CourrierNormalController::class, 'show'])->name('show');
        Route::get('/{courriersNormaux}/edit', [CourrierNormalController::class, 'edit'])->name('edit');
        Route::put('/{courriersNormaux}', [CourrierNormalController::class, 'update'])->name('update');
        Route::delete('/{courriersNormaux}', [CourrierNormalController::class, 'destroy'])->name('destroy');
        Route::post('/{courriersNormaux}/send', [CourrierNormalController::class, 'send'])->name('send');
        Route::get('/{courriersNormaux}/pdf', [CourrierNormalController::class, 'generatePdf'])->name('pdf');
        Route::get('/{courriersNormaux}/preview', [CourrierNormalController::class, 'preview'])->name('preview');
    });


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
    // Import/Export/Template avant les routes dynamiques du resource pour Ã©viter les conflits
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
        Route::get('/{achat}/voir-facture', [AchatController::class, 'voirFacture'])->name('voir-facture');
        // Routes d'actions spÃ©cifiques
        Route::post('/{achat}/valider', [AchatController::class, 'validerAchat'])->name('valider');

        Route::patch('/{achat}/cancel', [AchatController::class, 'cancel'])->name('cancel');

        // Route AJAX pour rÃ©cupÃ©rer les services par fournisseur
        Route::get('/ajax/services-by-fournisseur', [AchatController::class, 'getServicesByFournisseur'])
            ->name('services-by-fournisseur');

        // Routes pour les rapports et statistiques
        Route::get('/reports/expired', [AchatController::class, 'expired'])->name('expired');
        Route::get('/reports/generate', [AchatController::class, 'report'])->name('report');
    });

    // Routes pour les factures d'achat
Route::prefix('factures-achats')->name('factures-achats.')->group(function () {
    Route::get('/', [FactureAchatController::class, 'index'])->name('index');
    Route::get('/{factureAchat}', [FactureAchatController::class, 'show'])->name('show');
    Route::get('/{factureAchat}/edit', [FactureAchatController::class, 'edit'])->name('edit');
    Route::put('/{factureAchat}', [FactureAchatController::class, 'update'])->name('update');
    Route::delete('/{factureAchat}', [FactureAchatController::class, 'destroy'])->name('destroy');
    Route::get('/{factureAchat}/telecharger', [FactureAchatController::class, 'telecharger'])->name('telecharger');
     Route::post('/{factureAchat}/change-language', [FactureAchatController::class, 'changeLanguage'])->name('change-language');
    Route::get('/{factureAchat}/print', [FactureAchatController::class, 'print'])->name('print');
});

// Route pour crÃ©er une facture Ã  partir d'un achat
Route::post('/achats/{achat}/creer-facture', [FactureAchatController::class, 'createFromAchat'])->name('achats.creer-facture');

    // Routes pour le module Achats
    // Route::resource('achats', AchatController::class);
Route::prefix('achats')->name('achats.')->group(function() {

    // Route principale du module avec onglets
    Route::get('/', [AchatController::class, 'module'])->name('module');
    Route::get('/dashboard', [AchatController::class, 'dashboard'])->name('dashboard');
    // Routes CRUD classiques
    Route::get('/liste', [AchatController::class, 'index'])->name('index');
    Route::get('/create', [AchatController::class, 'create'])->name('create');
    Route::post('/', [AchatController::class, 'store'])->name('store');
    Route::get('/{achat}', [AchatController::class, 'show'])->name('show');
    Route::get('/{achat}/edit', [AchatController::class, 'edit'])->name('edit');
    Route::put('/{achat}', [AchatController::class, 'update'])->name('update');
    Route::delete('/{achat}', [AchatController::class, 'destroy'])->name('destroy');

    // Routes d'actions spÃ©cifiques
  Route::post('/{achat}/valider', [AchatController::class, 'validerAchat'])->name('valider');

    Route::patch('/{achat}/cancel', [AchatController::class, 'cancel'])->name('cancel');

    // Route AJAX pour rÃ©cupÃ©rer les services par fournisseur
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

    // Routes pour le workflow avancÃ© de facturation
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

    // Ship Chandler - Bons dâ€™entrÃ©e
    Route::resource('ship-chandler', ShipChandlerEntryController::class)->only(['index','create','store','show','edit','update','destroy']);
    Route::post('ship-chandler/items', [ShipChandlerEntryController::class, 'storeItem'])->name('ship-chandler.items.store');
    Route::put('ship-chandler/items/{type}/{id}', [ShipChandlerEntryController::class, 'updateItem'])->name('shipchandler.items.update');
    Route::delete('ship-chandler/items/{type}/{id}', [ShipChandlerEntryController::class, 'destroyItem'])->name('shipchandler.items.destroy');
    Route::get('ship-chandler/items-export/{type}/{bonId}', [ShipChandlerEntryController::class, 'exportItems'])->name('shipchandler.items.export');

    // Bons de sortie (magasin vers une destination)
    Route::resource('bons-de-sortie', \App\Http\Controllers\BonSortieController::class)->only(['index','create','store','show','edit','update','destroy']);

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

    // API simple pour rÃ©cupÃ©rer les services (AJAX)
    Route::get('/api/services', [App\Http\Controllers\ServiceController::class, 'apiIndex'])->name('api.services');

    // Routes pour les factures et avoirs
    Route::get('/facture-avoirs', [FactureAvoirController::class, 'index'])->name('facture_avoirs.index');
    Route::get('/facture-avoirs/export/excel', [FactureAvoirController::class, 'exportExcel'])->name('facture_avoirs.export.excel');
    Route::get('/facture-avoirs/create', [FactureAvoirController::class, 'create'])->name('facture_avoirs.create');
    Route::post('/facture-avoirs', [FactureAvoirController::class, 'store'])->name('facture_avoirs.store');
    Route::get('/facture-avoirs/{avoir}', [FactureAvoirController::class, 'show'])->name('facture_avoirs.show');
    Route::get('/facture-avoirs/{avoir}/edit', [FactureAvoirController::class, 'edit'])->name('facture_avoirs.edit');
    Route::put('/facture-avoirs/{avoir}', [FactureAvoirController::class, 'update'])->name('facture_avoirs.update');
    Route::delete('/facture-avoirs/{avoir}', [FactureAvoirController::class, 'destroy'])->name('facture_avoirs.destroy');
    Route::get('/facture-avoirs/{avoir}/pdf', [FactureAvoirController::class, 'generatePdf'])->name('facture_avoirs.generate-pdf');

    // Routes pour les rapports de vente
    Route::get('/rapports-vente/json', [App\Http\Controllers\RapportVenteController::class, 'exportJson'])->name('rapports.vente.json');

    // Routes pour les pourboires (entitÃ© indÃ©pendante liÃ©e aux factures)
    Route::resource('pourboires', PourboireController::class)->only(['index','create','store','show','destroy']);

// Routes pour les courriers entrants - Ã€ ajouter dans web.php
    // Routes pour les transferts (Envoies, Retraits, Apports)
    Route::prefix('transferts')->name('transferts.')->group(function () {
        Route::get('/', [TransfertController::class, 'index'])->name('index');
        Route::post('/', [TransfertController::class, 'store'])->name('store');
        Route::put('/{transfert}', [TransfertController::class, 'update'])->name('update');
        Route::delete('/{transfert}', [TransfertController::class, 'destroy'])->name('destroy');
        Route::get('/imprimer', [TransfertController::class, 'print'])->name('print');
        Route::get('/pdf', [TransfertController::class, 'pdf'])->name('pdf');
    });




    // Routes CRUD pour les courriers entrants
    Route::resource('courriers-entrants', CourrierEntrantController::class);
     Route::get('administrateur', [AdministrateurController::class, 'index'])
        ->name('administrateur.index');


    // Routes supplÃ©mentaires pour les courriers entrants
    Route::prefix('courriers-entrants')->name('courriers-entrants.')->group(function () {

        // TÃ©lÃ©charger une piÃ¨ce jointe
        Route::get('/{courriersEntrant}/piece-jointe/{index}/telecharger',
            [CourrierEntrantController::class, 'telechargerPieceJointe'])
            ->name('piece-jointe.telecharger');

        // Supprimer une piÃ¨ce jointe
        Route::delete('/{courriersEntrant}/piece-jointe/{index}',
            [CourrierEntrantController::class, 'supprimerPieceJointe'])
            ->name('piece-jointe.supprimer');

        // Changer le statut d'un courrier
        Route::patch('/{courriersEntrant}/statut',
            [CourrierEntrantController::class, 'changerStatut'])
            ->name('changer-statut');
    });

});



   // Routes pour les Documents Officiels
Route::prefix('documents-officiels')->group(function () {
    // Routes CRUD de base
    Route::get('/', [DocumentsOfficielsController::class, 'index'])->name('documents-officiels.index');
    Route::get('/create', [DocumentsOfficielsController::class, 'create'])->name('documents-officiels.create');
    Route::post('/', [DocumentsOfficielsController::class, 'store'])->name('documents-officiels.store');

    // Actions en lot (DOIVENT Ãªtre avant les routes avec paramÃ¨tres)
    Route::post('/bulk-download', [DocumentsOfficielsController::class, 'bulkDownload'])->name('documents-officiels.bulk-download');
    Route::delete('/bulk-destroy', [DocumentsOfficielsController::class, 'bulkDestroy'])->name('documents-officiels.bulk-destroy');

    // Routes avec paramÃ¨tres (APRÃˆS les routes en lot)
    Route::get('/{documentsOfficiel}', [DocumentsOfficielsController::class, 'show'])->name('documents-officiels.show');
    Route::get('/{documentsOfficiel}/edit', [DocumentsOfficielsController::class, 'edit'])->name('documents-officiels.edit');
    Route::put('/{documentsOfficiel}', [DocumentsOfficielsController::class, 'update'])->name('documents-officiels.update');
    Route::delete('/{documentsOfficiel}', [DocumentsOfficielsController::class, 'destroy'])->name('documents-officiels.destroy');

    // Actions spÃ©ciales
    Route::post('/{documentsOfficiel}/finalize', [DocumentsOfficielsController::class, 'finalize'])->name('documents-officiels.finalize');
    Route::get('/{documentsOfficiel}/download', [DocumentsOfficielsController::class, 'download'])->name('documents-officiels.download');
    Route::get('/{documentsOfficiel}/preview', [DocumentsOfficielsController::class, 'preview'])->name('documents-officiels.preview');
    Route::post('/{documentsOfficiel}/mark-as-sent', [DocumentsOfficielsController::class, 'markAsSent'])->name('documents-officiels.mark-as-sent');
    Route::get('/{documentsOfficiel}/duplicate', [DocumentsOfficielsController::class, 'duplicate'])->name('documents-officiels.duplicate');
    Route::get('/{documentsOfficiel}/download-status', [DocumentsOfficielsController::class, 'downloadStatus'])->name('documents-officiels.download-status');
    Route::get('/documents-officiels/{documentsOfficiel}/test-template', [DocumentsOfficielsController::class, 'testPdf']);
});

// Routes pour la gestion des navires
Route::get('/gestion-navires', [NavireController::class, 'dashboard'])->name('gestion-navires');

// Routes pour les sous-modules des navires
Route::prefix('navires')->name('navires.')->group(function () {
    // Routes pour les fiches navires (CRUD complet)
    Route::resource('fiches', NavireController::class)->parameters(['fiches' => 'navire']);

    // PDF Export route for navire
    Route::get('fiches/{navire}/export-pdf', [NavireController::class, 'exportPdf'])->name('fiches.export-pdf');

    // Routes pour les horaires (CRUD complet)
    Route::resource('horaires', HoraireController::class);

    // Additional AJAX routes for horaires
    Route::get('/horaires/navire/{navire}', [HoraireController::class, 'getByNavire'])->name('horaires.by_navire');
    Route::patch('/horaires/{horaire}/status', [HoraireController::class, 'updateStatus'])->name('horaires.update_status');
    Route::delete('/horaires/bulk', [HoraireController::class, 'bulkDelete'])->name('horaires.bulk_delete');

    // Routes pour les observations et remarques opÃ©rationnelles (CRUD complet)
    Route::resource('observations', ObservationController::class);

    // Additional AJAX routes for observations
    Route::get('/observations/navire/{navire}', [ObservationController::class, 'getByNavire'])->name('observations.by_navire');
    Route::get('/observations/date-range', [ObservationController::class, 'getByDateRange'])->name('observations.by_date_range');

    // Routes pour les rapports de statut journalier (CRUD complet)
    Route::resource('daily-status', DailyStatusController::class, ['parameters' => ['daily-status' => 'dailyStatusReport']]);

    // Additional AJAX routes for daily status
    Route::get('/daily-status/navire/{navire}', [DailyStatusController::class, 'getByNavire'])->name('daily-status.by_navire');
    Route::get('/daily-status/date-range', [DailyStatusController::class, 'getByDateRange'])->name('daily-status.by_date_range');
    Route::get('/daily-status/summary-stats', [DailyStatusController::class, 'getSummaryStats'])->name('daily-status.summary_stats');
});




// Routes pour l'agenda des tÃ¢ches
Route::middleware(['auth', 'verified'])->group(function () {

    // Routes agenda avec prÃ©fixe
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

        // Statistiques temps rÃ©el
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


// Routes de test pour les emails (Ã  supprimer en production)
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
                'message' => 'Email de test envoyÃ© Ã  ' . auth()->user()->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    });

    // Test email tÃ¢che assignÃ©e
    Route::get('/test-email-assignation', [AgendaController::class, 'testEmailAssignation']);

    // Test email tÃ¢che terminÃ©e
    Route::get('/test-email-terminee', [AgendaController::class, 'testEmailTerminee']);

    // Test complet crÃ©ation + terminaison
    Route::get('/test-email-complet', function() {
        try {
            $user = auth()->user();
            $employe = \App\Models\Employee::where('actif', true)->whereNotNull('email')->first();

            if (!$employe) {
                return response()->json([
                    'error' => 'Aucun employÃ© actif avec email trouvÃ©'
                ]);
            }

            // CrÃ©er tÃ¢che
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

            // Marquer comme terminÃ©e
            $tache->update([
                'statut' => 'terminee',
                'date_completion' => now()
            ]);

            // Email 2: TerminÃ©e
            Mail::to($tache->assigneur->email)->send(new \App\Mail\TacheTerminee($tache));

            // Nettoyer
            $tache->delete();

            return response()->json([
                'success' => true,
                'message' => "Test complet rÃ©ussi. Emails envoyÃ©s Ã  {$employe->email} et {$user->email}"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    });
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
    Route::get('/congÃ©', [LeavesController::class, 'indexAdmin'])->name('leave.admin.index');
    Route::put('/congÃ©/confirm/{id}', [LeavesController::class, 'confirmAdmin'])->name('leave.admin.confirm');
    Route::put('/congÃ©/reject/{id}', [LeavesController::class, 'rejectAdmin'])->name('leave.admin.reject');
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
    Route::get('/balance', [ChequierController::class, 'balance'])->name('check.balance');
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

Route::prefix('congÃ©')->group(function () {
    Route::get('/congÃ©', [LeavesController::class, 'index'])->name('leave.index');
    Route::get('/demande-de-congÃ©', [LeavesController::class, 'create'])->name('leave.create');
    Route::post('/demande-de-congÃ©', [LeavesController::class, 'store'])->name('leave.store');
    Route::get('/demande-de-congÃ©/{leave}/edit', [LeavesController::class, 'edit'])->name('leave.edit');
    Route::put('/demande-de-congÃ©/{leave}', [LeavesController::class, 'update'])->name('leave.update');
    Route::delete('/demande-de-congÃ©/{leave}', [LeavesController::class, 'destroy'])->name('leave.destroy');
});

Route::prefix('account')->group(function () {
    Route::get('/mot-de-passe', [AccountController::class, 'index'])->name('account.index');
    Route::put('/update-password', [AccountController::class, 'updatePassword'])->name('account.update-password');


});



Route::get('/roles', [RoleController::class, 'index'])->name('role.index');
Route::post('/roles/store', [RoleController::class, 'store'])->name('role.store');
Route::put('/roles/update/{id}', [RoleController::class, 'update'])->name('role.update');
Route::delete('/roles/delete/{id}', [RoleController::class, 'destroy'])->name('role.destroy');
Route::post('/roles/{id}/permissions', [RoleController::class, 'assignPermissions'])->name('role.assignPermissions');

Route::get('/permissions', [PermissionController::class, 'index'])->name('permission.index');
Route::post('/permissions/store', [PermissionController::class, 'store'])->name('permission.store');
Route::post('/permissions/update/{id}', [PermissionController::class, 'update'])->name('permission.update');
Route::delete('/permissions/delete/{id}', [PermissionController::class, 'destroy'])->name('permission.destroy');



require __DIR__ . '/auth.php';












require __DIR__ . '/auth.php';








// Routes pour la gestion du compte utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/user/account', [App\Http\Controllers\UserAccountController::class, 'index'])->name('user.account');
    Route::post('/user/link-employee', [App\Http\Controllers\UserAccountController::class, 'linkEmployee'])->name('user.link-employee');
    Route::post('/user/unlink-employee', [App\Http\Controllers\UserAccountController::class, 'unlinkEmployee'])->name('user.unlink-employee');
});

