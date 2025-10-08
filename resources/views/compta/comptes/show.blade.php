@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-book text-primary me-2"></i>
                        Détail du Compte {{ $compte->code }}
                    </h1>
                    <p class="text-muted mb-0">{{ $compte->intitule }}</p>
                </div>
                <div class="btn-group">
                    <a href="{{ route('comptes-comptables.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                    <a href="{{ route('comptes-comptables.edit', $compte) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                </div>
            </div>

            <!-- Informations du compte -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <i class="bi bi-hash text-primary display-4 mb-2"></i>
                            <h6 class="text-muted mb-1">Code</h6>
                            <h3 class="mb-0 fw-bold">{{ $compte->code }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <i class="bi bi-arrow-up-circle text-success display-4 mb-2"></i>
                            <h6 class="text-muted mb-1">Total Débit</h6>
                            <h4 class="mb-0 fw-bold text-success">
                                {{ number_format($soldeDebit, 0, ',', ' ') }} FCFA
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <i class="bi bi-arrow-down-circle text-danger display-4 mb-2"></i>
                            <h6 class="text-muted mb-1">Total Crédit</h6>
                            <h4 class="mb-0 fw-bold text-danger">
                                {{ number_format($soldeCredit, 0, ',', ' ') }} FCFA
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center {{ $solde >= 0 ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' }}">
                        <div class="card-body">
                            <i class="bi bi-calculator {{ $solde >= 0 ? 'text-success' : 'text-danger' }} display-4 mb-2"></i>
                            <h6 class="text-muted mb-1">Solde</h6>
                            <h4 class="mb-0 fw-bold {{ $solde >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($solde, 0, ',', ' ') }} FCFA
                            </h4>
                            <small class="text-muted">
                                @if($solde >= 0)
                                    Solde Débiteur
                                @else
                                    Solde Créditeur
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($compte->description)
                <div class="alert alert-info mb-4">
                    <h6 class="fw-bold mb-2">
                        <i class="bi bi-info-circle me-2"></i>Description
                    </h6>
                    <p class="mb-0">{{ $compte->description }}</p>
                </div>
            @endif

            <!-- Liste des écritures -->
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-journal-text me-2"></i>
                        Écritures Comptables ({{ $ecritures->total() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Journal</th>
                                    <th>Référence</th>
                                    <th>Description</th>
                                    <th>Compte Débit</th>
                                    <th>Compte Crédit</th>
                                    <th class="text-end">Débit</th>
                                    <th class="text-end">Crédit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ecritures as $ecriture)
                                    <tr>
                                        <td>
                                            <small>{{ \Carbon\Carbon::parse($ecriture->date_ecriture)->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $ecriture->journal_code }}</span>
                                        </td>
                                        <td>
                                            <small class="text-primary fw-semibold">{{ $ecriture->reference }}</small>
                                        </td>
                                        <td>
                                            <small>{{ Str::limit($ecriture->description, 40) }}</small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $ecriture->compte_debit_code }}
                                                @if($ecriture->compte_debit_id == $compte->id)
                                                    <i class="bi bi-check-circle text-success ms-1"></i>
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $ecriture->compte_credit_code }}
                                                @if($ecriture->compte_credit_id == $compte->id)
                                                    <i class="bi bi-check-circle text-success ms-1"></i>
                                                @endif
                                            </small>
                                        </td>
                                        <td class="text-end">
                                            @if($ecriture->compte_debit_id == $compte->id)
                                                <strong class="text-success">
                                                    {{ number_format($ecriture->montant, 2, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if($ecriture->compte_credit_id == $compte->id)
                                                <strong class="text-danger">
                                                    {{ number_format($ecriture->montant, 2, ',', ' ') }}
                                                </strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                            <p class="text-muted mb-0">Aucune écriture pour ce compte</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($ecritures->count() > 0)
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td colspan="6" class="text-end">TOTAUX :</td>
                                        <td class="text-end text-success">
                                            {{ number_format($soldeDebit, 2, ',', ' ') }}
                                        </td>
                                        <td class="text-end text-danger">
                                            {{ number_format($soldeCredit, 2, ',', ' ') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-end">SOLDE :</td>
                                        <td colspan="2" class="text-end {{ $solde >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ number_format(abs($solde), 2, ',', ' ') }} FCFA
                                            <small class="text-muted">
                                                ({{ $solde >= 0 ? 'Débiteur' : 'Créditeur' }})
                                            </small>
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                @if($ecritures->hasPages())
                    <div class="card-footer bg-white">
                        {{ $ecritures->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

