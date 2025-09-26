<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            if (!Schema::hasColumn('stocks', 'numero_bl')) {
                $table->string('numero_bl')->nullable()->after('fournisseur');
            }
            if (!Schema::hasColumn('stocks', 'numero_manifeste')) {
                $table->string('numero_manifeste')->nullable()->after('numero_bl');
            }
        });
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            if (Schema::hasColumn('stocks', 'numero_manifeste')) {
                $table->dropColumn('numero_manifeste');
            }
            if (Schema::hasColumn('stocks', 'numero_bl')) {
                $table->dropColumn('numero_bl');
            }
        });
    }
};
