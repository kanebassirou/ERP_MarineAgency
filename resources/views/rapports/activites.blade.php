@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Rapport d'activités des employés</h4>
        <div>
            <a href="{{ route('rapports.activites.export.excel', request()->all()) }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('rapports.activites') }}" class="row g-2">
                <div class="col-md-3">
                    <label class="form-label">Employé</label>
                    <select name="employe_id" class="form-select">
                        <option value="">Tous</option>
                        @foreach($employes as $emp)
                            <option value="{{ $emp->id }}" {{ ($filters['employe_id'] ?? '') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }} ({{ $emp->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="en_attente" {{ ($filters['statut'] ?? '') === 'en_attente' ? 'selected' : '' }}>En attente</option>
                        <option value="en_cours" {{ ($filters['statut'] ?? '') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="terminee" {{ ($filters['statut'] ?? '') === 'terminee' ? 'selected' : '' }}>Terminée</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Du</label>
                    <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control" />
                </div>
                <div class="col-md-2">
                    <label class="form-label">Au</label>
                    <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control" />
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Filtrer</button>
                    <a href="{{ route('rapports.activites') }}" class="btn btn-light">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">Total tâches</div>
                <div class="h4 mb-0">{{ $stats['total'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">En attente</div>
                <div class="h4 mb-0 text-secondary">{{ $stats['en_attente'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">En cours</div>
                <div class="h4 mb-0 text-warning">{{ $stats['en_cours'] }}</div>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <div class="text-muted">Terminées</div>
                <div class="h4 mb-0 text-success">{{ $stats['terminee'] }}</div>
            </div></div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-3">Répartition par statut</h6>
                    <canvas id="chartByStatus" height="160"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="mb-3">Activité dans le temps</h6>
                    <canvas id="chartTimeline" height="160"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Répartition par employé -->
    @if(!empty($stats['par_employe']))
    <div class="card mb-3">
        <div class="card-body">
            <h6 class="mb-3">Par employé</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">En attente</th>
                            <th class="text-center">En cours</th>
                            <th class="text-center">Terminées</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['par_employe'] as $row)
                            <tr>
                                <td>{{ $row['nom'] }}</td>
                                <td class="text-center">{{ $row['total'] }}</td>
                                <td class="text-center">{{ $row['en_attente'] }}</td>
                                <td class="text-center">{{ $row['en_cours'] }}</td>
                                <td class="text-center">{{ $row['terminee'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Liste des tâches -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Statut</th>
                            <th>Assignée le</th>
                            <th>Démarrage</th>
                            <th>Échéance</th>
                            <th>Fin</th>
                            <th>Priorité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($taches as $tache)
                            <tr>
                                <td>{{ optional($tache->employe)->name ?? '—' }}</td>
                                <td>{{ $tache->titre }}</td>
                                <td>
                                    @php $desc = $tache->description ?? ''; @endphp
                                    <span title="{{ $desc }}">{{ Str::limit($desc, 80) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $tache->statut_color }}">{{ $tache->statut_text }}</span>
                                </td>
                                <td>{{ optional($tache->date_assignation)?->format('d/m/Y H:i') }}</td>
                                <td>{{ optional($tache->date_demarrage)?->format('d/m/Y H:i') }}</td>
                                <td>{{ optional($tache->date_echeance)?->format('d/m/Y') }}</td>
                                <td>{{ optional($tache->date_completion)?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $tache->priorite_color }}">{{ ucfirst($tache->priorite ?? '—') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Aucune tâche trouvée pour ces filtres.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function() {
        const byStatus = @json($chartByStatus ?? ['labels'=>[], 'data'=>[]]);
        const timeline = @json($chartTimeline ?? ['labels'=>[], 'data'=>[]]);

        const ctx1 = document.getElementById('chartByStatus');
        if (ctx1) {
            new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: byStatus.labels,
                    datasets: [{
                        data: byStatus.data,
                        backgroundColor: ['#6c757d', '#ffc107', '#28a745'],
                    }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' }}}
            });
        }

        const ctx2 = document.getElementById('chartTimeline');
        if (ctx2) {
            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: timeline.labels,
                    datasets: [{
                        label: 'Tâches assignées',
                        data: timeline.data,
                        borderColor: '#0d6efd',
                        backgroundColor: 'rgba(13,110,253,0.15)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false }}}
            });
        }
    })();
</script>
@endpush
