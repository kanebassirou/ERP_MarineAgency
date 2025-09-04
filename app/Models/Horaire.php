<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Horaire
 * 
 * @package App\Models
 * @property int $id
 * @property int $navire_id
 * @property string $date
 * @property string $time
 * @property string $type
 * @property string $description
 * @property string|null $location
 * @property string|null $remarks
 * @property string $status
 * @property float|null $estimated_duration
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Navire $navire
 */
class Horaire extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'horaires';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'navire_id',
        'date',
        'time',
        'type',
        'description',
        'location',
        'remarks',
        'status',
        'estimated_duration',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'estimated_duration' => 'decimal:2',
    ];

    /**
     * Get the operation types available.
     *
     * @return array<string, string>
     */
    public static function getOperationTypes(): array
    {
        return [
            'arrivee' => 'Arrivée',
            'depart' => 'Départ',
            'chargement' => 'Chargement',
            'dechargement' => 'Déchargement',
            'maintenance' => 'Maintenance',
            'douane' => 'Douane',
            'pilotage' => 'Pilotage',
        ];
    }

    /**
     * Get the available statuses.
     *
     * @return array<string, string>
     */
    public static function getStatuses(): array
    {
        return [
            'planned' => 'Planifié',
            'in_progress' => 'En cours',
            'completed' => 'Terminé',
            'cancelled' => 'Annulé',
        ];
    }

    /**
     * Get the navire (ship) that this schedule belongs to.
     *
     * @return BelongsTo
     */
    public function navire(): BelongsTo
    {
        return $this->belongsTo(Navire::class);
    }

    /**
     * Get the formatted operation type.
     *
     * @return string
     */
    public function getFormattedTypeAttribute(): string
    {
        $types = self::getOperationTypes();
        return $types[$this->type] ?? $this->type;
    }

    /**
     * Get the formatted status.
     *
     * @return string
     */
    public function getFormattedStatusAttribute(): string
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get the full schedule datetime as a formatted string.
     *
     * @return string
     */
    public function getFormattedDateTimeAttribute(): string
    {
        return \Carbon\Carbon::parse($this->date)->format('d/m/Y') . ' à ' . $this->time;
    }

    /**
     * Get the schedule as a Carbon datetime instance.
     *
     * @return \Carbon\Carbon
     */
    public function getScheduleDateTime(): \Carbon\Carbon
    {
        // Ensure we have just the date part
        $dateString = $this->date instanceof \Carbon\Carbon 
            ? $this->date->format('Y-m-d') 
            : $this->date;
        
        // Ensure we have just the time part
        $timeString = is_string($this->time) ? $this->time : '00:00:00';
        
        // Combine and parse
        return \Carbon\Carbon::parse($dateString . ' ' . $timeString);
    }

    /**
     * Check if the schedule is in the past.
     *
     * @return bool
     */
    public function isPast(): bool
    {
        return $this->getScheduleDateTime()->isPast();
    }

    /**
     * Check if the schedule is today.
     *
     * @return bool
     */
    public function isToday(): bool
    {
        return \Carbon\Carbon::parse($this->date)->isToday();
    }

    /**
     * Scope query to filter by date range.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $startDate
     * @param string $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDateRange($query, string $startDate, string $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope query to filter by operation type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope query to filter by status.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope query to get today's schedules.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    /**
     * Scope query to get upcoming schedules.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', today());
    }

    /**
     * Scope query ordered by date and time.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $direction
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrderedByDateTime($query, string $direction = 'asc')
    {
        return $query->orderBy('date', $direction)->orderBy('time', $direction);
    }
}
