<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BonDeCommande;
use App\Models\User;

class BonDeCommandeSeeder extends Seeder
{
    public function run()
    {
        // Récupérer le premier utilisateur ou en créer un
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin Test',
                'email' => 'admin@test.com',
            ]);
        }

        // Créer des bons de commande de test
        BonDeCommande::create([
            'numero' => 'BC-001',
            'fournisseur' => 'Fournisseur A',
            'description' => 'Commande de matériel informatique',
            'date_commande' => now(),
            'date_livraison_prevue' => now()->addDays(7),
            'montant_total' => 150000,
            'statut' => 'en_attente',
            'notes' => 'Première commande de test',
            'user_id' => $user->id,
        ]);

        BonDeCommande::create([
            'numero' => 'BC-002',
            'fournisseur' => 'Fournisseur B',
            'description' => 'Commande de fournitures de bureau',
            'date_commande' => now()->subDays(2),
            'date_livraison_prevue' => now()->addDays(5),
            'montant_total' => 75000,
            'statut' => 'valide',
            'notes' => 'Commande urgente',
            'user_id' => $user->id,
        ]);

        BonDeCommande::create([
            'numero' => 'BC-003',
            'fournisseur' => 'Fournisseur C',
            'description' => 'Commande de matériel de nettoyage',
            'date_commande' => now()->subDays(5),
            'date_livraison_prevue' => now()->addDays(2),
            'montant_total' => 25000,
            'statut' => 'expedie',
            'notes' => 'Livraison prévue demain',
            'user_id' => $user->id,
        ]);
    }
}
