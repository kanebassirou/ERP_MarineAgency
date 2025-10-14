<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class DebugPointagesColumns extends Command
{
    protected $signature = 'debug:pointages-columns';
    protected $description = 'Affiche la liste des colonnes de la table pointages';

    public function handle(): int
    {
        if (!Schema::hasTable('pointages')) {
            $this->error("La table 'pointages' n'existe pas");
            return self::FAILURE;
        }

        $cols = Schema::getColumnListing('pointages');
        $this->info('Colonnes pointages:');
        foreach ($cols as $c) {
            $this->line('- ' . $c);
        }
        return self::SUCCESS;
    }
}
