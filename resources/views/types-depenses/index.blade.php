@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-tags me-2 text-primary"></i>
                Types de Dépenses
            </h1>
            <p class="text-muted">Gérez les catégories de dépenses pour les notes de frais</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('types-depenses.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="bi bi-tag-fill me-2"></i>
                Nouveau Type
            </a>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-4">
        <div class="col-md-3 mb-2">
            <form action="{{ route('types-depenses.index') }}" method="GET" class="d-flex align-items-center">
                <label class="me-2 fw-bold">Filtrer par statut:</label>
                <select name="actif" class="form-select me-3" onchange="this.form.submit()">
                    <option value="" {{ request('actif') === '' ? 'selected' : '' }}>Tous</option>
                    <option value="1" {{ request('actif') === '1' ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ request('actif') === '0' ? 'selected' : '' }}>Inactif</option>
                </select>
          </div>
          <div class="col-md-3 mb-2">
                <label class="me-2 fw-bold">TVA obligatoire:</label>
                <select name="tva" class="form-select" onchange="this.form.submit()">
                    <option value="" {{ request('tva') === '' ? 'selected' : '' }}>Tous</option>
                    <option value="1" {{ request('tva') === '1' ? 'selected' : '' }}>Oui</option>
                    <option value="0" {{ request('tva') === '0' ? 'selected' : '' }}>Non</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Types
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $total }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Actifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $typesDepenses->where('actif', true)->count() }}=> {{ $actifs }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Avec TVA Obligatoire
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $typesDepenses->where('avec_tva_obligatoire', true)->count() }} => {{ $avecTva }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-percent fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-3 h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Avec Plafond
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                               {{ $typesDepenses->whereNotNull('plafond_montant')->count() }} => {{ $avecPlafond }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-shield-exclamation fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des types de dépenses -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="bi bi-table me-2"></i>
                Liste des Types de Dépenses
            </h6>
        </div>
        <div class="card-body p-0">
            @if($typesDepenses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>TVA</th>
                                <th>Plafond</th>
                                <th>Justificatif</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($typesDepenses as $type)
                                <tr class="{{ !$type->actif ? 'table-warning' : '' }}">
                                    <td>
                                        <strong class="text-primary">{{ $type->nom }}</strong>
                                    </td>
                                    <td>
                                        <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                              title="{{ $type->description }}">
                                            {{ $type->description ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($type->avec_tva_obligatoire)
                                            <span class="badge bg-warning">Obligatoire</span>
                                            @if($type->taux_tva_defaut)
                                                <br><small class="text-muted">{{ $type->taux_tva_defaut }}% par défaut</small>
                                            @endif
                                        @else
                                            <span class="badge bg-light text-dark">Optionnelle</span>
                                        @endif
                                    </td>
                                    <td>
                             @if($type->plafond_montant)
        @php
            $tauxTVA = $type->taux_tva_defaut ?? 0;
            $montantTTC = $type->plafond_montant + ($type->plafond_montant * $tauxTVA / 100);
        @endphp
        <span class="text-danger fw-bold">{{ number_format($montantTTC, 2, ',', ' ') }} FCFA</span>
    @else
        <span class="text-muted">Aucun</span>
    @endif
</td>

                                    <td>
                                        @if($type->justificatif_obligatoire)
                                            <span class="badge bg-danger">Obligatoire</span>
                                        @else
                                            <span class="badge bg-success">Optionnel</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('types-depenses.toggle-status', $type->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $type->actif ? 'btn-success' : 'btn-danger' }}">
                                                {{ $type->actif ? 'Actif' : 'Inactif' }}
                                            </button>
                                        </form>
                                    </td>
                                
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('types-depenses.show', $type->id) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('types-depenses.edit', $type->id) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @if($type->depenses()->count() == 0)
                                                <form action="{{ route('types-depenses.destroy', $type->id) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce type de dépense ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">
                    {{ $typesDepenses->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-tags display-1 text-muted"></i>
                    </div>
                    <h5 class="text-muted">Aucun type de dépense trouvé</h5>
                    <p class="text-muted">Commencez par créer votre premier type de dépense.</p>
                    <a href="{{ route('types-depenses.create') }}" class="btn btn-primary">
                        <i class="bi bi-tag-fill me-2"></i>
                        Créer un type de dépense
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.table-warning { background-color: rgba(255, 193, 7, 0.1); }
.table-responsive { border-radius: 0.375rem; }
.card { box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15); border: 1px solid #e3e6f0; }
.badge { font-size: 0.75em; }
.btn-group .btn { border-radius: 0.25rem; margin-right: 2px; }
.text-truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>
@endsection
