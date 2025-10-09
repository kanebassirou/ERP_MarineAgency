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
        Schema::create('courrier_templates', function (Blueprint $table) {
            $table->id();
            
            // Relation avec la catégorie
            $table->foreignId('category_id')->constrained('template_categories')->onDelete('cascade');
            
            // Informations du template
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('objet');
            $table->longText('contenu');
            
            // Variables dynamiques (stockées en JSON)
            // Exemple: ["nom", "prenom", "date", "entreprise"]
            $table->json('variables')->nullable();
            
            // Gestion de l'état
            $table->boolean('actif')->default(true);
            
            // Compteur d'utilisation pour les statistiques
            $table->integer('utilisation_count')->default(0);
            
            // Timestamps standards
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index('category_id');
            $table->index('actif');
            $table->index('utilisation_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courrier_templates');
    }
};