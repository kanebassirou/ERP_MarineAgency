<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonSortieItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'bon_sortie_id',
        'code_article',
        'designation',
        'unite',
        'quantite',
    ];

    public function bonSortie()
    {
        return $this->belongsTo(BonSortie::class);
    }
}
