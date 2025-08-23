<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis_service', function (Blueprint $table) {
            if (!Schema::hasColumn('devis_service', 'prix')) {
                $table->decimal('prix', 15, 2)->nullable()->after('quantite');
            }
        });
    }

    public function down(): void
    {
        Schema::table('devis_service', function (Blueprint $table) {
            if (Schema::hasColumn('devis_service', 'prix')) {
                $table->dropColumn('prix');
            }
        });
    }
};
