<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== VÉRIFICATION DES DONNÉES ===" . PHP_EOL;
echo "Factures: " . App\Models\Facture::count() . PHP_EOL;
echo "Achats: " . App\Models\Achat::count() . PHP_EOL;
echo "Comptes comptables: " . App\Models\CompteComptable::count() . PHP_EOL;
echo "Journaux comptables: " . App\Models\JournalComptable::count() . PHP_EOL;
echo "Écritures comptables: " . App\Models\EcritureComptable::count() . PHP_EOL;
echo PHP_EOL;

// Afficher quelques comptes
echo "=== COMPTES COMPTABLES ===" . PHP_EOL;
foreach(App\Models\CompteComptable::take(5)->get() as $compte) {
    echo "- {$compte->code} : {$compte->intitule}" . PHP_EOL;
}
echo PHP_EOL;

// Afficher les journaux
echo "=== JOURNAUX COMPTABLES ===" . PHP_EOL;
foreach(App\Models\JournalComptable::all() as $journal) {
    echo "- {$journal->code} : {$journal->intitule}" . PHP_EOL;
}
