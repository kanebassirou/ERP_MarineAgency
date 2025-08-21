<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'nom_produit',
        'description',
        'categorie',
        'unite',
        'quantite_actuelle',
        'quantite_min',
        'quantite_max',
        'prix_unitaire',
        'prix_achat',
        'fournisseur',
        'emplacement',
        'date_expiration',
        'statut'
    ];

    protected $casts = [
        'date_expiration' => 'date',
        'prix_unitaire' => 'decimal:2',
        'prix_achat' => 'decimal:2',
    ];

    // Accesseur pour le statut du stock
    public function getStatutStockAttribute()
    {
        if ($this->quantite_actuelle == 0) {
            return 'rupture';
        } elseif ($this->quantite_actuelle <= $this->quantite_min) {
            return 'stock_faible';
        }
        return 'normal';
    }

    // Vérifier si le produit est bientôt expiré
    public function getBientotExpireAttribute()
    {
        if (!$this->date_expiration) {
            return false;
        }

        return $this->date_expiration->diffInDays(now()) <= 30;
    }

    // Calculer la valeur totale du stock
    public function getValeurTotaleAttribute()
    {
        return $this->quantite_actuelle * $this->prix_unitaire;
    }

    // Relation avec les mouvements
    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    // Obtenir les derniers mouvements
    public function derniersMovements($limit = 5)
    {
        return $this->mouvements()
                    ->with('user')
                    ->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
    }
}
