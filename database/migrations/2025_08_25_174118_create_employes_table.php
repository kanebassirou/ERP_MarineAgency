<?php
// database/migrations/2024_01_01_000001_create_employes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
          Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->string('poste')->nullable();
            $table->string('departement')->nullable();
            $table->date('date_embauche')->nullable();
            $table->decimal('salaire', 10, 2)->nullable();
            $table->string('numero_employe')->unique();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employes');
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