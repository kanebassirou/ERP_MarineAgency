<?php

namespace Database\Factories;

use App\Models\DailyStatusDetail;
use App\Models\DailyStatusReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DailyStatusDetail>
 */
class DailyStatusDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = DailyStatusDetail::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $bagTypes = ['25', '50', 'other'];
        $bagType = $this->faker->randomElement($bagTypes);
        
        // Set unit weight based on bag type
        $unitWeight = match($bagType) {
            '25' => 25.000,
            '50' => 50.000,
            'other' => $this->faker->randomFloat(3, 10, 100), // Random weight for 'other'
        };
        
        $sacksCount = $this->faker->numberBetween(1000, 20000);
        $totalWeight = ($sacksCount * $unitWeight) / 1000; // Convert to MT

        return [
            'daily_status_report_id' => DailyStatusReport::factory(),
            'category' => $this->faker->randomElement(['discharged', 'remaining']),
            'bag_type' => $bagType,
            'unit_weight' => $unitWeight,
            'sacks_count' => $sacksCount,
            'total_weight' => round($totalWeight, 3),
        ];
    }

    /**
     * Indicate that the detail is for discharged cargo.
     */
    public function discharged(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'discharged',
            'sacks_count' => $this->faker->numberBetween(5000, 30000),
        ]);
    }

    /**
     * Indicate that the detail is for remaining cargo.
     */
    public function remaining(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'remaining',
            'sacks_count' => $this->faker->numberBetween(10000, 50000),
        ]);
    }

    /**
     * Set specific bag type.
     */
    public function bagType(string $type): static
    {
        $unitWeight = match($type) {
            '25' => 25.000,
            '50' => 50.000,
            'other' => $this->faker->randomFloat(3, 10, 100),
            default => 25.000,
        };

        return $this->state(fn (array $attributes) => [
            'bag_type' => $type,
            'unit_weight' => $unitWeight,
            'total_weight' => round(($attributes['sacks_count'] * $unitWeight) / 1000, 3),
        ]);
    }

    /**
     * Create detail for 25kg bags.
     */
    public function bags25kg(): static
    {
        return $this->bagType('25');
    }

    /**
     * Create detail for 50kg bags.
     */
    public function bags50kg(): static
    {
        return $this->bagType('50');
    }

    /**
     * Create detail for other/custom weight bags.
     */
    public function bagsOther(float $unitWeight = null): static
    {
        $weight = $unitWeight ?? $this->faker->randomFloat(3, 15, 75);
        
        return $this->state(fn (array $attributes) => [
            'bag_type' => 'other',
            'unit_weight' => $weight,
            'total_weight' => round(($attributes['sacks_count'] * $weight) / 1000, 3),
        ]);
    }

    /**
     * Create detail with specific sacks count.
     */
    public function withSacksCount(int $count): static
    {
        return $this->state(fn (array $attributes) => [
            'sacks_count' => $count,
            'total_weight' => round(($count * $attributes['unit_weight']) / 1000, 3),
        ]);
    }

    /**
     * Create detail with high volume (for peak operations).
     */
    public function highVolume(): static
    {
        return $this->state(fn (array $attributes) => [
            'sacks_count' => $this->faker->numberBetween(40000, 80000),
        ])->afterMaking(function (DailyStatusDetail $detail) {
            $detail->total_weight = round(($detail->sacks_count * $detail->unit_weight) / 1000, 3);
        });
    }

    /**
     * Create detail with low volume (for start/end of operations).
     */
    public function lowVolume(): static
    {
        return $this->state(fn (array $attributes) => [
            'sacks_count' => $this->faker->numberBetween(500, 5000),
        ])->afterMaking(function (DailyStatusDetail $detail) {
            $detail->total_weight = round(($detail->sacks_count * $detail->unit_weight) / 1000, 3);
        });
    }

    /**
     * Create realistic discharged cargo detail.
     */
    public function realisticDischarged(): static
    {
        return $this->discharged()
            ->state(function (array $attributes) {
                $bagType = $this->faker->randomElement(['25', '50']);
                $unitWeight = $bagType === '25' ? 25.000 : 50.000;
                $sacksCount = $this->faker->numberBetween(15000, 45000);
                
                return [
                    'bag_type' => $bagType,
                    'unit_weight' => $unitWeight,
                    'sacks_count' => $sacksCount,
                    'total_weight' => round(($sacksCount * $unitWeight) / 1000, 3),
                ];
            });
    }

    /**
     * Create realistic remaining cargo detail.
     */
    public function realisticRemaining(): static
    {
        return $this->remaining()
            ->state(function (array $attributes) {
                $bagType = $this->faker->randomElement(['25', '50']);
                $unitWeight = $bagType === '25' ? 25.000 : 50.000;
                $sacksCount = $this->faker->numberBetween(50000, 150000);
                
                return [
                    'bag_type' => $bagType,
                    'unit_weight' => $unitWeight,
                    'sacks_count' => $sacksCount,
                    'total_weight' => round(($sacksCount * $unitWeight) / 1000, 3),
                ];
            });
    }
}
