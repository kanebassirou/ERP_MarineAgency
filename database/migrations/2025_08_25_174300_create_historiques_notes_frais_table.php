<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('historique_notes_frais', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('note_frais_id');
            $table->string('action'); // création, soumission, validation, refus, remboursement
            $table->string('statut_precedent')->nullable();
            $table->string('nouveau_statut');
            $table->text('commentaire')->nullable();
            $table->unsignedBigInteger('utilisateur_id');
            $table->timestamps();

            $table->foreign('note_frais_id')->references('id')->on('notes_frais')->onDelete('cascade');
            $table->foreign('utilisateur_id')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('historiques_notes_frais');
    }
};
