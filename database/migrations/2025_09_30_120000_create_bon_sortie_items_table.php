<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bon_sortie_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bon_sortie_id')->constrained('bons_sortie')->onDelete('cascade');
            $table->string('code_article')->nullable();
            $table->string('designation');
            $table->string('unite')->nullable();
            $table->integer('quantite')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bon_sortie_items');
    }
};
