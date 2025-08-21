<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Achat;
use App\Models\Fournisseur;

class AchatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fournisseurs = Fournisseur::all();

        if ($fournisseurs->count() > 0) {
            $achats = [
                [
                    'numero' => 'DP001',
                    'fournisseur_id' => $fournisseurs->first()->id,
                    'fournisseur' => 'Ordinateur portable HP',
                    'montant' => 5500000,
                    'devise' => 'FCFA',
                    'date' => '2024-01-15',
                    'statut' => 'En attente',
                    'description' => 'Ordinateur portable HP ProBook 450 G8',
                    'quantite' => 5,
                    'prix_unitaire' => 1100000,
                    'tva' => 18
                ],
                [
                    'numero' => 'DP002',
                    'fournisseur_id' => $fournisseurs->first()->id,
                    'fournisseur' => 'Imprimante multifonction',
                    'montant' => 1200000,
                    'devise' => 'FCFA',
                    'date' => '2024-01-14',
                    'statut' => 'Validé',
                    'description' => 'Imprimante HP LaserJet Pro M404n',
                    'quantite' => 2,
                    'prix_unitaire' => 600000,
                    'tva' => 18
                ],
                [
                    'numero' => 'DP003',
                    'fournisseur_id' => $fournisseurs->get(1)->id,
                    'fournisseur' => 'Écrans LED',
                    'montant' => 800000,
                    'devise' => 'FCFA',
                    'date' => '2024-01-13',
                    'statut' => 'Validé',
                    'description' => 'Écrans LED 24 pouces Samsung',
                    'quantite' => 10,
                    'prix_unitaire' => 80000,
                    'tva' => 18
                ]
            ];

            foreach ($achats as $achat) {
                Achat::create($achat);
            }
        }
    }
}
