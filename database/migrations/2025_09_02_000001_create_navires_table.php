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
        Schema::create('navires', function (Blueprint $table) {
            $table->id();
            
            // Informations Générales
            $table->string('nom')->comment('Nom du navire');
            $table->string('type')->comment('Type de navire (Cargo, Pétrolier, etc.)');
            $table->string('port_immatriculation')->nullable()->comment('Port d\'immatriculation');
            $table->string('pavillon')->nullable()->comment('Pavillon du navire');
            
            // Identification Technique
            $table->string('indicatif_appel')->nullable()->comment('Indicatif d\'appel radio');
            $table->string('numero_omi', 7)->nullable()->comment('Numéro OMI (7 chiffres)');
            $table->string('mmsi', 9)->nullable()->comment('MMSI (9 chiffres)');
            $table->string('numero_officiel')->nullable()->comment('Numéro officiel');
            $table->decimal('loa', 8, 2)->nullable()->comment('L.O.A en mètres');
            
            // Informations du Capitaine
            $table->string('nom_capitaine')->nullable()->comment('Nom du capitaine');
            $table->string('email_capitaine')->nullable()->comment('Email du capitaine');
            $table->string('telephone_capitaine')->nullable()->comment('Téléphone du capitaine');
            
            // Carburants et Fluides (en tonnes)
            $table->decimal('soutes', 8, 2)->nullable()->comment('Soutes en tonnes');
            $table->decimal('fo', 8, 2)->nullable()->comment('Fuel Oil en tonnes');
            $table->decimal('do', 8, 2)->nullable()->comment('Diesel Oil en tonnes');
            $table->decimal('fw', 8, 2)->nullable()->comment('Fresh Water en tonnes');
            
            // Navigation et Cargaison
            $table->decimal('drafts_av', 8, 2)->nullable()->comment('Drafts avant en mètres');
            $table->decimal('drafts_aft', 8, 2)->nullable()->comment('Drafts arrière en mètres');
            $table->decimal('cargaison_totale', 10, 2)->nullable()->comment('Cargaison totale à bord en tonnes');
            $table->decimal('cargaison_decharger', 10, 2)->nullable()->comment('Cargaison à décharger selon BL en tonnes');
            
            $table->timestamps();
            
            // Indexes
            $table->index('nom');
            $table->index('type');
            $table->index('numero_omi');
            $table->index('mmsi');
            $table->index('pavillon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('navires');
    }
};
