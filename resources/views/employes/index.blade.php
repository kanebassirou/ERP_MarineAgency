@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-people me-2 text-primary"></i>
                Gestion des Employés
            </h1>
            <p class="text-muted">Gérez la liste des employés de l'entreprise</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('employes.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="bi bi-person-plus me-2"></i>
                Nouvel Employé
            </a>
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
                                Total Employés
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $employes->total() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people fa-2x text-gray-300"></i>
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
                                {{ $employes->where('actif', true)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-person-check fa-2x text-gray-300"></i>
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
                                Inactifs
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $employes->where('actif', false)->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-person-x fa-2x text-gray-300"></i>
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
                                Départements
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $employes->pluck('departement')->filter()->unique()->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des employés -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="bi bi-table me-2"></i>
                Liste des Employés
            </h6>
        </div>
        <div class="card-body p-0">
            @if($employes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Employé</th>
                                <th>Numéro</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Poste</th>
                                <th>Département</th>
                                <th>Date embauche</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employes as $employe)
                                <tr class="{{ !$employe->actif ? 'table-warning' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                <span class="text-white fw-bold">
                                                    {{ strtoupper(substr($employe->prenom, 0, 1) . substr($employe->nom, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <strong>{{ $employe->nom_complet }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $employe->numero_employe }}</span>
                                    </td>
                                    <td>{{ $employe->email }}</td>
                                    <td>{{ $employe->telephone ?? '-' }}</td>
                                    <td>{{ $employe->poste ?? '-' }}</td>
                                    <td>
                                        @if($employe->departement)
                                            <span class="badge bg-secondary">{{ $employe->departement }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{ $employe->date_embauche ? $employe->date_embauche->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        @if($employe->actif)
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-danger">Inactif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employes.edit', $employe->id) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            
                                            <form action="{{ route('employes.toggle-status', $employe->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" 
                                                        class="btn btn-sm {{ $employe->actif ? 'btn-outline-danger' : 'btn-outline-success' }}" 
                                                        title="{{ $employe->actif ? 'Désactiver' : 'Activer' }}"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir {{ $employe->actif ? 'désactiver' : 'activer' }} cet employé ?')">
                                                    <i class="bi {{ $employe->actif ? 'bi-toggle-off' : 'bi-toggle-on' }}"></i>
                                                </button>
                                            </form>

                                            @if($employe->notesFrais()->count() == 0)
                                                <form action="{{ route('employes.destroy', $employe->id) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet employé ?')">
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
                
                <!-- Pagination -->
                <div class="card-footer bg-white">
                    {{ $employes->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-people display-1 text-muted"></i>
                    </div>
                    <h5 class="text-muted">Aucun employé trouvé</h5>
                    <p class="text-muted">Commencez par ajouter votre premier employé.</p>
                    <a href="{{ route('employes.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus me-2"></i>
                        Ajouter un employé
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.custom-border-color {
    border-color: #007bff !important;
}

.table-responsive {
    border-radius: 0.375rem;
}

.card {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
    border: 1px solid #e3e6f0;
}

.badge {
    font-size: 0.75em;
}

.btn-group .btn {
    border-radius: 0.25rem;
    margin-right: 2px;
}

.table-warning {
    background-color: rgba(255, 193, 7, 0.1);
}
</style>
@endsection