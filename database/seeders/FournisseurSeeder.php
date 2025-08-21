<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fournisseur;

class FournisseurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fournisseurs = [
            [
                'nom' => 'TechnoPlus SARL',
                'email' => 'contact@technoplus.com',
                'telephone' => '777777777',
                'adresse' => '123 Avenue de la Technologie',
                'ville' => 'Dakar',
                'pays' => 'Sénégal',
                'code_postal' => '10000'
            ],
            [
                'nom' => 'ElectroMax',
                'email' => 'info@electromax.com',
                'telephone' => '766666666',
                'adresse' => '456 Rue des Électroniques',
                'ville' => 'Dakar',
                'pays' => 'Sénégal',
                'code_postal' => '10001'
            ],
            [
                'nom' => 'Marine Solutions',
                'email' => 'contact@marinesolutions.com',
                'telephone' => '755555555',
                'adresse' => '789 Boulevard Maritime',
                'ville' => 'Dakar',
                'pays' => 'Sénégal',
                'code_postal' => '10002'
            ]
        ];

        foreach ($fournisseurs as $fournisseur) {
            Fournisseur::create($fournisseur);
        }
    }
}
