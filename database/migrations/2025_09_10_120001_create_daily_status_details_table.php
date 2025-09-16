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
        Schema::create('daily_status_details', function (Blueprint $table) {
            $table->id();

            // Foreign key to daily_status_reports table
            $table->foreignId('daily_status_report_id')
                ->constrained('daily_status_reports')
                ->onDelete('cascade')
                ->comment('ID du rapport de statut journalier');

            // Type of entry: 'discharged' or 'remaining'
            $table->enum('category', ['discharged', 'remaining'])
                ->comment('Catégorie: déchargé ou restant à bord');

            // Bag information
            $table->string('bag_type', 50)
                ->comment('Type de sac (25kg, 50kg, autre)');

            $table->decimal('unit_weight', 8, 3)
                ->comment('Poids unitaire du sac en kg');

            $table->unsignedInteger('sacks_count')
                ->comment('Nombre de sacs');

            $table->decimal('total_weight', 10, 3)
                ->comment('Poids total en MT');

            // Timestamps
            $table->timestamps();

            // Indexes for performance
            $table->index(['daily_status_report_id', 'category'], 'idx_report_category');
            $table->index('category', 'idx_category');
            $table->index('bag_type', 'idx_bag_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_status_details');
    }
};
