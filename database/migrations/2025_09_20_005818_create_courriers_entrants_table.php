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
        Schema::create('courriers_entrants', function (Blueprint $table) {
            $table->id();
            $table->string('numero_reference')->unique(); // CE-2025-001
            $table->date('date_reception');
            $table->string('nom_expediteur');
            $table->text('coordonnees_expediteur')->nullable();
            $table->string('objet_courrier');
            $table->enum('type_courrier', [
                'lettre_simple',
                'recommande',
                'email_imprime',
                'fax',
                'courrier_express',
                'autre'
            ])->default('lettre_simple');
            $table->enum('mode_reception', [
                'poste',
                'email',
                'depot_physique',
                'coursier',
                'fax',
                'autre'
            ])->default('poste');
            $table->string('service_destinataire');
            $table->string('reference_expediteur')->nullable();
            $table->text('pieces_jointes')->nullable(); // JSON pour stocker les fichiers
            $table->enum('statut', [
                'nouveau',
                'en_cours',
                'traite',
                'archive'
            ])->default('nouveau');
            $table->text('observations')->nullable();
            $table->timestamps();
            
            // Index pour optimiser les recherches
            $table->index(['date_reception', 'statut']);
            $table->index('nom_expediteur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courriers_entrants');
    }
};