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
        // Get the existing navires (ships)
        $navires = Navire::all();
        
        // We'll create daily status reports for 7 days (today and 6 days in the past)
        $startDate = Carbon::now()->subDays(6);
        $endDate = Carbon::now();
        
        // Bag types
        $bagTypes = array_keys(DailyStatusReport::getAvailableBagTypes());
        
        foreach ($navires as $navire) {
            $cumulativeSacks = 0;
            $cumulativeWeight = 0;
            
            for ($i = 0; $i <= 6; $i++) {
                $currentDate = $startDate->copy()->addDays($i);
                $formattedDate = $currentDate->format('Y-m-d');
                
                // Calculate daily discharge numbers based on the ship's cargo
                $dailyDischargeSacks = rand(1000, 3000); // Number of sacks discharged today
                $dischargeBagTypes = $bagTypes; // Copy of bag types to distribute discharged cargo
                
                // Calculate remaining cargo based on what's left
                $remainingSacks = max(0, $navire->cargaison_decharger - $cumulativeSacks - $dailyDischargeSacks);
                
                // Create daily status report
                $report = DailyStatusReport::create([
                    'navire_id' => $navire->id,
                    'report_date' => $formattedDate,
                    'previous_cumulative_sacks' => $cumulativeSacks,
                    'previous_cumulative_weight' => $cumulativeWeight,
                    'total_discharged_sacks' => $dailyDischargeSacks,
                    'total_discharged_weight' => 0, // Will be calculated from details
                    'total_remaining_sacks' => $remainingSacks,
                    'total_remaining_weight' => 0, // Will be calculated from details
                    'new_cumulative_sacks' => $cumulativeSacks + $dailyDischargeSacks,
                    'new_cumulative_weight' => 0, // Will be calculated at the end
                ]);
                
                // Create discharged details - divide between bag types
                $dischargedWeight = 0;
                $dischargeDistribution = $this->distributeRandomly($dailyDischargeSacks, count($dischargeBagTypes));
                
                foreach ($dischargeBagTypes as $index => $bagType) {
                    $sacks = $dischargeDistribution[$index];
                    $unitWeight = ($bagType == '25') ? 25 : (($bagType == '50') ? 50 : 35); // kg
                    
                    $detail = DailyStatusDetail::create([
                        'daily_status_report_id' => $report->id,
                        'category' => 'discharged',
                        'bag_type' => $bagType,
                        'unit_weight' => $unitWeight,
                        'sacks_count' => $sacks,
                        // Total weight will be auto-calculated in the model
                    ]);
                    
                    $dischargedWeight += $detail->total_weight;
                }
                
                // Create remaining details - divide between bag types
                $remainingWeight = 0;
                $remainingDistribution = $this->distributeRandomly($remainingSacks, count($bagTypes));
                
                foreach ($bagTypes as $index => $bagType) {
                    $sacks = $remainingDistribution[$index];
                    $unitWeight = ($bagType == '25') ? 25 : (($bagType == '50') ? 50 : 35); // kg
                    
                    $detail = DailyStatusDetail::create([
                        'daily_status_report_id' => $report->id,
                        'category' => 'remaining',
                        'bag_type' => $bagType,
                        'unit_weight' => $unitWeight,
                        'sacks_count' => $sacks,
                        // Total weight will be auto-calculated in the model
                    ]);
                    
                    $remainingWeight += $detail->total_weight;
                }
                
                // Update the report with calculated weights
                $report->update([
                    'total_discharged_weight' => $dischargedWeight,
                    'total_remaining_weight' => $remainingWeight,
                    'new_cumulative_weight' => $cumulativeWeight + $dischargedWeight,
                ]);
                
                // Update cumulative values for next day
                $cumulativeSacks += $dailyDischargeSacks;
                $cumulativeWeight += $dischargedWeight;
            }
        }
        
        $this->command->info('Rapports d\'état journalier créés avec succès pour les ' . $navires->count() . ' navires sur une période de 7 jours.');
    }
    
    /**
     * Helper function to distribute a total randomly across a number of buckets
     */
    private function distributeRandomly($total, $buckets)
    {
        $distribution = array_fill(0, $buckets, 0);
        
        // Simple algorithm to distribute randomly
        $remaining = $total;
        for ($i = 0; $i < $buckets - 1; $i++) {
            // Take a random portion of what's remaining
            $portion = rand(0, min($remaining, $remaining / 2 + 1));
            $distribution[$i] = $portion;
            $remaining -= $portion;
        }
        
        // Assign the rest to the last bucket
        $distribution[$buckets - 1] = $remaining;
        
        return $distribution;
    }
}