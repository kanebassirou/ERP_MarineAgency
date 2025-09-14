@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header moderne -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('comptabilite.index') }}" class="text-decoration-none">Comptabilité</a></li>
                    <li class="breadcrumb-item active">Balance Générale</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 fw-bold text-dark">
                <i class="bi bi-scale text-success me-2"></i>Balance Générale
            </h1>
        </div>
        <div>
            <a href="{{ route('comptabilite.export.balance-excel', request()->query()) }}" class="btn btn-success btn-sm me-2">
                <i class="bi bi-file-earmark-excel me-1"></i>Excel
            </a>
            <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Imprimer
            </button>
        </div>
    </div>

    <!-- Filtres avec design moderne -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-end">
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <label class="form-label fw-semibold text-muted small">PÉRIODE - DU</label>
                    <input type="date" name="du" value="{{ request('du') }}" class="form-control" />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <label class="form-label fw-semibold text-muted small">AU</label>
                    <input type="date" name="au" value="{{ request('au') }}" class="form-control" />
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <button class="btn btn-success w-100">
                        <i class="bi bi-calculator me-2"></i>Générer Balance
                    </button>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <a href="{{ route('comptabilite.balance') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Balance avec design professionnel -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
            <div class="text-white">
                <h4 class="mb-1 fw-bold">Balance des Comptes</h4>
                <small class="opacity-75">
                    @if(request('du') || request('au'))
                        Période: {{ request('du') ? \Carbon\Carbon::parse(request('du'))->format('d/m/Y') : 'Début' }}
                        au {{ request('au') ? \Carbon\Carbon::parse(request('au'))->format('d/m/Y') : 'Aujourd\'hui' }}
                    @else
                        Tous les mouvements
                    @endif
                </small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3 py-3 border-0">Code</th>
                            <th class="px-3 py-3 border-0">Intitulé</th>
                            <th class="px-3 py-3 border-0 text-end">Mouvements Débit</th>
                            <th class="px-3 py-3 border-0 text-end">Mouvements Crédit</th>
                            <th class="px-3 py-3 border-0 text-end">Solde Débiteur</th>
                            <th class="px-3 py-3 border-0 text-end">Solde Créditeur</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($comptes as $c)
                        <tr class="border-bottom border-light">
                            <td class="px-3 py-2">
                                <code class="text-primary fw-bold">{{ $c['code'] }}</code>
                            </td>
                            <td class="px-3 py-2">
                                <span class="fw-medium text-dark">{{ $c['intitule'] }}</span>
                            </td>
                            <td class="px-3 py-2 text-end">
                                @if($c['debit'] > 0)
                                    <span class="fw-semibold text-primary">{{ number_format($c['debit'], 2, ',', ' ') }} FCFA</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-end">
                                @if($c['credit'] > 0)
                                    <span class="fw-semibold text-success">{{ number_format($c['credit'], 2, ',', ' ') }} FCFA</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-end">
                                @if($c['solde_debiteur'] > 0)
                                    <span class="fw-bold text-info">{{ number_format($c['solde_debiteur'], 2, ',', ' ') }} FCFA</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-end">
                                @if($c['solde_crediteur'] > 0)
                                    <span class="fw-bold text-warning">{{ number_format($c['solde_crediteur'], 2, ',', ' ') }} FCFA</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-5 text-center">
                                <div class="text-muted">
                                    <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                    <h6>Aucun mouvement comptable</h6>
                                    <p class="small mb-0">Aucune écriture trouvée pour la période sélectionnée.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                    @if(isset($totaux) && count($comptes) > 0)
                    <tfoot>
                        <tr class="table-dark">
                            <td colspan="2" class="px-3 py-3 fw-bold">
                                <i class="bi bi-calculator me-2"></i>TOTAUX GÉNÉRAUX
                            </td>
                            <td class="px-3 py-3 text-end fw-bold text-primary">
                                {{ number_format($totaux['debit'], 2, ',', ' ') }} FCFA
                            </td>
                            <td class="px-3 py-3 text-end fw-bold text-success">
                                {{ number_format($totaux['credit'], 2, ',', ' ') }} FCFA
                            </td>
                            <td class="px-3 py-3 text-end fw-bold text-info">
                                {{ number_format($totaux['solde_debiteur'], 2, ',', ' ') }} FCFA
                            </td>
                            <td class="px-3 py-3 text-end fw-bold text-warning">
                                {{ number_format($totaux['solde_crediteur'], 2, ',', ' ') }} FCFA
                            </td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Vérification d'équilibre avec design moderne -->
    @if(isset($totaux))
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card border-0 {{ $totaux['debit'] == $totaux['credit'] ? 'bg-success' : 'bg-danger' }} bg-opacity-10">
                <div class="card-body text-center">
                    <i class="bi bi-{{ $totaux['debit'] == $totaux['credit'] ? 'check-circle text-success' : 'exclamation-triangle text-danger' }} display-4 mb-3"></i>
                    <h5 class="{{ $totaux['debit'] == $totaux['credit'] ? 'text-success' : 'text-danger' }} fw-bold">
                        {{ $totaux['debit'] == $totaux['credit'] ? 'Balance Équilibrée' : 'Balance Déséquilibrée' }}
                    </h5>
                    <p class="mb-0">
                        @if($totaux['debit'] == $totaux['credit'])
                            Débit = Crédit ({{ number_format($totaux['debit'], 2, ',', ' ') }} FCFA)
                        @else
                            Écart: {{ number_format(abs($totaux['debit'] - $totaux['credit']), 2, ',', ' ') }} FCFA
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 {{ $totaux['solde_debiteur'] == $totaux['solde_crediteur'] ? 'bg-info' : 'bg-warning' }} bg-opacity-10">
                <div class="card-body text-center">
                    <i class="bi bi-{{ $totaux['solde_debiteur'] == $totaux['solde_crediteur'] ? 'check-circle text-info' : 'exclamation-triangle text-warning' }} display-4 mb-3"></i>
                    <h5 class="{{ $totaux['solde_debiteur'] == $totaux['solde_crediteur'] ? 'text-info' : 'text-warning' }} fw-bold">
                        {{ $totaux['solde_debiteur'] == $totaux['solde_crediteur'] ? 'Soldes Équilibrés' : 'Soldes Déséquilibrés' }}
                    </h5>
                    <p class="mb-0">
                        @if($totaux['solde_debiteur'] == $totaux['solde_crediteur'])
                            Solde Débiteur = Solde Créditeur
                        @else
                            Écart: {{ number_format(abs($totaux['solde_debiteur'] - $totaux['solde_crediteur']), 2, ',', ' ') }} FCFA
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
@media print {
    .btn, .breadcrumb, .form-control, .card-body > form {
        display: none !important;
    }

    .container-fluid {
        max-width: 100% !important;
        padding: 0 !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection
