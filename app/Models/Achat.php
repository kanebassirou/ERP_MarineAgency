<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Achat extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero',
        'fournisseur_id',
        'fournisseur', // nom du produit
        'montant',
        'devise',
        'date',
        'statut',
        'description',
        'telephone',
        'email',
        'quantite',
        'prix_unitaire',
        'total_ht',
        'tva',
        'total_ttc'
    ];

    protected $casts = [
        'date' => 'date',
        'montant' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'total_ht' => 'decimal:2',
        'tva' => 'decimal:2',
        'total_ttc' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec le fournisseur
     */
    public function fournisseur(): BelongsTo
    {
        return $this->belongsTo(Fournisseur::class, 'fournisseur_id');
    }

    /**
     * Relation avec la facture
     */
    public function facture(): HasOne
    {
        return $this->hasOne(Facture::class);
    }

    /**
     * Règles de validation
     */
    public static function rules(): array
    {
        return [
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'produit' => 'required|string|max:255', // nom du produit (sera mappé vers 'fournisseur')
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|in:FCFA,EUR,USD',
            'date_demande' => 'required|date', // sera mappé vers 'date'
            'statut' => 'nullable|string|in:En attente,Validé,Annulé',
            'description' => 'nullable|string',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'quantite' => 'nullable|integer|min:1',
            'prix_unitaire' => 'nullable|numeric|min:0',
            'tva' => 'nullable|numeric|min:0|max:100',
        ];
    }

    /**
     * Accesseur pour le numéro de demande
     */
    public function getNumeroDemandeAttribute()
    {
        return $this->numero;
    }

    /**
     * Accesseur pour la date de demande
     */
    public function getDateDemandeAttribute()
    {
        return $this->date;
    }

    /**
     * Accesseur pour le produit
     */
    public function getProduitAttribute()
    {
        return $this->fournisseur; // la colonne 'fournisseur' contient le nom du produit
    }

    /**
     * Accesseur pour le nom du produit (plus clair)
     */
    public function getNomProduitAttribute()
    {
        return $this->fournisseur; // la colonne 'fournisseur' contient le nom du produit
    }

    /**
     * Calculer les totaux
     */
    public function calculerTotaux()
    {
        if ($this->quantite && $this->prix_unitaire) {
            $this->total_ht = $this->quantite * $this->prix_unitaire;
            $this->total_ttc = $this->total_ht * (1 + ($this->tva ?? 0) / 100);
        }
    }
}
