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
        Schema::create('facture_status_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facture_id');
            $table->string('statut_precedent')->nullable(); // Statut avant changement
            $table->string('statut_nouveau'); // Nouveau statut
            $table->unsignedBigInteger('user_id')->nullable(); // Utilisateur qui a fait le changement
            $table->text('commentaire')->nullable(); // Commentaire optionnel
            $table->decimal('montant_paiement', 10, 2)->nullable(); // Montant du paiement si applicable
            $table->string('methode_paiement')->nullable(); // Méthode de paiement
            $table->json('metadata')->nullable(); // Données additionnelles (JSON)
            $table->timestamps();

            // Contraintes et index
            $table->foreign('facture_id')->references('id')->on('factures')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['facture_id', 'created_at']);
            $table->index(['statut_nouveau', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facture_status_history');
    }
};
