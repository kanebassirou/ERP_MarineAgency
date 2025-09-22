@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">Tableau de bord - Administrateur</h1>
                    <p class="text-muted">Vue d'ensemble du système de gestion des courriers</p>
                </div>
                <div class="text-end">
                    <small class="text-muted">Dernière mise à jour : {{ now()->format('d/m/Y à H:i') }}</small>
                </div>
            </div>

            <!-- Statistiques principales -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-envelope-fill text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="small text-muted">Total Courriers</div>
                                    <div class="h4 mb-0">{{ number_format($stats['total_courriers']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-star-fill text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="small text-muted">Nouveaux</div>
                                    <div class="h4 mb-0">{{ number_format($stats['courriers_nouveaux']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-clock-fill text-warning" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="small text-muted">En cours</div>
                                    <div class="h4 mb-0">{{ number_format($stats['courriers_en_cours']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="small text-muted">Traités</div>
                                    <div class="h4 mb-0">{{ number_format($stats['courriers_traites']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deuxième ligne de statistiques -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-archive-fill text-secondary" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="small text-muted">Archivés</div>
                                    <div class="h4 mb-0">{{ number_format($stats['courriers_archives']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-people-fill text-info" style="font-size: 2rem;"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="small text-muted">Utilisateurs</div>
                                    <div class="h4 mb-0">{{ number_format($stats['total_utilisateurs']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <!-- Actions rapides -->
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-lightning me-2"></i>Actions rapides
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <a href="{{ route('courriers-entrants.create') }}" class="btn btn-primary w-100">
                                        <i class="bi bi-plus-circle me-2"></i>Nouveau courrier
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('courriers-entrants.index') }}" class="btn btn-outline-primary w-100">
                                        <i class="bi bi-list me-2"></i>Voir tous les courriers
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Graphique des courriers par mois -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-bar-chart me-2"></i>Évolution des courriers (6 derniers mois)
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="courriersChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Derniers courriers -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-clock-history me-2"></i>Derniers courriers
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($derniersCourriers->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($derniersCourriers as $courrier)
                                    <div class="list-group-item d-flex justify-content-between align-items-start px-0">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $courrier->numero_reference }}</h6>
                                            <p class="mb-1 small text-truncate" style="max-width: 200px;">
                                                {{ $courrier->objet_courrier }}
                                            </p>
                                            <small class="text-muted">{{ $courrier->nom_expediteur }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge {{ $courrier->statut_class }}">
                                                {{ $courrier->statut_label }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $courrier->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                
                                <div class="mt-3">
                                    <a href="{{ route('courriers-entrants.index') }}" class="btn btn-sm btn-outline-primary w-100">
                                        Voir tous les courriers
                                    </a>
                                </div>
                            @else
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-envelope display-4"></i>
                                    <p class="mt-2">Aucun courrier enregistré</p>
                                    <a href="{{ route('courriers-entrants.create') }}" class="btn btn-primary">
                                        Créer le premier courrier
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Répartition par statut -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="bi bi-pie-chart me-2"></i>Répartition par statut
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @php
                                    $totalCourriers = $stats['total_courriers'] ?: 1; // Éviter la division par zéro
                                @endphp
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="progress mx-auto mb-2" style="width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(#0d6efd 0deg {{ ($stats['courriers_nouveaux'] / $totalCourriers) * 360 }}deg, #e9ecef {{ ($stats['courriers_nouveaux'] / $totalCourriers) * 360 }}deg);">
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-white rounded-circle" style="width: 70px; height: 70px; margin: 15px;">
                                                <span class="fw-bold">{{ number_format(($stats['courriers_nouveaux'] / $totalCourriers) * 100, 1) }}%</span>
                                            </div>
                                        </div>
                                        <h6 class="text-primary">Nouveaux</h6>
                                        <p class="mb-0">{{ $stats['courriers_nouveaux'] }} courriers</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="progress mx-auto mb-2" style="width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(#ffc107 0deg {{ ($stats['courriers_en_cours'] / $totalCourriers) * 360 }}deg, #e9ecef {{ ($stats['courriers_en_cours'] / $totalCourriers) * 360 }}deg);">
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-white rounded-circle" style="width: 70px; height: 70px; margin: 15px;">
                                                <span class="fw-bold">{{ number_format(($stats['courriers_en_cours'] / $totalCourriers) * 100, 1) }}%</span>
                                            </div>
                                        </div>
                                        <h6 class="text-warning">En cours</h6>
                                        <p class="mb-0">{{ $stats['courriers_en_cours'] }} courriers</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="progress mx-auto mb-2" style="width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(#198754 0deg {{ ($stats['courriers_traites'] / $totalCourriers) * 360 }}deg, #e9ecef {{ ($stats['courriers_traites'] / $totalCourriers) * 360 }}deg);">
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-white rounded-circle" style="width: 70px; height: 70px; margin: 15px;">
                                                <span class="fw-bold">{{ number_format(($stats['courriers_traites'] / $totalCourriers) * 100, 1) }}%</span>
                                            </div>
                                        </div>
                                        <h6 class="text-success">Traités</h6>
                                        <p class="mb-0">{{ $stats['courriers_traites'] }} courriers</p>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="progress mx-auto mb-2" style="width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(#6c757d 0deg {{ ($stats['courriers_archives'] / $totalCourriers) * 360 }}deg, #e9ecef {{ ($stats['courriers_archives'] / $totalCourriers) * 360 }}deg);">
                                            <div class="d-flex align-items-center justify-content-center h-100 bg-white rounded-circle" style="width: 70px; height: 70px; margin: 15px;">
                                                <span class="fw-bold">{{ number_format(($stats['courriers_archives'] / $totalCourriers) * 100, 1) }}%</span>
                                            </div>
                                        </div>
                                        <h6 class="text-secondary">Archivés</h6>
                                        <p class="mb-0">{{ $stats['courriers_archives'] }} courriers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des courriers par mois
    const ctx = document.getElementById('courriersChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($statsParMois, 'mois')) !!},
            datasets: [{
                label: 'Courriers créés',
                data: {!! json_encode(array_column($statsParMois, 'total')) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endpush
@endsection