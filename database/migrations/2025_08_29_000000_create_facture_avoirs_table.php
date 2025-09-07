<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('facture_avoirs', function (Blueprint $table) {
            $table->id();
            $table->string('numero_avoir')->unique();
            $table->unsignedBigInteger('facture_id');
            $table->decimal('montant', 15, 2);
            $table->text('motif')->nullable();
            $table->date('date_avoir');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->foreign('facture_id')->references('id')->on('factures')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    public function down() {
        Schema::dropIfExists('facture_avoirs');
    }
};
