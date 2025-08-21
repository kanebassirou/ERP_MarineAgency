<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Création de données de test pour la facturation ===\n\n";

// 1. Créer des devis de test
echo "Création de devis de test...\n";

// Supprimer les anciens devis de test s'ils existent
App\Models\Devis::where('numero', 'like', 'TEST%')->delete();

$devis1 = App\Models\Devis::create([
    'numero' => 'TEST001',
    'client' => 'Entreprise Test SARL',
    'email' => 'test@entreprise.com',
    'telephone' => '01 23 45 67 89',
    'description' => 'Devis pour services de conseil en gestion marine',
    'montant' => 1000.00,
    'tva_taux' => 20.00,
    'tva_montant' => 200.00,
    'montant_ttc' => 1200.00,
    'date' => now(),
    'statut' => 'accepte'
]);
echo "✓ Devis 1 créé: {$devis1->numero}\n";

$devis2 = App\Models\Devis::create([
    'numero' => 'TEST002',
    'client' => 'Client Sans TVA',
    'email' => 'sans.tva@client.com',
    'telephone' => '01 98 76 54 32',
    'description' => 'Devis pour formation maritime',
    'montant' => 800.00,
    'tva_taux' => 0.00,
    'tva_montant' => 0.00,
    'montant_ttc' => 800.00,
    'date' => now(),
    'statut' => 'accepte'
]);
echo "✓ Devis 2 créé: {$devis2->numero}\n";

// 2. Créer des factures de test de différents types
echo "Création de factures de test...\n";

// Supprimer les anciennes factures de test
App\Models\Facture::where('numero_facture', 'like', 'TEST%')->delete();

// Facture Pro Forma depuis le premier devis
$factureProForma = App\Models\Facture::create([
    'devis_id' => $devis1->id,
    'numero_facture' => 'PF0001',
    'client' => $devis1->client,
    'type' => 'Pro Forma',
    'date_facture' => now(),
    'date_echeance' => now()->addDays(15),
    'montant_ht' => $devis1->montant,
    'tva' => $devis1->tva_taux, // Utiliser le champ tva existant
    'montant_ttc' => $devis1->montant_ttc,
    'statut_paiement' => 'En attente',
    'description' => $devis1->description,
    'notes' => 'Facture Pro Forma générée pour test'
]);
echo "✓ Facture Pro Forma créée: {$factureProForma->numero_facture}\n";

// Facture avec TVA
$factureAvecTVA = App\Models\Facture::create([
    'numero_facture' => 'FTV0001',
    'client' => 'Client TVA Standard',
    'type' => 'Avec TVA',
    'date_facture' => now(),
    'date_echeance' => now()->addDays(30),
    'montant_ht' => 800.00,
    'tva' => 20.00,
    'montant_ttc' => 960.00,
    'statut_paiement' => 'En attente',
    'description' => 'Services de conseil maritime',
    'notes' => 'Facture avec TVA pour test'
]);
echo "✓ Facture avec TVA créée: {$factureAvecTVA->numero_facture}\n";

// Facture sans TVA
$factureSansTVA = App\Models\Facture::create([
    'numero_facture' => 'FST0001',
    'client' => 'Client Exonéré TVA',
    'type' => 'Sans TVA',
    'date_facture' => now(),
    'date_echeance' => now()->addDays(30),
    'montant_ht' => 500.00,
    'tva' => 0.00,
    'montant_ttc' => 500.00,
    'statut_paiement' => 'Payé',
    'description' => 'Formation maritime spécialisée',
    'notes' => 'Facture sans TVA pour test'
]);
echo "✓ Facture sans TVA créée: {$factureSansTVA->numero_facture}\n";

// Créer une autre facture Pro Forma pour avoir plusieurs exemples
$factureProForma2 = App\Models\Facture::create([
    'numero_facture' => 'PF0002',
    'client' => 'Prospect Important',
    'type' => 'Pro Forma',
    'date_facture' => now(),
    'date_echeance' => now()->addDays(15),
    'montant_ht' => 1500.00,
    'tva' => 20.00,
    'montant_ttc' => 1800.00,
    'statut_paiement' => 'En attente',
    'description' => 'Audit de flotte maritime',
    'notes' => 'Deuxième facture Pro Forma pour test'
]);
echo "✓ Deuxième facture Pro Forma créée: {$factureProForma2->numero_facture}\n";

// Afficher les statistiques finales
echo "\n=== Statistiques après création ===\n";
echo "Total factures: " . App\Models\Facture::count() . "\n";
echo "Factures Pro Forma: " . App\Models\Facture::where('type', 'Pro Forma')->count() . "\n";
echo "Factures avec TVA: " . App\Models\Facture::where('type', 'Avec TVA')->count() . "\n";
echo "Factures sans TVA: " . App\Models\Facture::where('type', 'Sans TVA')->count() . "\n";
echo "Devis acceptés: " . App\Models\Devis::where('statut', 'accepte')->count() . "\n";

echo "\n✅ Données de test créées avec succès !\n";
echo "🌐 Vous pouvez maintenant tester les pages :\n";
echo "   - http://127.0.0.1:8000/factures\n";
echo "   - http://127.0.0.1:8000/factures/type/pro_forma\n";
echo "   - http://127.0.0.1:8000/factures/type/avec_tva\n";
echo "   - http://127.0.0.1:8000/factures/type/sans_tva\n";
