<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bons_de_commande', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->string('fournisseur');
            $table->text('description')->nullable();
            $table->date('date_commande');
            $table->date('date_livraison_prevue')->nullable();
            $table->decimal('montant_total', 15, 2)->default(0);
            $table->enum('statut', ['en_attente', 'valide', 'expedie', 'livre', 'annule'])->default('en_attente');
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bons_de_commande');
    }
};
