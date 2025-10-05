<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('note_frais_id');
            $table->unsignedBigInteger('type_depense_id');
            $table->text('description');
            $table->decimal('montant_ht', 10, 2);
            $table->boolean('avec_tva')->default(false);
            $table->decimal('taux_tva', 5, 2)->nullable();
            $table->decimal('montant_tva', 10, 2)->default(0);
            $table->decimal('montant_ttc', 10, 2);
            $table->enum('moyen_paiement', ['especes', 'virement', 'cheque', 'carte_bancaire', 'autre']);
            $table->string('justificatif')->nullable();
            $table->date('date_depense');
            $table->timestamps();

            $table->foreign('note_frais_id')->references('id')->on('notes_frais')->onDelete('cascade');
            $table->foreign('type_depense_id')->references('id')->on('types_depenses');
        });
    }

    public function down()
    {
        Schema::dropIfExists('depenses');
    }
};
