<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarineAgencie - Dashboard</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <!-- Fixed Top Header -->
        <x-header />

        <!-- Scrollable Content Area -->
        <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">{{ $periode_label ?? 'Tableau de bord' }}</h5>
                <form method="get" action="{{ route('dashboard') }}" class="d-flex align-items-center gap-2">
                    <select name="periode" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 180px;">
                        <option value="semaine" {{ ($periode ?? '') === 'semaine' ? 'selected' : '' }}>Semaine</option>
                        <option value="mois" {{ ($periode ?? 'mois') === 'mois' ? 'selected' : '' }}>Mois</option>
                        <option value="trimestre" {{ ($periode ?? '') === 'trimestre' ? 'selected' : '' }}>Trimestre</option>
                        <option value="annee" {{ ($periode ?? '') === 'annee' ? 'selected' : '' }}>Année</option>
                    </select>
                    <noscript>
                        <button type="submit" class="btn btn-sm btn-primary">Filtrer</button>
                    </noscript>
                </form>
            </div>
            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Ventes du jour</small>
                            <h4 class="mb-1">{{ number_format($stats['ventes']['jour'] ?? 0, 0, ',', ' ') }} FCFA</h4>
                            @php $evol = $stats['ventes']['evol_mois_pct'] ?? null; @endphp
                            @if(!is_null($evol))
                                <small class="{{ $evol >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $evol >= 0 ? '+' : '' }}{{ $evol }}% vs mois dernier
                                </small>
                            @else
                                <small class="text-muted">Pas de comparaison</small>
                            @endif
                            <div class="mt-2 d-flex gap-2">
                                <span class="badge bg-success">Paiements: {{ number_format($stats['ventes']['paiements_mois'] ?? 0, 0, ',', ' ') }}</span>
                                <span class="badge bg-secondary">Pourboires: {{ number_format($stats['ventes']['pourboires_mois'] ?? 0, 0, ',', ' ') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Devis (ce mois)</small>
                            <h4 class="mb-1">{{ $stats['devis']['mois'] ?? 0 }}</h4>
                            <small class="text-muted">Total: {{ $stats['devis']['total'] ?? 0 }} | Validés: {{ $stats['devis']['valides'] ?? 0 }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Services</small>
                            <h4 class="mb-1">{{ $stats['services']['total'] ?? 0 }}</h4>
                            <small class="text-muted">Références actives</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Factures en attente</small>
                            <h4 class="mb-1">{{ $stats['factures']['en_attente'] ?? 0 }}</h4>
                            <small class="{{ ($stats['factures']['en_retard'] ?? 0) > 0 ? 'text-danger' : 'text-muted' }}">
                                En retard: {{ $stats['factures']['en_retard'] ?? 0 }}
                            </small>
                            <div>
                                <small class="text-muted">Impayées 30j+: {{ $stats['factures']['impayees_30j'] ?? 0 }}</small>
                            </div>
                            <div>
                                <small class="text-muted">Montant en retard: {{ number_format($stats['factures']['montant_en_retard'] ?? 0, 0, ',', ' ') }} FCFA</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
    <!-- Statistiques des tâches -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Total des tâches</small>
                <h4 class="mb-1">{{ $stats['taches']['total'] ?? 0 }}</h4>
                <div class="mt-2">
                    <span class="badge bg-secondary me-1">En attente: {{ $stats['taches']['en_attente'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Tâches en cours</small>
                <h4 class="mb-1 text-warning">{{ $stats['taches']['en_cours'] ?? 0 }}</h4>
                <small class="text-muted">Actuellement en traitement</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Tâches terminées</small>
                <h4 class="mb-1 text-success">{{ $stats['taches']['terminees'] ?? 0 }}</h4>
                <small class="text-muted">Complétées avec succès</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Taux de complétion</small>
                @php
                    $total = ($stats['taches']['total'] ?? 0);
                    $terminees = ($stats['taches']['terminees'] ?? 0);
                    $taux = $total > 0 ? round(($terminees / $total) * 100) : 0;
                @endphp
                <h4 class="mb-1">{{ $taux }}%</h4>
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: {{ $taux }}%" 
                         aria-valuenow="{{ $taux }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

            <!-- Alerts -->
            <div class="mb-4">
                <h6 class="mb-3">
                    <i class="bi bi-exclamation-triangle text-warning me-2"></i> Alertes système
                </h6>
                <a href="{{ route('stocks.index', ['statut' => 'rupture']) }}" class="text-decoration-none">
                    <div class="alert alert-danger d-flex justify-content-between align-items-center" role="alert">
                        <span>{{ $stats['alerts']['stocks_rupture'] ?? 0 }} produits en rupture de stock</span>
                        <span class="badge bg-danger">Voir</span>
                    </div>
                </a>
                <a href="{{ route('stocks.index') }}?expirant=60" class="text-decoration-none">
                    <div class="alert alert-warning d-flex justify-content-between align-items-center" role="alert">
                        <span>{{ $stats['alerts']['stocks_expirant'] ?? 0 }} produits expirent dans 60 jours</span>
                        <span class="badge bg-warning text-dark">Voir</span>
                    </div>
                </a>
                <a href="{{ route('factures.index') }}?filtre=en_retard_30" class="text-decoration-none">
                    <div class="alert alert-danger d-flex justify-content-between align-items-center" role="alert">
                        <span>{{ $stats['factures']['impayees_30j'] ?? 0 }} factures impayées depuis 30 jours</span>
                        <span class="badge bg-danger">Voir</span>
                    </div>
                </a>
                <!-- Alerte Tâches terminées - NOUVEAU -->
@if(($stats['taches']['terminees_recentes'] ?? 0) > 0)
    <a href="{{ route('agenda.index') }}?filtre=terminees" class="text-decoration-none">
        <div class="alert alert-success d-flex justify-content-between align-items-center" role="alert">
            <span>
                <i class="bi bi-check-circle me-2"></i>
                {{ $stats['taches']['terminees_recentes'] }} 
                {{ $stats['taches']['terminees_recentes'] > 1 ? 'tâches terminées' : 'tâche terminée' }} 
                cette semaine
            </span>
            <span class="badge bg-success">Voir</span>
        </div>
    </a>
@endif
            </div>

            <!-- Graphiques: CA et Encaissements -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Chiffre d'affaires</span>
                        </div>
                        <div class="card-body">
                            <canvas id="chartCA" height="120"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Encaissements</span>
                        </div>
                        <div class="card-body">
                            <canvas id="chartEnc" height="120"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Rapides -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <a href="{{ route('vent-module') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 position-relative">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-cart fs-1 me-3 text-primary"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold mb-0 text-dark">Nouvelle vente / Service</h6>
                                        <small class="text-muted d-block">Créer devis & factures</small>
                                    </div>
                                </div>
                                <span class="stretched-link" aria-hidden="true"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('stocks.index') }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 position-relative">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-box fs-1 me-3 text-success"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold mb-0 text-dark">Gestion stock</h6>
                                        <small class="text-muted d-block">Entrées, sorties, inventaire</small>
                                    </div>
                                </div>
                                <span class="stretched-link" aria-hidden="true"></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="text-decoration-none">
                        <div class="card border-0 shadow-sm h-100 position-relative">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-ship fs-1 me-3 text-warning"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold mb-0 text-dark">Gestion des navires</h6>
                                        <small class="text-muted d-block">Fiches, statuts & suivi</small>
                                    </div>
                                </div>
                                <span class="stretched-link" aria-hidden="true"></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Activités Récentes -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0 fw-bold">Activités récentes</h6>
                </div>
                <div class="list-group list-group-flush">
                    @forelse(($recentActivities ?? []) as $act)
                        @php
                            $bg = match($act['style']){
                                'success' => '#e9f9ee',
                                'primary' => '#eef4ff',
                                'warning' => '#fff6e9',
                                'info' => '#e9f3ff',
                                default => '#f8f9fa'
                            };
                            $icon = match($act['type']){
                                'paiement' => 'bi-cash-coin text-success',
                                'facture' => 'bi-receipt text-primary',
                                'mouvement' => 'bi-box text-info',
                                default => 'bi-info-circle'
                            };
                        @endphp
                        <div class="list-group-item d-flex justify-content-between align-items-center" style="background-color: {{ $bg }}">
                            <div>
                                <i class="bi {{ $icon }} me-2"></i> {{ $act['text'] }}
                            </div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($act['date'])->diffForHumans() }}</small>
                        </div>
                    @empty
                        <div class="list-group-item">
                            <small class="text-muted">Aucune activité récente</small>
                        </div>
                    @endforelse
                </div>
            </div>


            <!-- Sections utiles -->
            <div class="row g-3 mt-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Top clients ({{ $periode_label ?? '' }})</span>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse(($topClients ?? []) as $cli)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-truncate" style="max-width: 65%" title="{{ $cli->client }}">{{ $cli->client ?? '—' }}</span>
                                    <span class="fw-semibold">{{ number_format((float)$cli->total, 0, ',', ' ') }} FCFA</span>
                                </div>
                            @empty
                                <div class="list-group-item"><small class="text-muted">Aucune donnée</small></div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                            <span class="fw-bold">À réapprovisionner</span>
                            <a href="{{ route('stocks.index', ['statut' => 'stock_faible']) }}" class="small">Voir tout</a>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse(($lowStocks ?? []) as $s)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-truncate" style="max-width: 60%" title="{{ $s->nom_produit }}">{{ $s->nom_produit }}</span>
                                    <span class="badge bg-warning text-dark">{{ (int)$s->quantite_actuelle }} / {{ (int)$s->quantite_min }}</span>
                                </div>
                            @empty
                                <div class="list-group-item"><small class="text-muted">Rien à signaler</small></div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Derniers devis</span>
                            <a href="{{ route('devis.index') }}" class="small">Voir tout</a>
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse(($recentDevis ?? []) as $d)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="me-2 text-truncate" style="max-width: 60%">
                                        <div class="fw-semibold">{{ $d->numero ?? '—' }}</div>
                                        <small class="text-muted">{{ $d->client ?? '' }}</small>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold">{{ number_format((float)$d->montant, 0, ',', ' ') }} FCFA</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($d->created_at)->diffForHumans() }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item"><small class="text-muted">Aucun devis récent</small></div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function(){
            const labels = @json($charts['labels'] ?? []);
            const caData = @json($charts['ca'] ?? []);
            const encData = @json($charts['encaissements'] ?? []);

            const fmt = (v) => new Intl.NumberFormat('fr-FR').format(v || 0);

            if (document.getElementById('chartCA')) {
                new Chart(document.getElementById('chartCA'), {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: "CA (FCFA)",
                            data: caData,
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13,110,253,0.1)',
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { ticks: { callback: (v) => fmt(v) } }
                        },
                        plugins: {
                            legend: { display: true }
                        }
                    }
                });
            }

            if (document.getElementById('chartEnc')) {
                new Chart(document.getElementById('chartEnc'), {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: "Encaissements (FCFA)",
                            data: encData,
                            backgroundColor: 'rgba(25,135,84,0.4)',
                            borderColor: '#198754'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { ticks: { callback: (v) => fmt(v) } }
                        },
                        plugins: {
                            legend: { display: true }
                        }
                    }
                });
            }
        })();
    </script>
</body>
</html>
