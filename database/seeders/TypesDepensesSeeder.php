<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TypesDepensesSeeder extends Seeder
{
    public function run(): void
    {
        // Utiliser delete() au lieu de truncate() pour éviter les problèmes de clés étrangères
        DB::table('types_depenses')->delete();
        
        // Réinitialiser l'auto-increment (optionnel)
        DB::statement('ALTER TABLE types_depenses AUTO_INCREMENT = 1;');
        
        $typesDepenses = [
            [
                'nom' => 'Transport',
                'description' => 'Frais de transport (taxi, bus, train, avion)',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Hébergement',
                'description' => 'Frais d\'hôtel et d\'hébergement',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Restauration',
                'description' => 'Frais de repas et de restauration',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Carburant',
                'description' => 'Frais de carburant pour véhicule',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Télécommunication',
                'description' => 'Frais de téléphone et internet',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Fournitures',
                'description' => 'Achat de fournitures de bureau',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Formation',
                'description' => 'Frais de formation et séminaires',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Représentation',
                'description' => 'Frais de représentation client',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Maintenance',
                'description' => 'Frais de maintenance et réparation',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nom' => 'Autre',
                'description' => 'Autres dépenses diverses',
                'actif' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('types_depenses')->insert($typesDepenses);

        $this->command->info('Types de dépenses créés avec succès !');
    }
}