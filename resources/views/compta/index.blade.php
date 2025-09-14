@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header avec gradient -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="h2 mb-1 fw-bold">
                                <i class="bi bi-calculator me-2"></i>Comptabilité
                            </h1>
                            <p class="mb-0 opacity-75">Gestion comptable et états financiers</p>
                        </div>
                        <div class="text-end">
                            <div class="small opacity-75">Dernière mise à jour</div>
                            <div class="fw-semibold">{{ now()->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques avec cartes modernes -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-journal-text text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Écritures ce mois</div>
                            <div class="h3 mb-0 fw-bold">{{ App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)->count() }}</div>
                            <div class="text-success small">
                                <i class="bi bi-arrow-up"></i> +12% ce mois
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-graph-up text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">CA du mois</div>
                            <div class="h3 mb-0 fw-bold text-success">
                                {{ number_format(App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)
                                    ->where('compte_credit_id', App\Models\CompteComptable::where('code', '706000')->first()?->id)
                                    ->sum('montant'), 0, ',', ' ') }} FCFA
                            </div>
                            <div class="text-success small">
                                <i class="bi bi-arrow-up"></i> Objectif: 80%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-graph-down text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Charges du mois</div>
                            <div class="h3 mb-0 fw-bold text-warning">
                                {{ number_format(App\Models\EcritureComptable::whereMonth('date_ecriture', now()->month)
                                    ->where('compte_debit_id', App\Models\CompteComptable::where('code', '606000')->first()?->id)
                                    ->sum('montant'), 0, ',', ' ') }} FCFA
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-dash"></i> Stable
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="bi bi-bank text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">Trésorerie</div>
                            @php
                                $tresorerie = App\Models\EcritureComptable::where('compte_debit_id', App\Models\CompteComptable::where('code', '512000')->first()?->id)->sum('montant') -
                                    App\Models\EcritureComptable::where('compte_credit_id', App\Models\CompteComptable::where('code', '512000')->first()?->id)->sum('montant');
                            @endphp
                            <div class="h3 mb-0 fw-bold {{ $tresorerie >= 0 ? 'text-info' : 'text-danger' }}">
                                {{ number_format($tresorerie, 0, ',', ' ') }} FCFA
                            </div>
                            <div class="{{ $tresorerie >= 0 ? 'text-success' : 'text-danger' }} small">
                                <i class="bi bi-{{ $tresorerie >= 0 ? 'check-circle' : 'exclamation-triangle' }}"></i>
                                {{ $tresorerie >= 0 ? 'Positive' : 'Attention' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu des états comptables avec style moderne -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" id="etatsComptablesCard" style="position: relative; overflow: visible; z-index: 1200;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="card-title mb-0 fw-semibold">
                        <i class="bi bi-folder2 me-2 text-primary"></i>États Comptables
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <a href="{{ route('comptabilite.grand-livre') }}" class="btn btn-light w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none border hover-shadow">
                                <i class="bi bi-book text-primary mb-2" style="font-size: 2rem;"></i>
                                <strong class="text-dark">Grand Livre</strong>
                                <small class="text-muted">Comptes détaillés</small>
                            </a>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <a href="{{ route('comptabilite.balance') }}" class="btn btn-light w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none border hover-shadow">
                                <i class="bi bi-scale text-success mb-2" style="font-size: 2rem;"></i>
                                <strong class="text-dark">Balance</strong>
                                <small class="text-muted">Équilibre général</small>
                            </a>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <a href="{{ route('comptabilite.journal-general') }}" class="btn btn-light w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none border hover-shadow">
                                <i class="bi bi-journal text-purple mb-2" style="font-size: 2rem;"></i>
                                <strong class="text-dark">Journal</strong>
                                <small class="text-muted">Chronologique</small>
                            </a>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <a href="{{ route('comptabilite.bilan') }}" class="btn btn-light w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none border hover-shadow">
                                <i class="bi bi-pie-chart text-info mb-2" style="font-size: 2rem;"></i>
                                <strong class="text-dark">Bilan</strong>
                                <small class="text-muted">Situation financière</small>
                            </a>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <a href="{{ route('comptabilite.compte-resultat') }}" class="btn btn-light w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-decoration-none border hover-shadow">
                                <i class="bi bi-graph-up text-warning mb-2" style="font-size: 2rem;"></i>
                                <strong class="text-dark">Résultat</strong>
                                <small class="text-muted">Performance</small>
                            </a>
                        </div>
                        <div class="col-xl-2 col-lg-4 col-md-6">
                            <div class="dropdown h-100">
                                <button class="btn btn-light w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 border dropdown-toggle hover-shadow" type="button" id="exportDropdown" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="bi bi-file-earmark-excel text-success mb-2" style="font-size: 2rem;"></i>
                                    <strong class="text-dark">Export Excel</strong>
                                    <small class="text-muted">Tous les états</small>
                                </button>
                                <ul class="dropdown-menu shadow-lg border-0" aria-labelledby="exportDropdown">
                                    <li><h6 class="dropdown-header text-primary"><i class="bi bi-file-earmark-excel me-2"></i>Exports Excel</h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('comptabilite.export.journal-excel') }}">
                                            <i class="bi bi-journal text-purple me-2"></i>
                                            <div>
                                                <div class="fw-medium">Journal Général</div>
                                                <small class="text-muted">Toutes les écritures</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('comptabilite.export.balance-excel') }}">
                                            <i class="bi bi-scale text-success me-2"></i>
                                            <div>
                                                <div class="fw-medium">Balance Générale</div>
                                                <small class="text-muted">Tous les comptes</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('comptabilite.export.compte-resultat-excel') }}">
                                            <i class="bi bi-graph-up text-warning me-2"></i>
                                            <div>
                                                <div class="fw-medium">Compte de Résultat</div>
                                                <small class="text-muted">Performance annuelle</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('comptabilite.export.bilan-excel') }}">
                                            <i class="bi bi-pie-chart text-info me-2"></i>
                                            <div>
                                                <div class="fw-medium">Bilan Comptable</div>
                                                <small class="text-muted">Situation financière</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('comptabilite.export.tous-etats-excel') }}" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; border-radius: 6px; margin: 5px;">
                                            <i class="bi bi-download text-white me-2"></i>
                                            <div>
                                                <div class="fw-bold">EXPORTER TOUT</div>
                                                <small style="color: rgba(255,255,255,0.8);">Archive ZIP complète</small>
                                            </div>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <div class="dropdown-item-text text-muted">
                                            <small><i class="bi bi-info-circle me-1"></i>Grand Livre disponible dans sa page dédiée</small>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Écritures récentes avec design moderne -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 fw-semibold">
                            <i class="bi bi-clock-history me-2 text-primary"></i>Écritures Récentes
                        </h5>
                        <button class="btn btn-outline-primary btn-sm" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise me-1"></i>Actualiser
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Filtres -->
                    <form method="get" class="p-3 bg-light border-bottom">
                        <div class="row g-2">
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <select name="journal" class="form-select form-select-sm">
                                    <option value="">Tous journaux</option>
                                    @foreach($journaux as $j)
                                        <option value="{{ $j->code }}" @selected(request('journal')===$j->code)>{{ $j->code }} - {{ $j->intitule }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <input type="date" name="du" value="{{ request('du') }}" class="form-control form-control-sm" />
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <input type="date" name="au" value="{{ request('au') }}" class="form-control form-control-sm" />
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <input type="text" name="reference" placeholder="Référence" value="{{ request('reference') }}" class="form-control form-control-sm" />
                            </div>
                            <div class="col-xl-2 col-lg-3 col-md-4">
                                <button class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-funnel me-1"></i>Filtrer
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Tableau -->
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2">Date</th>
                                    <th class="px-3 py-2">Journal</th>
                                    <th class="px-3 py-2">Référence</th>
                                    <th class="px-3 py-2">Débit</th>
                                    <th class="px-3 py-2">Crédit</th>
                                    <th class="px-3 py-2 text-end">Montant</th>
                                    <th class="px-3 py-2">Libellé</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse($ecritures as $e)
                                <tr>
                                    <td class="px-3 py-2">
                                        <small class="text-muted">{{ $e->date_ecriture?->format('d/m/Y') }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-secondary">{{ $e->journal?->code }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <code class="text-primary">{{ $e->reference }}</code>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="text-primary">
                                            <small class="text-muted">{{ $e->compteDebit?->code }}</small><br>
                                            {{ Str::limit($e->compteDebit?->intitule, 20) }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="text-success">
                                            <small class="text-muted">{{ $e->compteCredit?->code }}</small><br>
                                            {{ Str::limit($e->compteCredit?->intitule, 20) }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-end">
                                        <span class="fw-semibold">{{ number_format($e->montant, 2, ',', ' ') }} FCFA</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="text-muted">{{ Str::limit($e->description, 30) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-3 py-5 text-center">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                            <h6>Aucune écriture</h6>
                                            <p class="small mb-0">Les écritures comptables apparaîtront ici automatiquement lors de la création de factures ou d'achats.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($ecritures->hasPages())
                <div class="card-footer bg-white border-0 py-2">
                    {{ $ecritures->links('custom.pagination') }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,.15) !important;
    transition: all 0.3s ease;
}

.text-purple {
    color: #6f42c1 !important;
}

/* Styles pour le menu export */
#exportDropdown:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,.15) !important;
    transition: all 0.3s ease;
}

.dropdown-menu {
    min-width: 280px;
    border-radius: 0.5rem;
    padding: 0.5rem 0;
    animation: slideIn 0.2s ease-out;
}

/* Forcer la visibilité du menu export au-dessus des autres cartes */
#etatsComptablesCard, #etatsComptablesCard .card-body { overflow: visible !important; }
#etatsComptablesCard { z-index: 1200; }
#etatsComptablesCard .dropdown-menu { z-index: 4000; }

/* S'assurer que la carte des écritures récentes ne couvre pas le menu */
.row + .row .card { position: relative; z-index: 1; }


@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-item {
    padding: 0.75rem 1rem;
    border-radius: 0.375rem;
    margin: 0.125rem 0.5rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    transform: translateX(4px);
}

.dropdown-header {
    font-weight: 600;
    padding: 0.5rem 1rem;
    margin-bottom: 0.25rem;
}

.dropdown-divider {
    margin: 0.5rem 0;
}

.dropdown-item-text {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}
</style>
@endsection
