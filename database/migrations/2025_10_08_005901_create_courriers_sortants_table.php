<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courriers_sortants', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->string('from');
            $table->string('on_behalf_of_receivers');
            $table->string('to_name');
            $table->string('to_vessel')->nullable();
            $table->string('to_title')->default('Master');
            $table->string('subject');
            $table->text('body');
            $table->string('place')->default('Lomé Port');
            $table->date('letter_date');
            $table->string('salutation')->default('Dear Captain');
            $table->string('signed_by');
            $table->string('signed_title');
            $table->string('signed_on_behalf_of')->nullable();
            $table->enum('status', ['draft', 'sent', 'archived'])->default('draft');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers_sortants');
    }
};