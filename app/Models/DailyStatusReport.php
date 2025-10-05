<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyStatusReport extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'daily_status_reports';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'navire_id',
        'report_date',
        'previous_cumulative_sacks',
        'previous_cumulative_weight',
        'total_discharged_sacks',
        'total_discharged_weight',
        'total_remaining_sacks',
        'total_remaining_weight',
        'new_cumulative_sacks',
        'new_cumulative_weight',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'report_date' => 'date',
        'previous_cumulative_weight' => 'decimal:3',
        'total_discharged_weight' => 'decimal:3',
        'total_remaining_weight' => 'decimal:3',
        'new_cumulative_weight' => 'decimal:3',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the navire that owns the daily status report.
     */
    public function navire(): BelongsTo
    {
        return $this->belongsTo(Navire::class);
    }

    /**
     * Get the details for the daily status report.
     */
    public function details(): HasMany
    {
        return $this->hasMany(DailyStatusDetail::class);
    }

    /**
     * Get discharged details only.
     */
    public function dischargedDetails(): HasMany
    {
        return $this->hasMany(DailyStatusDetail::class)->where('category', 'discharged');
    }

    /**
     * Get remaining details only.
     */
    public function remainingDetails(): HasMany
    {
        return $this->hasMany(DailyStatusDetail::class)->where('category', 'remaining');
    }

    /**
     * Scope to filter by navire.
     */
    public function scopeForNavire($query, $navireId)
    {
        return $query->where('navire_id', $navireId);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate = null)
    {
        if ($endDate) {
            return $query->whereBetween('report_date', [$startDate, $endDate]);
        }

        return $query->whereDate('report_date', $startDate);
    }

    /**
     * Scope to get reports in chronological order.
     */
    public function scopeChronological($query)
    {
        return $query->orderBy('report_date', 'desc');
    }

    /**
     * Get available bag types from all details.
     */
    public static function getAvailableBagTypes(): array
    {
        return [
            '25' => '25 kg',
            '50' => '50 kg',
            'other' => 'Autre',
        ];
    }

    /**
     * Calculate and update totals based on details.
     * This method will be implemented when we add business logic.
     */
    public function calculateTotals(): void
    {
        // TODO: Implement calculation logic
        // This will sum up all discharged and remaining details
        // and update the total fields
    }

    /**
     * Get the previous report for the same navire.
     */
    public function getPreviousReport()
    {
        return self::where('navire_id', $this->navire_id)
            ->where('report_date', '<', $this->report_date)
            ->orderBy('report_date', 'desc')
            ->first();
    }

    /**
     * Get the next report for the same navire.
     */
    public function getNextReport()
    {
        return self::where('navire_id', $this->navire_id)
            ->where('report_date', '>', $this->report_date)
            ->orderBy('report_date', 'asc')
            ->first();
    }

    /**
     * Check if this is the latest report for the navire.
     */
    public function isLatestReport(): bool
    {
        return !$this->getNextReport();
    }

    /**
     * Format weight for display.
     */
    public function getFormattedWeightAttribute($field): string
    {
        $value = $this->attributes[$field] ?? 0;
        return number_format((float) $value, 3, '.', ',') . ' MT';
    }

    /**
     * Format sacks count for display.
     */
    public function getFormattedSacksAttribute($field): string
    {
        $value = $this->attributes[$field] ?? 0;
        return number_format($value, 0, '.', ',') . ' sacs';
    }
}
