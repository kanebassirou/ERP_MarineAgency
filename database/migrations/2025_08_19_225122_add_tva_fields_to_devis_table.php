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
        Schema::table('devis', function (Blueprint $table) {
            // Ajouter les nouveaux champs après le champ 'montant'
            $table->decimal('tva_taux', 5, 2)->nullable()->after('montant');
            $table->decimal('tva_montant', 10, 2)->nullable()->after('tva_taux');
            $table->decimal('montant_ttc', 10, 2)->nullable()->after('tva_montant');

            // Ajouter une description si elle n'existe pas
            if (!Schema::hasColumn('devis', 'description')) {
                $table->text('description')->nullable()->after('email');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->dropColumn(['tva_taux', 'tva_montant', 'montant_ttc']);

            // Supprimer description seulement si elle a été ajoutée par cette migration
            if (Schema::hasColumn('devis', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
