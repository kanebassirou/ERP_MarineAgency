<?php

namespace Database\Factories;

use App\Models\DailyStatusReport;
use App\Models\Navire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DailyStatusReport>
 */
class DailyStatusReportFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = DailyStatusReport::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        // Generate realistic cargo numbers
        $previousSacks = $this->faker->numberBetween(400000, 600000);
        $previousWeight = $previousSacks * 0.0375; // Assuming average 37.5kg per sack
        
        $dischargedSacks = $this->faker->numberBetween(20000, 50000);
        $dischargedWeight = $dischargedSacks * 0.0375;
        
        $remainingSacks = $this->faker->numberBetween(100000, 300000);
        $remainingWeight = $remainingSacks * 0.0375;
        
        $newCumulativeSacks = $previousSacks + $dischargedSacks;
        $newCumulativeWeight = $previousWeight + $dischargedWeight;

        return [
            'navire_id' => Navire::factory(),
            'report_date' => $this->faker->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            
            // Previous cumulative
            'previous_cumulative_sacks' => $previousSacks,
            'previous_cumulative_weight' => round($previousWeight, 3),
            
            // Discharged totals
            'total_discharged_sacks' => $dischargedSacks,
            'total_discharged_weight' => round($dischargedWeight, 3),
            
            // Remaining totals
            'total_remaining_sacks' => $remainingSacks,
            'total_remaining_weight' => round($remainingWeight, 3),
            
            // New cumulative
            'new_cumulative_sacks' => $newCumulativeSacks,
            'new_cumulative_weight' => round($newCumulativeWeight, 3),
        ];
    }

    /**
     * Indicate that the report is for a specific navire.
     */
    public function forNavire(Navire $navire): static
    {
        return $this->state(fn (array $attributes) => [
            'navire_id' => $navire->id,
        ]);
    }

    /**
     * Indicate that the report is for a specific date.
     */
    public function forDate(string $date): static
    {
        return $this->state(fn (array $attributes) => [
            'report_date' => $date,
        ]);
    }

    /**
     * Create a report with minimal discharged cargo (start of operation).
     */
    public function startOfOperation(): static
    {
        return $this->state(fn (array $attributes) => [
            'previous_cumulative_sacks' => 0,
            'previous_cumulative_weight' => 0.000,
            'total_discharged_sacks' => $this->faker->numberBetween(5000, 15000),
            'total_discharged_weight' => function (array $attributes) {
                return round($attributes['total_discharged_sacks'] * 0.0375, 3);
            },
            'new_cumulative_sacks' => function (array $attributes) {
                return $attributes['total_discharged_sacks'];
            },
            'new_cumulative_weight' => function (array $attributes) {
                return $attributes['total_discharged_weight'];
            },
        ]);
    }

    /**
     * Create a report with high discharged volume (peak operation).
     */
    public function peakOperation(): static
    {
        return $this->state(fn (array $attributes) => [
            'total_discharged_sacks' => $this->faker->numberBetween(80000, 120000),
            'total_discharged_weight' => function (array $attributes) {
                return round($attributes['total_discharged_sacks'] * 0.0375, 3);
            },
        ]);
    }

    /**
     * Create a report nearing completion (low remaining cargo).
     */
    public function nearCompletion(): static
    {
        return $this->state(fn (array $attributes) => [
            'total_remaining_sacks' => $this->faker->numberBetween(10000, 50000),
            'total_remaining_weight' => function (array $attributes) {
                return round($attributes['total_remaining_sacks'] * 0.0375, 3);
            },
        ]);
    }

    /**
     * Configure the model factory to create associated details.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (DailyStatusReport $report) {
            // Create some discharged details
            $dischargedTypes = ['25', '50'];
            foreach ($dischargedTypes as $type) {
                \App\Models\DailyStatusDetail::factory()
                    ->discharged()
                    ->bagType($type)
                    ->for($report, 'dailyStatusReport')
                    ->create();
            }

            // Create some remaining details
            $remainingTypes = ['25', '50'];
            foreach ($remainingTypes as $type) {
                \App\Models\DailyStatusDetail::factory()
                    ->remaining()
                    ->bagType($type)
                    ->for($report, 'dailyStatusReport')
                    ->create();
            }
        });
    }
}
