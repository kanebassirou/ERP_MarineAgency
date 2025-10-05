<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bons_sortie', function (Blueprint $table) {
            $table->id();
            $table->string('numero_bon')->unique();
            $table->date('date_emission')->nullable();
            $table->time('heure_emission')->nullable();
            $table->string('type_sortie')->nullable(); // vente, transfert, etc.
            $table->string('destination_finale')->nullable(); // magasin, client, chantier, etc.
            $table->string('adresse_destination')->nullable();
            $table->string('destinataire_nom')->nullable();
            $table->string('reference_commande_client')->nullable(); // PO, contrat
            $table->string('numero_facture_associee')->nullable();
            $table->string('transporteur_externe')->nullable(); // société transport
            $table->string('chauffeur_nom')->nullable();
            $table->string('plaque_immatriculation')->nullable();
            $table->time('heure_depart')->nullable();
            $table->enum('statut', ['en_preparation','valide','en_cours','cloture'])->default('en_preparation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bons_sortie');
    }
};
