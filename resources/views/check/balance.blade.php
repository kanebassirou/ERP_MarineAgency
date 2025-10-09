@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12">
            <!-- En-tête avec lien retour -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 page-title">
                    <i class="bi bi-calculator text-success me-2"></i>Balance du Compte Chèque
                </h2>
                <a href="{{ route('check.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Chéquier
                </a>
            </div>

            <!-- Messages de succès/erreur -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Carte Solde Principal -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body text-white text-center py-5">
                            <h6 class="text-uppercase mb-2" style="opacity: 0.9;">Solde Global du Compte Chèque</h6>
                            <h1 class="display-3 fw-bold mb-0">
                                {{ number_format($stats['solde'], 0, ',', ' ') }} <small>FCFA</small>
                            </h1>
                            <p class="mb-0 mt-3" style="opacity: 0.8;">
                                <i class="bi bi-info-circle me-2"></i>
                                Entrées - Sorties = Solde
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques détaillées -->
            <div class="row mb-4">
                <!-- Total Entrées -->
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                        <i class="bi bi-arrow-down-circle text-success" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="text-muted mb-1">Total Entrées</h6>
                                    <h4 class="mb-0 fw-bold text-success">
                                        {{ number_format($stats['total_entrees'], 0, ',', ' ') }} FCFA
                                    </h4>
                                    <small class="text-muted">
                                        {{ $stats['cheques_entrants'] }} chèque(s)
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Sorties -->
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                                        <i class="bi bi-arrow-up-circle text-danger" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="text-muted mb-1">Total Sorties</h6>
                                    <h4 class="mb-0 fw-bold text-danger">
                                        {{ number_format($stats['total_sorties'], 0, ',', ' ') }} FCFA
                                    </h4>
                                    <small class="text-muted">
                                        {{ $stats['cheques_sortants'] }} chèque(s)
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Chèques -->
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                        <i class="bi bi-receipt text-primary" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="text-muted mb-1">Total Chèques</h6>
                                    <h4 class="mb-0 fw-bold text-primary">
                                        {{ $stats['total_cheques'] }}
                                    </h4>
                                    <small class="text-muted">
                                        Entrants + Sortants
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques par statut -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm border-start border-success border-3">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Chèques Encaissés</h6>
                            <h5 class="mb-1">{{ $stats['cheques_encaisses'] }} chèque(s)</h5>
                            <p class="mb-0 text-success fw-bold">
                                {{ number_format($stats['montant_encaisse'], 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm border-start border-warning border-3">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Chèques en Attente</h6>
                            <h5 class="mb-1">{{ $stats['cheques_en_attente'] }} chèque(s)</h5>
                            <p class="mb-0 text-warning fw-bold">
                                {{ number_format($stats['montant_en_attente'], 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm border-start border-danger border-3">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Chèques Annulés</h6>
                            <h5 class="mb-1">{{ $stats['cheques_annules'] }} chèque(s)</h5>
                            <p class="mb-0 text-danger fw-bold">
                                0 FCFA
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tableau des chèques récents -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history me-2"></i>10 Derniers Chèques
                        </h5>
                        <a href="{{ route('check.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-list me-1"></i>Voir tous les chèques
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Numéro</th>
                                    <th>Type</th>
                                    <th>Montant</th>
                                    <th>Date Émission</th>
                                    <th>Banque</th>
                                    <th>Titulaire</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($chequesRecents as $cheque)
                                    <tr>
                                        <td><strong>{{ $cheque->numero }}</strong></td>
                                        <td>
                                            @if($cheque->type === 'entrant')
                                                <span class="badge bg-success">
                                                    <i class="bi bi-arrow-down me-1"></i>Entrant
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-arrow-up me-1"></i>Sortant
                                                </span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">{{ number_format($cheque->montant, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ \Carbon\Carbon::parse($cheque->date_emission)->format('d/m/Y') }}</td>
                                        <td>{{ $cheque->banque }}</td>
                                        <td>{{ $cheque->titulaire }}</td>
                                        <td>
                                            @if($cheque->statut === 'encaisse')
                                                <span class="badge bg-success">Encaissé</span>
                                            @elseif($cheque->statut === 'en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                            @elseif($cheque->statut === 'annule')
                                                <span class="badge bg-danger">Annulé</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $cheque->statut ?? 'N/A' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                            <p class="text-muted mb-0">Aucun chèque enregistré</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Graphique ou informations supplémentaires -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informations</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">
                                <strong>Formule de calcul :</strong><br>
                                Solde = Total Entrées - Total Sorties
                            </p>
                            <p class="mb-2">
                                <strong>Calcul actuel :</strong><br>
                                {{ number_format($stats['total_entrees'], 0, ',', ' ') }} FCFA -
                                {{ number_format($stats['total_sorties'], 0, ',', ' ') }} FCFA =
                                <span class="text-primary fw-bold">{{ number_format($stats['solde'], 0, ',', ' ') }} FCFA</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h6 class="mb-0"><i class="bi bi-graph-up me-2"></i>Répartition</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Entrées</span>
                                    <span class="fw-bold">
                                        @if($stats['total_entrees'] + $stats['total_sorties'] > 0)
                                            {{ number_format(($stats['total_entrees'] / ($stats['total_entrees'] + $stats['total_sorties'])) * 100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: {{ ($stats['total_entrees'] + $stats['total_sorties'] > 0) ? ($stats['total_entrees'] / ($stats['total_entrees'] + $stats['total_sorties'])) * 100 : 0 }}%">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Sorties</span>
                                    <span class="fw-bold">
                                        @if($stats['total_entrees'] + $stats['total_sorties'] > 0)
                                            {{ number_format(($stats['total_sorties'] / ($stats['total_entrees'] + $stats['total_sorties'])) * 100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-danger" role="progressbar"
                                         style="width: {{ ($stats['total_entrees'] + $stats['total_sorties'] > 0) ? ($stats['total_sorties'] / ($stats['total_entrees'] + $stats['total_sorties'])) * 100 : 0 }}%">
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

<style>
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
}

.badge {
    font-weight: 500;
}
</style>
@endsection

