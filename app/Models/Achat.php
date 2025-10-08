<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Achat extends Model
{
    use HasFactory;

    protected $fillable = [
        'fournisseur_id',
        'numero',
        'statut',
        'particulier_entreprise',
        'entreprise_site_url',
        'entreprise_reference',
        'entreprise_numero_tva',
        'date_validite',
    ];

    protected $casts = [
        'date_validite' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function servicesAchat()
    {
        return $this->belongsToMany(ServiceAchat::class, 'achat_service')
            ->withPivot('quantite', 'prix_unitaire', 'total_ht', 'tva', 'total_ttc')
            ->withTimestamps();
    }

    // Nouvelle relation avec FactureAchat
    public function factureAchat()
    {
        return $this->hasOne(FactureAchat::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Utilitaires
    |--------------------------------------------------------------------------
    */
    public function generateNumero()
    {
        $year = date('Y');
        $month = date('m');
        $lastAchat = static::whereYear('created_at', $year)
                          ->whereMonth('created_at', $month)
                          ->latest('id')
                          ->first();

        $number = $lastAchat ? (int) substr($lastAchat->numero, -3) + 1 : 1;

        return sprintf('ACH%s%s%03d', $year, $month, $number);
    }

    public function isExpired()
    {
        return $this->date_validite && $this->date_validite < Carbon::now();
    }

    public function canBeValidated()
    {
        return $this->statut === 'En attente' && !$this->isExpired();
    }

    public function canBeCanceled()
    {
        return in_array($this->statut, ['En attente', 'Validé']);
    }

    public function getMontantTotal()
    {
        return $this->servicesAchat->sum(function ($service) {
            return $service->pivot->total_ttc;
        });
    }

    // Nouvelle méthode pour vérifier si une facture existe
    public function hasFacture()
    {
        return $this->factureAchat()->exists();
    }

    // Nouvelle méthode pour vérifier si on peut créer une facture
    public function canCreateFacture()
    {
        return $this->statut === 'Validé' && !$this->hasFacture();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($achat) {
            if (empty($achat->numero)) {
                $achat->numero = $achat->generateNumero();
            }
        });
    }
}
