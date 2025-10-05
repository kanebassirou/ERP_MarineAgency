<?php

namespace Database\Seeders;

use App\Models\Observation;
use App\Models\Navire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ObservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void 
    {
        // Get the existing navires (ships)
        $navireIds = Navire::pluck('id')->toArray();
        
        // We'll create observations for 7 days (today and 6 days in the past)
        $startDate = Carbon::now()->subDays(6);
        $endDate = Carbon::now();
        
        // Array of observation types and titles
        $types = array_keys(Observation::getTypes());
        $observationTitles = [
            'Conditions météorologiques',
            'État du navire',
            'Équipement portuaire',
            'Performance des opérations',
            'Sécurité maritime'
        ];
        
        $remarkTitles = [
            'Retard dans les opérations',
            'Situation technique',
            'Coordination des équipes',
            'Problèmes de documentation',
            'Remarque sur le personnel'
        ];
        
        $observationDescriptions = [
            'Mer calme, vent faible, bonne visibilité. Conditions idéales pour les manœuvres portuaires.',
            'Toutes les installations fonctionnent normalement. Aucun problème technique signalé.',
            'Les opérations se déroulent dans les délais prévus sans incident à signaler.',
            'Le trafic portuaire est fluide. Pas d\'encombrement dans les zones de manœuvre.',
            'Les procédures de sécurité sont correctement suivies par l\'ensemble des équipes.'
        ];
        
        $remarkDescriptions = [
            'Retard de 45 minutes dû à l\'attente d\'autorisation de la capitainerie du port.',
            'Dysfonctionnement temporaire du système hydraulique du navire, résolu par l\'équipe technique.',
            'Communication difficile entre l\'équipe de déchargement et l\'équipe du navire. Nécessité d\'améliorer la coordination.',
            'Certains documents douaniers manquants, ce qui a retardé les procédures administratives.',
            'Absence imprévue de personnel qualifié pour la supervision des opérations de chargement.'
        ];
        
        for ($i = 0; $i <= 6; $i++) {
            $currentDate = $startDate->copy()->addDays($i);
            $formattedDate = $currentDate->format('Y-m-d');
            
            // For each navire, create observations for the current date
            foreach ($navireIds as $navireId) {
                // Morning observation
                Observation::create([
                    'navire_id' => $navireId,
                    'entry_date' => $formattedDate,
                    'time' => '09:15:00',
                    'type' => 'observation',
                    'title' => $observationTitles[array_rand($observationTitles)],
                    'description' => $observationDescriptions[array_rand($observationDescriptions)]
                ]);
                
                // Afternoon remark
                Observation::create([
                    'navire_id' => $navireId,
                    'entry_date' => $formattedDate,
                    'time' => '14:30:00',
                    'type' => 'remark',
                    'title' => $remarkTitles[array_rand($remarkTitles)],
                    'description' => $remarkDescriptions[array_rand($remarkDescriptions)]
                ]);
                
                // Evening observation
                Observation::create([
                    'navire_id' => $navireId,
                    'entry_date' => $formattedDate,
                    'time' => '18:45:00',
                    'type' => 'observation',
                    'title' => $observationTitles[array_rand($observationTitles)],
                    'description' => $observationDescriptions[array_rand($observationDescriptions)]
                ]);
            }
        }
        
        $this->command->info('Observations créées avec succès pour les ' . count($navireIds) . ' navires sur une période de 7 jours.');
    }
}
