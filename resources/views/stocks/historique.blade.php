@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> Historique des mouvements - {{ $stock->nom_produit }}
                    </h5>
                    <a href="{{ route('stocks.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    <!-- Informations du produit -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <strong>Code :</strong> {{ $stock->code }}
                        </div>
                        <div class="col-md-3">
                            <strong>Catégorie :</strong> {{ $stock->categorie }}
                        </div>
                        <div class="col-md-3">
                            <strong>Stock actuel :</strong> {{ $stock->quantite_actuelle }} {{ $stock->unite }}
                        </div>
                        <div class="col-md-3">
                            <strong>Statut :</strong>
                            @if($stock->statut_stock == 'rupture')
                                <span class="badge bg-danger">Rupture</span>
                            @elseif($stock->statut_stock == 'stock_faible')
                                <span class="badge bg-warning">Stock faible</span>
                            @else
                                <span class="badge bg-success">Normal</span>
                            @endif
                        </div>
                    </div>

                    <!-- Tableau des mouvements -->
                    @if($mouvements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Quantité</th>
                                        <th>Motif</th>
                                        <th>Utilisateur</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mouvements as $mouvement)
                                        <tr>
                                            <td>{{ $mouvement->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($mouvement->type == 'entree')
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-plus"></i> Entrée
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-minus"></i> Sortie
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $mouvement->quantite }}</strong> {{ $stock->unite }}
                                            </td>
                                            <td>{{ $mouvement->motif }}</td>
                                            <td>
                                                @if($mouvement->user)
                                                    {{ $mouvement->user->name }}
                                                @else
                                                    <em>Utilisateur supprimé</em>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('mouvements.show', $mouvement) }}"
                                                   class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($mouvement->created_at->diffInHours() < 24)
                                                    <form action="{{ route('mouvements.destroy', $mouvement) }}"
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce mouvement ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Annuler">
                                                            <i class="fas fa-undo"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($mouvements->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $mouvements->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Aucun mouvement enregistré pour ce produit.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
