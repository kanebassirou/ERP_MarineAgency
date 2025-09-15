<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== ÉCRITURES COMPTABLES DÉTAILLÉES ===" . PHP_EOL;
$ecritures = App\Models\EcritureComptable::with(['journal', 'compteDebit', 'compteCredit'])->get();

foreach($ecritures as $ecriture) {
    echo "ID: {$ecriture->id}" . PHP_EOL;
    echo "Date: {$ecriture->date_ecriture}" . PHP_EOL;
    echo "Journal: {$ecriture->journal?->code} - {$ecriture->journal?->intitule}" . PHP_EOL;
    echo "Référence: {$ecriture->reference}" . PHP_EOL;
    echo "Compte Débit: {$ecriture->compteDebit?->code} - {$ecriture->compteDebit?->intitule}" . PHP_EOL;
    echo "Compte Crédit: {$ecriture->compteCredit?->code} - {$ecriture->compteCredit?->intitule}" . PHP_EOL;
    echo "Montant: {$ecriture->montant}" . PHP_EOL;
    echo "Description: {$ecriture->description}" . PHP_EOL;
    echo "----" . PHP_EOL;
}
