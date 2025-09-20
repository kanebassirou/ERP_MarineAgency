<?php

namespace Database\Seeders;

use App\Models\DailyStatusReport;
use App\Models\DailyStatusDetail;
use App\Models\Navire;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DailyStatusReportSeeder extends Seeder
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
            $this->createDailyStatusReportsForNavire($navire);
        }

        $this->command->info('Rapports de statut quotidiens créés avec succès pour tous les navires.');
    }

    private function createDailyStatusReportsForNavire($navire)
    {
        // Create reports for the last 15 days
        $baseDate = Carbon::now()->subDays(15);
        
        // Initialize cumulative values
        $cumulativeSacks = 0;
        $cumulativeWeight = 0.0;
        
        // Get realistic cargo data based on ship type
        $cargoData = $this->getCargoDataForShipType($navire->type);
        
        for ($day = 0; $day < 15; $day++) {
            $reportDate = $baseDate->copy()->addDays($day);
            
            // Generate daily discharge data
            $dailyDischarge = $this->generateDailyDischarge($cargoData, $day);
            $dailyRemaining = $this->generateDailyRemaining($cargoData, $day);
            
            // Calculate totals
            $dischargeTotals = $this->calculateTotals($dailyDischarge);
            $remainingTotals = $this->calculateTotals($dailyRemaining);
            
            // Update cumulative
            $newCumulativeSacks = $cumulativeSacks + $dischargeTotals['sacks'];
            $newCumulativeWeight = $cumulativeWeight + $dischargeTotals['weight'];
            
            // Create main report
            $report = DailyStatusReport::create([
                'navire_id' => $navire->id,
                'report_date' => $reportDate->format('Y-m-d'),
                'previous_cumulative_sacks' => $cumulativeSacks,
                'previous_cumulative_weight' => $cumulativeWeight,
                'total_discharged_sacks' => $dischargeTotals['sacks'],
                'total_discharged_weight' => $dischargeTotals['weight'],
                'total_remaining_sacks' => $remainingTotals['sacks'],
                'total_remaining_weight' => $remainingTotals['weight'],
                'new_cumulative_sacks' => $newCumulativeSacks,
                'new_cumulative_weight' => $newCumulativeWeight,
            ]);
            
            // Create discharge details
            foreach ($dailyDischarge as $detail) {
                DailyStatusDetail::create([
                    'daily_status_report_id' => $report->id,
                    'category' => 'discharged',
                    'bag_type' => $detail['bag_type'],
                    'unit_weight' => $detail['unit_weight'],
                    'sacks_count' => $detail['sacks_count'],
                    'total_weight' => $detail['total_weight'],
                ]);
            }
            
            // Create remaining details
            foreach ($dailyRemaining as $detail) {
                DailyStatusDetail::create([
                    'daily_status_report_id' => $report->id,
                    'category' => 'remaining',
                    'bag_type' => $detail['bag_type'],
                    'unit_weight' => $detail['unit_weight'],
                    'sacks_count' => $detail['sacks_count'],
                    'total_weight' => $detail['total_weight'],
                ]);
            }
            
            // Update cumulative for next iteration
            $cumulativeSacks = $newCumulativeSacks;
            $cumulativeWeight = $newCumulativeWeight;
        }
    }

    private function getCargoDataForShipType($shipType)
    {
        switch ($shipType) {
            case 'Vraquier':
                return [
                    'daily_discharge_rate' => ['min' => 800, 'max' => 1500], // sacks per day
                    'bag_types' => [
                        ['type' => '25', 'weight' => 25.0, 'probability' => 0.3],
                        ['type' => '50', 'weight' => 50.0, 'probability' => 0.6],
                        ['type' => 'other', 'weight' => 45.0, 'probability' => 0.1],
                    ],
                    'remaining_factor' => 0.85, // 85% of initial remains after discharge
                ];
                
            case 'Porte-conteneurs':
                return [
                    'daily_discharge_rate' => ['min' => 200, 'max' => 400],
                    'bag_types' => [
                        ['type' => '25', 'weight' => 25.0, 'probability' => 0.4],
                        ['type' => '50', 'weight' => 50.0, 'probability' => 0.4],
                        ['type' => 'other', 'weight' => 30.0, 'probability' => 0.2],
                    ],
                    'remaining_factor' => 0.90,
                ];
                
            case 'Cargo':
                return [
                    'daily_discharge_rate' => ['min' => 300, 'max' => 600],
                    'bag_types' => [
                        ['type' => '25', 'weight' => 25.0, 'probability' => 0.5],
                        ['type' => '50', 'weight' => 50.0, 'probability' => 0.3],
                        ['type' => 'other', 'weight' => 40.0, 'probability' => 0.2],
                    ],
                    'remaining_factor' => 0.88,
                ];
                
            default:
                return [
                    'daily_discharge_rate' => ['min' => 100, 'max' => 300],
                    'bag_types' => [
                        ['type' => '25', 'weight' => 25.0, 'probability' => 0.4],
                        ['type' => '50', 'weight' => 50.0, 'probability' => 0.6],
                    ],
                    'remaining_factor' => 0.90,
                ];
        }
    }

    private function generateDailyDischarge($cargoData, $day)
    {
        $dischargeDetails = [];
        
        // Calculate daily discharge amount (decreases over time as cargo is depleted)
        $baseRate = rand($cargoData['daily_discharge_rate']['min'], $cargoData['daily_discharge_rate']['max']);
        $dailyRate = max(50, $baseRate * (1 - ($day * 0.05))); // Reduce by 5% each day
        
        // Distribute among bag types
        foreach ($cargoData['bag_types'] as $bagType) {
            if (rand(1, 100) <= ($bagType['probability'] * 100)) {
                $sacksForThisType = round($dailyRate * $bagType['probability']);
                
                if ($sacksForThisType > 0) {
                    $totalWeight = $sacksForThisType * $bagType['weight'];
                    
                    $dischargeDetails[] = [
                        'bag_type' => $bagType['type'],
                        'unit_weight' => $bagType['weight'],
                        'sacks_count' => $sacksForThisType,
                        'total_weight' => $totalWeight,
                    ];
                }
            }
        }
        
        return $dischargeDetails;
    }

    private function generateDailyRemaining($cargoData, $day)
    {
        $remainingDetails = [];
        
        // Calculate remaining cargo (decreases each day)
        $initialRemaining = 5000; // Base remaining sacks
        $remainingFactor = $cargoData['remaining_factor'] - ($day * 0.02); // Decrease by 2% each day
        $remainingFactor = max(0.1, $remainingFactor); // Minimum 10%
        
        foreach ($cargoData['bag_types'] as $bagType) {
            $remainingForThisType = round($initialRemaining * $bagType['probability'] * $remainingFactor);
            
            if ($remainingForThisType > 0) {
                $totalWeight = $remainingForThisType * $bagType['weight'];
                
                $remainingDetails[] = [
                    'bag_type' => $bagType['type'],
                    'unit_weight' => $bagType['weight'],
                    'sacks_count' => $remainingForThisType,
                    'total_weight' => $totalWeight,
                ];
            }
        }
        
        return $remainingDetails;
    }

    private function calculateTotals($details)
    {
        $totalSacks = 0;
        $totalWeight = 0.0;
        
        foreach ($details as $detail) {
            $totalSacks += $detail['sacks_count'];
            $totalWeight += $detail['total_weight'];
        }
        
        return [
            'sacks' => $totalSacks,
            'weight' => $totalWeight,
        ];
    }
}