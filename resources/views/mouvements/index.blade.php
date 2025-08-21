@extends('layouts.app')

@section('title', 'Historique des Mouvements - MarineIntelligence')

@push('styles')
<style>
    /* Styles pour les icônes Lucide */
    .h-4 {
        height: 1rem;
        width: 1rem;
    }

    .w-4 {
        width: 1rem;
    }

    [data-lucide] {
        display: inline-block;
        vertical-align: middle;
    }

    /* Styles pour les badges */
    .badge-entree {
        background-color: var(--bs-success);
        color: var(--bs-white);
    }

    .badge-sortie {
        background-color: var(--bs-danger);
        color: var(--bs-white);
    }

    .badge-transfert {
        background-color: var(--bs-info);
        color: var(--bs-white);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Messages d'alerte -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">
                <i class="fas fa-exchange-alt"></i> Historique des Mouvements de Stock
            </h1>
            <p class="text-muted">Consultez tous les mouvements d'entrée et de sortie des produits</p>
        </div>
        <div>
            <a href="{{ route('stocks.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Retour aux Stocks
            </a>
        </div>
    </div>
                <!-- Statistiques rapides -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <h4 class="text-success">{{ $mouvements->where('type', 'entree')->count() }}</h4>
                                <p class="mb-0"><i class="fas fa-arrow-up"></i> Entrées</p>
                                <small class="text-muted">Total sur cette page</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <h4 class="text-danger">{{ $mouvements->where('type', 'sortie')->count() }}</h4>
                                <p class="mb-0"><i class="fas fa-arrow-down"></i> Sorties</p>
                                <small class="text-muted">Total sur cette page</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-info">
                            <div class="card-body text-center">
                                <h4 class="text-info">{{ $mouvements->where('created_at', '>=', now()->startOfDay())->count() }}</h4>
                                <p class="mb-0"><i class="fas fa-calendar-day"></i> Aujourd'hui</p>
                                <small class="text-muted">Mouvements du jour</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <h4 class="text-warning">{{ $mouvements->where('created_at', '>=', now()->startOfWeek())->count() }}</h4>
                                <p class="mb-0"><i class="fas fa-calendar-week"></i> Cette semaine</p>
                                <small class="text-muted">Mouvements de la semaine</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('mouvements.index') }}" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Rechercher produit</label>
                                <input type="text" name="search" class="form-control" placeholder="Nom du produit..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select">
                                    <option value="">Tous les types</option>
                                    <option value="entree" {{ request('type') == 'entree' ? 'selected' : '' }}>Entrées</option>
                                    <option value="sortie" {{ request('type') == 'sortie' ? 'selected' : '' }}>Sorties</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date début</label>
                                <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date fin</label>
                                <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search"></i> Filtrer
                                </button>
                                <a href="{{ route('mouvements.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>                <!-- Tableau des mouvements -->
                @if($mouvements->count() > 0)
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Liste des mouvements ({{ $mouvements->total() }} résultats)</h5>
                            <div class="btn-group">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-download"></i> Exporter
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel"></i> Excel</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf"></i> PDF</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 12%;">Type</th>
                                            <th style="width: 25%;">Produit</th>
                                            <th style="width: 12%;">Quantité</th>
                                            <th style="width: 15%;">Date</th>
                                            <th style="width: 18%;">Motif</th>
                                            <th style="width: 15%;">Utilisateur</th>
                                            <th style="width: 13%;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($mouvements as $mouvement)
                                            <tr>
                                                <td>
                                                    @if($mouvement->type == 'entree')
                                                        <span class="badge badge-entree">
                                                            <i class="fas fa-arrow-up"></i> Entrée
                                                        </span>
                                                    @elseif($mouvement->type == 'sortie')
                                                        <span class="badge badge-sortie">
                                                            <i class="fas fa-arrow-down"></i> Sortie
                                                        </span>
                                                    @else
                                                        <span class="badge badge-transfert">
                                                            <i class="fas fa-exchange-alt"></i> Transfert
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div>
                                                        <strong>{{ $mouvement->stock->nom_produit }}</strong>
                                                        @if($mouvement->stock->code)
                                                            <br><small class="text-muted"><i class="fas fa-barcode"></i> {{ $mouvement->stock->code }}</small>
                                                        @endif
                                                        @if($mouvement->stock->categorie)
                                                            <br><span class="badge bg-light text-dark">{{ $mouvement->stock->categorie }}</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="fw-bold text-primary fs-5">{{ $mouvement->quantite }}</span>
                                                    <small class="text-muted d-block">{{ $mouvement->stock->unite }}</small>
                                                </td>
                                                <td>
                                                    <div>
                                                        <strong>{{ $mouvement->created_at->format('d/m/Y') }}</strong>
                                                        <br><small class="text-muted"><i class="fas fa-clock"></i> {{ $mouvement->created_at->format('H:i') }}</small>
                                                        <br><small class="text-muted">{{ $mouvement->created_at->diffForHumans() }}</small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span title="{{ $mouvement->motif }}">{{ Str::limit($mouvement->motif, 30) }}</span>
                                                </td>
                                                <td>
                                                    @if($mouvement->user)
                                                        <div>
                                                            <strong>{{ $mouvement->user->name }}</strong>
                                                            @if($mouvement->user->email)
                                                                <br><small class="text-muted"><i class="fas fa-envelope"></i> {{ Str::limit($mouvement->user->email, 20) }}</small>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <em class="text-muted"><i class="fas fa-user-slash"></i> Utilisateur supprimé</em>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('mouvements.show', $mouvement) }}"
                                                           class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                                        </a>
                                                        <a href="{{ route('stocks.show', $mouvement->stock) }}"
                                                           class="btn btn-sm btn-outline-info" title="Voir le produit">
                                                            <i data-lucide="package" class="h-4 w-4"></i>
                                                        </a>
                                                        @if($mouvement->created_at->diffInHours() < 24)
                                                            <form action="{{ route('mouvements.destroy', $mouvement) }}"
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce mouvement ? Cette action inversera l\'effet sur le stock.')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Annuler le mouvement (moins de 24h)">
                                                                    <i data-lucide="undo" class="h-4 w-4"></i>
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
                            @if($mouvements->hasPages())
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $mouvements->appends(request()->query())->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun mouvement de stock trouvé</h5>
                            <p class="text-muted">
                                @if(request()->hasAny(['search', 'type', 'date_debut', 'date_fin']))
                                    Aucun mouvement ne correspond à vos critères de recherche.
                                @else
                                    Aucun mouvement de stock n'a encore été enregistré.
                                @endif
                            </p>
                            <div class="mt-3">
                                @if(request()->hasAny(['search', 'type', 'date_debut', 'date_fin']))
                                    <a href="{{ route('mouvements.index') }}" class="btn btn-outline-primary me-2">
                                        <i class="fas fa-times"></i> Effacer les filtres
                                    </a>
                                @endif
                                <a href="{{ route('stocks.index') }}" class="btn btn-primary">
                                    <i class="fas fa-box"></i> Gérer les stocks
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
