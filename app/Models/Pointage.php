<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pointage extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'date', 'heure_arrivee', 'heure_depart', 'duree_minutes', 'source', 'note'
    ];

    protected $casts = [
        'date' => 'date',
        'heure_arrivee' => 'string',
        'heure_depart' => 'string',
        'duree_minutes' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getDureeHumaineAttribute(): ?string
    {
        if (!$this->duree_minutes) return null;
        $h = intdiv($this->duree_minutes, 60);
        $m = $this->duree_minutes % 60;
        return sprintf('%02dh%02d', $h, $m);
    }

    public function scopeMonth($query, Carbon|string $month)
    {
        $m = $month instanceof Carbon ? $month : Carbon::parse($month);
        $dateCol = self::dateColumn();
        return $query->whereBetween($dateCol, [
            $m->copy()->startOfMonth()->toDateString(),
            $m->copy()->endOfMonth()->toDateString(),
        ]);
    }

    public static function dateColumn(): string
    {
        if (Schema::hasTable('pointages')) {
            if (Schema::hasColumn('pointages', 'date')) return 'date';
            if (Schema::hasColumn('pointages', 'date_pointage')) return 'date_pointage';
        }
        return 'created_at';
    }

    public function getDateDisplayAttribute(): ?string
    {
        $col = self::dateColumn();
        $val = $this->{$col} ?? null;
        if (!$val) return null;
        try {
            return Carbon::parse($val)->format('Y-m-d');
        } catch (\Throwable $e) {
            return (string)$val;
        }
    }
}
