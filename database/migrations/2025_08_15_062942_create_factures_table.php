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
        Schema::create('factures', function (Blueprint $table) {
            
            $table->id();
            $table->string('numero_facture')->unique();
            $table->foreignId('achat_id')->constrained()->onDelete('cascade');
            $table->foreignId('fournisseur_id')->constrained()->onDelete('cascade');
            $table->date('date_facture');
            $table->date('date_echeance');
            $table->decimal('montant_ht', 15, 2);
            $table->decimal('tva', 5, 2);
            $table->decimal('montant_ttc', 15, 2);
            $table->enum('statut_paiement', ['En attente', 'Payé', 'En retard'])->default('En attente');
            $table->text('notes')->nullable();
            $table->string('fichier_facture')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
