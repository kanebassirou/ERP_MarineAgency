<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class BonDeCommande extends Model
{
    protected $table = 'bons_de_commande';

    protected $fillable = [
        'numero',
        'fournisseur',
        'description',
        'date_commande',
        'date_livraison_prevue',
        'montant_total',
        'statut',
        'notes',
        'user_id'
    ];

    protected $casts = [
        'date_commande' => 'date',
        'date_livraison_prevue' => 'date',
        'montant_total' => 'decimal:2'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accesseurs
    public function getStatutLabelAttribute()
    {
        $labels = [
            'en_attente' => 'En attente',
            'valide' => 'Validé',
            'expedie' => 'Expédié',
            'livre' => 'Livré',
            'annule' => 'Annulé'
        ];

        return $labels[$this->statut] ?? $this->statut;
    }

    public function getStatutColorAttribute()
    {
        $colors = [
            'en_attente' => 'warning',
            'valide' => 'info',
            'expedie' => 'primary',
            'livre' => 'success',
            'annule' => 'danger'
        ];

        return $colors[$this->statut] ?? 'secondary';
    }

    public function getDelaiLivraisonAttribute()
    {
        if (!$this->date_livraison_prevue) {
            return null;
        }

        $now = Carbon::now();
        $dateLivraison = $this->date_livraison_prevue;

        if ($dateLivraison->isPast()) {
            return 'En retard de ' . $dateLivraison->diffInDays($now) . ' jour(s)';
        }

        return 'Dans ' . $now->diffInDays($dateLivraison) . ' jour(s)';
    }

    // Génération automatique du numéro
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($bonDeCommande) {
            if (!$bonDeCommande->numero) {
                $bonDeCommande->numero = 'BC-' . date('Y') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
