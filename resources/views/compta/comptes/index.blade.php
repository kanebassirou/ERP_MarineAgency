@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-list-ol text-primary me-2"></i>
                        Comptes Comptables
                    </h1>
                    <p class="text-muted mb-0">Gérez votre plan comptable</p>
                </div>
                <a href="{{ route('comptes-comptables.create') }}" class="btn btn-primary shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Nouveau Compte
                </a>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistiques par classe -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm border-start border-primary border-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1 text-uppercase small">Total Comptes</h6>
                                    <h3 class="mb-0 fw-bold">{{ $stats['total'] }}</h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                    <i class="bi bi-list-ol text-primary fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm border-start border-info border-4">
                        <div class="card-body">
                            <h6 class="text-muted mb-1 text-uppercase small">Classe 1-2-3</h6>
                            <p class="mb-1 small">Bilan</p>
                            <h4 class="mb-0 fw-bold text-info">
                                {{ $stats['classe_1'] + $stats['classe_2'] + $stats['classe_3'] }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm border-start border-warning border-4">
                        <div class="card-body">
                            <h6 class="text-muted mb-1 text-uppercase small">Classe 4-5</h6>
                            <p class="mb-1 small">Tiers & Trésorerie</p>
                            <h4 class="mb-0 fw-bold text-warning">
                                {{ $stats['classe_4'] + $stats['classe_5'] }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm border-start border-success border-4">
                        <div class="card-body">
                            <h6 class="text-muted mb-1 text-uppercase small">Classe 6-7</h6>
                            <p class="mb-1 small">Charges & Produits</p>
                            <h4 class="mb-0 fw-bold text-success">
                                {{ $stats['classe_6'] + $stats['classe_7'] }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="get" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Classe de compte</label>
                            <select name="classe" class="form-select" onchange="this.form.submit()">
                                <option value="">Toutes les classes</option>
                                <option value="1" {{ request('classe') == '1' ? 'selected' : '' }}>Classe 1 - Capitaux</option>
                                <option value="2" {{ request('classe') == '2' ? 'selected' : '' }}>Classe 2 - Immobilisations</option>
                                <option value="3" {{ request('classe') == '3' ? 'selected' : '' }}>Classe 3 - Stocks</option>
                                <option value="4" {{ request('classe') == '4' ? 'selected' : '' }}>Classe 4 - Tiers</option>
                                <option value="5" {{ request('classe') == '5' ? 'selected' : '' }}>Classe 5 - Trésorerie</option>
                                <option value="6" {{ request('classe') == '6' ? 'selected' : '' }}>Classe 6 - Charges</option>
                                <option value="7" {{ request('classe') == '7' ? 'selected' : '' }}>Classe 7 - Produits</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Rechercher</label>
                            <div class="input-group">
                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       class="form-control"
                                       placeholder="Code ou intitulé du compte...">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <a href="{{ route('comptes-comptables.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tableau des comptes -->
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="bi bi-table me-2"></i>
                        Liste des Comptes
                        @if(request('classe'))
                            - Classe {{ request('classe') }}
                        @endif
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Code</th>
                                    <th>Intitulé</th>
                                    <th>Description</th>
                                    <th>Classe</th>
                                    <th class="text-end">Nb Écritures</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($comptes as $compte)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $compte->code }}</strong>
                                        </td>
                                        <td>{{ $compte->intitule }}</td>
                                        <td>
                                            <small class="text-muted">
                                                {{ Str::limit($compte->description ?? 'Aucune description', 50) }}
                                            </small>
                                        </td>
                                        <td>
                                            @php
                                                $classe = substr($compte->code, 0, 1);
                                                $classColors = [
                                                    '1' => 'primary', '2' => 'secondary', '3' => 'warning',
                                                    '4' => 'info', '5' => 'success', '6' => 'danger', '7' => 'dark'
                                                ];
                                                $color = $classColors[$classe] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">Classe {{ $classe }}</span>
                                        </td>
                                        <td class="text-end">
                                            @php
                                                $nbEcritures = DB::table('ecritures_comptables')
                                                    ->where('compte_debit_id', $compte->id)
                                                    ->orWhere('compte_credit_id', $compte->id)
                                                    ->count();
                                            @endphp
                                            <span class="badge bg-light text-dark">{{ $nbEcritures }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('comptes-comptables.show', $compte) }}"
                                                   class="btn btn-outline-primary"
                                                   title="Voir détails">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('comptes-comptables.edit', $compte) }}"
                                                   class="btn btn-outline-warning"
                                                   title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if($nbEcritures == 0)
                                                    <form action="{{ route('comptes-comptables.destroy', $compte) }}"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce compte ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="btn btn-outline-danger"
                                                                title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-outline-secondary disabled"
                                                            title="Impossible de supprimer (a des écritures)"
                                                            disabled>
                                                        <i class="bi bi-lock"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                                            <p class="text-muted mb-0">Aucun compte trouvé</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($comptes->hasPages())
                    <div class="card-footer bg-white">
                        {{ $comptes->links() }}
                    </div>
                @endif
            </div>

            <!-- Légende des classes -->
            <div class="card mt-4 border-0 bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Plan Comptable - Classes</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2"><span class="badge bg-primary">1</span> <strong>Capitaux</strong> - Capital, réserves, résultat</li>
                                <li class="mb-2"><span class="badge bg-secondary">2</span> <strong>Immobilisations</strong> - Terrains, matériel, logiciels</li>
                                <li class="mb-2"><span class="badge bg-warning">3</span> <strong>Stocks</strong> - Marchandises, matières premières</li>
                                <li class="mb-2"><span class="badge bg-info">4</span> <strong>Tiers</strong> - Clients, fournisseurs, personnel</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2"><span class="badge bg-success">5</span> <strong>Trésorerie</strong> - Banque, caisse, valeurs mobilières</li>
                                <li class="mb-2"><span class="badge bg-danger">6</span> <strong>Charges</strong> - Achats, salaires, frais généraux</li>
                                <li class="mb-2"><span class="badge bg-dark">7</span> <strong>Produits</strong> - Ventes, prestations, revenus</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: all 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.table tbody tr {
    transition: background-color 0.15s ease;
}
</style>
@endsection

