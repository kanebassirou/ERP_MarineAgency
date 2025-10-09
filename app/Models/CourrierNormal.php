<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourrierNormal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference',
        'user_id',
        'template_id',
        'destinataire_nom',
        'destinataire_email',
        'destinataire_telephone',
        'destinataire_adresse',
        'objet',
        'contenu',
        'piece_jointe',
        'statut',
        'date_envoi'
    ];

    protected $casts = [
        'date_envoi' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($courrier) {
            if (empty($courrier->reference)) {
                $courrier->reference = 'CN-' . date('Y') . '-' . str_pad(
                    static::whereYear('created_at', date('Y'))->count() + 1,
                    4,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(CourrierTemplate::class, 'template_id');
    }

    public function scopeBrouillon($query)
    {
        return $query->where('statut', 'brouillon');
    }

    public function scopeEnvoye($query)
    {
        return $query->where('statut', 'envoye');
    }

    public function scopeArchive($query)
    {
        return $query->where('statut', 'archive');
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'brouillon' => '<span class="badge bg-warning"><i class="bi bi-pencil me-1"></i>Brouillon</span>',
            'envoye' => '<span class="badge bg-success"><i class="bi bi-send-check me-1"></i>Envoyé</span>',
            'archive' => '<span class="badge bg-secondary"><i class="bi bi-archive me-1"></i>Archivé</span>',
        ];

        return $badges[$this->statut] ?? '<span class="badge bg-secondary">Inconnu</span>';
    }

    public function isPieceJointePresent()
    {
        return !empty($this->piece_jointe) && \Storage::disk('public')->exists($this->piece_jointe);
    }
}