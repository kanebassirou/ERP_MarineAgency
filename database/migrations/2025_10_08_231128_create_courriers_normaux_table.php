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
        Schema::create('courrier_normals', function (Blueprint $table) {
            $table->id();
            
            // Référence unique du courrier
            $table->string('reference')->unique();
            
            // Relations
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('template_id')->nullable()->constrained('courrier_templates')->nullOnDelete();
            
            // Informations du destinataire
            $table->string('destinataire_nom');
            $table->string('destinataire_email');
            $table->string('destinataire_telephone')->nullable();
            $table->text('destinataire_adresse')->nullable();
            
            // Contenu du courrier
            $table->string('objet');
            $table->longText('contenu');
            $table->string('piece_jointe')->nullable();
            
            // Statut et dates
            $table->enum('statut', ['brouillon', 'envoye', 'archive'])->default('brouillon');
            $table->timestamp('date_envoi')->nullable();
            
            // Timestamps standards
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour améliorer les performances
            $table->index('statut');
            $table->index('date_envoi');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courrier_normals');
    }
};