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
    Schema::create('achat_service', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('achat_id');
        $table->unsignedBigInteger('service_achat_id');
        $table->integer('quantite')->default(1);
        $table->decimal('prix_unitaire', 10, 2)->default(0);
        $table->decimal('total_ht', 12, 2)->nullable();
        $table->decimal('tva', 12, 2)->nullable();
        $table->decimal('total_ttc', 12, 2)->nullable();
        $table->timestamps();

        $table->foreign('achat_id')->references('id')->on('achats')->onDelete('cascade');
        $table->foreign('service_achat_id')->references('id')->on('services_achat')->onDelete('cascade');
        
        $table->unique(['achat_id', 'service_achat_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achat_service');
    }
};
