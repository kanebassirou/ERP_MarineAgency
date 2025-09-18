<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Achat extends Model
{
    protected $fillable = [
        'numero',
        'fournisseur_id',
        'statut',
        'date_validite',
        'date_demande',
        'notes'
    ];

    protected $casts = [
        'date_validite' => 'date',
        'date_demande' => 'date'
    ];

    /**
     * Relation avec le fournisseur
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class);
    }

    /**
     * Relation avec les services d'achat (many-to-many)
     * CORRIGÉ: utilisation du bon nom de table pivot 'achat_service'
     */
    public function servicesAchat(): BelongsToMany
    {
        return $this->belongsToMany(ServiceAchat::class, 'achat_service')
                    ->withPivot(['quantite', 'prix_unitaire', 'total_ht', 'tva', 'total_ttc'])
                    ->withTimestamps();
    }

    /**
     * Relation avec la facture (one-to-one)
     */
    public function facture(): HasOne
    {
        return $this->hasOne(Facture::class);
    }

    /**
     * Générer automatiquement un numéro unique
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($achat) {
            if (!$achat->numero) {
                $achat->numero = 'ACH-' . date('Y') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Calculer le montant total de l'achat
     */
    public function getMontantTotal()
    {
        return $this->servicesAchat->sum('pivot.total_ttc');
    }

    /**
     * Calculer le montant HT total
     */
    public function getMontantHT()
    {
        return $this->servicesAchat->sum('pivot.total_ht');
    }

    /**
     * Calculer la TVA totale
     */
    public function getMontantTVA()
    {
        return $this->servicesAchat->sum('pivot.tva');
    }

    /**
     * Vérifier si l'achat peut être facturé
     */
    public function peutEtreFacture(): bool
    {
        return $this->statut === 'Validé' && !$this->facture;
    }

    /**
     * Scopes utiles
     */
    public function scopeValide($query)
    {
        return $query->where('statut', 'Validé');
    }


    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'En attente');
    }

    public function scopeSansFacture($query)
    {
        return $query->doesntHave('facture');
    }
}