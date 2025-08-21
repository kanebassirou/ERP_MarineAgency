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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('nom_produit');
            $table->string('description')->nullable();
            $table->string('categorie');
            $table->string('unite'); // kg, pièce, litre, etc.
            $table->integer('quantite_actuelle')->default(0);
            $table->integer('quantite_min')->default(0);
            $table->integer('quantite_max')->nullable();
            $table->decimal('prix_unitaire', 10, 2);
            $table->decimal('prix_achat', 10, 2)->nullable();
            $table->string('fournisseur')->nullable();
            $table->string('emplacement')->nullable();
            $table->date('date_expiration')->nullable();
            $table->enum('statut', ['actif', 'inactif', 'rupture'])->default('actif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
