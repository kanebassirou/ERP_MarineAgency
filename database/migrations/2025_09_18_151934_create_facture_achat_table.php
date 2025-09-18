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
        Schema::create('facture_achat', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('achat_id');
            $table->string('numero_facture', 50)->unique();
            $table->string('numero_devis', 50)->nullable(); // Référence au devis
            $table->date('date_facture');
            $table->date('date_validation');
            $table->enum('statut', ['Validé', 'En cours', 'Payé'])->default('Validé');
            
            // Informations client (reprises du fournisseur)
            $table->string('client_nom');
            $table->string('client_email')->nullable();
            $table->string('client_telephone')->nullable();
            $table->text('client_adresse')->nullable();
            
            // Totaux
            $table->decimal('montant_ht', 15, 2)->default(0);
            $table->decimal('montant_tva', 15, 2)->default(0);
            $table->decimal('montant_ttc', 15, 2)->default(0);
            
            // Devise
            $table->string('devise', 10)->default('FCFA');
            
            // Notes et conditions
            $table->text('notes')->nullable();
            $table->text('conditions_paiement')->nullable();
            
            // Informations bancaires pour le paiement
            $table->string('banque_nom')->nullable();
            $table->string('banque_code')->nullable();
            $table->string('banque_swift')->nullable();
            $table->string('banque_guichet')->nullable();
            $table->string('banque_compte')->nullable();
            $table->string('banque_iban')->nullable();
            
            $table->timestamps();

            // Clés étrangères
            $table->foreign('achat_id')->references('id')->on('achats')->onDelete('cascade');
            
            // Index pour optimiser les requêtes
            $table->index(['date_facture']);
            $table->index(['statut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facture_achat');
    }
};