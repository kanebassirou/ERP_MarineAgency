<?php
// app/Models/TypeDepense.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeDepense extends Model
{
    use HasFactory;

    protected $table = 'types_depenses';

    protected $fillable = [
        'nom', 'description', 'avec_tva_obligatoire', 'taux_tva_defaut',
        'plafond_montant', 'justificatif_obligatoire', 'actif'
    ];

    protected $casts = [
        'avec_tva_obligatoire' => 'boolean',
        'justificatif_obligatoire' => 'boolean',
        'actif' => 'boolean',
        'taux_tva_defaut' => 'decimal:2',
        'plafond_montant' => 'decimal:2',
    ];

    public function depenses()
    {
        return $this->hasMany(Depense::class, 'type_depense_id');
    }

    public function notesFrais()
    {
        return $this->hasManyThrough(NoteFrais::class, Depense::class, 'type_depense_id', 'id', 'id', 'note_frais_id');
    }
}