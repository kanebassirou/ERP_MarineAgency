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
        // Ensure we have navires to work with
        if (Navire::count() == 0) {
            $this->command->warn('No navires found. Please run NavireSeeder first.');
            return;
        }

        // Clear existing horaires to avoid duplicates
        $this->command->info('Clearing existing schedule data...');
        Horaire::truncate();

        $navires = Navire::all();

        $this->command->info('Creating realistic ship schedules...');

        // Create schedules for each navire
        foreach ($navires as $navire) {
            $this->createSchedulesForNavire($navire);
        }

        // Create specific scenario schedules
        $this->createScenarioSchedules();

        $this->command->info('Created ' . Horaire::count() . ' ship schedules successfully!');
    }

    /**
     * Create realistic schedules for a specific navire.
     *
     * @param Navire $navire
     */
    private function createSchedulesForNavire(Navire $navire): void
    {
        // Create a realistic shipping cycle for this navire
        $usedDateTimes = []; // Track used combinations to avoid duplicates
        
        // Past completed operations (2-3 weeks ago)
        for ($i = 0; $i < rand(5, 10); $i++) {
            $scheduleDate = Carbon::now()->subDays(rand(1, 20));
            
            // Create varied schedule entries to avoid conflicts
            $baseTime = rand(6, 22); // Random hour between 6 AM and 10 PM
            $minutes = [0, 15, 30, 45][rand(0, 3)]; // Random quarter hour
            $time = sprintf('%02d:%02d', $baseTime, $minutes);
            
            $types = ['arrivee', 'depart', 'chargement', 'dechargement', 'maintenance', 'douane', 'pilotage'];
            $type = $types[array_rand($types)];
            
            // Create unique key to avoid duplicates
            $uniqueKey = $navire->id . '-' . $scheduleDate->format('Y-m-d') . '-' . $time . '-' . $type;
            
            if (!in_array($uniqueKey, $usedDateTimes)) {
                $usedDateTimes[] = $uniqueKey;
                
                Horaire::create([
                    'navire_id' => $navire->id,
                    'date' => $scheduleDate->format('Y-m-d'),
                    'time' => $time,
                    'type' => $type,
                    'description' => $this->getDescriptionForType($type),
                    'status' => 'completed',
                    'estimated_duration' => rand(1, 8),
                    'location' => $this->getRandomLocation(),
                ]);
            }
        }

        // Current/upcoming operations (next 2 months)
        for ($i = 0; $i < rand(10, 20); $i++) {
            $scheduleDate = Carbon::now()->addDays(rand(0, 60));
            
            $baseTime = rand(6, 22);
            $minutes = [0, 15, 30, 45][rand(0, 3)];
            $time = sprintf('%02d:%02d', $baseTime, $minutes);
            
            $types = ['arrivee', 'depart', 'chargement', 'dechargement', 'maintenance', 'douane', 'pilotage'];
            $type = $types[array_rand($types)];
            
            $uniqueKey = $navire->id . '-' . $scheduleDate->format('Y-m-d') . '-' . $time . '-' . $type;
            
            if (!in_array($uniqueKey, $usedDateTimes)) {
                $usedDateTimes[] = $uniqueKey;
                
                Horaire::create([
                    'navire_id' => $navire->id,
                    'date' => $scheduleDate->format('Y-m-d'),
                    'time' => $time,
                    'type' => $type,
                    'description' => $this->getDescriptionForType($type),
                    'status' => rand(1, 10) > 2 ? 'planned' : 'in_progress',
                    'estimated_duration' => rand(1, 8),
                    'location' => $this->getRandomLocation(),
                ]);
            }
        }
    }

    /**
     * Get a random location.
     *
     * @return string|null
     */
    private function getRandomLocation(): ?string
    {
        $locations = [
            'Quai n°' . rand(1, 15),
            'Port autonome de Dakar',
            'Terminal à containers',
            'Zone d\'ancrage',
            'Bassin de radoub',
            'Terminal pétrolier',
            'Quai de pêche',
            null // Sometimes no specific location
        ];

        return $locations[array_rand($locations)];
    }

    /**
     * Get description based on operation type.
     *
     * @param string $type
     * @return string
     */
    private function getDescriptionForType(string $type): string
    {
        $descriptions = [
            'arrivee' => [
                'Arrivée prévue au port de Dakar',
                'Entrée dans le port avec pilote maritime',
                'Accostage au quai n°' . rand(1, 15),
                'Arrivée après traversée',
            ],
            'depart' => [
                'Départ prévu vers Nouakchott',
                'Sortie du port avec pilote maritime',
                'Appareillage après completion des formalités',
                'Départ vers destination finale',
            ],
            'chargement' => [
                'Chargement de containers sur le pont principal',
                'Chargement de ' . rand(100, 2000) . ' tonnes de marchandises',
                'Chargement de produits pétroliers',
                'Embarquement de véhicules et équipements',
            ],
            'dechargement' => [
                'Déchargement de la cargaison en cale',
                'Déchargement de ' . rand(50, 1500) . ' tonnes',
                'Débarquement de containers frigorifiques',
                'Vidange des citernes',
            ],
            'maintenance' => [
                'Maintenance préventive des moteurs principaux',
                'Révision du système de navigation',
                'Entretien de l\'hélice et safran',
                'Contrôle des équipements de sécurité',
            ],
            'douane' => [
                'Visite douanière des marchandises',
                'Contrôle des documents de bord',
                'Inspection des soutes et cargaison',
                'Formalités douanières de sortie',
            ],
            'pilotage' => [
                'Prise de pilote à l\'entrée du port',
                'Escorte par pilote maritime',
                'Pilotage pour manœuvres d\'accostage',
                'Largage du pilote en rade',
            ],
        ];

        return $descriptions[$type][array_rand($descriptions[$type])];
    }

    /**
     * Get realistic daily operations for a ship.
     *
     * @return array
     */
    private function getDailyOperations(): array
    {
        $operationSets = [
            // Arrival day operations
            [
                ['time' => '08:00', 'type' => 'arrivee', 'description' => 'Arrivée au port de Dakar', 'duration' => 1.5],
                ['time' => '09:30', 'type' => 'douane', 'description' => 'Visite douanière et contrôle des documents', 'duration' => 2.0],
                ['time' => '14:00', 'type' => 'dechargement', 'description' => 'Début du déchargement de la cargaison', 'duration' => 6.0],
            ],
            // Loading day operations
            [
                ['time' => '07:00', 'type' => 'maintenance', 'description' => 'Vérification des équipements de chargement', 'duration' => 1.0],
                ['time' => '09:00', 'type' => 'chargement', 'description' => 'Chargement de containers export', 'duration' => 8.0],
                ['time' => '18:00', 'type' => 'pilotage', 'description' => 'Préparation pour changement de poste', 'duration' => 1.0],
            ],
            // Departure day operations
            [
                ['time' => '06:00', 'type' => 'maintenance', 'description' => 'Contrôle final des moteurs', 'duration' => 2.0],
                ['time' => '10:00', 'type' => 'douane', 'description' => 'Formalités douanières de sortie', 'duration' => 1.5],
                ['time' => '15:00', 'type' => 'depart', 'description' => 'Départ vers Nouakchott', 'duration' => 2.0],
            ],
            // Maintenance day operations
            [
                ['time' => '08:00', 'type' => 'maintenance', 'description' => 'Révision du système de navigation', 'duration' => 4.0],
                ['time' => '14:00', 'type' => 'maintenance', 'description' => 'Entretien de la coque et peinture', 'duration' => 5.0],
            ],
        ];

        return $operationSets[array_rand($operationSets)];
    }

    /**
     * Create specific scenario schedules for testing purposes.
     */
    private function createScenarioSchedules(): void
    {
        $testNavire = Navire::first();
        
        if (!$testNavire) {
            return;
        }

        // Today's schedules
        $today = Carbon::today();
        
        Horaire::create([
            'navire_id' => $testNavire->id,
            'date' => $today->format('Y-m-d'),
            'time' => '08:00',
            'type' => 'arrivee',
            'description' => 'Arrivée prévue ce matin',
            'status' => 'in_progress',
            'location' => 'Quai n°5',
        ]);

        Horaire::create([
            'navire_id' => $testNavire->id,
            'date' => $today->format('Y-m-d'),
            'time' => '14:00',
            'type' => 'chargement',
            'description' => 'Chargement de containers frigorifiques',
            'status' => 'planned',
            'location' => 'Terminal à containers',
            'estimated_duration' => 4.5,
        ]);

        // Tomorrow's schedules
        $tomorrow = Carbon::tomorrow();
        
        Horaire::create([
            'navire_id' => $testNavire->id,
            'date' => $tomorrow->format('Y-m-d'),
            'time' => '10:00',
            'type' => 'depart',
            'description' => 'Départ vers Casablanca',
            'status' => 'planned',
            'estimated_duration' => 2.0,
        ]);

        // Create schedules with various statuses for testing
        $statuses = ['planned', 'in_progress', 'completed', 'cancelled'];
        
        foreach ($statuses as $index => $status) {
            Horaire::create([
                'navire_id' => $testNavire->id,
                'date' => Carbon::now()->addDays($index + 3)->format('Y-m-d'),
                'time' => sprintf('%02d:00', 9 + $index),
                'type' => ['maintenance', 'douane', 'pilotage', 'chargement'][$index],
                'description' => "Test schedule with status: {$status}",
                'status' => $status,
                'remarks' => "Test schedule with status: {$status}",
            ]);
        }

        // Create schedules for different operation types
        $types = ['arrivee', 'depart', 'chargement', 'dechargement', 'maintenance', 'douane', 'pilotage'];
        
        foreach ($types as $index => $type) {
            Horaire::create([
                'navire_id' => $testNavire->id,
                'date' => Carbon::now()->addDays($index + 10)->format('Y-m-d'),
                'time' => sprintf('%02d:30', 8 + $index),
                'type' => $type,
                'description' => "Test operation: {$type}",
                'status' => 'planned',
            ]);
        }
    }
}
