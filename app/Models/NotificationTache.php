<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTache extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'titre',
        'message',
        'lu',
        'lu_le',
        'destinataire_id',
        'tache_id'
    ];

    protected $casts = [
        'lu' => 'boolean',
        'lu_le' => 'datetime',
    ];

    // Relations
    public function destinataire()
    {
        return $this->belongsTo(Employee::class, 'destinataire_id');
    }

    public function tache()
    {
        return $this->belongsTo(Tache::class);
    }

    // Scopes
    public function scopeNonLues($query)
    {
        return $query->where('lu', false);
    }

    public function scopeParDestinataire($query, $employeId)
    {
        return $query->where('destinataire_id', $employeId);
    }

    // Méthodes
    public function marquerCommeLue()
    {
        $this->update([
            'lu' => true,
            'lu_le' => now()
        ]);
    }
}