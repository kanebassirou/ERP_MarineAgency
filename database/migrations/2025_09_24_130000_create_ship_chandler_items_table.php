<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('ship_chandler_items', function (Blueprint $table) {
			$table->id();
			$table->foreignId('ship_chandler_entry_id')->constrained('ship_chandler_entries')->onDelete('cascade');
			$table->string('code_article')->nullable();
			$table->string('designation');
			$table->text('description')->nullable();
			$table->string('code_douanier')->nullable();
			$table->string('unite')->nullable();
			$table->integer('quantite')->default(0);
			$table->decimal('prix_unitaire', 15, 2)->nullable();
			$table->decimal('valeur_totale', 15, 2)->nullable();
			$table->string('numero_lot')->nullable();
			$table->string('numero_serie')->nullable();
			$table->date('date_fabrication')->nullable();
			$table->date('date_expiration')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('ship_chandler_items');
	}
};
