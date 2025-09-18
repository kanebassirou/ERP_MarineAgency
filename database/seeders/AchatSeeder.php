<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Achat;
use App\Models\Fournisseur;


class AchatSeeder extends Seeder
{
    public function run(): void
    {
        $fournisseurs = Fournisseur::all();

        if ($fournisseurs->count() > 0) {
            $achats = [
                [
                    'numero' => 'DP001',
                    'fournisseur_id' => $fournisseurs->first()->id,
                    'statut' => 'En attente',
                ],
                [
                    'numero' => 'DP002',
                    'fournisseur_id' => $fournisseurs->first()->id,
                    'statut' => 'Validé',
                ],
                [
                    'numero' => 'DP003',
                    'fournisseur_id' => $fournisseurs->get(1)->id,
                    'statut' => 'Validé',
                ]
            ];

            foreach ($achats as $achatData) {
                $achat = Achat::create($achatData);

                // Exemple pour ajouter des services liés à cet achat
                // $achat->servicesAchat()->attach($serviceId, [
                //     'quantite' => 5,
                //     'prix_unitaire' => 1000,
                //     'total_ht' => 5000,
                //     'tva' => 18,
                //     'total_ttc' => 5900,
                // ]);
            }
        }
    }
}