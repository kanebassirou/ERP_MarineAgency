<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transferts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['envoie', 'retrait', 'apport']);
            $table->decimal('montant', 15, 2);
            $table->decimal('commission', 15, 2)->default(0);
            $table->string('numero', 50)->nullable();
            $table->decimal('solde', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['date', 'type']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferts');
    }
};
