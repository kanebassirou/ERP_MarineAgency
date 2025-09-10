@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- En-tête moderne -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-1 text-dark fw-bold">
                        <i class="bi bi-book-fill text-primary me-2"></i>
                        Grand Livre
                    </h1>
                    <p class="text-muted mb-0">Consultation détaillée par compte</p>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('comptabilite.index') }}">Comptabilité</a></li>
                        <li class="breadcrumb-item active">Grand Livre</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Carte de filtres moderne -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-funnel me-2"></i>Filtres de consultation
                    </h6>
                </div>
                <div class="card-body">
                    <form method="get">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Compte comptable</label>
                                <select name="compte_id" class="form-select" required>
                                    <option value="">Sélectionner un compte</option>
                                    @foreach($comptes as $c)
                                        <option value="{{ $c->id }}" @selected(request('compte_id')==$c->id)>
                                            {{ $c->code }} - {{ $c->intitule }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date de début</label>
                                <input type="date" name="du" value="{{ request('du') }}" class="form-control" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date de fin</label>
                                <input type="date" name="au" value="{{ request('au') }}" class="form-control" />
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i>Consulter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(isset($compte))
        <!-- Carte informations du compte -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h4 class="mb-2">
                                    <span class="badge bg-dark me-2">{{ $compte->code }}</span>
                                    {{ $compte->intitule }}
                                </h4>
                                <div class="row text-sm">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-2">
                                                <i class="bi bi-plus-circle text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Total Débit</small>
                                                <strong>{{ number_format($soldeDebit, 2, ',', ' ') }}€</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger bg-opacity-10 p-2 rounded me-2">
                                                <i class="bi bi-dash-circle text-danger"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Total Crédit</small>
                                                <strong>{{ number_format($soldeCredit, 2, ',', ' ') }}€</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-{{ $solde >= 0 ? 'success' : 'warning' }} bg-opacity-10 p-2 rounded me-2">
                                                <i class="bi bi-calculator text-{{ $solde >= 0 ? 'success' : 'warning' }}"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Solde {{ $solde >= 0 ? 'Débiteur' : 'Créditeur' }}</small>
                                                <strong class="text-{{ $solde >= 0 ? 'success' : 'warning' }}">
                                                    {{ number_format(abs($solde), 2, ',', ' ') }}€
                                                </strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="btn-group">
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-download"></i> Export
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-printer"></i> Imprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des écritures moderne -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-list-ul me-2"></i>Détail des mouvements
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="px-3 py-3">Date</th>
                                        <th scope="col" class="px-3 py-3">Journal</th>
                                        <th scope="col" class="px-3 py-3">Référence</th>
                                        <th scope="col" class="px-3 py-3">Libellé</th>
                                        <th scope="col" class="px-3 py-3">Contrepartie</th>
                                        <th scope="col" class="px-3 py-3 text-end">Débit</th>
                                        <th scope="col" class="px-3 py-3 text-end">Crédit</th>
                                        <th scope="col" class="px-3 py-3 text-end">Solde</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php $solde_cumul = 0; @endphp
                                @forelse($ecritures as $e)
                                    @php
                                        $est_debit = $e->compte_debit_id == $compte->id;
                                        $montant_debit = $est_debit ? $e->montant : 0;
                                        $montant_credit = !$est_debit ? $e->montant : 0;
                                        $solde_cumul += $montant_debit - $montant_credit;
                                        $compte_contrepartie = $est_debit ? $e->compteCredit : $e->compteDebit;
                                    @endphp
                                    <tr class="border-bottom">
                                        <td class="px-3 py-3">
                                            <small>{{ $e->date_ecriture?->format('d/m/Y') }}</small>
                                        </td>
                                        <td class="px-3 py-3">
                                            <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $e->journal?->code }}</span>
                                        </td>
                                        <td class="px-3 py-3">
                                            <small class="font-monospace">{{ $e->reference }}</small>
                                        </td>
                                        <td class="px-3 py-3">
                                            <small>{{ Str::limit($e->description, 30) }}</small>
                                        </td>
                                        <td class="px-3 py-3">
                                            <div class="small">
                                                <strong>{{ $compte_contrepartie?->code }}</strong>
                                                <div class="text-muted">{{ Str::limit($compte_contrepartie?->intitule, 25) }}</div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-3 text-end">
                                            @if($montant_debit)
                                                <span class="text-primary fw-semibold">{{ number_format($montant_debit, 2, ',', ' ') }}€</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-end">
                                            @if($montant_credit)
                                                <span class="text-danger fw-semibold">{{ number_format($montant_credit, 2, ',', ' ') }}€</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-3 text-end">
                                            <span class="fw-bold text-{{ $solde_cumul >= 0 ? 'success' : 'warning' }}">
                                                {{ number_format($solde_cumul, 2, ',', ' ') }}€
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-journal-x fs-1 mb-3 d-block"></i>
                                                <h6>Aucune écriture pour ce compte</h6>
                                                <p class="mb-0">Aucun mouvement trouvé pour la période sélectionnée.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- État vide moderne -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-book text-muted mb-3" style="font-size: 4rem;"></i>
                        <h4 class="text-muted mb-2">Grand Livre</h4>
                        <p class="text-muted mb-0">Sélectionnez un compte comptable pour consulter son grand livre.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
