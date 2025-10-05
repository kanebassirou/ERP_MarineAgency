<?php

namespace Database\Seeders;

use App\Models\DailyStatusReport;
use App\Models\DailyStatusDetail;
use App\Models\Navire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DailyStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void 
    {
        // This seeder delegates to the DailyStatusReportSeeder
        // which creates both report and detail records
        $this->call(DailyStatusReportSeeder::class);
    }
}
