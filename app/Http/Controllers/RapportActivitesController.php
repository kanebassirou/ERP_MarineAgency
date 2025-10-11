<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tache;
use App\Models\User;
use App\Exports\RapportActivitesExport;

class RapportActivitesController extends Controller
{
    /**
     * Page: Rapport d'activités des employés (tâches)
     */
    public function index(Request $request)
    {
        $filters = [
            'employe_id' => $request->input('employe_id'),
            'statut' => $request->input('statut'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        $query = Tache::with(['employe']);

        if (!empty($filters['employe_id'])) {
            $query->where('employe_id', $filters['employe_id']);
        }

        if (!empty($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }

        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            $query->whereBetween('date_assignation', [$filters['date_from'], $filters['date_to']]);
        } elseif (!empty($filters['date_from'])) {
            $query->whereDate('date_assignation', '>=', $filters['date_from']);
        } elseif (!empty($filters['date_to'])) {
            $query->whereDate('date_assignation', '<=', $filters['date_to']);
        }

        $query->orderByDesc('date_assignation');

    $taches = $query->get();

        // Statistiques globales et par employé
        $stats = [
            'total' => $taches->count(),
            'en_attente' => $taches->where('statut', 'en_attente')->count(),
            'en_cours' => $taches->where('statut', 'en_cours')->count(),
            'terminee' => $taches->where('statut', 'terminee')->count(),
            'par_employe' => $taches->groupBy('employe_id')->map(function ($group) {
                $first = $group->first();
                $user = $first?->employe;
                $nom = $user?->name ?? ($user?->prenom . ' ' . $user?->nom ?? '—');
                return [
                    'nom' => $nom,
                    'total' => $group->count(),
                    'en_attente' => $group->where('statut', 'en_attente')->count(),
                    'en_cours' => $group->where('statut', 'en_cours')->count(),
                    'terminee' => $group->where('statut', 'terminee')->count(),
                ];
            })->sortByDesc('total')->values()->all(),
        ];

        // Liste des employés (users) pour le filtre
        $employes = User::orderBy('name')->get(['id', 'name', 'email']);

        // Données pour graphiques
        $chartByStatus = [
            'labels' => ['En attente', 'En cours', 'Terminée'],
            'data' => [
                $stats['en_attente'],
                $stats['en_cours'],
                $stats['terminee']
            ],
        ];

        // Activité dans le temps (par jour d'assignation)
        $timeline = $taches
            ->groupBy(fn($t) => optional($t->date_assignation)?->format('Y-m-d'))
            ->sortKeys()
            ->map(fn($g) => $g->count());

        $chartTimeline = [
            'labels' => array_values($timeline->keys()->toArray()),
            'data' => array_values($timeline->values()->toArray()),
        ];

        return view('rapports.activites', compact('taches', 'filters', 'employes', 'stats', 'chartByStatus', 'chartTimeline'));
    }

    /**
     * Export Excel
     */
    public function exportExcel(Request $request)
    {
        // Reutiliser la logique de filtre
        $filters = [
            'employe_id' => $request->input('employe_id'),
            'statut' => $request->input('statut'),
            'date_from' => $request->input('date_from'),
            'date_to' => $request->input('date_to'),
        ];

        $query = Tache::with(['employe']);
        if (!empty($filters['employe_id'])) { $query->where('employe_id', $filters['employe_id']); }
        if (!empty($filters['statut'])) { $query->where('statut', $filters['statut']); }
        if (!empty($filters['date_from']) && !empty($filters['date_to'])) {
            $query->whereBetween('date_assignation', [$filters['date_from'], $filters['date_to']]);
        } elseif (!empty($filters['date_from'])) {
            $query->whereDate('date_assignation', '>=', $filters['date_from']);
        } elseif (!empty($filters['date_to'])) {
            $query->whereDate('date_assignation', '<=', $filters['date_to']);
        }
        $query->orderByDesc('date_assignation');

        $taches = $query->get();

        $export = new RapportActivitesExport($taches, $filters);
        $file = $export->export();

        $filename = 'rapport_activites_' . now()->format('Ymd_His') . '.xlsx';
        return response()->download($file, $filename)->deleteFileAfterSend(true);
    }
}
