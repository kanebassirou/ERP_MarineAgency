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
            // Vérifier et ajouter les champs seulement s'ils n'existent pas
            if (!Schema::hasColumn('factures', 'due_date')) {
                $table->date('due_date')->nullable()->after('date_echeance');
            }
            if (!Schema::hasColumn('factures', 'montant_paye')) {
                $table->decimal('montant_paye', 10, 2)->default(0)->after('montant_ttc');
            }
            if (!Schema::hasColumn('factures', 'solde_restant')) {
                $table->decimal('solde_restant', 10, 2)->default(0)->after('montant_paye');
            }
            if (!Schema::hasColumn('factures', 'statut_version')) {
                $table->integer('statut_version')->default(1)->after('statut_facture');
            }
        });

        // Ajouter les index séparément pour éviter les conflits
        Schema::table('factures', function (Blueprint $table) {
            try {
                $table->index(['statut_facture', 'due_date']);
            } catch (\Exception $e) {
                // Index peut déjà exister
            }

            try {
                $table->index(['montant_paye', 'solde_restant']);
            } catch (\Exception $e) {
                // Index peut déjà exister
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            $table->dropIndex(['statut_facture', 'due_date']);
            $table->dropIndex(['montant_paye', 'solde_restant']);
            $table->dropColumn([
                'due_date',
                'montant_paye',
                'solde_restant',
                'statut_version'
            ]);
        });
    }
};
