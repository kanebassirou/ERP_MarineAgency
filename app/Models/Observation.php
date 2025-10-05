<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Observation
 * 
 * @package App\Models
 * @property int $id
 * @property int $navire_id
 * @property string $entry_date
 * @property string $time
 * @property string $type
 * @property string $title
 * @property string $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Navire $navire
 */
class Observation extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'observations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'navire_id',
        'entry_date',
        'time',
        'type',
        'title',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'entry_date' => 'date',
    ];

    /**
     * Get the available observation/remark types.
     *
     * @return array<string, string>
     */
    public static function getTypes(): array
    {
        return [
            'observation' => 'Observation',
            'remark' => 'Remarque Opérationnelle',
        ];
    }

    /**
     * Get the navire that owns the observation.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function navire(): BelongsTo
    {
        return $this->belongsTo(Navire::class);
    }

    /**
     * Get the formatted entry date and time.
     *
     * @return string
     */
    public function getFormattedDateTimeAttribute(): string
    {
        $date = $this->entry_date instanceof \Carbon\Carbon
            ? $this->entry_date
            : \Carbon\Carbon::parse($this->entry_date);

        return $date->format('d/m/Y') . ' à ' . $this->time;
    }

    /**
     * Get the type label.
     *
     * @return string
     */
    public function getTypeLabelAttribute(): string
    {
        return self::getTypes()[$this->type] ?? $this->type;
    }

    /**
     * Scope query to filter by observation type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope query to filter by navire.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $navireId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByNavire($query, int $navireId)
    {
        return $query->where('navire_id', $navireId);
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
        return $query->whereBetween('entry_date', [$startDate, $endDate]);
    }

    /**
     * Scope query to filter by entry date.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $date
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByDate($query, string $date)
    {
        return $query->whereDate('entry_date', $date);
    }

    /**
     * Scope query to get observations only.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeObservations($query)
    {
        return $query->where('type', 'observation');
    }

    /**
     * Scope query to get remarks only.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRemarks($query)
    {
        return $query->where('type', 'remark');
    }

    /**
     * Order by entry date and time.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $direction
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrderByDateTime($query, string $direction = 'asc')
    {
        return $query->orderBy('entry_date', $direction)->orderBy('time', $direction);
    }
}
