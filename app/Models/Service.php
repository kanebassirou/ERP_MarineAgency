<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'produit_service',
        'quantite',
        'prix_unitaire',
        'tva',
        'remise',
        'montant',
        'description'
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'tva' => 'decimal:2',
        'remise' => 'decimal:2',
        'montant' => 'decimal:2',
    ];

    public function devis(): HasMany
    {
        return $this->hasMany(Devis::class);
    }

     public function factures()
    {
        return $this->hasMany(Facture::class);
    }

    /**
     * Relation many-to-many inverse vers les devis
     */
    public function devises(): BelongsToMany
    {
        return $this->belongsToMany(Devis::class, 'devis_service')
                    ->withPivot(['quantite', 'prix'])
                    ->withTimestamps();
    }
    /**
     * Calcule automatiquement le montant TTC
     */
    public static function calculerMontant($quantite, $prix_unitaire, $tva = 0, $remise = 0)
    {
        $totalHT = $quantite * $prix_unitaire;
        $montantRemise = $totalHT * ($remise / 100);
        $baseTVA = $totalHT - $montantRemise;
        $montantTVA = $baseTVA * ($tva / 100);
        $totalTTC = $baseTVA + $montantTVA;

        return round($totalTTC, 2);
    }

    /**
     * Mutateur pour calculer automatiquement le montant
     */
    protected static function booted()
    {
        static::creating(function ($service) {
            $service->montant = self::calculerMontant(
                $service->quantite,
                $service->prix_unitaire,
                $service->tva ?? 0,
                $service->remise ?? 0
            );
        });

        static::updating(function ($service) {
            $service->montant = self::calculerMontant(
                $service->quantite,
                $service->prix_unitaire,
                $service->tva ?? 0,
                $service->remise ?? 0
            );
        });
    }
}
