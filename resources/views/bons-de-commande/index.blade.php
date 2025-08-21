@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-contract"></i> Gestion des Bons de Commande
                    </h5>
                    <a href="{{ route('bons-de-commande.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau Bon de Commande
                    </a>
                </div>
                <div class="card-body">
                    <!-- Filtres -->
                    <form method="GET" action="{{ route('bons-de-commande.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="statut" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    @foreach($statuts as $statut)
                                        <option value="{{ $statut }}" {{ request('statut') == $statut ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $statut)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i> Filtrer
                                </button>
                            </div>
                            <div class="col-md-3 text-end">
                                <a href="{{ route('bons-de-commande.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Statistiques rapides -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <h4 class="text-warning">{{ $bonsDeCommande->where('statut', 'en_attente')->count() }}</h4>
                                    <p class="mb-0">En attente</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <h4 class="text-info">{{ $bonsDeCommande->where('statut', 'valide')->count() }}</h4>
                                    <p class="mb-0">Validés</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <h4 class="text-primary">{{ $bonsDeCommande->where('statut', 'expedie')->count() }}</h4>
                                    <p class="mb-0">Expédiés</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <h4 class="text-success">{{ $bonsDeCommande->where('statut', 'livre')->count() }}</h4>
                                    <p class="mb-0">Livrés</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau des bons de commande -->
                    @if($bonsDeCommande->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Fournisseur</th>
                                        <th>Date commande</th>
                                        <th>Date livraison</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bonsDeCommande as $bon)
                                        <tr>
                                            <td><code>{{ $bon->numero }}</code></td>
                                            <td>{{ $bon->fournisseur }}</td>
                                            <td>{{ $bon->date_commande->format('d/m/Y') }}</td>
                                            <td>
                                                @if($bon->date_livraison_prevue)
                                                    {{ $bon->date_livraison_prevue->format('d/m/Y') }}
                                                    <br><small class="text-muted">{{ $bon->delai_livraison }}</small>
                                                @else
                                                    <em>Non définie</em>
                                                @endif
                                            </td>
                                            <td>{{ number_format($bon->montant_total, 0, ',', ' ') }} FCFA</td>
                                            <td>
                                                <span class="badge bg-{{ $bon->statut_color }}">
                                                    {{ $bon->statut_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('bons-de-commande.show', $bon) }}" class="btn btn-sm btn-light" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('bons-de-commande.edit', $bon) }}" class="btn btn-sm btn-light" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                            <i class="fas fa-cog"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            @foreach(['en_attente', 'valide', 'expedie', 'livre', 'annule'] as $statut)
                                                                @if($statut != $bon->statut)
                                                                    <li>
                                                                        <form action="{{ route('bons-de-commande.update-statut', $bon) }}" method="POST">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="hidden" name="statut" value="{{ $statut }}">
                                                                            <button type="submit" class="dropdown-item">
                                                                                Marquer comme {{ ucfirst(str_replace('_', ' ', $statut)) }}
                                                                            </button>
                                                                        </form>
                                                                    </li>
                                                                @endif
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($bonsDeCommande->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $bonsDeCommande->appends(request()->query())->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun bon de commande trouvé</p>
                            <a href="{{ route('bons-de-commande.create') }}" class="btn btn-primary">Créer le premier bon de commande</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
