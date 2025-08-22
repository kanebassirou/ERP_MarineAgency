<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('achats', function (Blueprint $table) {
        $table->enum('particulier_entreprise', ['particulier', 'entreprise'])->nullable();
        $table->string('entreprise_site_url')->nullable();
        $table->string('entreprise_reference', 50)->nullable();
        $table->string('entreprise_numero_tva', 50)->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('achats', function (Blueprint $table) {
            //
        });
    }
};
