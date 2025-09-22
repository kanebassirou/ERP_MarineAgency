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

    // Relations - CORRIGÉ : utiliser User au lieu d'Employee
    public function destinataire()
    {
        return $this->belongsTo(User::class, 'destinataire_id'); // Changé Employee -> User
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

    public function scopeParDestinataire($query, $userId)
    {
        return $query->where('destinataire_id', $userId); // Changé $employeId -> $userId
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