<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('matricule')->unique()->nullable()->after('id');
            $table->string('phone')->nullable()->change();
            $table->string('address')->nullable()->change();

            $table->date('date_naissance')->nullable()->after('address');
            $table->date('date_arrivee')->nullable()->after('date_naissance');
            $table->date('date_depart')->nullable()->after('date_arrivee');

            $table->decimal('salaire_base', 12, 2)->default(0)->after('date_depart');
            $table->boolean('statut')->default(true)->after('salaire_base');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'matricule',
                'date_naissance',
                'date_arrivee',
                'date_depart',
                'salaire_base',
                'statut'
            ]);
        });
    }
};
