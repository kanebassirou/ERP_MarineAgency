<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pourboire extends Model
{
    use HasFactory;

    protected $fillable = [
        'intitule',
        'facture_id',
        'client_id',
        'client',
        'personne',
        'type',
        'valeur',
        'montant',
        'devise',
        'categorie',
        'statut',
    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

    public function clientUser()
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}
