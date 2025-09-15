@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header moderne -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('comptabilite.index') }}" class="text-decoration-none">Comptabilité</a></li>
                    <li class="breadcrumb-item active">Grand Livre</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 fw-bold text-dark">
                <i class="bi bi-book text-primary me-2"></i>Grand Livre
            </h1>
        </div>
        <div>
            <a href="{{ route('comptabilite.export.grand-livre-excel', request()->query()) }}" class="btn btn-success btn-sm me-2">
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
            <form method="get" class="row g-3">
                <div class="col-xl-4 col-lg-6">
                    <label class="form-label fw-semibold text-muted small">COMPTE</label>
                    <select name="compte_id" class="form-select" required>
                        <option value="">Sélectionner un compte</option>
                        @foreach($comptes as $c)
                            <option value="{{ $c->id }}" @selected(request('compte_id')==$c->id)>
                                {{ $c->code }} - {{ $c->intitule }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold text-muted small">PÉRIODE - DU</label>
                    <input type="date" name="du" value="{{ request('du') }}" class="form-control" />
                </div>
                <div class="col-xl-2 col-lg-3 col-md-6">
                    <label class="form-label fw-semibold text-muted small">AU</label>
                    <input type="date" name="au" value="{{ request('au') }}" class="form-control" />
                </div>
                <div class="col-xl-2 col-lg-6 col-md-6">
                    <label class="form-label fw-semibold text-muted small">&nbsp;</label>
                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-search me-2"></i>Consulter
                    </button>
                </div>
                <div class="col-xl-2 col-lg-6 col-md-6">
                    <label class="form-label fw-semibold text-muted small">&nbsp;</label>
                    <a href="{{ route('comptabilite.grand-livre') }}" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    @if(isset($compte))
        <!-- En-tête du compte avec design professionnel -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="text-white">
                    <h2 class="h4 mb-1 fw-bold">{{ $compte->code }} - {{ $compte->intitule }}</h2>
                    <small class="opacity-75">Détail des mouvements comptables</small>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-primary bg-opacity-10 rounded">
                            <div class="text-primary fw-bold h5 mb-1">{{ number_format($soldeDebit, 2, ',', ' ') }} FCFA</div>
                            <div class="text-muted small">Total Débit</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-success bg-opacity-10 rounded">
                            <div class="text-success fw-bold h5 mb-1">{{ number_format($soldeCredit, 2, ',', ' ') }} FCFA</div>
                            <div class="text-muted small">Total Crédit</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 {{ $solde >= 0 ? 'bg-info' : 'bg-warning' }} bg-opacity-10 rounded">
                            <div class="{{ $solde >= 0 ? 'text-info' : 'text-warning' }} fw-bold h5 mb-1">{{ number_format(abs($solde), 2, ',', ' ') }} FCFA</div>
                            <div class="text-muted small">Solde {{ $solde >= 0 ? 'Débiteur' : 'Créditeur' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des écritures avec style moderne -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3 py-3 border-0">Date</th>
                                <th class="px-3 py-3 border-0">Journal</th>
                                <th class="px-3 py-3 border-0">Référence</th>
                                <th class="px-3 py-3 border-0">Libellé</th>
                                <th class="px-3 py-3 border-0">Compte Contrepartie</th>
                                <th class="px-3 py-3 border-0 text-end">Débit</th>
                                <th class="px-3 py-3 border-0 text-end">Crédit</th>
                                <th class="px-3 py-3 border-0 text-end">Solde</th>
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
                            <tr class="border-bottom border-light">
                                <td class="px-3 py-2">
                                    <span class="fw-medium">{{ $e->date_ecriture?->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="badge bg-secondary">{{ $e->journal?->code }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <code class="text-primary">{{ $e->reference }}</code>
                                </td>
                                <td class="px-3 py-2">
                                    <span class="text-dark">{{ $e->description }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    <div>
                                        <small class="text-muted d-block">{{ $compte_contrepartie?->code }}</small>
                                        <span class="text-dark">{{ Str::limit($compte_contrepartie?->intitule, 25) }}</span>
                                    </div>
                                </td>
                                <td class="px-3 py-2 text-end">
                                    @if($montant_debit)
                                        <span class="fw-semibold text-primary">{{ number_format($montant_debit, 2, ',', ' ') }} FCFA</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-end">
                                    @if($montant_credit)
                                        <span class="fw-semibold text-success">{{ number_format($montant_credit, 2, ',', ' ') }} FCFA</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-end">
                                    <span class="fw-bold {{ $solde_cumul >= 0 ? 'text-info' : 'text-warning' }}">
                                        {{ number_format($solde_cumul, 2, ',', ' ') }} FCFA
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-3 py-5 text-center">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                        <h6>Aucune écriture pour ce compte</h6>
                                        <p class="small mb-0">Aucun mouvement trouvé pour la période sélectionnée.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <!-- État initial avec guide -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-book display-1 text-muted mb-4"></i>
                        <h3 class="h4 text-muted mb-3">Grand Livre Comptable</h3>
                        <p class="text-muted mb-4">
                            Sélectionnez un compte pour consulter son historique détaillé des mouvements comptables.
                            Le grand livre vous permet de suivre l'évolution du solde de chaque compte.
                        </p>
                        <div class="text-start bg-light rounded p-3">
                            <h6 class="text-muted mb-2">💡 Comment utiliser le Grand Livre :</h6>
                            <ul class="list-unstyled mb-0 text-muted small">
                                <li class="mb-1">• Choisissez un compte dans la liste déroulante</li>
                                <li class="mb-1">• Définissez une période (optionnel)</li>
                                <li class="mb-1">• Consultez l'historique chronologique</li>
                                <li class="mb-1">• Vérifiez le solde cumulé en temps réel</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
@media print {
    .btn, .breadcrumb, .form-control, .form-select, .card-body > form {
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

