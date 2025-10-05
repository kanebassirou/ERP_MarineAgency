<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations.
     */
    public function up(): void
    {
        Schema::create('notification_taches', function (Blueprint $table) {
            $table->id();
            
            // Type de notification (pour correspondre à votre modèle)
            $table->string('type'); // 'tache_assignee', 'tache_terminee'
            $table->string('titre');
            $table->text('message');
            
            // Statut de lecture (pour correspondre à votre modèle)
            $table->boolean('lu')->default(false);
            $table->datetime('lu_le')->nullable();
            
            // Relations - CORRIGÉ : pointent vers users au lieu d'employees
            $table->foreignId('destinataire_id')
                  ->constrained('users') // CHANGÉ : employees -> users
                  ->onDelete('cascade');
                  
            $table->foreignId('tache_id')
                  ->nullable()
                  ->constrained('taches')
                  ->onDelete('cascade');
            
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index(['destinataire_id', 'lu']);
            $table->index('created_at');
            $table->index('type');
        });
    }

    /**
     * Annule les migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_taches');
    }
};