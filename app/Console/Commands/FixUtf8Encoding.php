<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixUtf8Encoding extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'utf8:fix {--table= : Table spécifique à corriger}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Corrige l\'encodage UTF-8 des données dans la base de données';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Correction de l\'encodage UTF-8...');

        // Forcer l'encodage de la connexion
        DB::statement("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");

        $table = $this->option('table');

        if ($table) {
            $this->fixTableEncoding($table);
        } else {
            // Corriger toutes les tables principales
            $tables = [
                'users',
                'devis',
                'factures',
                'achats',
                'fournisseurs',
                'services',
                'stocks',
                'mouvements',
                'bons_de_commande',
                'facture_avoirs',
                'facture_status_histories',
                'payments'
            ];

            foreach ($tables as $tableName) {
                if (Schema::hasTable($tableName)) {
                    $this->fixTableEncoding($tableName);
                }
            }
        }

        $this->info('✅ Correction UTF-8 terminée !');
        $this->info('💡 Pensez à vider le cache de configuration : php artisan config:clear');
        $this->info('💡 Pensez à vider le cache des vues : php artisan view:clear');
    }

    private function fixTableEncoding($tableName)
    {
        $this->info("🔄 Correction de la table : {$tableName}");

        // Obtenir les colonnes de type texte
        $columns = DB::select("
            SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_NAME = ? AND TABLE_SCHEMA = ? AND DATA_TYPE IN ('varchar', 'text', 'mediumtext', 'longtext')
        ", [$tableName, config('database.connections.mysql.database')]);

        foreach ($columns as $column) {
            $columnName = $column->COLUMN_NAME;

            // Corriger l'encodage des données existantes
            try {
                DB::statement("
                    UPDATE `{$tableName}`
                    SET `{$columnName}` = CONVERT(CAST(CONVERT(`{$columnName}` USING latin1) AS BINARY) USING utf8mb4)
                    WHERE `{$columnName}` IS NOT NULL AND `{$columnName}` != ''
                ");
            } catch (\Exception $e) {
                $this->warn("⚠️ Impossible de corriger la colonne {$columnName} : " . $e->getMessage());
            }
        }

        $this->info("✅ Table {$tableName} corrigée");
    }
}
