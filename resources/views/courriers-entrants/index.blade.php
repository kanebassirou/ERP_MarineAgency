@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Courriers Entrants</h1>
                <a href="{{ route('courriers-entrants.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Nouveau courrier
                </a>
            </div>

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-primary">{{ $stats['total'] }}</h3>
                            <p class="text-muted mb-0">Total</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-primary">{{ $stats['nouveaux'] }}</h3>
                            <p class="text-muted mb-0">Nouveaux</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-warning">{{ $stats['en_cours'] }}</h3>
                            <p class="text-muted mb-0">En cours</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-success">{{ $stats['traites'] }}</h3>
                            <p class="text-muted mb-0">Traités</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('courriers-entrants.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Statut</label>
                                <select name="statut" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    @foreach(\App\Models\CourrierEntrant::STATUT as $key => $label)
                                        <option value="{{ $key }}" {{ request('statut') == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Expéditeur</label>
                                <input type="text" name="expediteur" class="form-control" 
                                       value="{{ request('expediteur') }}" placeholder="Nom de l'expéditeur">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date début</label>
                                <input type="date" name="date_debut" class="form-control" 
                                       value="{{ request('date_debut') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date fin</label>
                                <input type="date" name="date_fin" class="form-control" 
                                       value="{{ request('date_fin') }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-search"></i> Filtrer
                                </button>
                                <a href="{{ route('courriers-entrants.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des courriers -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($courriers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Référence</th>
                                        <th>Date réception</th>
                                        <th>Expéditeur</th>
                                        <th>Objet</th>
                                        <th>Service destinataire</th>
                                        <th>Type</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($courriers as $courrier)
                                    <tr>
                                        <td>
                                            <strong>{{ $courrier->numero_reference }}</strong>
                                        </td>
                                        <td>{{ $courrier->date_reception->format('d/m/Y') }}</td>
                                        <td>{{ $courrier->nom_expediteur }}</td>
                                        <td>
                                            <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                                  title="{{ $courrier->objet_courrier }}">
                                                {{ $courrier->objet_courrier }}
                                            </span>
                                        </td>
                                        <td>{{ $courrier->service_destinataire }}</td>
                                        <td>
                                            <small class="text-muted">{{ $courrier->type_courrier_label }}</small>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('courriers-entrants.changer-statut', $courrier) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <select name="statut" class="form-select form-select-sm" 
                                                        onchange="this.form.submit()" style="width: auto;">
                                                    @foreach(\App\Models\CourrierEntrant::STATUT as $key => $label)
                                                        <option value="{{ $key }}" {{ $courrier->statut == $key ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('courriers-entrants.show', $courrier) }}" 
                                                   class="btn btn-outline-primary" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('courriers-entrants.edit', $courrier) }}" 
                                                   class="btn btn-outline-warning" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="{{ route('courriers-entrants.destroy', $courrier) }}" 
                                                      class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce courrier ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $courriers->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-envelope display-1 text-muted"></i>
                            <h5 class="mt-3">Aucun courrier trouvé</h5>
                            <p class="text-muted">Commencez par enregistrer votre premier courrier entrant.</p>
                            <a href="{{ route('courriers-entrants.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Nouveau courrier
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection