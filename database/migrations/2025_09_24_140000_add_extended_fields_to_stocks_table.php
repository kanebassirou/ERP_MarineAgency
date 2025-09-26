<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->string('code_article')->nullable();
            $table->string('code_douanier')->nullable();
            $table->integer('quantite_attendue')->nullable();
            $table->integer('quantite_recue')->nullable();
            $table->decimal('volume_m3', 10, 3)->nullable();
            $table->decimal('poids_brut', 10, 3)->nullable();
            $table->decimal('poids_net', 10, 3)->nullable();
            $table->string('numero_lot')->nullable();
            $table->string('numero_serie')->nullable();
            $table->date('date_fabrication')->nullable();
            // date_expiration existe déjà
            $table->decimal('valeur_totale_achat', 15, 2)->nullable();
            $table->string('monnaie')->nullable();
            $table->string('origine_produit')->nullable();
            $table->text('observations')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropColumn([
                'code_article', 'code_douanier', 'quantite_attendue', 'quantite_recue', 'volume_m3', 'poids_brut', 'poids_net', 'numero_lot', 'numero_serie', 'date_fabrication', 'valeur_totale_achat', 'monnaie', 'origine_produit', 'observations'
            ]);
        });
    }
};
