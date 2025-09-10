<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{CompteComptable, JournalComptable};

class ComptabiliteSeeder extends Seeder
{
    public function run(): void
    {
        $comptes = [
            ['code' => '411000', 'intitule' => 'Clients', 'type' => 'actif'],
            ['code' => '401000', 'intitule' => 'Fournisseurs', 'type' => 'passif'],
            ['code' => '512000', 'intitule' => 'Banque', 'type' => 'tresorerie'],
            ['code' => '706000', 'intitule' => 'Ventes', 'type' => 'produit'],
            ['code' => '606000', 'intitule' => 'Achats/Charges', 'type' => 'charge'],
            ['code' => '445700', 'intitule' => 'TVA collectée', 'type' => 'tva'],
            ['code' => '445620', 'intitule' => 'TVA déductible', 'type' => 'tva'],
        ];
        foreach ($comptes as $c) {
            CompteComptable::firstOrCreate(['code' => $c['code']], $c);
        }

        $journaux = [
            ['code' => 'VTE', 'intitule' => 'Ventes'],
            ['code' => 'ACH', 'intitule' => 'Achats'],
            ['code' => 'BNK', 'intitule' => 'Banque'],
            ['code' => 'OD',  'intitule' => 'Opérations diverses'],
        ];
        foreach ($journaux as $j) {
            JournalComptable::firstOrCreate(['code' => $j['code']], $j);
        }
    }
}
