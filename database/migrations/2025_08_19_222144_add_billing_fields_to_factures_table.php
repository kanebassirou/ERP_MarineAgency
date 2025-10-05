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
        Schema::table('factures', function (Blueprint $table) {
            // Ajout des nouveaux champs pour la facturation depuis devis
            $table->unsignedBigInteger('devis_id')->nullable()->after('id');
            $table->string('type')->default('Standard')->after('devis_id'); // Pro Forma, Avec TVA, Sans TVA
            $table->string('client')->nullable()->after('type');
            $table->string('statut_facture')->default('Brouillon')->after('statut_paiement'); // Brouillon, Envoyée, Payée, En retard, Annulée
            $table->decimal('tva_taux', 5, 2)->default(0)->after('tva');
            $table->decimal('tva_montant', 10, 2)->default(0)->after('tva_taux');

            // Index et contraintes
            $table->foreign('devis_id')->references('id')->on('devis')->onDelete('set null');
            // $table->index(['type', 'statut_facture']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropForeign(['devis_id']);
            $table->dropIndex(['type', 'statut_facture']);
            $table->dropColumn([
                'devis_id',
                'type',
                'client',
                'statut_facture',
                'tva_taux',
                'tva_montant'
            ]);
        });
    }
};
