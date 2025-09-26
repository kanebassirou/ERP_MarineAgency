<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            if (!Schema::hasColumn('devis', 'navire_nom')) {
                $table->string('navire_nom')->nullable()->after('entreprise_numero_tva');
            }
            if (!Schema::hasColumn('devis', 'navire_imo')) {
                $table->string('navire_imo')->nullable()->after('navire_nom');
            }
            if (!Schema::hasColumn('devis', 'navire_commandant')) {
                $table->string('navire_commandant')->nullable()->after('navire_imo');
            }
            if (!Schema::hasColumn('devis', 'navire_email')) {
                $table->string('navire_email')->nullable()->after('navire_commandant');
            }
            if (!Schema::hasColumn('devis', 'navire_contact')) {
                $table->string('navire_contact')->nullable()->after('navire_email');
            }
            if (!Schema::hasColumn('devis', 'navire_agence_sc')) {
                $table->string('navire_agence_sc')->nullable()->after('navire_contact');
            }
        });
    }

    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            foreach (['navire_agence_sc','navire_contact','navire_email','navire_commandant','navire_imo','navire_nom'] as $col) {
                if (Schema::hasColumn('devis', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
