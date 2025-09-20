<?php

namespace Database\Seeders;

use App\Models\Observation;
use App\Models\Navire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ObservationSeeder extends Seeder
{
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

        foreach ($navires as $navire) {
            $this->createObservationsForNavire($navire);
        }

        $this->command->info('Observations créées avec succès pour tous les navires.');
    }

    private function createObservationsForNavire($navire)
    {
        // Create observations over the last 30 days
        $baseDate = \Carbon\Carbon::now()->subDays(30);
        
        // Get observation templates based on ship type
        $observationTemplates = $this->getObservationTemplates($navire->type);
        
        // Create 15-25 observations per ship
        $observationCount = rand(15, 25);
        
        for ($i = 0; $i < $observationCount; $i++) {
            $template = $observationTemplates[array_rand($observationTemplates)];
            $observationDate = $baseDate->copy()->addDays(rand(0, 30));
            
            Observation::create([
                'navire_id' => $navire->id,
                'entry_date' => $observationDate->format('Y-m-d'),
                'time' => $this->getRandomTime(),
                'type' => $template['type'],
                'title' => $template['title'],
                'description' => $this->getRandomDescription($template['descriptions']),
            ]);
        }
    }

    private function getRandomTime()
    {
        $hour = str_pad(rand(0, 23), 2, '0', STR_PAD_LEFT);
        $minute = str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT);
        return "{$hour}:{$minute}";
    }

    private function getRandomDescription($descriptions)
    {
        return $descriptions[array_rand($descriptions)];
    }

    private function getObservationTemplates($shipType)
    {
        $commonObservations = [
            [
                'type' => 'observation',
                'title' => 'Conditions météorologiques',
                'descriptions' => [
                    'Mer calme, vent faible du Sud-Ouest 5-8 nœuds',
                    'Houle modérée, vent d\'Est 12-15 nœuds, visibilité bonne',
                    'Pluie intermittente, vent variable 8-12 nœuds',
                    'Brouillard matinal, visibilité réduite à 2 milles nautiques',
                    'Temps clair, mer d\'huile, excellente visibilité',
                    'Vent fort du Nord-Est 20-25 nœuds, mer agitée',
                ]
            ],
            [
                'type' => 'remark',
                'title' => 'État de l\'équipage',
                'descriptions' => [
                    'Équipage au complet, moral bon, aucune maladie à signaler',
                    'Changement de quart effectué selon procédure',
                    'Formation sécurité incendie réalisée pour l\'équipage',
                    'Exercice d\'abandon effectué avec succès',
                    'Réunion sécurité hebdomadaire tenue en présence de tous',
                ]
            ],
            [
                'type' => 'observation',
                'title' => 'Navigation et route',
                'descriptions' => [
                    'Navigation normale, cap maintenu selon route planifiée',
                    'Changement de cap effectué pour éviter zone de pêche',
                    'Réduction de vitesse en raison des conditions météo',
                    'Passage dans zone de trafic dense, vigilance renforcée',
                    'Arrivée en zone portuaire, pilote embarqué à 08:30',
                ]
            ],
            [
                'type' => 'remark',
                'title' => 'Maintenance préventive',
                'descriptions' => [
                    'Vérification quotidienne des équipements de sécurité',
                    'Test des systèmes de communication et navigation',
                    'Contrôle des niveaux d\'huile et de carburant',
                    'Inspection visuelle de la coque et des superstructures',
                    'Maintenance planifiée des équipements de pont',
                ]
            ],
        ];

        $specificObservations = [];

        switch ($shipType) {
            case 'Vraquier':
                $specificObservations = [
                    [
                        'type' => 'observation',
                        'title' => 'État des cales',
                        'descriptions' => [
                            'Cales n°1-2-3 nettoyées et prêtes pour chargement',
                            'Inspection des panneaux de cales - état satisfaisant',
                            'Découverte de résidus de cargaison précédente - nettoyage en cours',
                            'Vérification étanchéité cales après gros temps',
                            'Cales complètement sèches après ventilation',
                        ]
                    ],
                    [
                        'type' => 'remark',
                        'title' => 'Équipements de manutention',
                        'descriptions' => [
                            'Grues de bord testées - fonctionnement normal',
                            'Panne grue n°2 - réparation programmée au prochain port',
                            'Maintenance préventive des systèmes hydrauliques',
                            'Remplacement des câbles d\'élingage usagés',
                            'Calibrage des indicateurs de charge des grues',
                        ]
                    ],
                ];
                break;

            case 'Porte-conteneurs':
                $specificObservations = [
                    [
                        'type' => 'observation',
                        'title' => 'Conteneurs et arrimage',
                        'descriptions' => [
                            'Vérification saisissage conteneurs pont - conforme',
                            'Conteneur réfrigéré n°MSKU1234567 - alarme température',
                            'Réajustement arrimage suite mouvements de roulis',
                            'Contrôle twist-locks et guides de conteneurs',
                        ]
                    ],
                ];
                break;

            case 'Pétrolier':
                $specificObservations = [
                    [
                        'type' => 'observation',
                        'title' => 'Citernes et cargaison liquide',
                        'descriptions' => [
                            'Contrôle étanchéité citernes - aucune fuite détectée',
                            'Mesure des vapeurs d\'hydrocarbures - dans les normes',
                            'Test des systèmes de gaz inerte',
                            'Vérification des jauges et sondes de niveau',
                        ]
                    ],
                ];
                break;

            case 'Cargo':
                $specificObservations = [
                    [
                        'type' => 'observation',
                        'title' => 'Marchandises diverses',
                        'descriptions' => [
                            'Vérification arrimage marchandises diverses',
                            'Contrôle température marchandises périssables',
                            'Inspection emballages pour dommages',
                            'Réarrangement cargaison suite au roulis',
                        ]
                    ],
                ];
                break;

            case 'Passagers':
                $specificObservations = [
                    [
                        'type' => 'observation',
                        'title' => 'Sécurité passagers',
                        'descriptions' => [
                            'Exercice d\'évacuation passagers effectué',
                            'Contrôle des équipements de sauvetage',
                            'Vérification des issues de secours',
                            'Test des systèmes d\'alarme passagers',
                        ]
                    ],
                ];
                break;
        }

        return array_merge($commonObservations, $specificObservations);
    }
}
