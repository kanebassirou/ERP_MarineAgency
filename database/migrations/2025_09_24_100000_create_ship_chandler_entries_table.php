<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ship_chandler_entries', function (Blueprint $table) {
            $table->id();
            $table->string('numero_bon')->unique();
            $table->date('date_emission');
            $table->time('heure_emission');
            $table->string('type_entree'); // importation, retour, transfert interne, etc.
            $table->string('navire_nom')->nullable();
            $table->string('navire_pavillon')->nullable();
            $table->string('navire_imo_mmsi')->nullable();
            $table->string('port_origine')->nullable();
            $table->date('date_arrivee_navire')->nullable();
            $table->time('heure_arrivee_navire')->nullable();
            $table->string('numero_manifeste_maritime')->nullable();
            $table->string('numero_connaissement')->nullable(); // Bill of Lading
            $table->string('numero_conteneur')->nullable();
            $table->string('transporteur')->nullable(); // Compagnie maritime
            $table->string('agent_maritime')->nullable(); // consignataire
            $table->string('magasin_destination')->nullable();
            $table->string('receptionnaire_nom')->nullable();
            $table->string('receptionnaire_fonction')->nullable();
            $table->string('receptionnaire_signature')->nullable();
            $table->enum('statut', ['brouillon','valide','cloture'])->default('brouillon');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_chandler_entries');
    }
};
