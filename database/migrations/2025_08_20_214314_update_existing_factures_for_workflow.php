<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mettre à jour les factures existantes pour ajouter les champs manquants du workflow
        DB::table('factures')->whereNull('montant_paye')->update(['montant_paye' => 0]);

        // Calculer le solde restant pour les factures existantes
        DB::statement('UPDATE factures SET solde_restant = montant_ttc - COALESCE(montant_paye, 0) WHERE solde_restant IS NULL');

        // Initialiser due_date avec date_echeance pour les factures qui n'en ont pas
        DB::statement('UPDATE factures SET due_date = date_echeance WHERE due_date IS NULL AND date_echeance IS NOT NULL');

        // Initialiser statut_version pour les factures existantes
        DB::table('factures')->whereNull('statut_version')->update(['statut_version' => 1]);

        // Normaliser les statuts de factures existantes
        DB::statement("UPDATE factures SET statut_facture = CASE
                        WHEN statut_facture IS NULL OR statut_facture = '' THEN 'Brouillon'
                        WHEN statut_facture = 'Prête' THEN 'Envoyée'
                        ELSE statut_facture
                      END");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pas de rollback spécifique car on ne fait que mettre à jour des données
    }
};
