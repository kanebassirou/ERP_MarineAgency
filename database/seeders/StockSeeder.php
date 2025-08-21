<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stock;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stocks = [
            [
                'code' => 'ORD0001',
                'nom_produit' => 'Ordinateur portable HP',
                'description' => 'Ordinateur portable HP Pavilion 15.6"',
                'categorie' => 'Informatique',
                'unite' => 'pièce',
                'quantite_actuelle' => 15,
                'quantite_min' => 5,
                'quantite_max' => 50,
                'prix_unitaire' => 450000,
                'prix_achat' => 380000,
                'fournisseur' => 'HP Store',
                'emplacement' => 'Entrepôt A - Rayon 1',
                'statut' => 'actif',
            ],
            [
                'code' => 'RIZ0001',
                'nom_produit' => 'Riz blanc parfumé',
                'description' => 'Riz blanc parfumé 25kg',
                'categorie' => 'Alimentaire',
                'unite' => 'sac',
                'quantite_actuelle' => 2,
                'quantite_min' => 10,
                'quantite_max' => 100,
                'prix_unitaire' => 18000,
                'prix_achat' => 15000,
                'fournisseur' => 'SARL Import Export',
                'emplacement' => 'Entrepôt B - Zone alimentaire',
                'date_expiration' => now()->addMonths(6),
                'statut' => 'actif',
            ],
            [
                'code' => 'TEL0001',
                'nom_produit' => 'Téléphone Samsung Galaxy',
                'description' => 'Samsung Galaxy A54 128GB',
                'categorie' => 'Télécommunication',
                'unite' => 'pièce',
                'quantite_actuelle' => 0,
                'quantite_min' => 3,
                'quantite_max' => 20,
                'prix_unitaire' => 280000,
                'prix_achat' => 230000,
                'fournisseur' => 'Samsung Sénégal',
                'emplacement' => 'Entrepôt A - Rayon 2',
                'statut' => 'rupture',
            ],
            [
                'code' => 'CAB0001',
                'nom_produit' => 'Câble HDMI',
                'description' => 'Câble HDMI 2.0 - 2 mètres',
                'categorie' => 'Accessoires',
                'unite' => 'pièce',
                'quantite_actuelle' => 25,
                'quantite_min' => 10,
                'quantite_max' => 100,
                'prix_unitaire' => 5000,
                'prix_achat' => 3500,
                'fournisseur' => 'TechWorld',
                'emplacement' => 'Entrepôt A - Rayon 3',
                'statut' => 'actif',
            ],
            [
                'code' => 'HUI0001',
                'nom_produit' => 'Huile de cuisine',
                'description' => 'Huile de tournesol 5L',
                'categorie' => 'Alimentaire',
                'unite' => 'bidon',
                'quantite_actuelle' => 8,
                'quantite_min' => 15,
                'quantite_max' => 50,
                'prix_unitaire' => 7500,
                'prix_achat' => 6000,
                'fournisseur' => 'Lesieur Sénégal',
                'emplacement' => 'Entrepôt B - Zone alimentaire',
                'date_expiration' => now()->addDays(45),
                'statut' => 'actif',
            ],
        ];

        foreach ($stocks as $stock) {
            Stock::create($stock);
        }
    }
}
