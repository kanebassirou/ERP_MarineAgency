<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ship_chandler_entries', function (Blueprint $table) {
            if (!Schema::hasColumn('ship_chandler_entries', 'type_emballage')) {
                $table->string('type_emballage')->nullable()->after('statut');
            }
            if (!Schema::hasColumn('ship_chandler_entries', 'nombre_colis')) {
                $table->unsignedInteger('nombre_colis')->nullable()->after('type_emballage');
            }
            if (!Schema::hasColumn('ship_chandler_entries', 'numeros_colis_scelles')) {
                $table->text('numeros_colis_scelles')->nullable()->after('nombre_colis');
            }
            if (!Schema::hasColumn('ship_chandler_entries', 'quai_chargement')) {
                $table->string('quai_chargement')->nullable()->after('numeros_colis_scelles');
            }
            if (!Schema::hasColumn('ship_chandler_entries', 'moyen_chargement')) {
                $table->string('moyen_chargement')->nullable()->after('quai_chargement');
            }
            if (!Schema::hasColumn('ship_chandler_entries', 'heure_chargement')) {
                $table->time('heure_chargement')->nullable()->after('moyen_chargement');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ship_chandler_entries', function (Blueprint $table) {
            if (Schema::hasColumn('ship_chandler_entries', 'heure_chargement')) {
                $table->dropColumn('heure_chargement');
            }
            if (Schema::hasColumn('ship_chandler_entries', 'moyen_chargement')) {
                $table->dropColumn('moyen_chargement');
            }
            if (Schema::hasColumn('ship_chandler_entries', 'quai_chargement')) {
                $table->dropColumn('quai_chargement');
            }
            if (Schema::hasColumn('ship_chandler_entries', 'numeros_colis_scelles')) {
                $table->dropColumn('numeros_colis_scelles');
            }
            if (Schema::hasColumn('ship_chandler_entries', 'nombre_colis')) {
                $table->dropColumn('nombre_colis');
            }
            if (Schema::hasColumn('ship_chandler_entries', 'type_emballage')) {
                $table->dropColumn('type_emballage');
            }
        });
    }
};
