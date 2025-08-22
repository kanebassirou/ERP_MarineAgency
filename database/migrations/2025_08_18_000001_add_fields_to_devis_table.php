<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->string('produit')->nullable()->after('statut');
            $table->text('description')->nullable()->after('produit');
            $table->integer('quantite')->nullable()->default(1)->after('description');
            $table->decimal('prix_unitaire', 15, 2)->nullable()->after('quantite');
            $table->decimal('tva', 5, 2)->nullable()->default(0)->after('prix_unitaire');
            $table->decimal('remise', 5, 2)->nullable()->default(0)->after('tva');
            $table->string('particulier_entreprise', 50)->nullable()->after('remise');
        });
    }

    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->dropColumn(['produit', 'description', 'quantite', 'prix_unitaire', 'tva', 'remise', 'particulier_entreprise']);
        });
    }
};



