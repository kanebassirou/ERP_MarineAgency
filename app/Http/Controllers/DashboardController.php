<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devis;
use App\Models\Facture;
use App\Models\Service;
use App\Models\Stock;
use App\Models\Mouvement;
use App\Models\Pourboire;
use App\Models\FactureStatusHistory;
use App\Models\Tache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $now = Carbon::now();

        // Période sélectionnée: semaine | mois | trimestre | annee
        $periode = $request->get('periode', 'mois');

        // Déterminer les bornes de période et période précédente
        switch ($periode) {
            case 'semaine':
                $rangeStart = $now->copy()->startOfWeek(Carbon::MONDAY);
                $rangeEnd = $now->copy();
                $prevRangeStart = $rangeStart->copy()->subWeek();
                $prevRangeEnd = $rangeEnd->copy()->subWeek();
                $periodeLabel = 'Semaine en cours';
                break;
            case 'trimestre':
                $currentQuarter = intval(ceil($now->quarter));
                $rangeStart = $now->copy()->firstOfQuarter();
                $rangeEnd = $now->copy();
                $prevQuarterStart = $rangeStart->copy()->subQuarter();
                $prevQuarterEnd = $prevQuarterStart->copy()->endOfQuarter();
                $prevRangeStart = $prevQuarterStart;
                $prevRangeEnd = min($prevQuarterEnd, $prevQuarterStart->copy()->addDays($rangeEnd->diffInDays($rangeStart)));
                $periodeLabel = 'Trimestre en cours';
                break;
            case 'annee':
                $rangeStart = $now->copy()->startOfYear();
                $rangeEnd = $now->copy();
                $prevRangeStart = $rangeStart->copy()->subYear();
                $prevRangeEnd = $rangeEnd->copy()->subYear();
                $periodeLabel = 'Année en cours';
                break;
            case 'mois':
            default:
                $rangeStart = $now->copy()->startOfMonth();
                $rangeEnd = $now->copy();
                $prevRangeStart = $now->copy()->subMonth()->startOfMonth();
                $prevRangeEnd = $now->copy()->subMonth()->endOfMonth();
                $periodeLabel = 'Mois en cours';
        }

        // Chiffre d'affaires
        $ventesJour = (float) Facture::whereDate('date_facture', $today)
            ->where('statut_paiement', 'Payé')
            ->sum('montant_ttc');

        $ventesMois = (float) Facture::whereBetween('date_facture', [$rangeStart, $rangeEnd])
            ->where('statut_paiement', 'Payé')
            ->sum('montant_ttc');

        $ventesMoisPrec = (float) Facture::whereBetween('date_facture', [$prevRangeStart, $prevRangeEnd])
            ->where('statut_paiement', 'Payé')
            ->sum('montant_ttc');

        $evolMoisPct = $ventesMoisPrec > 0 ? round((($ventesMois - $ventesMoisPrec) / $ventesMoisPrec) * 100, 2) : null;

        // Devis
        $devisTotal = (int) Devis::count();
        $devisMois = (int) Devis::whereBetween('date', [$rangeStart, $rangeEnd])->count();
        $devisValides = (int) Devis::where('statut', 'Validé')->count();
        $devisAttente = (int) Devis::where('statut', 'En attente')->count();
        $devisRefuses = (int) Devis::where('statut', 'Refusé')->count();

        // Services
        $servicesTotal = (int) Service::count();

        // Factures
        $facturesTotal = (int) Facture::count();
        $facturesPayees = (int) Facture::where('statut_paiement', 'Payé')->count();
        $facturesEnAttente = (int) Facture::where('statut_paiement', '!=', 'Payé')->count();
        $facturesEnRetard = (int) Facture::whereIn('statut_paiement', ['En attente', 'Partiel', 'Impayé'])
            ->where(function ($q) use ($today) {
                $q->whereDate('date_echeance', '<', $today)
                  ->orWhereDate('due_date', '<', $today);
            })->count();

        $impayees30j = (int) Facture::where('solde_restant', '>', 0)
            ->whereDate('due_date', '<', $now->copy()->subDays(30))
            ->count();
        $montantEnRetard = (float) Facture::where('solde_restant', '>', 0)
            ->whereDate('due_date', '<', $today)
            ->sum('solde_restant');

        // Stocks: alertes
        $stocksRupture = (int) Stock::where('quantite_actuelle', 0)->count();
        $stocksFaibles = (int) Stock::whereColumn('quantite_actuelle', '<=', 'quantite_min')
            ->where('quantite_actuelle', '>', 0)->count();
        $stocksExpirant = (int) Stock::whereNotNull('date_expiration')
            ->whereDate('date_expiration', '<=', $now->copy()->addDays(60))
            ->count();

        // Tâches - AJOUTÉ
        $tachesTotal = (int) Tache::count();
        $tachesEnAttente = (int) Tache::where('statut', 'en_attente')->count();
        $tachesEnCours = (int) Tache::where('statut', 'en_cours')->count();
        $tachesTerminees = (int) Tache::where('statut', 'terminee')->count();
        
        // Tâches terminées récemment (dernières 7 jours) - AJOUTÉ
        $tachesTermineesRecentes = (int) Tache::where('statut', 'terminee')
            ->where('date_completion', '>=', $now->copy()->subDays(7))
            ->count();

        // Tâches récentes pour affichage détaillé
        $tachesRecentes = Tache::with('employe')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Paiements et pourboires de la période
        $paiementsMois = (float) FactureStatusHistory::whereNotNull('montant_paiement')
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->sum('montant_paiement');
        $pourboiresMois = (float) Pourboire::whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->sum('montant');

        // Données graphiques
        $cacheKeyCharts = sprintf('dashboard:charts:%s:%s:%s', $periode, $rangeStart->toDateString(), $rangeEnd->toDateString());
        $charts = Cache::remember($cacheKeyCharts, 300, function () use ($rangeStart, $rangeEnd) {
            $labels = [];
            $cursor = $rangeStart->copy()->startOfDay();
            while ($cursor->lte($rangeEnd)) {
                $labels[] = $cursor->format('Y-m-d');
                $cursor->addDay();
            }

            $caRaw = Facture::selectRaw('DATE(date_facture) as day, SUM(montant_ttc) as total')
                ->whereBetween('date_facture', [$rangeStart, $rangeEnd])
                ->where('statut_paiement', 'Payé')
                ->groupBy('day')
                ->pluck('total', 'day')
                ->toArray();

            $caByDay = array_map(function ($d) use ($caRaw) {
                return (float) ($caRaw[$d] ?? 0);
            }, $labels);

            $encRaw = FactureStatusHistory::selectRaw('DATE(created_at) as day, SUM(montant_paiement) as total')
                ->whereNotNull('montant_paiement')
                ->whereBetween('created_at', [$rangeStart, $rangeEnd])
                ->groupBy('day')
                ->pluck('total', 'day')
                ->toArray();

            $encByDay = array_map(function ($d) use ($encRaw) {
                return (float) ($encRaw[$d] ?? 0);
            }, $labels);

            $labelsDisplay = array_map(function ($d) {
                return Carbon::parse($d)->format('d/m');
            }, $labels);

            return [
                'labels' => $labelsDisplay,
                'ca' => $caByDay,
                'encaissements' => $encByDay,
            ];
        });

        // Activités récentes
        $recentFactures = FactureStatusHistory::with(['facture'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($h) {
                $isPayment = !is_null($h->montant_paiement) && $h->montant_paiement > 0;
                return [
                    'date' => $h->created_at,
                    'type' => $isPayment ? 'paiement' : 'facture',
                    'text' => $isPayment
                        ? ("Paiement de " . number_format((float)$h->montant_paiement, 0, ',', ' ') . " FCFA - Facture " . ($h->facture->numero_facture ?? ''))
                        : ("Facture " . ($h->facture->numero_facture ?? '') . " → " . ($h->statut_nouveau ?? '')),
                    'style' => $isPayment ? 'success' : 'primary',
                ];
            });

        $recentMouvements = Mouvement::with(['stock'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($m) {
                $style = $m->type === 'sortie' ? 'warning' : 'info';
                $lib = $m->type === 'sortie' ? 'Sortie' : 'Entrée';
                return [
                    'date' => $m->created_at,
                    'type' => 'mouvement',
                    'text' => $lib . " stock - " . ($m->stock->nom_produit ?? 'Produit') . " (" . (int)$m->quantite . ")",
                    'style' => $style,
                ];
            });

        $recentActivities = $recentFactures->concat($recentMouvements)
            ->sortByDesc('date')
            ->take(6)
            ->values()
            ->all();

        // Extra: Top clients, stocks à réapprovisionner, derniers devis
        $extraCacheKey = sprintf('dashboard:extra:%s:%s:%s', $periode, $rangeStart->toDateString(), $rangeEnd->toDateString());
        [$topClients, $lowStocks, $recentDevis] = Cache::remember($extraCacheKey, 300, function () use ($rangeStart, $rangeEnd) {
            $topClients = Facture::select('client', DB::raw('SUM(montant_ttc) as total'))
                ->whereBetween('date_facture', [$rangeStart, $rangeEnd])
                ->where('statut_paiement', 'Payé')
                ->groupBy('client')
                ->orderByDesc('total')
                ->limit(5)
                ->get();

            $lowStocks = Stock::whereColumn('quantite_actuelle', '<=', 'quantite_min')
                ->orderBy('quantite_actuelle', 'asc')
                ->limit(5)
                ->get(['nom_produit', 'quantite_actuelle', 'quantite_min']);

            $recentDevis = Devis::orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['numero', 'client', 'montant', 'statut', 'created_at']);

            return [$topClients, $lowStocks, $recentDevis];
        });

        $bypassCache = $request->boolean('no_cache') || app()->environment('local');
        if ($bypassCache) {
            $stats = [
                'ventes' => [
                    'jour' => $ventesJour,
                    'mois' => $ventesMois,
                    'mois_prec' => $ventesMoisPrec,
                    'evol_mois_pct' => $evolMoisPct,
                    'paiements_mois' => $paiementsMois,
                    'pourboires_mois' => $pourboiresMois,
                ],
                'taches' => [
                    'total' => $tachesTotal,
                    'en_attente' => $tachesEnAttente,
                    'en_cours' => $tachesEnCours,
                    'terminees' => $tachesTerminees,
                    'terminees_recentes' => $tachesTermineesRecentes, // AJOUTÉ
                ],
                'devis' => [
                    'total' => $devisTotal,
                    'mois' => $devisMois,
                    'valides' => $devisValides,
                    'attente' => $devisAttente,
                    'refuses' => $devisRefuses,
                ],
                'services' => [
                    'total' => $servicesTotal,
                ],
                'factures' => [
                    'total' => $facturesTotal,
                    'payees' => $facturesPayees,
                    'en_attente' => $facturesEnAttente,
                    'en_retard' => $facturesEnRetard,
                    'impayees_30j' => $impayees30j,
                    'montant_en_retard' => $montantEnRetard,
                ],
                'alerts' => [
                    'stocks_rupture' => $stocksRupture,
                    'stocks_faibles' => $stocksFaibles,
                    'stocks_expirant' => $stocksExpirant,
                ],
            ];
        } else {
            $cacheKeyStats = sprintf('dashboard:stats:%s:%s:%s', $periode, $rangeStart->toDateString(), $rangeEnd->toDateString());
            $stats = Cache::remember($cacheKeyStats, 300, function () use (
                $ventesJour, $ventesMois, $ventesMoisPrec, $evolMoisPct,
                $devisTotal, $devisMois, $devisValides, $devisAttente, $devisRefuses,
                $servicesTotal, $facturesTotal, $facturesPayees, $facturesEnAttente, $facturesEnRetard,
                $impayees30j, $montantEnRetard, $paiementsMois, $pourboiresMois,
                $stocksRupture, $stocksFaibles, $stocksExpirant,
                $tachesTotal, $tachesEnAttente, $tachesEnCours, $tachesTerminees, $tachesTermineesRecentes
            ) {
                return [
                    'ventes' => [
                        'jour' => $ventesJour,
                        'mois' => $ventesMois,
                        'mois_prec' => $ventesMoisPrec,
                        'evol_mois_pct' => $evolMoisPct,
                        'paiements_mois' => $paiementsMois,
                        'pourboires_mois' => $pourboiresMois,
                    ],
                    'taches' => [
                        'total' => $tachesTotal,
                        'en_attente' => $tachesEnAttente,
                        'en_cours' => $tachesEnCours,
                        'terminees' => $tachesTerminees,
                        'terminees_recentes' => $tachesTermineesRecentes, // AJOUTÉ
                    ],
                    'devis' => [
                        'total' => $devisTotal,
                        'mois' => $devisMois,
                        'valides' => $devisValides,
                        'attente' => $devisAttente,
                        'refuses' => $devisRefuses,
                    ],
                    'services' => [
                        'total' => $servicesTotal,
                    ],
                    'factures' => [
                        'total' => $facturesTotal,
                        'payees' => $facturesPayees,
                        'en_attente' => $facturesEnAttente,
                        'en_retard' => $facturesEnRetard,
                        'impayees_30j' => $impayees30j,
                        'montant_en_retard' => $montantEnRetard,
                    ],
                    'alerts' => [
                        'stocks_rupture' => $stocksRupture,
                        'stocks_faibles' => $stocksFaibles,
                        'stocks_expirant' => $stocksExpirant,
                    ],
                ];
            });
        }

        return view('dashboard', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'charts' => $charts,
            'periode' => $periode,
            'periode_label' => $periodeLabel,
            'topClients' => $topClients,
            'lowStocks' => $lowStocks,
            'recentDevis' => $recentDevis,
            'tachesRecentes' => $tachesRecentes,
        ]);
    }
}