<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('comptes_comptables', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('intitule');
            $table->string('type')->nullable(); // actif, passif, charge, produit, tresorerie, tva...
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        Schema::create('journaux_comptables', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // VTE, ACH, BNK, OD
            $table->string('intitule');
            $table->timestamps();
        });

        Schema::create('ecritures_comptables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained('journaux_comptables')->cascadeOnDelete();
            $table->date('date_ecriture');
            $table->foreignId('compte_debit_id')->constrained('comptes_comptables')->restrictOnDelete();
            $table->foreignId('compte_credit_id')->constrained('comptes_comptables')->restrictOnDelete();
            $table->decimal('montant', 15, 2);
            $table->string('reference')->nullable(); // numéro facture, achat, etc.
            $table->string('description')->nullable();
            $table->nullableMorphs('origin'); // origin_type, origin_id
            $table->json('meta')->nullable();
            $table->timestamps();
            // L'index sur origin_type, origin_id est déjà créé par nullableMorphs()
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecritures_comptables');
        Schema::dropIfExists('journaux_comptables');
        Schema::dropIfExists('comptes_comptables');
    }
};
