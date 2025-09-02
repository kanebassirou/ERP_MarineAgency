<?php
// app/Models/Employe.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $table = 'employes';

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'poste', 'departement',
        'date_embauche', 'salaire', 'numero_employe', 'actif'
    ];

    protected $casts = [
        'date_embauche' => 'date',
        'salaire' => 'decimal:2',
        'actif' => 'boolean',
    ];

    public function notesFrais()
    {
        return $this->hasMany(NoteFrais::class, 'employe_id');
    }

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public static function genererNumeroEmploye()
    {
        $dernier = self::latest('id')->first();
        $numero = $dernier ? $dernier->id + 1 : 1;
        return 'EMP' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }
}
