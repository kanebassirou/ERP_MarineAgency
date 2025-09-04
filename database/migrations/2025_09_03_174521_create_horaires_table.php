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
        Schema::create('horaires', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to navires table
            $table->foreignId('navire_id')
                  ->constrained('navires')
                  ->onDelete('cascade')
                  ->comment('ID du navire associé');
            
            // Date and time information
            $table->date('date')->comment('Date de l\'horaire');
            $table->time('time')->comment('Heure de l\'opération');
            
            // Operation type and details
            $table->enum('type', [
                'arrivee',
                'depart',
                'chargement',
                'dechargement',
                'maintenance',
                'douane',
                'pilotage'
            ])->comment('Type d\'opération');
            
            $table->text('description')->comment('Description détaillée de l\'opération');
            
            // Additional optional fields for future enhancements
            $table->string('location')->nullable()->comment('Lieu de l\'opération');
            $table->text('remarks')->nullable()->comment('Remarques additionnelles');
            $table->string('status')->default('planned')->comment('Statut: planned, in_progress, completed, cancelled');
            $table->decimal('estimated_duration', 5, 2)->nullable()->comment('Durée estimée en heures');
            
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index(['navire_id', 'date']);
            $table->index(['date', 'time']);
            $table->index('type');
            $table->index('status');
            
            // Unique constraint to prevent duplicate entries
            $table->unique(['navire_id', 'date', 'time', 'type'], 'unique_navire_schedule');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horaires');
    }
};
