<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'matricule',
        'prenom',
        'name',
        'email',
        'password',
        'phone',
        'address',
        'date_naissance',
        'date_arrivee',
        'date_depart',
        'salaire_base',
        'statut',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_naissance'   => 'date',
        'date_arrivee'     => 'date',
        'date_depart'      => 'date',
        'statut'           => 'boolean',
    ];

    // Relations existantes
    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function salaryAdvances()
    {
        return $this->hasMany(SalaryAdvance::class);
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    // NOUVELLES RELATIONS pour les notes de frais
    public function notesFrais()
    {
        return $this->hasMany(NoteFrais::class, 'employe_id');
    }

    public function notificationNoteFrais()
    {
        return $this->hasMany(NotificationNoteFrais::class, 'utilisateur_id');
    }

    // NOUVEL ACCESSEUR pour remplacer celui d'Employee
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->name;
    }

    // NOUVEL ACCESSEUR pour le poste (vous pouvez ajouter un champ poste si nécessaire)
    public function getPosteAttribute()
    {
        // Si vous avez un champ poste dans la table users, utilisez-le
        // Sinon, retournez une valeur par défaut ou basée sur un rôle
        return $this->attributes['poste'] ?? 'Employé';
    }

    // Méthodes utiles pour les notes de frais
    public function isActive()
    {
        return $this->statut;
    }

    public function scopeActifs($query)
    {
        return $query->where('statut', true);
    }

    public function tachesAssignees()
{
    return $this->hasMany(Tache::class, 'employe_id');
}

public function tachesCreees()
{
    return $this->hasMany(Tache::class, 'assigneur_id');
}

}
