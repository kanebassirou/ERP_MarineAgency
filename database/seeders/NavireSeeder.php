<?php

namespace Database\Seeders;

use App\Models\Navire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Class NavireSeeder
 * 
 * Seeds the navires table with sample ship data.
 * 
 * @package Database\Seeders
 */
class NavireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 ships with various configurations
        Navire::factory(5)->cargo()->create();
        Navire::factory(3)->tanker()->create();
        Navire::factory(4)->container()->create();
        Navire::factory(3)->bulkCarrier()->create();
        
        // Create some ships with specific flags
        Navire::factory(3)->senegalese()->create();
        
        // Create ships with and without captain info
        Navire::factory(2)->withCompleteCaptain()->create();
        Navire::factory(1)->withoutCaptain()->create();

        // Create a few specific ships for demo purposes
        Navire::create([
            'nom' => 'Atlantic Explorer',
            'type' => 'Cargo',
            'port_immatriculation' => 'Dakar',
            'pavillon' => 'Sénégal',
            'indicatif_appel' => 'ATL001',
            'numero_omi' => '1234567',
            'mmsi' => '987654321',
            'numero_officiel' => 'SN-2025-001',
            'loa' => 125.5,
            'nom_capitaine' => 'Capitaine Diallo',
            'email_capitaine' => 'diallo@atlantic.sn',
            'telephone_capitaine' => '+221 77 123 45 67',
            'soutes' => 450.0,
            'fo' => 320.0,
            'do' => 45.0,
            'fw' => 85.0,
            'drafts_av' => 8.2,
            'drafts_aft' => 8.5,
            'cargaison_totale' => 2500.0,
            'cargaison_decharger' => 1800.0,
        ]);

        Navire::create([
            'nom' => 'Sahel Maritime',
            'type' => 'Pétrolier',
            'port_immatriculation' => 'Nouakchott',
            'pavillon' => 'Mauritanie',
            'indicatif_appel' => 'SAH002',
            'numero_omi' => '2345678',
            'mmsi' => '876543210',
            'numero_officiel' => 'MR-2025-002',
            'loa' => 180.3,
            'nom_capitaine' => 'Capitaine Ould Sid',
            'email_capitaine' => 'ouldsid@sahel.mr',
            'telephone_capitaine' => '+222 36 789 012',
            'soutes' => 680.0,
            'fo' => 520.0,
            'do' => 75.0,
            'fw' => 120.0,
            'drafts_av' => 12.1,
            'drafts_aft' => 12.8,
            'cargaison_totale' => 4200.0,
            'cargaison_decharger' => 3500.0,
        ]);
    }
}
