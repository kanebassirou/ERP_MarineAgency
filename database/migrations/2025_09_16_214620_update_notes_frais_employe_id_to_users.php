<?php
// database/migrations/2024_XX_XX_XXXXXX_update_notes_frais_employe_id_to_users.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notes_frais', function (Blueprint $table) {
            // Supprimer l'ancienne contrainte de clé étrangère
            $table->dropForeign(['employe_id']);
            
            // Ajouter la nouvelle contrainte vers la table users
            $table->foreign('employe_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('notes_frais', function (Blueprint $table) {
            // Supprimer la contrainte vers users
            $table->dropForeign(['employe_id']);
            
            // Remettre l'ancienne contrainte vers employees
            $table->foreign('employe_id')->references('id')->on('employees')->onDelete('cascade');
        });     
    }
};  