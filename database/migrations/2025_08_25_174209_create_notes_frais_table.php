<?php
// database/migrations/2024_01_01_000003_create_notes_frais_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notes_frais', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->date('date');
            // CORRECTION: référence vers la table users au lieu d'employees
            $table->foreignId('employe_id')->constrained('users')->onDelete('cascade');
            $table->text('objet')->nullable(); // Objet général de la note
            $table->text('description')->nullable();
        
            
            // Statut et workflow
            $table->enum('statut', ['brouillon', 'soumise', 'validee', 'refusee', 'remboursee'])
                  ->default('brouillon');
            
            // Dates importantes
            $table->timestamp('date_soumission')->nullable();
            $table->timestamp('date_validation')->nullable();
            $table->timestamp('date_remboursement')->nullable();
            
            // Utilisateurs impliqués
            $table->unsignedBigInteger('createur_id')->nullable();

            $table->foreignId('validateur_id')->nullable()->constrained('users');
            
            
            // Commentaires
            $table->text('motif_refus')->nullable();
            $table->text('commentaire_validation')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notes_frais');
    }
};