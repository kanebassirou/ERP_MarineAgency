<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->string('entreprise_site_url')->nullable()->after('particulier_entreprise');
            $table->string('entreprise_reference')->nullable()->after('entreprise_site_url');
            $table->string('entreprise_numero_tva')->nullable()->after('entreprise_reference');
        });
    }

    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->dropColumn(['entreprise_site_url', 'entreprise_reference', 'entreprise_numero_tva']);
        });
    }
};



