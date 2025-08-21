<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Facture;
use Carbon\Carbon;

class MarquerFacturesEnRetard extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'factures:marquer-retard {--dry-run : Simuler sans appliquer les changements}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Marquer automatiquement les factures en retard basé sur leur date d\'échéance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');

        $this->info('🔍 Recherche des factures en retard...');

        // Rechercher les factures qui devraient être en retard
        $facturesEnRetard = Facture::where(function($query) {
                $query->where('due_date', '<', Carbon::now()->toDateString())
                      ->orWhere(function($subQuery) {
                          $subQuery->whereNull('due_date')
                                   ->where('date_echeance', '<', Carbon::now()->toDateString());
                      });
            })
            ->whereIn('statut_facture', [Facture::STATUT_ENVOYEE, Facture::STATUT_PARTIELLEMENT_PAYEE])
            ->get();

        if ($facturesEnRetard->isEmpty()) {
            $this->info('✅ Aucune facture en retard trouvée.');
            return 0;
        }

        $this->table(
            ['Numéro', 'Client', 'Montant TTC', 'Échéance', 'Statut actuel'],
            $facturesEnRetard->map(function ($facture) {
                return [
                    $facture->numero_facture,
                    $facture->client,
                    number_format($facture->montant_ttc, 2) . ' €',
                    ($facture->due_date ?? $facture->date_echeance)->format('d/m/Y'),
                    $facture->statut_facture
                ];
            })->toArray()
        );

        if ($dryRun) {
            $this->warn('🔄 Mode simulation activé - Aucun changement appliqué');
            $this->info("📊 {$facturesEnRetard->count()} facture(s) seraient marquées en retard");
            return 0;
        }

        if (!$this->confirm("Voulez-vous marquer ces {$facturesEnRetard->count()} facture(s) comme en retard ?")) {
            $this->info('❌ Opération annulée');
            return 0;
        }

        $compteur = 0;
        $erreurs = 0;

        foreach ($facturesEnRetard as $facture) {
            try {
                if ($facture->verifierEtMarquerRetard()) {
                    $compteur++;
                    $this->line("✅ {$facture->numero_facture} - {$facture->client}");
                }
            } catch (\Exception $e) {
                $erreurs++;
                $this->error("❌ Erreur pour {$facture->numero_facture}: " . $e->getMessage());
            }
        }

        $this->info("🎯 Traitement terminé:");
        $this->info("  • {$compteur} facture(s) marquée(s) en retard");
        if ($erreurs > 0) {
            $this->warn("  • {$erreurs} erreur(s) rencontrée(s)");
        }

        return 0;
    }
}
