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
        // Ensure we have navires to work with
        if (Navire::count() === 0) {
            $this->call(NavireSeeder::class);
        }

        $navires = Navire::all();

        foreach ($navires as $navire) {
            $this->createReportsForNavire($navire);
        }
    }

    /**
     * Create daily status reports for a specific navire.
     */
    private function createReportsForNavire(Navire $navire): void
    {
        // Generate reports for the last 30 days with some gaps (realistic scenario)
        $dates = $this->generateReportDates(30, 0.8); // 80% coverage
        
        $previousCumulativeSacks = 0;
        $previousCumulativeWeight = 0.000;

        foreach ($dates as $date) {
            // Create main report
            $dischargedSacks = fake()->numberBetween(20000, 60000);
            $dischargedWeight = round($dischargedSacks * 0.0375, 3); // Average 37.5kg per sack
            
            $remainingSacks = fake()->numberBetween(100000, 400000);
            $remainingWeight = round($remainingSacks * 0.0375, 3);
            
            $newCumulativeSacks = $previousCumulativeSacks + $dischargedSacks;
            $newCumulativeWeight = round($previousCumulativeWeight + $dischargedWeight, 3);

            $report = DailyStatusReport::create([
                'navire_id' => $navire->id,
                'report_date' => $date,
                'previous_cumulative_sacks' => $previousCumulativeSacks,
                'previous_cumulative_weight' => $previousCumulativeWeight,
                'total_discharged_sacks' => $dischargedSacks,
                'total_discharged_weight' => $dischargedWeight,
                'total_remaining_sacks' => $remainingSacks,
                'total_remaining_weight' => $remainingWeight,
                'new_cumulative_sacks' => $newCumulativeSacks,
                'new_cumulative_weight' => $newCumulativeWeight,
            ]);

            // Create discharged details
            $this->createDischargedDetails($report);

            // Create remaining details
            $this->createRemainingDetails($report);

            // Update for next iteration
            $previousCumulativeSacks = $newCumulativeSacks;
            $previousCumulativeWeight = $newCumulativeWeight;
        }
    }

    /**
     * Generate report dates with some realistic gaps.
     */
    private function generateReportDates(int $days, float $coverage = 1.0): array
    {
        $dates = [];
        $startDate = Carbon::now()->subDays($days);
        
        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            
            // Skip weekends occasionally (maintenance days)
            if ($date->isWeekend() && fake()->boolean(30)) {
                continue;
            }
            
            // Apply coverage percentage
            if (fake()->boolean($coverage * 100)) {
                $dates[] = $date->format('Y-m-d');
            }
        }
        
        return $dates;
    }

    /**
     * Create discharged details for a report.
     */
    private function createDischargedDetails(DailyStatusReport $report): void
    {
        $bagTypes = ['25', '50'];
        $totalDischargedSacks = $report->total_discharged_sacks;
        $totalDischargedWeight = $report->total_discharged_weight;
        
        // Distribute discharged cargo across bag types
        $distribution = $this->distributeCargoAcrossBagTypes($totalDischargedSacks, $bagTypes);
        
        foreach ($distribution as $bagType => $sacksCount) {
            if ($sacksCount <= 0) continue;
            
            $unitWeight = (float) $bagType;
            $totalWeight = round(($sacksCount * $unitWeight) / 1000, 3);
            
            DailyStatusDetail::create([
                'daily_status_report_id' => $report->id,
                'category' => 'discharged',
                'bag_type' => $bagType,
                'unit_weight' => $unitWeight,
                'sacks_count' => $sacksCount,
                'total_weight' => $totalWeight,
            ]);
        }

        // Occasionally add 'other' bag type
        if (fake()->boolean(20)) {
            $otherSacks = fake()->numberBetween(1000, 5000);
            $otherUnitWeight = fake()->randomFloat(3, 30, 45);
            $otherWeight = round(($otherSacks * $otherUnitWeight) / 1000, 3);
            
            DailyStatusDetail::create([
                'daily_status_report_id' => $report->id,
                'category' => 'discharged',
                'bag_type' => 'other',
                'unit_weight' => $otherUnitWeight,
                'sacks_count' => $otherSacks,
                'total_weight' => $otherWeight,
            ]);
        }
    }

    /**
     * Create remaining details for a report.
     */
    private function createRemainingDetails(DailyStatusReport $report): void
    {
        $bagTypes = ['25', '50'];
        $totalRemainingSacks = $report->total_remaining_sacks;
        
        // Distribute remaining cargo across bag types
        $distribution = $this->distributeCargoAcrossBagTypes($totalRemainingSacks, $bagTypes);
        
        foreach ($distribution as $bagType => $sacksCount) {
            if ($sacksCount <= 0) continue;
            
            $unitWeight = (float) $bagType;
            $totalWeight = round(($sacksCount * $unitWeight) / 1000, 3);
            
            DailyStatusDetail::create([
                'daily_status_report_id' => $report->id,
                'category' => 'remaining',
                'bag_type' => $bagType,
                'unit_weight' => $unitWeight,
                'sacks_count' => $sacksCount,
                'total_weight' => $totalWeight,
            ]);
        }

        // Occasionally add 'other' bag type for remaining
        if (fake()->boolean(15)) {
            $otherSacks = fake()->numberBetween(5000, 15000);
            $otherUnitWeight = fake()->randomFloat(3, 20, 40);
            $otherWeight = round(($otherSacks * $otherUnitWeight) / 1000, 3);
            
            DailyStatusDetail::create([
                'daily_status_report_id' => $report->id,
                'category' => 'remaining',
                'bag_type' => 'other',
                'unit_weight' => $otherUnitWeight,
                'sacks_count' => $otherSacks,
                'total_weight' => $otherWeight,
            ]);
        }
    }

    /**
     * Distribute total sacks across different bag types.
     */
    private function distributeCargoAcrossBagTypes(int $totalSacks, array $bagTypes): array
    {
        $distribution = [];
        $remaining = $totalSacks;
        
        // Randomly distribute across bag types
        foreach ($bagTypes as $index => $bagType) {
            if ($index === count($bagTypes) - 1) {
                // Last bag type gets remaining sacks
                $distribution[$bagType] = $remaining;
            } else {
                // Random percentage for this bag type
                $percentage = fake()->randomFloat(2, 0.2, 0.6);
                $sacksForThisType = (int) ($totalSacks * $percentage);
                $distribution[$bagType] = min($sacksForThisType, $remaining);
                $remaining -= $distribution[$bagType];
            }
        }
        
        return $distribution;
    }

    /**
     * Create sample reports for development/testing.
     */
    public function createSampleReports(): void
    {
        $navire = Navire::first();
        
        if (!$navire) {
            return;
        }

        // Create a sequence of reports showing cargo progression
        $dates = [
            Carbon::now()->subDays(5)->format('Y-m-d'),
            Carbon::now()->subDays(4)->format('Y-m-d'),
            Carbon::now()->subDays(3)->format('Y-m-d'),
            Carbon::now()->subDays(2)->format('Y-m-d'),
            Carbon::now()->subDays(1)->format('Y-m-d'),
        ];

        $scenarios = [
            ['discharged' => 35000, 'remaining' => 800000], // Start of operation
            ['discharged' => 45000, 'remaining' => 650000], // Peak operation
            ['discharged' => 55000, 'remaining' => 500000], // Continued operation
            ['discharged' => 40000, 'remaining' => 300000], // Slowing down
            ['discharged' => 25000, 'remaining' => 150000], // Nearly complete
        ];

        $cumulativeSacks = 200000;
        $cumulativeWeight = 7500.000;

        foreach ($dates as $index => $date) {
            $scenario = $scenarios[$index];
            
            $dischargedWeight = round($scenario['discharged'] * 0.0375, 3);
            $remainingWeight = round($scenario['remaining'] * 0.0375, 3);
            
            $newCumulativeSacks = $cumulativeSacks + $scenario['discharged'];
            $newCumulativeWeight = round($cumulativeWeight + $dischargedWeight, 3);

            $report = DailyStatusReport::create([
                'navire_id' => $navire->id,
                'report_date' => $date,
                'previous_cumulative_sacks' => $cumulativeSacks,
                'previous_cumulative_weight' => $cumulativeWeight,
                'total_discharged_sacks' => $scenario['discharged'],
                'total_discharged_weight' => $dischargedWeight,
                'total_remaining_sacks' => $scenario['remaining'],
                'total_remaining_weight' => $remainingWeight,
                'new_cumulative_sacks' => $newCumulativeSacks,
                'new_cumulative_weight' => $newCumulativeWeight,
            ]);

            $this->createDischargedDetails($report);
            $this->createRemainingDetails($report);

            // Update for next iteration
            $cumulativeSacks = $newCumulativeSacks;
            $cumulativeWeight = $newCumulativeWeight;
        }
    }
}
