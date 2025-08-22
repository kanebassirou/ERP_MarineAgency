<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('achats', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('fournisseur_id');
        $table->string('numero', 50)->unique();
        $table->enum('statut', ['En attente', 'Validé', 'Annulé'])->default('En attente');
        $table->timestamps();

        $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->onDelete('cascade');
    });
}


    public function down(): void
    {
        Schema::dropIfExists('achats');
    }
};
