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
            // Ajouter le type 'Avoir' aux types de factures existants
            // Ajouter une référence à la facture originale pour les avoirs
            $table->unsignedBigInteger('facture_originale_id')->nullable()->after('devis_id');
            $table->string('motif_avoir')->nullable()->after('description');
            $table->decimal('montant_avoir', 10, 2)->nullable()->after('montant_ttc');
            
            // Ajouter la contrainte de clé étrangère
            $table->foreign('facture_originale_id')
                  ->references('id')
                  ->on('factures')
                  ->onDelete('set null');
                  
            // Ajouter un index pour améliorer les performances
            $table->index('facture_originale_id');
        });
        
        // Ajouter le type 'Avoir' à la liste des types de factures
        DB::statement("ALTER TABLE factures MODIFY COLUMN type ENUM('Pro Forma', 'Avec TVA', 'Sans TVA', 'Avoir') DEFAULT 'Avec TVA'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            // Supprimer la contrainte de clé étrangère et l'index
            $table->dropForeign(['facture_originale_id']);
            $table->dropIndex(['facture_originale_id']);
            
            // Supprimer les colonnes
            $table->dropColumn('facture_originale_id');
            $table->dropColumn('motif_avoir');
            $table->dropColumn('montant_avoir');
        });
        
        // Restaurer les types de factures d'origine
        DB::statement("ALTER TABLE factures MODIFY COLUMN type ENUM('Pro Forma', 'Avec TVA', 'Sans TVA') DEFAULT 'Avec TVA'");
    }
};
