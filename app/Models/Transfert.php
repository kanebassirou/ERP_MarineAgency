<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Transfert extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'type',
        'categorie',
        'montant',
        'commission',
        'numero',
        'solde',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:2',
        'commission' => 'decimal:2',
        'solde' => 'decimal:2',
    ];

    public function scopeForDay(Builder $query, $date): Builder
    {
        return $query->whereDate('date', $date);
    }

    public function scopeBetween(Builder $query, $start, $end): Builder
    {
        return $query->whereBetween('date', [$start, $end]);
    }
}
