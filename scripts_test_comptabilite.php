<?php

/**
 * Script de Test de Traçabilité Comptable
 *
 * Ce script permet de tester que toutes les opérations génèrent bien des écritures comptables
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\{NoteFrais, Achat, Facture, EcritureComptable, CompteComptable, JournalComptable};
use App\Services\AccountingService;

echo "=== TEST DE TRAÇABILITÉ COMPTABLE ===\n\n";

$accountingService = app(AccountingService::class);

// 1. Test Note de Frais
echo "1. TEST NOTES DE FRAIS\n";
echo "---------------------\n";

$notesFrais = NoteFrais::where('statut', 'validee')->first();
if ($notesFrais) {
    echo "Note de frais trouvée: {$notesFrais->numero}\n";

    // Vérifier si elle a déjà une écriture
    $ecritures = EcritureComptable::where('origin_type', NoteFrais::class)
        ->where('origin_id', $notesFrais->id)
        ->get();

    if ($ecritures->count() > 0) {
        echo "✅ {$ecritures->count()} écriture(s) trouvée(s)\n";
        foreach ($ecritures as $ecriture) {
            echo "   - Montant: {$ecriture->montant} FCFA | Référence: {$ecriture->reference}\n";
            echo "     Compte Débit: {$ecriture->compteDebit->code} | Compte Crédit: {$ecriture->compteCredit->code}\n";
        }
    } else {
        echo "❌ Aucune écriture trouvée\n";
        echo "Génération de l'écriture...\n";
        try {
            $accountingService->enregistrerNoteDeFrais($notesFrais);
            echo "✅ Écriture générée avec succès\n";
        } catch (\Exception $e) {
            echo "❌ Erreur: {$e->getMessage()}\n";
        }
    }
} else {
    echo "⚠️ Aucune note de frais validée trouvée\n";
}
echo "\n";

// 2. Test Achats
echo "2. TEST ACHATS\n";
echo "--------------\n";

$achat = Achat::where('statut', 'Validé')->first();
if ($achat) {
    echo "Achat trouvé: {$achat->numero}\n";

    $ecritures = EcritureComptable::where('origin_type', Achat::class)
        ->where('origin_id', $achat->id)
        ->get();

    if ($ecritures->count() > 0) {
        echo "✅ {$ecritures->count()} écriture(s) trouvée(s)\n";
        foreach ($ecritures as $ecriture) {
            echo "   - Montant: {$ecriture->montant} FCFA | Référence: {$ecriture->reference}\n";
            echo "     Compte Débit: {$ecriture->compteDebit->code} | Compte Crédit: {$ecriture->compteCredit->code}\n";
        }
    } else {
        echo "❌ Aucune écriture trouvée\n";
        echo "Génération de l'écriture...\n";
        try {
            $accountingService->enregistrerAchat($achat);
            echo "✅ Écriture générée avec succès\n";
        } catch (\Exception $e) {
            echo "❌ Erreur: {$e->getMessage()}\n";
        }
    }
} else {
    echo "⚠️ Aucun achat validé trouvé\n";
}
echo "\n";

// 3. Test Factures
echo "3. TEST FACTURES\n";
echo "----------------\n";

$facture = Facture::first();
if ($facture) {
    echo "Facture trouvée: {$facture->numero_facture}\n";

    $ecritures = EcritureComptable::where('origin_type', Facture::class)
        ->where('origin_id', $facture->id)
        ->get();

    if ($ecritures->count() > 0) {
        echo "✅ {$ecritures->count()} écriture(s) trouvée(s)\n";
        foreach ($ecritures as $ecriture) {
            echo "   - Montant: {$ecriture->montant} FCFA | Référence: {$ecriture->reference}\n";
            echo "     Compte Débit: {$ecriture->compteDebit->code} | Compte Crédit: {$ecriture->compteCredit->code}\n";
        }
    } else {
        echo "❌ Aucune écriture trouvée\n";
        echo "Génération de l'écriture...\n";
        try {
            $accountingService->enregistrerFacture($facture);
            echo "✅ Écriture générée avec succès\n";
        } catch (\Exception $e) {
            echo "❌ Erreur: {$e->getMessage()}\n";
        }
    }
} else {
    echo "⚠️ Aucune facture trouvée\n";
}
echo "\n";

// 4. Statistiques Globales
echo "4. STATISTIQUES GLOBALES\n";
echo "------------------------\n";

$totalEcritures = EcritureComptable::count();
echo "Total écritures comptables: {$totalEcritures}\n";

$comptes = CompteComptable::withCount('ecrituresDebit', 'ecrituresCredit')->get();
echo "Total comptes créés: {$comptes->count()}\n\n";

echo "Détail des comptes:\n";
foreach ($comptes as $compte) {
    $total = $compte->ecritures_debit_count + $compte->ecritures_credit_count;
    if ($total > 0) {
        echo "  - {$compte->code} ({$compte->intitule}): {$total} écriture(s)\n";
    }
}
echo "\n";

$journaux = JournalComptable::all();
echo "Journaux comptables:\n";
foreach ($journaux as $journal) {
    $count = EcritureComptable::where('journal_id', $journal->id)->count();
    if ($count > 0) {
        echo "  - {$journal->code} ({$journal->intitule}): {$count} écriture(s)\n";
    }
}
echo "\n";

// 5. Vérification des Soldes
echo "5. VÉRIFICATION DES SOLDES\n";
echo "-------------------------\n";

$compteBanque = CompteComptable::where('code', '512000')->first();
if ($compteBanque) {
    $debit = EcritureComptable::where('compte_debit_id', $compteBanque->id)->sum('montant');
    $credit = EcritureComptable::where('compte_credit_id', $compteBanque->id)->sum('montant');
    $solde = $debit - $credit;
    echo "Compte Banque (512000):\n";
    echo "  Débit: " . number_format($debit, 2) . " FCFA\n";
    echo "  Crédit: " . number_format($credit, 2) . " FCFA\n";
    echo "  Solde: " . number_format($solde, 2) . " FCFA\n\n";
}

$compteClients = CompteComptable::where('code', '411000')->first();
if ($compteClients) {
    $debit = EcritureComptable::where('compte_debit_id', $compteClients->id)->sum('montant');
    $credit = EcritureComptable::where('compte_credit_id', $compteClients->id)->sum('montant');
    $solde = $debit - $credit;
    echo "Compte Clients (411000):\n";
    echo "  Débit: " . number_format($debit, 2) . " FCFA\n";
    echo "  Crédit: " . number_format($credit, 2) . " FCFA\n";
    echo "  Solde: " . number_format($solde, 2) . " FCFA\n\n";
}

$compteFournisseurs = CompteComptable::where('code', '401000')->first();
if ($compteFournisseurs) {
    $debit = EcritureComptable::where('compte_debit_id', $compteFournisseurs->id)->sum('montant');
    $credit = EcritureComptable::where('compte_credit_id', $compteFournisseurs->id)->sum('montant');
    $solde = $debit - $credit;
    echo "Compte Fournisseurs (401000):\n";
    echo "  Débit: " . number_format($debit, 2) . " FCFA\n";
    echo "  Crédit: " . number_format($credit, 2) . " FCFA\n";
    echo "  Solde: " . number_format($solde, 2) . " FCFA\n\n";
}

echo "=== FIN DES TESTS ===\n";
echo "\n";
echo "Pour exécuter ce script:\n";
echo "php scripts_test_comptabilite.php\n";

