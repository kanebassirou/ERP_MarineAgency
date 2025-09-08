<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pourboires', function (Blueprint $table) {
            $table->id();
            $table->string('intitule')->nullable();
            $table->unsignedBigInteger('facture_id')->nullable()->index();
            $table->unsignedBigInteger('client_id')->nullable()->index();
            $table->string('client')->nullable();
            $table->string('personne')->nullable(); // bénéficiaire du pourboire
            $table->enum('type', ['fixed','percent'])->default('fixed');
            $table->decimal('valeur', 12, 2)->default(0); // valeur saisie (montant ou pourcentage)
            $table->decimal('montant', 12, 2)->default(0); // montant résultant
            $table->string('devise', 10)->default('FCFA');
            $table->string('categorie')->nullable();
            $table->string('statut')->default('nouveau');
            $table->timestamps();

            // Clés étrangères optionnelles (non forcées pour éviter erreurs si tables absentes)
            // $table->foreign('client_id')->references('id')->on('users')->nullOnDelete();
            // $table->foreign('facture_id')->references('id')->on('factures')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pourboires');
    }
};
