<?php
// database/migrations/2024_01_01_000006_create_notifications_notes_frais_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notifications_notes_frais', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('note_frais_id');
            $table->unsignedBigInteger('utilisateur_id');
            $table->string('type'); // creation, soumission, validation, refus, remboursement
            $table->string('titre');
            $table->text('message');
            $table->boolean('lue')->default(false);
            $table->timestamp('date_lecture')->nullable();
            $table->timestamps();

            $table->foreign('note_frais_id')->references('id')->on('notes_frais')->onDelete('cascade');
            $table->foreign('utilisateur_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications_notes_frais');
    }
};