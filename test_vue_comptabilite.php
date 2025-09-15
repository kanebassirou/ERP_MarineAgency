<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST COMPLET DE LA VUE COMPTABILITÉ ===" . PHP_EOL;

// Simuler exactement ce que fait le contrôleur
use App\Models\{EcritureComptable, JournalComptable, CompteComptable};
use Illuminate\Http\Request;

$request = new Request();

$query = EcritureComptable::with(['journal','compteDebit','compteCredit'])
    ->orderByDesc('date_ecriture')
    ->orderByDesc('id');

$ecritures = $query->paginate(20)->withQueryString();
$journaux = JournalComptable::orderBy('code')->get();

$totaux = [
    'debit' => $ecritures->sum('montant'),
    'credit' => $ecritures->sum('montant'),
];

echo "Nombre d'écritures paginées: " . $ecritures->count() . PHP_EOL;
echo "Total des écritures: " . $ecritures->total() . PHP_EOL;
echo "Nombre de journaux: " . $journaux->count() . PHP_EOL;

echo PHP_EOL . "=== DÉTAIL DES ÉCRITURES ===" . PHP_EOL;
foreach($ecritures as $e) {
    echo "Date: " . ($e->date_ecriture ? $e->date_ecriture->format('d/m/Y') : 'NULL') . PHP_EOL;
    echo "Journal: " . ($e->journal ? $e->journal->code : 'NULL') . PHP_EOL;
    echo "Référence: " . $e->reference . PHP_EOL;
    echo "Débit: " . ($e->compteDebit ? $e->compteDebit->code . ' - ' . $e->compteDebit->intitule : 'NULL') . PHP_EOL;
    echo "Crédit: " . ($e->compteCredit ? $e->compteCredit->code . ' - ' . $e->compteCredit->intitule : 'NULL') . PHP_EOL;
    echo "Montant: " . number_format($e->montant, 2, ',', ' ') . PHP_EOL;
    echo "Description: " . $e->description . PHP_EOL;
    echo "---" . PHP_EOL;
}
