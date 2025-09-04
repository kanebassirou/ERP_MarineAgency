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
        
    }
}
