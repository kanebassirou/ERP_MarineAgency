<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            if (!Schema::hasColumn('devis', 'montant')) {
                $table->decimal('montant', 15, 2)->default(0)->after('client');
            }

            if (!Schema::hasColumn('devis', 'devise')) {
                $table->string('devise', 10)->default('FCFA')->after('montant');
            }
        });
    }

    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            if (Schema::hasColumn('devis', 'montant')) {
                $table->dropColumn('montant');
            }
            if (Schema::hasColumn('devis', 'devise')) {
                $table->dropColumn('devise');
            }
        });
    }
};
