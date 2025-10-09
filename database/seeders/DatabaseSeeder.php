<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            // FournisseurSeeder::class,
            // AchatSeeder::class,
            // DailyStatusSeeder::class,

            // Marine operations seeders - in dependency order
            // NavireSeeder::class,           // Create ships first
            HoraireSeeder::class,          // Then create schedules for ships
            ObservationSeeder::class,      // Then create observations for ships
            DailyStatusReportSeeder::class, // Finally create status reports with details
            // FournisseurSeeder::class,
            TemplateSeeder::class,
            // AchatSeeder::class,

            // ComptabiliteSeeder::class,

            // DailyStatusSeeder::class,

        ]);

//
        $this->call([UserSeeder::class,]);


    }
}
