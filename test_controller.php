<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST CONTRÔLEUR COMPTABILITÉ ===" . PHP_EOL;

// Simuler la requête du contrôleur
$query = App\Models\EcritureComptable::with(['journal','compteDebit','compteCredit'])
    ->orderByDesc('date_ecriture')
    ->orderByDesc('id');

$ecritures = $query->paginate(20);

echo "Nombre d'écritures trouvées: " . $ecritures->count() . PHP_EOL;
echo "Total dans la base: " . App\Models\EcritureComptable::count() . PHP_EOL;

if ($ecritures->count() > 0) {
    echo "Première écriture:" . PHP_EOL;
    $e = $ecritures->first();
    echo "- Date: " . $e->date_ecriture?->format('d/m/Y') . PHP_EOL;
    echo "- Journal: " . $e->journal?->code . PHP_EOL;
    echo "- Référence: " . $e->reference . PHP_EOL;
    echo "- Montant: " . $e->montant . PHP_EOL;
}

echo PHP_EOL;

// Test des journaux
$journaux = App\Models\JournalComptable::orderBy('code')->get();
echo "Nombre de journaux: " . $journaux->count() . PHP_EOL;
