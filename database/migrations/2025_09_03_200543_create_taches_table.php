<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('taches', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'terminee'])->default('en_attente');
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');
            $table->date('date_echeance')->nullable();
            $table->datetime('date_assignation')->nullable();
            $table->datetime('date_demarrage')->nullable();
            $table->datetime('date_completion')->nullable();
            $table->text('commentaires')->nullable();
            
            // Relations - CORRIGÉ : les deux pointent vers users
            $table->unsignedBigInteger('employe_id'); // User qui reçoit la tâche
            $table->unsignedBigInteger('assigneur_id'); // User qui assigne la tâche
            
            // Foreign keys - CORRIGÉ : les deux vers users
            $table->foreign('employe_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('assigneur_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index(['statut', 'created_at']);
            $table->index(['employe_id', 'statut']);
            $table->index('date_echeance');
        });
    }

    public function down()
    {
        Schema::dropIfExists('taches');
    }
};