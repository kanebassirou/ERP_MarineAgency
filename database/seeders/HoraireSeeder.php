<?php

namespace Database\Seeders;

use App\Models\Horaire;
use App\Models\Navire;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Carbon\Carbon;



class HoraireSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $navires = Navire::all();

        if ($navires->isEmpty()) {
            $this->command->error('Aucun navire trouvé. Veuillez d\'abord exécuter NavireSeeder.');
            return;
        }

        $ports = [
            'Port de Lomé (Togo)',
            'Port Autonome de Dakar (Sénégal)',
            'Port d\'Abidjan (Côte d\'Ivoire)',
            'Port de Nouakchott (Mauritanie)',
            'Port de Tema (Ghana)',
            'Port de Conakry (Guinée)',
            'Port de Bissau (Guinée-Bissau)',
            'Port de Banjul (Gambie)',
        ];

        $operationTypes = array_keys(Horaire::getOperationTypes());
        $statuses = array_keys(Horaire::getStatuses());

        foreach ($navires as $navire) {
            $this->createHorairesForNavire($navire, $ports, $operationTypes, $statuses);
        }

        $this->command->info('Horaires créés avec succès pour tous les navires.');
    }

    private function createHorairesForNavire($navire, $ports, $operationTypes, $statuses)
    {
        // Create comprehensive schedule for each ship over 30 days
        $baseDate = Carbon::now()->subDays(15);

        // Define realistic operation sequences based on ship type
        $sequences = $this->getOperationSequences($navire->type);

        foreach ($sequences as $sequence) {
            $currentDate = $baseDate->copy()->addDays(rand(0, 25));
            $port = $ports[array_rand($ports)];

            foreach ($sequence['operations'] as $operation) {
                Horaire::create([
                    'navire_id' => $navire->id,
                    'date' => $currentDate->format('Y-m-d'),
                    'time' => $operation['time'],
                    'type' => $operation['type'],
                    'description' => $operation['description'],
                    'location' => $port,
                    'remarks' => $operation['remarks'] ?? null,
                    'status' => $this->getRealisticStatus($currentDate),
                    'estimated_duration' => $operation['duration'] ?? null,
                ]);

                // Add some time between operations
                if (isset($operation['add_days'])) {
                    $currentDate->addDays($operation['add_days']);
                }
            }
        }
    }

    private function getOperationSequences($shipType)
    {
        switch ($shipType) {
            case 'Vraquier':
                return [
                    [
                        'name' => 'Bulk Cargo Operations',
                        'operations' => [
                            ['time' => '06:00', 'type' => 'arrivee', 'description' => 'Arrivée au mouillage', 'duration' => 1.0],
                            ['time' => '07:30', 'type' => 'pilotage', 'description' => 'Prise en charge par le pilote portuaire', 'duration' => 1.5],
                            ['time' => '09:00', 'type' => 'douane', 'description' => 'Inspection douanière et sanitaire'],
                            ['time' => '11:00', 'type' => 'dechargement', 'description' => 'Début déchargement cale n°1 - riz en vrac', 'duration' => 8.0, 'add_days' => 1],
                            ['time' => '07:00', 'type' => 'dechargement', 'description' => 'Poursuite déchargement cales n°2 et 3', 'duration' => 10.0],
                            ['time' => '19:00', 'type' => 'maintenance', 'description' => 'Maintenance grues et équipements de manutention', 'duration' => 2.0, 'add_days' => 1],
                            ['time' => '08:00', 'type' => 'dechargement', 'description' => 'Finalisation déchargement cale n°4', 'duration' => 6.0],
                            ['time' => '16:00', 'type' => 'maintenance', 'description' => 'Nettoyage des cales et inspection'],
                            ['time' => '20:00', 'type' => 'depart', 'description' => 'Préparation au départ - largage des amarres'],
                        ]
                    ],
                    [
                        'name' => 'Loading Operations',
                        'operations' => [
                            ['time' => '05:30', 'type' => 'arrivee', 'description' => 'Arrivée pour chargement de céréales'],
                            ['time' => '08:00', 'type' => 'chargement', 'description' => 'Début chargement blé en vrac - cale n°1', 'duration' => 12.0, 'add_days' => 2],
                            ['time' => '10:00', 'type' => 'chargement', 'description' => 'Chargement simultané cales n°2-3-4', 'duration' => 8.0],
                            ['time' => '22:00', 'type' => 'depart', 'description' => 'Départ vers port de destination'],
                        ]
                    ]
                ];

            case 'Porte-conteneurs':
                return [
                    [
                        'name' => 'Container Operations',
                        'operations' => [
                            ['time' => '04:00', 'type' => 'arrivee', 'description' => 'Arrivée terminal à conteneurs'],
                            ['time' => '06:00', 'type' => 'pilotage', 'description' => 'Assistance pilote pour accostage'],
                            ['time' => '07:00', 'type' => 'dechargement', 'description' => 'Déchargement conteneurs 20\' et 40\'', 'duration' => 6.0],
                            ['time' => '14:00', 'type' => 'chargement', 'description' => 'Chargement conteneurs export', 'duration' => 8.0, 'add_days' => 1],
                            ['time' => '08:00', 'type' => 'maintenance', 'description' => 'Vérification spreaders et twist locks'],
                            ['time' => '11:00', 'type' => 'chargement', 'description' => 'Finalisation chargement conteneurs réfrigérés'],
                            ['time' => '18:00', 'type' => 'depart', 'description' => 'Départ vers prochaine escale'],
                        ]
                    ]
                ];

            case 'Pétrolier':
                return [
                    [
                        'name' => 'Oil Transfer Operations',
                        'operations' => [
                            ['time' => '02:00', 'type' => 'arrivee', 'description' => 'Arrivée terminal pétrolier'],
                            ['time' => '04:00', 'type' => 'pilotage', 'description' => 'Pilotage obligatoire zone à risque'],
                            ['time' => '06:00', 'type' => 'douane', 'description' => 'Contrôle douanier et sécurité renforcé'],
                            ['time' => '09:00', 'type' => 'dechargement', 'description' => 'Début transfert pétrole brut - citerne n°1', 'duration' => 18.0, 'add_days' => 2],
                            ['time' => '12:00', 'type' => 'dechargement', 'description' => 'Transfert simultané citernes n°2-3-4', 'duration' => 14.0],
                            ['time' => '08:00', 'type' => 'maintenance', 'description' => 'Nettoyage lignes et inspection étanchéité'],
                            ['time' => '14:00', 'type' => 'depart', 'description' => 'Départ terminal pétrolier'],
                        ]
                    ]
                ];

            case 'Cargo':
                return [
                    [
                        'name' => 'General Cargo Operations',
                        'operations' => [
                            ['time' => '07:00', 'type' => 'arrivee', 'description' => 'Arrivée quai marchandises générales'],
                            ['time' => '08:30', 'type' => 'douane', 'description' => 'Inspection douanière cargaison mixte'],
                            ['time' => '10:00', 'type' => 'dechargement', 'description' => 'Déchargement palettes et colis', 'duration' => 5.0],
                            ['time' => '16:00', 'type' => 'chargement', 'description' => 'Chargement marchandises export', 'duration' => 4.0, 'add_days' => 1],
                            ['time' => '09:00', 'type' => 'maintenance', 'description' => 'Maintenance grues de bord'],
                            ['time' => '13:00', 'type' => 'depart', 'description' => 'Appareillage vers prochaine escale'],
                        ]
                    ]
                ];

            case 'Passagers':
                return [
                    [
                        'name' => 'Passenger Operations',
                        'operations' => [
                            ['time' => '05:00', 'type' => 'arrivee', 'description' => 'Arrivée terminal passagers'],
                            ['time' => '06:00', 'type' => 'douane', 'description' => 'Contrôle police et immigration'],
                            ['time' => '07:00', 'type' => 'dechargement', 'description' => 'Débarquement passagers et véhicules', 'duration' => 3.0],
                            ['time' => '11:00', 'type' => 'maintenance', 'description' => 'Nettoyage et avitaillement navire'],
                            ['time' => '14:00', 'type' => 'chargement', 'description' => 'Embarquement nouveaux passagers', 'duration' => 2.0],
                            ['time' => '17:00', 'type' => 'depart', 'description' => 'Départ ligne régulière'],
                        ]
                    ]
                ];

            default:
                return [
                    [
                        'name' => 'Standard Operations',
                        'operations' => [
                            ['time' => '08:00', 'type' => 'arrivee', 'description' => 'Arrivée au port'],
                            ['time' => '10:00', 'type' => 'douane', 'description' => 'Formalités douanières'],
                            ['time' => '12:00', 'type' => 'dechargement', 'description' => 'Opérations de déchargement'],
                            ['time' => '18:00', 'type' => 'depart', 'description' => 'Départ du port'],
                        ]
                    ]
                ];
        }
    }

    private function getRealisticStatus($date)
    {
        $now = Carbon::now();

        if ($date->lt($now->subDays(2))) {
            return 'completed';
        } elseif ($date->lt($now)) {
            return rand(0, 1) ? 'completed' : 'in_progress';
        } else {
            return 'planned';
        }
    }
}
