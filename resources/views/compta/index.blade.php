@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- En-tête moderne -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-dark fw-bold">
                        <i class="bi bi-calculator-fill text-primary me-2"></i>
                        Tableau de Bord Comptable
                    </h1>
                    <p class="text-muted mb-0">Vue d'ensemble de votre comptabilité</p>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge bg-success me-2">
                        <i class="bi bi-check-circle me-1"></i>En ligne
                    </span>
                    <small class="text-muted">Dernière MAJ: {{ now()->format('d/m/Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu moderne des états comptables -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body py-3">
                    <div class="row g-2">
                        <div class="col-md-2">
                            <a href="{{ route('comptabilite.grand-livre') }}" class="btn btn-outline-primary w-100 btn-sm">
                                <i class="bi bi-book me-1"></i>
                                <span class="d-none d-md-inline">Grand</span> Livre
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('comptabilite.balance') }}" class="btn btn-outline-success w-100 btn-sm">
                                <i class="bi bi-scale me-1"></i>
                                Balance
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('comptabilite.journal-general') }}" class="btn btn-outline-info w-100 btn-sm">
                                <i class="bi bi-journal me-1"></i>
                                Journal
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('comptabilite.bilan') }}" class="btn btn-outline-warning w-100 btn-sm">
                                <i class="bi bi-pie-chart me-1"></i>
                                Bilan
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('comptabilite.compte-resultat') }}" class="btn btn-outline-danger w-100 btn-sm">
                                <i class="bi bi-graph-up me-1"></i>
                                Résultat
                            </a>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-secondary w-100 btn-sm" data-bs-toggle="modal" data-bs-target="#exportModal">
                                <i class="bi bi-download me-1"></i>
                                Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards modernes -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-subtitle text-muted mb-2">Écritures ce mois</h6>
                            <h3 class="text-primary fw-bold mb-0">{{ App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)->count() }}</h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> +12% vs mois dernier
                            </small>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-journal-text text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-subtitle text-muted mb-2">CA du mois</h6>
                            <h3 class="text-success fw-bold mb-0">
                                {{ number_format(App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)
                                    ->where('compte_credit_id', App\Models\CompteComptable::where('code', '706000')->first()?->id)
                                    ->sum('montant'), 0, ' ', ' ') }}€
                            </h3>
                            <small class="text-success">
                                <i class="bi bi-arrow-up"></i> Objectif: 85%
                            </small>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-graph-up-arrow text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-subtitle text-muted mb-2">Charges du mois</h6>
                            <h3 class="text-warning fw-bold mb-0">
                                {{ number_format(App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)
                                    ->where('compte_debit_id', App\Models\CompteComptable::where('code', '606000')->first()?->id)
                                    ->sum('montant'), 0, ' ', ' ') }}€
                            </h3>
                            <small class="text-info">
                                <i class="bi bi-info-circle"></i> Budget respecté
                            </small>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-receipt text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-subtitle text-muted mb-2">Trésorerie</h6>
                            <h3 class="text-info fw-bold mb-0">
                                @php
                                    $tresorerie = App\Models\EcritureComptable::where('compte_debit_id', App\Models\CompteComptable::where('code', '512000')->first()?->id)->sum('montant') -
                                                  App\Models\EcritureComptable::where('compte_credit_id', App\Models\CompteComptable::where('code', '512000')->first()?->id)->sum('montant');
                                @endphp
                                {{ number_format($tresorerie, 0, ' ', ' ') }}€
                            </h3>
                            <small class="{{ $tresorerie >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="bi bi-{{ $tresorerie >= 0 ? 'check-circle' : 'exclamation-triangle' }}"></i>
                                {{ $tresorerie >= 0 ? 'Situation saine' : 'Attention' }}
                            </small>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                            <i class="bi bi-bank text-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section des écritures récentes -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-clock-history me-2"></i>Écritures Comptables Récentes
                        </h5>
                        <a href="{{ route('comptabilite.journal-general') }}" class="btn btn-sm btn-outline-primary">
                            Voir tout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">

                <div class="card-body p-0">
                    <!-- Filtres améliorés -->
                    <div class="border-bottom p-3 bg-light">
                        <form method="get" class="row g-2 align-items-center">
                            <div class="col-md-2">
                                <select name="journal" class="form-select form-select-sm">
                                    <option value="">Tous journaux</option>
                                    @foreach($journaux as $j)
                                        <option value="{{ $j->code }}" @selected(request('journal')===$j->code)>
                                            {{ $j->code }} - {{ $j->intitule }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="du" value="{{ request('du') }}" class="form-control form-control-sm" placeholder="Du" />
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="au" value="{{ request('au') }}" class="form-control form-control-sm" placeholder="Au" />
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="reference" placeholder="Référence..." value="{{ request('reference') }}" class="form-control form-control-sm" />
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-search me-1"></i>Filtrer
                                </button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{ route('comptabilite.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Tableau moderne -->
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-3">Date</th>
                                    <th scope="col" class="px-3 py-3">Journal</th>
                                    <th scope="col" class="px-3 py-3">Référence</th>
                                    <th scope="col" class="px-3 py-3">Débit</th>
                                    <th scope="col" class="px-3 py-3">Crédit</th>
                                    <th scope="col" class="px-3 py-3 text-end">Montant</th>
                                    <th scope="col" class="px-3 py-3">Libellé</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($ecritures as $e)
                                <tr class="border-bottom">
                                    <td class="px-3 py-3">
                                        <small class="text-muted">{{ $e->date_ecriture?->format('d/m/Y') }}</small>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $e->journal?->code }}</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <small class="font-monospace">{{ $e->reference }}</small>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="text-primary small">
                                            <i class="bi bi-plus-circle me-1"></i>
                                            {{ $e->compteDebit?->code }}
                                            <div class="text-muted">{{ Str::limit($e->compteDebit?->intitule, 25) }}</div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="text-danger small">
                                            <i class="bi bi-dash-circle me-1"></i>
                                            {{ $e->compteCredit?->code }}
                                            <div class="text-muted">{{ Str::limit($e->compteCredit?->intitule, 25) }}</div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <span class="fw-semibold">{{ number_format($e->montant, 2, ',', ' ') }}€</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <small class="text-muted">{{ Str::limit($e->description, 40) }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-journal-x fs-1 mb-3 d-block"></i>
                                            <h6>Aucune écriture trouvée</h6>
                                            <p class="mb-0">Les écritures apparaîtront ici lors de la création de factures, achats ou paiements.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($ecritures->hasPages())
                <div class="card-footer bg-white border-top-0">
                    {{ $ecritures->links('custom.pagination') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Export -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Exporter les données comptables</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Format d'export</label>
                    <select class="form-select">
                        <option>Excel (.xlsx)</option>
                        <option>CSV (.csv)</option>
                        <option>PDF</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Période</label>
                    <div class="row">
                        <div class="col">
                            <input type="date" class="form-control" placeholder="Du">
                        </div>
                        <div class="col">
                            <input type="date" class="form-control" placeholder="Au">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary">
                    <i class="bi bi-download me-1"></i>Exporter
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
