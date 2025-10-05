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
        // Get the existing navires (ships) to associate with horaires
        $navireIds = Navire::pluck('id')->toArray();
        
        // We'll create schedules for 7 days (today and 6 days in the past)
        $startDate = Carbon::now()->subDays(6);
        $endDate = Carbon::now();
        
        // Array of operation types and locations
        $operationTypes = array_keys(Horaire::getOperationTypes());
        $locations = ['Port Autonome', 'Terminal Minéralier', 'Terminal Pétrolier', 'Quai Est', 'Quai Ouest', 'Zone d\'Ancrage'];
        $statuses = array_keys(Horaire::getStatuses());
        
        for ($i = 0; $i <= 6; $i++) {
            $currentDate = $startDate->copy()->addDays($i);
            $formattedDate = $currentDate->format('Y-m-d');
            
            // For each navire, create multiple horaires for the current date
            foreach ($navireIds as $navireId) {
                // Morning arrival schedule
                Horaire::create([
                    'navire_id' => $navireId,
                    'date' => $formattedDate,
                    'time' => '08:00:00',
                    'type' => 'arrivee',
                    'description' => 'Arrivée au port',
                    'location' => $locations[array_rand($locations)],
                    'remarks' => 'RAS',
                    'status' => $i < 6 ? 'completed' : 'in_progress',
                    'estimated_duration' => 1.5,
                ]);
                
                // Mid-day loading/unloading schedule
                Horaire::create([
                    'navire_id' => $navireId,
                    'date' => $formattedDate,
                    'time' => '12:30:00',
                    'type' => $navireId % 2 == 0 ? 'chargement' : 'dechargement',
                    'description' => $navireId % 2 == 0 ? 'Opération de chargement' : 'Opération de déchargement',
                    'location' => $locations[array_rand($locations)],
                    'remarks' => $i < 5 ? 'Opération terminée dans les délais' : 'En attente de finalisation',
                    'status' => $i < 5 ? 'completed' : 'in_progress',
                    'estimated_duration' => 4.0,
                ]);
                
                // Late afternoon customs clearance
                Horaire::create([
                    'navire_id' => $navireId,
                    'date' => $formattedDate,
                    'time' => '16:00:00',
                    'type' => 'douane',
                    'description' => 'Inspection douanière',
                    'location' => $locations[array_rand($locations)],
                    'remarks' => $i < 4 ? 'Documents validés' : 'Documents en cours de vérification',
                    'status' => $i < 4 ? 'completed' : 'planned',
                    'estimated_duration' => 2.0,
                ]);
                
                // Evening departure if it's the last day for this ship's cycle
                if ($i % 2 == 0) {
                    Horaire::create([
                        'navire_id' => $navireId,
                        'date' => $formattedDate,
                        'time' => '19:30:00',
                        'type' => 'depart',
                        'description' => 'Départ du port',
                        'location' => $locations[array_rand($locations)],
                        'remarks' => $i < 3 ? 'Départ effectué' : 'Préparation au départ',
                        'status' => $i < 3 ? 'completed' : 'planned',
                        'estimated_duration' => 1.0,
                    ]);
                }
            }
        }
        
        $this->command->info('Horaires créés avec succès pour les ' . count($navireIds) . ' navires sur une période de 7 jours.');
    }
}
