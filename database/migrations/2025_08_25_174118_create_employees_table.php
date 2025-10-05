<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique()->nullable();
            $table->string('telephone')->nullable();
            $table->date('date_naissance')->nullable();
            $table->date('date_arrivee');
            $table->date('date_depart')->nullable();
            $table->decimal('salaire_base', 12, 2)->default(0);
            $table->boolean('statut')->default(true);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
     // Relations pour l'agenda
     public function tachesAssignees()
    {
        return $this->hasMany(Tache::class, 'employe_id');
    }

    public function tachesCreees()
    {
        return $this->hasMany(Tache::class, 'assigneur_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'destinataire_id');
    }

    // Scopes pour l'agenda
    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Méthodes pour l'agenda
    public function getTachesEnAttente()
    {
        return $this->tachesAssignees()->enAttente();
    }

    public function getTachesEnCours()
    {
        return $this->tachesAssignees()->enCours();
    }

    public function getTachesTerminees()
    {
        return $this->tachesAssignees()->terminee();
    }

    public function getNotificationsNonLues()
    {
        return $this->notifications()->nonLues();
    }

    public function getNombreNotificationsNonLues()
    {
        return $this->getNotificationsNonLues()->count();
    }

};
