<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devis;
use App\Models\Facture;
use App\Models\Service;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $prevMonthStart = $now->copy()->subMonth()->startOfMonth();
        $prevMonthEnd = $now->copy()->subMonth()->endOfMonth();

        // Chiffre d'affaires
        $ventesJour = (float) Facture::whereDate('date_facture', $today)
            ->where('statut_paiement', 'Payé')
            ->sum('montant_ttc');

        $ventesMois = (float) Facture::whereBetween('date_facture', [$startOfMonth, $now])
            ->where('statut_paiement', 'Payé')
            ->sum('montant_ttc');

        $ventesMoisPrec = (float) Facture::whereBetween('date_facture', [$prevMonthStart, $prevMonthEnd])
            ->where('statut_paiement', 'Payé')
            ->sum('montant_ttc');

        $evolMoisPct = $ventesMoisPrec > 0 ? round((($ventesMois - $ventesMoisPrec) / $ventesMoisPrec) * 100, 2) : null;

        // Devis
        $devisTotal = (int) Devis::count();
        $devisMois = (int) Devis::whereBetween('date', [$startOfMonth, $now])->count();
        $devisValides = (int) Devis::where('statut', 'Validé')->count();
        $devisAttente = (int) Devis::where('statut', 'En attente')->count();
        $devisRefuses = (int) Devis::where('statut', 'Refusé')->count();

        // Services
        $servicesTotal = (int) Service::count();

        // Factures
        $facturesTotal = (int) Facture::count();
        $facturesPayees = (int) Facture::where('statut_paiement', 'Payé')->count();
        $facturesEnAttente = (int) Facture::where('statut_paiement', '!=', 'Payé')->count();
        // En retard (si date d'échéance disponible)
        $facturesEnRetard = (int) Facture::whereIn('statut_paiement', ['En attente', 'Partiel', 'Impayé'])
            ->where(function ($q) use ($today) {
                $q->whereDate('date_echeance', '<', $today)
                  ->orWhereDate('due_date', '<', $today);
            })->count();

        $stats = [
            'ventes' => [
                'jour' => $ventesJour,
                'mois' => $ventesMois,
                'mois_prec' => $ventesMoisPrec,
                'evol_mois_pct' => $evolMoisPct,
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
            ],
        ];

        return view('dashboard', compact('stats'));
    }
}
