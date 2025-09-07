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
        Schema::create('observations', function (Blueprint $table) {
            $table->id();

            // Foreign key to navires table
            $table->foreignId('navire_id')
                ->constrained('navires')
                ->onDelete('cascade')
                ->comment('ID du navire associé');

            // Entry information
            $table->date('entry_date')->comment('Date de saisie');
            $table->time('time')->comment('Heure de l\'observation/remarque');

            // Type of entry
            $table->enum('type', ['observation', 'remark'])
                ->comment('Type d\'entrée: observation ou remarque');

            // Content fields
            $table->string('title')->comment('Titre de l\'observation/remarque');
            $table->text('description')->comment('Description détaillée');

            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index(['navire_id', 'entry_date']);
            $table->index(['type', 'entry_date']);
            $table->index('entry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observations');
    }
};
