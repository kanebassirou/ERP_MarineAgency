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
        Schema::create('documents_officiels', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['attestation', 'certificat'])->default('attestation');
            $table->string('numero_document')->unique(); // Auto-généré
            $table->string('objet'); // Objet du document
            
            // Informations du bénéficiaire
            $table->unsignedBigInteger('employee_id')->nullable(); // Si lié à un employé
            $table->string('nom_beneficiaire');
            $table->string('prenom_beneficiaire');
            $table->date('date_naissance_beneficiaire')->nullable();
            $table->string('poste_beneficiaire')->nullable();
            $table->string('matricule_beneficiaire')->nullable();
            
            // Contenu du document
            $table->text('contenu'); // Texte personnalisé
            $table->date('date_debut')->nullable(); // Pour stages, formations, etc.
            $table->date('date_fin')->nullable();
            
            // Informations de signature
            $table->string('lieu')->default('Dakar');
            $table->string('responsable')->nullable(); // Nom du signataire
            $table->string('poste_responsable')->nullable(); // Poste du signataire
            
            // Fichier généré
            $table->string('fichier')->nullable(); // Chemin vers le PDF
            
            // Métadonnées
            $table->unsignedBigInteger('created_by'); // Utilisateur qui a créé
            $table->date('date_emission')->default(now());
            $table->enum('statut', ['brouillon', 'finalise', 'envoye'])->default('brouillon');
            $table->text('observations')->nullable();
            
            $table->timestamps();
            
            // Index et clés étrangères
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index(['type', 'statut']);
            $table->index('date_emission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents_officiels');
    }
};