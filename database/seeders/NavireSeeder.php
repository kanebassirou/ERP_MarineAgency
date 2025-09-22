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
        $navires = [
            [
                // Bulk carrier - Same as reference M.V. STARLIGHT
                'nom' => 'M.V. STARLIGHT',
                'type' => 'Vraquier',
                'port_immatriculation' => 'Dakar',
                'pavillon' => 'Sénégal',
                'indicatif_appel' => 'FZKL',
                'numero_omi' => '9123456',
                'mmsi' => '663221100',
                'numero_officiel' => 'DK-2024-001',
                'loa' => 185.50,
                'nom_capitaine' => 'Capitaine TATSYUK Oleg',
                'email_capitaine' => 'oleg.tatsyuk@starlight-shipping.com',
                'telephone_capitaine' => '+221 77 123 45 67',
                'soutes' => 1200.00,
                'fo' => 980.50,
                'do' => 125.75,
                'fw' => 350.00,
                'drafts_av' => 8.45,
                'drafts_aft' => 9.20,
                'cargaison_totale' => 47619.72,
                'cargaison_decharger' => 42150.00,
            ],
            [
                // Container ship
                'nom' => 'M.V. ATLANTIC PIONEER',
                'type' => 'Porte-conteneurs',
                'port_immatriculation' => 'Abidjan',
                'pavillon' => 'Côte d\'Ivoire',
                'indicatif_appel' => 'TUDA',
                'numero_omi' => '9234567',
                'mmsi' => '619334500',
                'numero_officiel' => 'CI-2024-015',
                'loa' => 220.75,
                'nom_capitaine' => 'Capitaine KONÉ Mamadou',
                'email_capitaine' => 'mamadou.kone@atlantic-shipping.ci',
                'telephone_capitaine' => '+225 05 12 34 56 78',
                'soutes' => 1850.00,
                'fo' => 1520.25,
                'do' => 185.50,
                'fw' => 420.00,
                'drafts_av' => 9.85,
                'drafts_aft' => 10.20,
                'cargaison_totale' => 18750.00,
                'cargaison_decharger' => 15200.00,
            ],
            [
                // Cargo ship
                'nom' => 'M.V. SAHEL EXPRESS',
                'type' => 'Cargo',
                'port_immatriculation' => 'Nouakchott',
                'pavillon' => 'Mauritanie',
                'indicatif_appel' => '5TJK',
                'numero_omi' => '9345678',
                'mmsi' => '609112200',
                'numero_officiel' => 'MR-2024-008',
                'loa' => 165.40,
                'nom_capitaine' => 'Capitaine FALL Ibrahima',
                'email_capitaine' => 'ibrahima.fall@sahel-marine.mr',
                'telephone_capitaine' => '+222 36 75 89 12',
                'soutes' => 850.00,
                'fo' => 720.80,
                'do' => 95.20,
                'fw' => 280.00,
                'drafts_av' => 7.25,
                'drafts_aft' => 8.10,
                'cargaison_totale' => 12850.45,
                'cargaison_decharger' => 11200.00,
            ],
            [
                // Oil tanker
                'nom' => 'M.T. GULF NAVIGATOR',
                'type' => 'Pétrolier',
                'port_immatriculation' => 'Accra',
                'pavillon' => 'Ghana',
                'indicatif_appel' => '9GHT',
                'numero_omi' => '9456789',
                'mmsi' => '627445800',
                'numero_officiel' => 'GH-2024-022',
                'loa' => 195.80,
                'nom_capitaine' => 'Capitaine MENSAH Kwame',
                'email_capitaine' => 'kwame.mensah@gulf-petroleum.gh',
                'telephone_capitaine' => '+233 24 567 89 01',
                'soutes' => 1450.00,
                'fo' => 1180.60,
                'do' => 145.40,
                'fw' => 380.00,
                'drafts_av' => 10.15,
                'drafts_aft' => 11.25,
                'cargaison_totale' => 35500.00,
                'cargaison_decharger' => 32800.00,
            ],
            [
                // Passenger ship
                'nom' => 'M.V. WEST AFRICA QUEEN',
                'type' => 'Passagers',
                'port_immatriculation' => 'Conakry',
                'pavillon' => 'Guinée',
                'indicatif_appel' => '3XBP',
                'numero_omi' => '9567890',
                'mmsi' => '671998400',
                'numero_officiel' => 'GN-2024-005',
                'loa' => 155.25,
                'nom_capitaine' => 'Capitaine CAMARA Alseny',
                'email_capitaine' => 'alseny.camara@westafricaferries.gn',
                'telephone_capitaine' => '+224 621 45 78 90',
                'soutes' => 750.00,
                'fo' => 620.30,
                'do' => 85.70,
                'fw' => 450.00,
                'drafts_av' => 5.85,
                'drafts_aft' => 6.40,
                'cargaison_totale' => 850.00, // Vehicles and cargo
                'cargaison_decharger' => 650.00,
            ],
        ];

        foreach ($navires as $navireData) {
            Navire::create($navireData);
        }

        $this->command->info('5 navires créés avec succès avec des données réalistes.');
    }
}
