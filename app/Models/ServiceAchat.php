<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceAchat extends Model
{
    use HasFactory;

    protected $table = 'services_achat';

    protected $fillable = [
        'fournisseur_id',
        'produit_service',
        'quantite',
        'prix_unitaire',
        'tva',
        'remise',
        'montant',
        'description',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'tva' => 'decimal:2',
        'remise' => 'decimal:2',
        'montant' => 'decimal:2',
        'quantite' => 'integer',
    ];

    /**
     * Relation avec le fournisseur
     */
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    /**
     * Calculer le montant automatiquement
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($serviceAchat) {
            $serviceAchat->calculateMontant();
        });

        static::updating(function ($serviceAchat) {
            $serviceAchat->calculateMontant();
        });
    }

    /**
     * Calcul du montant TTC
     */
    public function calculateMontant()
    {
        $totalHT = $this->quantite * $this->prix_unitaire;
        $montantRemise = $totalHT * ($this->remise / 100);
        $baseTVA = $totalHT - $montantRemise;
        $montantTVA = $baseTVA * ($this->tva / 100);
        $this->montant = $baseTVA + $montantTVA;
    }

    /**
     * Accessor pour formater le prix unitaire
     */
    public function getPrixUnitaireFormatteAttribute()
    {
        return number_format($this->prix_unitaire, 2, ',', ' ') . ' FCFA';
    }

    /**
     * Accessor pour formater le montant
     */
    public function getMontantFormatteAttribute()
    {
        return number_format($this->montant, 2, ',', ' ') . ' FCFA';
    }
}