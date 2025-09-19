<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyStatusDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'daily_status_details';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'daily_status_report_id',
        'category',
        'bag_type',
        'unit_weight',
        'sacks_count',
        'total_weight',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'unit_weight' => 'decimal:3',
        'total_weight' => 'decimal:3',
        'sacks_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the daily status report that owns the detail.
     */
    public function dailyStatusReport(): BelongsTo
    {
        return $this->belongsTo(DailyStatusReport::class);
    }

    /**
     * Scope to filter by category.
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to filter discharged items.
     */
    public function scopeDischarged($query)
    {
        return $query->where('category', 'discharged');
    }

    /**
     * Scope to filter remaining items.
     */
    public function scopeRemaining($query)
    {
        return $query->where('category', 'remaining');
    }

    /**
     * Scope to filter by bag type.
     */
    public function scopeByBagType($query, string $bagType)
    {
        return $query->where('bag_type', $bagType);
    }

    /**
     * Get available categories.
     */
    public static function getCategories(): array
    {
        return [
            'discharged' => 'Déchargé dans les dernières 24h',
            'remaining' => 'Restant à bord (ROB)',
        ];
    }

    /**
     * Get available bag types.
     */
    public static function getBagTypes(): array
    {
        return [
            '25' => '25 kg',
            '50' => '50 kg',
            'other' => 'Autre',
        ];
    }

    /**
     * Calculate total weight based on sacks count and unit weight.
     */
    public function calculateTotalWeight(): float
    {
        return (float) $this->sacks_count * (float) $this->unit_weight / 1000; // Convert to MT
    }

    /**
     * Auto-calculate total weight before saving.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($detail) {
            if ($detail->sacks_count && $detail->unit_weight) {
                $detail->total_weight = $detail->calculateTotalWeight();
            }
        });
    }

    /**
     * Get formatted unit weight for display.
     */
    public function getFormattedUnitWeightAttribute(): string
    {
        return number_format((float) $this->unit_weight, 3, '.', ',') . ' kg';
    }

    /**
     * Get formatted total weight for display.
     */
    public function getFormattedTotalWeightAttribute(): string
    {
        return number_format((float) $this->total_weight, 3, '.', ',') . ' MT';
    }

    /**
     * Get formatted sacks count for display.
     */
    public function getFormattedSacksCountAttribute(): string
    {
        return number_format($this->sacks_count, 0, '.', ',') . ' sacs';
    }

    /**
     * Get bag type label for display.
     */
    public function getBagTypeLabelAttribute(): string
    {
        $types = self::getBagTypes();
        return $types[$this->bag_type] ?? $this->bag_type;
    }

    /**
     * Get category label for display.
     */
    public function getCategoryLabelAttribute(): string
    {
        $categories = self::getCategories();
        return $categories[$this->category] ?? $this->category;
    }
}
