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
        Schema::create('daily_status_reports', function (Blueprint $table) {
            $table->id();

            // Foreign key to navires table
            $table->foreignId('navire_id')
                ->constrained('navires')
                ->onDelete('cascade')
                ->comment('ID du navire associé');

            // Report date
            $table->date('report_date')
                ->comment('Date du rapport journalier');

            // Previous Cumulative (from previous reports)
            $table->unsignedInteger('previous_cumulative_sacks')
                ->default(0)
                ->comment('Cumul précédent - nombre de sacs');

            $table->decimal('previous_cumulative_weight', 10, 3)
                ->default(0.000)
                ->comment('Cumul précédent - poids total en MT');

            // Calculated Totals (auto-calculated from detail rows)
            $table->unsignedInteger('total_discharged_sacks')
                ->default(0)
                ->comment('Total déchargé - nombre de sacs');

            $table->decimal('total_discharged_weight', 10, 3)
                ->default(0.000)
                ->comment('Total déchargé - poids en MT');

            $table->unsignedInteger('total_remaining_sacks')
                ->default(0)
                ->comment('Total restant à bord - nombre de sacs');

            $table->decimal('total_remaining_weight', 10, 3)
                ->default(0.000)
                ->comment('Total restant à bord - poids en MT');

            // New Cumulative (previous + discharged)
            $table->unsignedInteger('new_cumulative_sacks')
                ->default(0)
                ->comment('Nouveau cumul - nombre de sacs');

            $table->decimal('new_cumulative_weight', 10, 3)
                ->default(0.000)
                ->comment('Nouveau cumul - poids en MT');

            // Timestamps
            $table->timestamps();

            // Indexes for performance
            $table->index(['navire_id', 'report_date'], 'idx_navire_date');
            $table->index('report_date', 'idx_report_date');

            // Ensure one report per ship per date
            $table->unique(['navire_id', 'report_date'], 'unique_navire_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_status_reports');
    }
};
