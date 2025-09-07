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
        // Get all existing navires
        $navires = Navire::all();

        if ($navires->isEmpty()) {
            $this->command->info('No navires found. Creating some navires first...');
            // Create some navires if none exist
            $navires = Navire::factory()->count(5)->create();
        }

        $this->command->info('Creating observations and operational remarks...');

        // Create observations and remarks for each navire
        foreach ($navires as $navire) {
            // Create 3-8 observations per navire
            $observationCount = rand(3, 8);
            Observation::factory()
                ->count($observationCount)
                ->observation()
                ->forNavire($navire)
                ->create();

            // Create 2-5 remarks per navire
            $remarkCount = rand(2, 5);
            Observation::factory()
                ->count($remarkCount)
                ->remark()
                ->forNavire($navire)
                ->create();
        }

        // Create some specific observations for today and yesterday
        $todayNavires = $navires->random(min(3, $navires->count()));
        foreach ($todayNavires as $navire) {
            // Today's observations
            Observation::factory()
                ->count(rand(1, 3))
                ->forNavire($navire)
                ->onDate(now()->format('Y-m-d'))
                ->morning()
                ->create();

            // Yesterday's observations
            Observation::factory()
                ->count(rand(1, 2))
                ->forNavire($navire)
                ->onDate(now()->subDay()->format('Y-m-d'))
                ->afternoon()
                ->create();
        }

        // Create some observations for different times of day
        $recentNavires = $navires->random(min(2, $navires->count()));
        foreach ($recentNavires as $navire) {
            // Morning observations
            Observation::factory()
                ->observation()
                ->forNavire($navire)
                ->onDate(now()->subDays(2)->format('Y-m-d'))
                ->morning()
                ->create();

            // Evening remarks
            Observation::factory()
                ->remark()
                ->forNavire($navire)
                ->onDate(now()->subDays(1)->format('Y-m-d'))
                ->evening()
                ->create();
        }

        $totalObservations = Observation::count();
        $observationsCount = Observation::observations()->count();
        $remarksCount = Observation::remarks()->count();

        $this->command->info("Created {$totalObservations} total entries:");
        $this->command->info("- {$observationsCount} observations");
        $this->command->info("- {$remarksCount} operational remarks");
        $this->command->info("Distributed across {$navires->count()} navires");
    }
}
