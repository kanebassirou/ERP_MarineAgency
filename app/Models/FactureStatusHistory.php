<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactureStatusHistory extends Model
{
    use HasFactory;

    protected $table = 'facture_status_history';

    protected $fillable = [
        'facture_id',
        'statut_precedent',
        'statut_nouveau',
        'user_id',
        'commentaire',
        'montant_paiement',
        'methode_paiement',
        'metadata'
    ];

    protected $casts = [
        'montant_paiement' => 'decimal:2',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relation avec la facture
     */
    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class);
    }

    /**
     * Relation avec l'utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Créer une entrée d'historique
     */
    public static function enregistrer(
        Facture $facture,
        string $statutPrecedent = null,
        string $statutNouveau,
        ?int $userId = null,
        string $commentaire = null,
        ?float $montantPaiement = null,
        string $methodePaiement = null,
        array $metadata = []
    ): self {
        return static::create([
            'facture_id' => $facture->id,
            'statut_precedent' => $statutPrecedent,
            'statut_nouveau' => $statutNouveau,
            'user_id' => $userId ?? auth()->id(),
            'commentaire' => $commentaire,
            'montant_paiement' => $montantPaiement,
            'methode_paiement' => $methodePaiement,
            'metadata' => $metadata
        ]);
    }
}
