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
        Schema::table("users", function (Blueprint $table) {
            // Ajout de la clé étrangère pour lier les utilisateurs aux employés
            if (!Schema::hasColumn("users", "employe_id")) {
                $table->unsignedBigInteger("employe_id")->nullable()->after("email");
                
                // Ajout de la contrainte de clé étrangère
                $table->foreign("employe_id")
                    ->references("id")
                    ->on("employees")
                    ->onDelete("set null");
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("users", function (Blueprint $table) {
            if (Schema::hasColumn("users", "employe_id")) {
                // Supprimer la contrainte de clé étrangère
                $table->dropForeign(["employe_id"]);
                
                // Supprimer la colonne
                $table->dropColumn("employe_id");
            }
        });
    }
};
