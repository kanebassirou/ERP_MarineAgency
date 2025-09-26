<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transferts', function (Blueprint $table) {
            if (!Schema::hasColumn('transferts', 'categorie')) {
                // nullable pour ne pas casser les données existantes; on la rendra requise côté validation
                $table->enum('categorie', ['flooz', 'tmoney', 'credit'])->nullable()->after('type');
                $table->index('categorie');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transferts', function (Blueprint $table) {
            if (Schema::hasColumn('transferts', 'categorie')) {
                $table->dropIndex(['categorie']);
                $table->dropColumn('categorie');
            }
        });
    }
};
