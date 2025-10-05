@extends('layouts.app')

@section('title', 'Détails du Rapport Journalier')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-file-text me-2 text-primary"></i>
                            Détails du Rapport Journalier
                        </h1>
                        <p class="text-muted mb-0">{{ $report->navire->nom }} - {{ $report->report_date->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        @if ($previousReport)
                            <a href="{{ route('navires.daily-status.show', $previousReport->id) }}"
                                class="btn btn-outline-secondary btn-sm" title="Rapport précédent">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        @endif
                        @if ($nextReport)
                            <a href="{{ route('navires.daily-status.show', $nextReport->id) }}"
                                class="btn btn-outline-secondary btn-sm" title="Rapport suivant">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        @endif
                        <a href="{{ route('navires.daily-status.edit', $report->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Modifier
                        </a>
                        <a href="{{ route('navires.daily-status.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Details Cards -->
        <div class="row">
            <!-- General Information -->
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Informations Générales
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label text-muted small">Navire</label>
                                <div class="fw-bold text-primary">{{ $report->navire->nom }}</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small">Date du rapport</label>
                                <div class="fw-semibold">{{ $report->report_date->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small">Statut</label>
                                <div>
                                    @php
                                        $statusClass = match ($report->status) {
                                            'en-service' => 'success',
                                            'maintenance' => 'warning',
                                            'au-port' => 'info',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }} fs-6">
                                        {{ ucfirst(str_replace('-', ' ', $report->status)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small">Créé le</label>
                                <div class="small">{{ $report->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            @if ($report->updated_at->ne($report->created_at))
                                <div class="col-12">
                                    <label class="form-label text-muted small">Modifié le</label>
                                    <div class="small">{{ $report->updated_at->format('d/m/Y H:i') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Statistics -->
            <div class="col-lg-8 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-bar-chart me-2"></i>
                            Résumé Statistique
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <!-- Discharged Stats -->
                            <div class="col-md-6">
                                <div class="p-3 bg-success bg-opacity-10 rounded-3 border-start border-4 border-success">
                                    <h6 class="text-success fw-semibold mb-3">
                                        <i class="bi bi-arrow-down-circle me-2"></i>
                                        Total Déchargé (TDD)
                                    </h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sacs:</span>
                                        <strong
                                            class="text-success">{{ number_format($report->total_discharged_sacks) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Poids:</span>
                                        <strong
                                            class="text-success">{{ number_format($report->total_discharged_weight, 3) }}
                                            MT</strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Remaining Stats -->
                            <div class="col-md-6">
                                <div class="p-3 bg-warning bg-opacity-10 rounded-3 border-start border-4 border-warning">
                                    <h6 class="text-warning fw-semibold mb-3">
                                        <i class="bi bi-box-seam me-2"></i>
                                        Restant à bord (ROB)
                                    </h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Sacs:</span>
                                        <strong
                                            class="text-warning">{{ number_format($report->total_remaining_sacks) }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Poids:</span>
                                        <strong
                                            class="text-warning">{{ number_format($report->total_remaining_weight, 3) }}
                                            MT</strong>
                                    </div>
                                </div>
                            </div>

                            <!-- Cumulative Stats -->
                            <div class="col-12">
                                <div class="p-3 bg-primary bg-opacity-10 rounded-3 border-start border-4 border-primary">
                                    <h6 class="text-primary fw-semibold mb-3">
                                        <i class="bi bi-graph-up me-2"></i>
                                        Cumul Total
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted">Précédent:</span>
                                                <div>
                                                    <strong>{{ number_format($report->previous_cumulative_sacks) }}</strong>
                                                    sacs
                                                    (<strong>{{ number_format($report->previous_cumulative_weight, 3) }}</strong>
                                                    MT)
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between">
                                                <span class="text-muted">Nouveau:</span>
                                                <div>
                                                    <strong
                                                        class="text-primary">{{ number_format($report->new_cumulative_sacks) }}</strong>
                                                    sacs
                                                    (<strong
                                                        class="text-primary">{{ number_format($report->new_cumulative_weight, 3) }}</strong>
                                                    MT)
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
        </div>

        <!-- Detailed Breakdown -->
        <div class="row">
            <!-- Discharged Details -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-arrow-down-circle me-2"></i>
                            Détails - Déchargé 24h
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($report->dischargedDetails->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Type de sac</th>
                                            <th class="text-end">Nb sacs</th>
                                            <th class="text-end">Poids unitaire</th>
                                            <th class="text-end">Poids total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($report->dischargedDetails as $detail)
                                            <tr>
                                                <td>{{ $detail->bag_type }} kg</td>
                                                <td class="text-end">{{ number_format($detail->sacks_count) }}</td>
                                                <td class="text-end">{{ number_format($detail->unit_weight, 3) }} kg</td>
                                                <td class="text-end fw-semibold">
                                                    {{ number_format($detail->total_weight, 3) }} MT</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-dark">
                                        <tr>
                                            <th>Total</th>
                                            <th class="text-end">{{ number_format($report->total_discharged_sacks) }}</th>
                                            <th></th>
                                            <th class="text-end">{{ number_format($report->total_discharged_weight, 3) }}
                                                MT</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox me-2"></i>
                                Aucun détail de déchargement
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Remaining Details -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-box-seam me-2"></i>
                            Détails - Restant à bord (ROB)
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($report->remainingDetails->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Type de sac</th>
                                            <th class="text-end">Nb sacs</th>
                                            <th class="text-end">Poids unitaire</th>
                                            <th class="text-end">Poids total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($report->remainingDetails as $detail)
                                            <tr>
                                                <td>{{ $detail->bag_type }} kg</td>
                                                <td class="text-end">{{ number_format($detail->sacks_count) }}</td>
                                                <td class="text-end">{{ number_format($detail->unit_weight, 3) }} kg</td>
                                                <td class="text-end fw-semibold">
                                                    {{ number_format($detail->total_weight, 3) }} MT</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-dark">
                                        <tr>
                                            <th>Total</th>
                                            <th class="text-end">{{ number_format($report->total_remaining_sacks) }}</th>
                                            <th></th>
                                            <th class="text-end">{{ number_format($report->total_remaining_weight, 3) }}
                                                MT</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox me-2"></i>
                                Aucun détail restant à bord
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Row -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="bi bi-info-circle me-1"></i>
                                Rapport créé le {{ $report->created_at->format('d/m/Y à H:i') }}
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('navires.daily-status.edit', $report->id) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil me-2"></i>Modifier ce rapport
                                </a>
                                <form action="{{ route('navires.daily-status.destroy', $report->id) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce rapport ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash me-2"></i>Supprimer
                                    </button>
                                </form>
                                <a href="{{ route('navires.daily-status.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
