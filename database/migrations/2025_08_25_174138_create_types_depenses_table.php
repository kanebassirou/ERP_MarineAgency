<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('types_depenses', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->boolean('avec_tva_obligatoire')->default(false);
            $table->decimal('taux_tva_defaut', 5, 2)->nullable();
            $table->decimal('plafond_montant', 10, 2)->nullable();//quand on ajoute un plafind_montant et on mis le tva je veux que le culcule se fait directement
            $table->boolean('justificatif_obligatoire')->default(true);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('types_depenses');
    }
};