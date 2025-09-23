@extends('layouts.app')

@section('title', 'État Journalier - Rapports de Statut')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-clipboard-data me-2 text-primary"></i>
                            État Journalier
                        </h1>
                        <p class="text-muted mb-0">Gestion des rapports de statut journalier de cargaison</p>
                    </div>
                    <div>
                        <a href="{{ route('navires.daily-status.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Nouveau Rapport
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('navires.daily-status.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="filterShip" class="form-label fw-medium">Navire</label>
                            <select class="form-select" id="filterShip" name="navire_id">
                                <option value="">Tous les navires</option>
                                @foreach ($navires as $navire)
                                    <option value="{{ $navire->id }}"
                                        {{ request('navire_id') == $navire->id ? 'selected' : '' }}>
                                        {{ $navire->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filterDateFrom" class="form-label fw-medium">Date de début</label>
                            <input type="date" class="form-control" id="filterDateFrom" name="date_from"
                                value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="filterDateTo" class="form-label fw-medium">Date de fin</label>
                            <input type="date" class="form-control" id="filterDateTo" name="date_to"
                                value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-medium d-block">&nbsp;</label>
                            <button type="submit" class="btn btn-outline-primary me-2">
                                <i class="bi bi-funnel me-1"></i>Filtrer
                            </button>
                            <a href="{{ route('navires.daily-status.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Effacer
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reports List -->
        <div class="row" id="reportsList">
            @forelse($reports as $report)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 report-card">
                        <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold text-primary">
                                        {{ $report->navire->nom }}
                                    </h6>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}
                                    </small>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item"
                                                href="{{ route('navires.daily-status.show', $report) }}">
                                                <i class="bi bi-eye me-2"></i>Voir détails
                                            </a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('navires.daily-status.edit', $report) }}">
                                                <i class="bi bi-pencil me-2"></i>Modifier
                                            </a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><button class="dropdown-item text-danger"
                                                onclick="confirmDelete({{ $report->id }})">
                                                <i class="bi bi-trash me-2"></i>Supprimer
                                            </button></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Discharged Last 24h -->
                            <div class="mb-3">
                                <h6 class="text-success fw-semibold mb-2">
                                    <i class="bi bi-arrow-down-circle me-1"></i>Déchargé (24h)
                                </h6>
                                <div class="small text-muted">
                                    @foreach ($report->dischargedDetails->groupBy('bag_type') as $bagType => $details)
                                        @php
                                            $totalSacks = $details->sum('sacks_count');
                                            $totalWeight = $details->sum('total_weight');
                                        @endphp
                                        <div>• {{ $bagType }} kg: {{ number_format($totalSacks) }} sacs
                                            ({{ number_format($totalWeight, 3) }} MT)
                                        </div>
                                    @endforeach
                                    <strong class="text-success">Total:
                                        {{ number_format($report->total_discharged_sacks) }} sacs
                                        ({{ number_format($report->total_discharged_weight, 3) }} MT)</strong>
                                </div>
                            </div>

                            <!-- Cumulative -->
                            <div class="mb-3">
                                <h6 class="text-info fw-semibold mb-2">
                                    <i class="bi bi-bar-chart-line me-1"></i>Cumul total
                                </h6>
                                <div class="small text-muted">
                                    <div>Précédent: {{ number_format($report->previous_cumulative_sacks) }} sacs
                                        ({{ number_format($report->previous_cumulative_weight, 3) }} MT)</div>
                                    <strong class="text-info">Nouveau: {{ number_format($report->new_cumulative_sacks) }}
                                        sacs ({{ number_format($report->new_cumulative_weight, 3) }} MT)</strong>
                                </div>
                            </div>

                            <!-- Remaining on Board -->
                            <div class="mb-0">
                                <h6 class="text-warning fw-semibold mb-2">
                                    <i class="bi bi-box-seam me-1"></i>Restant à bord (ROB)
                                </h6>
                                <div class="small text-muted">
                                    @foreach ($report->remainingDetails->groupBy('bag_type') as $bagType => $details)
                                        @php
                                            $totalSacks = $details->sum('sacks_count');
                                            $totalWeight = $details->sum('total_weight');
                                        @endphp
                                        <div>• {{ $bagType }} kg: {{ number_format($totalSacks) }} sacs
                                            ({{ number_format($totalWeight, 3) }} MT)
                                        </div>
                                    @endforeach
                                    <strong class="text-warning">Total: {{ number_format($report->total_remaining_sacks) }}
                                        sacs ({{ number_format($report->total_remaining_weight, 3) }} MT)</strong>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>Créé le {{ $report->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-12">
                    <div class="text-center py-5">
                        <div class="card border-0">
                            <div class="card-body py-5">
                                <i class="bi bi-clipboard-data display-1 text-muted mb-4"></i>
                                <h4 class="text-muted mb-3">Aucun rapport trouvé</h4>
                                <p class="text-muted mb-4">
                                    @if (request()->hasAny(['navire_id', 'date_from', 'date_to', 'q']))
                                        Aucun rapport ne correspond aux critères de recherche.
                                    @else
                                        Créez votre premier rapport journalier de statut de cargaison.
                                    @endif
                                </p>
                                <a href="{{ route('navires.daily-status.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>Créer un nouveau rapport
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($reports->hasPages())
            <div class="row mt-4">
                <div class="col-12">
                    {{ $reports->appends(request()->query())->links('custom.pagination') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title text-danger fw-bold" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle me-2 text-warning"></i>
                            <div>
                                <strong>Attention !</strong> Cette action est irréversible.
                            </div>
                        </div>
                    </div>
                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer ce rapport journalier ?</p>
                    <p class="text-muted small mb-0">Toutes les données de statut associées seront perdues.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Annuler
                    </button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Bootstrap JS CDN before your script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        function confirmDelete(id) {
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = `{{ route('navires.daily-status.destroy', '') }}/${id}`;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>

    <style>
        .report-card {
            transition: all 0.3s ease;
        }

        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }

            {

            id: 1,
            ship_id: 'atlantic-explorer',
            ship_name: 'Atlantic Explorer',
            date: '2025-08-27',
            discharged_24h: {
                bags_25kg: {
                    count: 36385, weight: 909.625
                }

                ,
                bags_50kg: {
                    count: 19093, weight: 954.650
                }

                ,
                total: {
                    count: 55478, weight: 1864.275
                }
            }

            ,
            cumulative: {
                previous: {
                    count: 550160, weight: 20564.375
                }

                ,
                new_total: {
                    count: 634058, weight: 23353.175
                }
            }

            ,
            remaining: {
                total: {
                    count: 711942, weight: 24096.825
                }

                ,
                bags_25kg: {
                    count: 460011, weight: 11500.275
                }

                ,
                bags_50kg: {
                    count: 251931, weight: 12596.550
                }
            }

            ,
            created_at: '2025-08-27 14:30:00'
        }

        ,
        {

        id: 2,
        ship_id: 'sahel-maritime',
        ship_name: 'Sahel Maritime',
        date: '2025-08-26',
        discharged_24h: {
            bags_25kg: {
                count: 28420, weight: 710.5
            }

            ,
            bags_50kg: {
                count: 15680, weight: 784.0
            }

            ,
            total: {
                count: 44100, weight: 1494.5
            }
        }

        ,
        cumulative: {
            previous: {
                count: 420300, weight: 18250.0
            }

            ,
            new_total: {
                count: 464400, weight: 19744.5
            }
        }

        ,
        remaining: {
            total: {
                count: 580600, weight: 22100.0
            }

            ,
            bags_25kg: {
                count: 350200, weight: 8755.0
            }

            ,
            bags_50kg: {
                count: 230400, weight: 11520.0
            }
        }

        ,
        created_at: '2025-08-26 16:45:00'
        }

        ,
        {

        id: 3,
        ship_id: 'ocean-spirit',
        ship_name: 'Ocean Spirit',
        date: '2025-08-25',
        discharged_24h: {
            bags_25kg: {
                count: 42150, weight: 1053.75
            }

            ,
            bags_50kg: {
                count: 22580, weight: 1129.0
            }

            ,
            total: {
                count: 64730, weight: 2182.75
            }
        }

        ,
        cumulative: {
            previous: {
                count: 680500, weight: 25200.0
            }

            ,
            new_total: {
                count: 745230, weight: 27382.75
            }
        }

        ,
        remaining: {
            total: {
                count: 850770, weight: 32500.0
            }

            ,
            bags_25kg: {
                count: 520150, weight: 13003.75
            }

            ,
            bags_50kg: {
                count: 330620, weight: 16531.0
            }
        }

        ,
        created_at: '2025-08-25 12:20:00'
        }

        ];

        let filteredReports=[...sampleReports];

        document.addEventListener('DOMContentLoaded', function() {
                displayReports(filteredReports);
            });

        function displayReports(reports) {
            const container=document.getElementById('reportsList');
            const emptyState=document.getElementById('emptyState');

            if (reports.length===0) {
                container.innerHTML = '';
                emptyState.style.display = 'block';
                return;
            }

            emptyState.style.display = 'none';

            container.innerHTML=reports.map(report=> ` <div class="col-lg-6 col-xl-4 mb-4"> <div class="card border-0 shadow-sm h-100 report-card" data-ship="${report.ship_id}" data-date="${report.date}"> <div class="card-header bg-primary bg-opacity-10 border-0 py-3"> <div class="d-flex justify-content-between align-items-center"> <div> <h6 class="mb-1 fw-bold text-primary"> <i class="bi bi-ship me-2"></i>$ {
                    report.ship_name
                }

                </h6> <small class="text-muted"> <i class="bi bi-calendar3 me-1"></i>$ {
                    formatDate(report.date)
                }

                </small> </div> <div class="dropdown"> <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"> <i class="bi bi-three-dots-vertical"></i> </button> <ul class="dropdown-menu"> <li> <a class="dropdown-item" href="{{ route('navires.daily-status.edit', '') }}/${report.id}"> <i class="bi bi-pencil me-2"></i>Modifier </a> </li> <li><hr class="dropdown-divider"></li> <li> <a class="dropdown-item text-danger" href="#" onclick="confirmDelete(${report.id})"> <i class="bi bi-trash me-2"></i>Supprimer </a> </li> </ul> </div> </div> </div> <div class="card-body"> < !-- Discharged Last 24h --> <div class="mb-3"> <h6 class="text-success fw-semibold mb-2"> <i class="bi bi-arrow-down-circle me-1"></i>Déchargé (24h) </h6> <div class="small text-muted"> <div>• 25 kg: $ {
                    formatNumber(report.discharged_24h.bags_25kg.count)
                }

                sacs ($ {
                        formatWeight(report.discharged_24h.bags_25kg.weight)
                    }

                    MT)</div> <div>• 50 kg: $ {
                    formatNumber(report.discharged_24h.bags_50kg.count)
                }

                sacs ($ {
                        formatWeight(report.discharged_24h.bags_50kg.weight)
                    }

                    MT)</div> <div class="fw-semibold text-success">Total: $ {
                    formatNumber(report.discharged_24h.total.count)
                }

                sacs ($ {
                        formatWeight(report.discharged_24h.total.weight)
                    }

                    MT)</div> </div> </div> < !-- Cumulative --> <div class="mb-3"> <h6 class="text-info fw-semibold mb-2"> <i class="bi bi-bar-chart me-1"></i>Cumulatif </h6> <div class="small text-muted"> <div>• Précédent: $ {
                    formatNumber(report.cumulative.previous.count)
                }

                sacs ($ {
                        formatWeight(report.cumulative.previous.weight)
                    }

                    MT)</div> <div class="fw-semibold text-info">• Nouveau total: $ {
                    formatNumber(report.cumulative.new_total.count)
                }

                sacs ($ {
                        formatWeight(report.cumulative.new_total.weight)
                    }

                    MT)</div> </div> </div> < !-- Remaining on Board --> <div class="mb-0"> <h6 class="text-warning fw-semibold mb-2"> <i class="bi bi-box-seam me-1"></i>Restant à Bord (ROB) </h6> <div class="small text-muted"> <div>• 25 kg: $ {
                    formatNumber(report.remaining.bags_25kg.count)
                }

                sacs ($ {
                        formatWeight(report.remaining.bags_25kg.weight)
                    }

                    MT)</div> <div>• 50 kg: $ {
                    formatNumber(report.remaining.bags_50kg.count)
                }

                sacs ($ {
                        formatWeight(report.remaining.bags_50kg.weight)
                    }

                    MT)</div> <div class="fw-semibold text-warning">Total: $ {
                    formatNumber(report.remaining.total.count)
                }

                sacs ($ {
                        formatWeight(report.remaining.total.weight)
                    }

                    MT)</div> </div> </div> </div> <div class="card-footer bg-transparent border-0 pt-0"> <small class="text-muted"> <i class="bi bi-clock me-1"></i>Créé le $ {
                    formatDateTime(report.created_at)
                }

                </small> </div> </div> </div> `).join('');
        }

        function applyFilters() {
            const ship=document.getElementById('filterShip').value;
            const dateFrom=document.getElementById('filterDateFrom').value;
            const dateTo=document.getElementById('filterDateTo').value;

            filteredReports=sampleReports.filter(report=> {
                    let matches=true;

                    if (ship && report.ship_id !==ship) {
                        matches=false;
                    }

                    if (dateFrom && report.date < dateFrom) {
                        matches=false;
                    }

                    if (dateTo && report.date > dateTo) {
                        matches=false;
                    }

                    return matches;
                });

            displayReports(filteredReports);
        }

        function clearFilters() {
            document.getElementById('filterShip').value='';
            document.getElementById('filterDateFrom').value='';
            document.getElementById('filterDateTo').value='';

            filteredReports=[...sampleReports];
            displayReports(filteredReports);
        }

        function confirmDelete(id) {
            const deleteForm=document.getElementById('deleteForm');

            deleteForm.action=`{{ route('navires.daily-status.destroy', '') }}/$ {
                id
            }

            `;

            const modal=new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        // Utility functions
        function formatNumber(num) {
            return new Intl.NumberFormat('fr-FR').format(num);
        }

        function formatWeight(weight) {
            return new Intl.NumberFormat('fr-FR', {
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }).format(weight);
        }

        function formatDate(dateString) {
            return new Date(dateString).toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        function formatDateTime(dateTimeString) {
            return new Date(dateTimeString).toLocaleString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        </script><style>.report-card {
            transition: all 0.3s ease;
        }

        .report-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .text-success {
            color: #198754 !important;
        }

        .text-info {
            color: #0dcaf0 !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        .bg-success.bg-opacity-10 {
            background-color: rgba(25, 135, 84, 0.1) !important;
        }

        .bg-info.bg-opacity-10 {
            background-color: rgba(13, 202, 240, 0.1) !important;
        }

        .bg-warning.bg-opacity-10 {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        @media (max-width: 768px) {
            .report-card {
                margin-bottom: 1.5rem;
            }

            .card-body {
                padding: 1rem;
            }
        }
    </style>
@endsection
