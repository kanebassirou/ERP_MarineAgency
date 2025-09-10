@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- En-tête moderne -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-dark fw-bold">
                        <i class="bi bi-scale text-success me-2"></i>
                        Balance Générale
                    </h1>
                    <p class="text-muted mb-0">Vue d'ensemble des soldes comptables</p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('comptabilite.index') }}">Comptabilité</a></li>
                        <li class="breadcrumb-item active">Balance</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Filtres moderne -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-funnel me-2"></i>Paramètres de la balance
                    </h6>
                </div>
                <div class="card-body">
                    <form method="get">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Date de début</label>
                                <input type="date" name="du" value="{{ request('du') }}" class="form-control" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date de fin</label>
                                <input type="date" name="au" value="{{ request('au') }}" class="form-control" />
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-success w-100">
                                    <i class="bi bi-calculator me-1"></i>Générer Balance
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(isset($totaux))
    <!-- Indicateurs de contrôle -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-2">
                        <i class="bi bi-{{ $totaux['debit'] == $totaux['credit'] ? 'check-circle-fill text-success' : 'x-circle-fill text-danger' }} fs-1"></i>
                    </div>
                    <h6 class="card-title">Équilibre des mouvements</h6>
                    @if($totaux['debit'] == $totaux['credit'])
                        <span class="badge bg-success">✅ Balance équilibrée</span>
                        <p class="text-muted mb-0 mt-2">Débit = Crédit = {{ number_format($totaux['debit'], 2, ',', ' ') }}€</p>
                    @else
                        <span class="badge bg-danger">❌ Balance déséquilibrée</span>
                        <p class="text-danger mb-0 mt-2">Écart: {{ number_format(abs($totaux['debit'] - $totaux['credit']), 2, ',', ' ') }}€</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-2">
                        <i class="bi bi-{{ $totaux['solde_debiteur'] == $totaux['solde_crediteur'] ? 'check-circle-fill text-success' : 'exclamation-triangle-fill text-warning' }} fs-1"></i>
                    </div>
                    <h6 class="card-title">Contrôle des soldes</h6>
                    @if($totaux['solde_debiteur'] == $totaux['solde_crediteur'])
                        <span class="badge bg-success">✅ Soldes équilibrés</span>
                    @else
                        <span class="badge bg-warning">⚠️ Écart détecté</span>
                    @endif
                    <p class="text-muted mb-0 mt-2">
                        Écart: {{ number_format(abs($totaux['solde_debiteur'] - $totaux['solde_crediteur']), 2, ',', ' ') }}€
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Balance des comptes -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-table me-2"></i>Balance des comptes
                    </h6>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-success">
                            <i class="bi bi-download"></i> Export
                        </button>
                        <button class="btn btn-outline-secondary">
                            <i class="bi bi-printer"></i> Imprimer
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-success">
                                <tr>
                                    <th scope="col" class="px-3 py-3">Code</th>
                                    <th scope="col" class="px-3 py-3">Intitulé</th>
                                    <th scope="col" class="px-3 py-3 text-end">Débit</th>
                                    <th scope="col" class="px-3 py-3 text-end">Crédit</th>
                                    <th scope="col" class="px-3 py-3 text-end">Solde Débiteur</th>
                                    <th scope="col" class="px-3 py-3 text-end">Solde Créditeur</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($comptes as $c)
                                <tr class="border-bottom">
                                    <td class="px-3 py-3">
                                        <span class="badge bg-dark font-monospace">{{ $c['code'] }}</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <strong>{{ $c['intitule'] }}</strong>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        @if($c['debit'] > 0)
                                            <span class="text-primary fw-semibold">{{ number_format($c['debit'], 2, ',', ' ') }}€</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        @if($c['credit'] > 0)
                                            <span class="text-danger fw-semibold">{{ number_format($c['credit'], 2, ',', ' ') }}€</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        @if($c['solde_debiteur'] > 0)
                                            <span class="text-primary fw-bold">{{ number_format($c['solde_debiteur'], 2, ',', ' ') }}€</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        @if($c['solde_crediteur'] > 0)
                                            <span class="text-danger fw-bold">{{ number_format($c['solde_crediteur'], 2, ',', ' ') }}€</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-scale fs-1 mb-3 d-block"></i>
                                            <h6>Aucun mouvement comptable</h6>
                                            <p class="mb-0">Aucune donnée disponible pour la période sélectionnée.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                            @if(isset($totaux) && count($comptes) > 0)
                            <tfoot class="table-success">
                                <tr class="fw-bold border-top border-2">
                                    <td colspan="2" class="px-3 py-3">
                                        <i class="bi bi-calculator me-2"></i>TOTAUX GÉNÉRAUX
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="text-primary fs-6">{{ number_format($totaux['debit'], 2, ',', ' ') }}€</span>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="text-danger fs-6">{{ number_format($totaux['credit'], 2, ',', ' ') }}€</span>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="text-primary fs-6">{{ number_format($totaux['solde_debiteur'], 2, ',', ' ') }}€</span>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="text-danger fs-6">{{ number_format($totaux['solde_crediteur'], 2, ',', ' ') }}€</span>
                                    </td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
