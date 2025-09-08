<?php
// app/Models/Tache.php (Version corrigée)

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'statut',
        'priorite',
        'date_echeance',
        'date_assignation',
        'date_demarrage',
        'date_completion',
        'commentaires',
        'employe_id',
        'assigneur_id'
    ];

    protected $casts = [
        'date_echeance' => 'date',
        'date_assignation' => 'datetime',
        'date_demarrage' => 'datetime',
        'date_completion' => 'datetime',
    ];

    // Relations
    public function employe()
    {
        return $this->belongsTo(Employee::class);
    }

    public function assigneur()
    {
        return $this->belongsTo(User::class, 'assigneur_id');
    }

    // CORRECTION: Utiliser NotificationTache (pas Notification)
    public function notifications()
    {
        return $this->hasMany(NotificationTache::class, 'tache_id');
    }

    // Accesseurs
    public function getPrioriteColorAttribute()
    {
        return match($this->priorite) {
            'basse' => 'success',
            'normale' => 'primary',
            'haute' => 'warning',
            'urgente' => 'danger',
            default => 'primary',
        };
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'en_attente' => 'secondary',
            'en_cours' => 'warning',
            'terminee' => 'success',
            default => 'secondary',
        };
    }

    public function getStatutTextAttribute()
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'terminee' => 'Terminée',
            default => $this->statut,
        };
    }

    // Scopes
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeEnCours($query)
    {
        return $query->where('statut', 'en_cours');
    }

    public function scopeTerminee($query)
    {
        return $query->where('statut', 'terminee');
    }

    public function scopeParEmploye($query, $employeId)
    {
        return $query->where('employe_id', $employeId);
    }

    public function scopeParAssigneur($query, $userId)
    {
        return $query->where('assigneur_id', $userId);
    }
}