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
            // Rendre les champs achat_id et fournisseur_id nullables pour supporter les factures depuis devis
            $table->unsignedBigInteger('achat_id')->nullable()->change();
            $table->unsignedBigInteger('fournisseur_id')->nullable()->change();

            // Supprimer les contraintes foreign key temporairement
            $table->dropForeign(['achat_id']);
            $table->dropForeign(['fournisseur_id']);

            // Recréer les contraintes avec nullable
            $table->foreign('achat_id')->references('id')->on('achats')->onDelete('set null');
            $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factures', function (Blueprint $table) {
            // Restaurer les contraintes originales
            $table->dropForeign(['achat_id']);
            $table->dropForeign(['fournisseur_id']);

            $table->unsignedBigInteger('achat_id')->nullable(false)->change();
            $table->unsignedBigInteger('fournisseur_id')->nullable(false)->change();

            $table->foreign('achat_id')->references('id')->on('achats')->onDelete('cascade');
            $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->onDelete('cascade');
        });
    }
};
