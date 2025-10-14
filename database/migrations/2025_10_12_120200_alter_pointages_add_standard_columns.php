<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pointages')) {
            return;
        }

        Schema::table('pointages', function (Blueprint $table) {
            if (!Schema::hasColumn('pointages', 'employee_id')) {
                $table->foreignId('employee_id')->nullable()->after('id')->constrained('employees')->nullOnDelete();
            }
            if (!Schema::hasColumn('pointages', 'date')) {
                $table->date('date')->nullable()->after('employee_id');
            }
            if (!Schema::hasColumn('pointages', 'heure_arrivee')) {
                $table->time('heure_arrivee')->nullable()->after('date');
            }
            if (!Schema::hasColumn('pointages', 'heure_depart')) {
                $table->time('heure_depart')->nullable()->after('heure_arrivee');
            }
            if (!Schema::hasColumn('pointages', 'duree_minutes')) {
                $table->unsignedInteger('duree_minutes')->nullable()->after('heure_depart');
            }
            if (!Schema::hasColumn('pointages', 'source')) {
                $table->string('source')->nullable()->after('duree_minutes');
            }
            if (!Schema::hasColumn('pointages', 'note')) {
                $table->string('note')->nullable()->after('source');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('pointages')) return;
        Schema::table('pointages', function (Blueprint $table) {
            // Ne pas supprimer de colonnes en down pour éviter perte de données
        });
    }
};
