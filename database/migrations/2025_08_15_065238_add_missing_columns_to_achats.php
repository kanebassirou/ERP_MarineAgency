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
        Schema::table('achats', function (Blueprint $table) {
            if (!Schema::hasColumn('achats', 'fournisseur_id')) {
                $table->foreignId('fournisseur_id')->nullable()->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('achats', 'devise')) {
                $table->enum('devise', ['FCFA', 'EUR', 'USD'])->default('FCFA');
            }
            if (!Schema::hasColumn('achats', 'statut')) {
                $table->enum('statut', ['En attente', 'Validé', 'Annulé'])->default('En attente');
            }
            if (!Schema::hasColumn('achats', 'quantite')) {
                $table->integer('quantite')->nullable();
            }
            if (!Schema::hasColumn('achats', 'prix_unitaire')) {
                $table->decimal('prix_unitaire', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('achats', 'total_ht')) {
                $table->decimal('total_ht', 15, 2)->nullable();
            }
            if (!Schema::hasColumn('achats', 'tva')) {
                $table->decimal('tva', 5, 2)->default(0);
            }
            if (!Schema::hasColumn('achats', 'total_ttc')) {
                $table->decimal('total_ttc', 15, 2)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('achats', function (Blueprint $table) {
            $table->dropForeign(['fournisseur_id']);
            $table->dropColumn([
                'fournisseur_id',
                'devise',
                'statut',
                'quantite',
                'prix_unitaire',
                'total_ht',
                'tva',
                'total_ttc'
            ]);
        });
    }
};
