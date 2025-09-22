<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourrierEntrant;
use App\Models\User;

class AdministrateurController extends Controller
{
    /**
     * Display the administrator dashboard.
     */
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_courriers' => CourrierEntrant::count(),
            'courriers_nouveaux' => CourrierEntrant::where('statut', 'nouveau')->count(),
            'courriers_en_cours' => CourrierEntrant::where('statut', 'en_cours')->count(),
            'courriers_traites' => CourrierEntrant::where('statut', 'traite')->count(),
            'courriers_archives' => CourrierEntrant::where('statut', 'archive')->count(),
            'total_utilisateurs' => User::count(),
        ];

        // Derniers courriers entrants
        $derniersCourriers = CourrierEntrant::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Statistiques par mois (derniers 6 mois)
        $statsParMois = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $statsParMois[] = [
                'mois' => $date->format('M Y'),
                'total' => CourrierEntrant::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count()
            ];
        }

        return view('administrateur.index', compact('stats', 'derniersCourriers', 'statsParMois'));
    }
}