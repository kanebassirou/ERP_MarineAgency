@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-exchange-alt"></i> Détails du Mouvement #{{ $mouvement->id }}
                    </h5>
                    <div>
                        <a href="{{ route('stocks.show', $mouvement->stock) }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-box"></i> Voir le produit
                        </a>
                        <a href="{{ route('mouvements.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Informations principales -->
                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Type de mouvement :</strong>
                                    @if($mouvement->type == 'entree')
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-plus"></i> Entrée
                                        </span>
                                    @else
                                        <span class="badge bg-danger fs-6">
                                            <i class="fas fa-minus"></i> Sortie
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <strong>Date et heure :</strong> {{ $mouvement->created_at->format('d/m/Y à H:i:s') }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Produit :</strong> {{ $mouvement->stock->nom_produit }}
                                    <br><small class="text-muted">Code: {{ $mouvement->stock->code }}</small>
                                </div>
                                <div class="col-md-6">
                                    <strong>Quantité :</strong>
                                    <span class="fs-5 fw-bold">{{ $mouvement->quantite }}</span> {{ $mouvement->stock->unite }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <strong>Motif :</strong>
                                <div class="mt-2 p-3 bg-light rounded">
                                    {{ $mouvement->motif }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Effectué par :</strong>
                                    @if($mouvement->user)
                                        {{ $mouvement->user->name }}
                                        <br><small class="text-muted">{{ $mouvement->user->email }}</small>
                                    @else
                                        <em>Utilisateur supprimé</em>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <strong>Stock après mouvement :</strong>
                                    @php
                                        // Calculer le stock après ce mouvement
                                        $stockApres = $mouvement->stock->quantite_actuelle;
                                        if ($mouvement->type == 'entree') {
                                            $stockAvant = $stockApres - $mouvement->quantite;
                                        } else {
                                            $stockAvant = $stockApres + $mouvement->quantite;
                                        }
                                    @endphp
                                    {{ $stockAvant }} → <strong>{{ $stockApres }}</strong> {{ $mouvement->stock->unite }}
                                </div>
                            </div>

                            <!-- Informations sur le produit -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h6 class="mb-0">Informations du produit</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <small class="text-muted">Catégorie</small>
                                            <div>{{ $mouvement->stock->categorie }}</div>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">Stock actuel</small>
                                            <div>{{ $mouvement->stock->quantite_actuelle }} {{ $mouvement->stock->unite }}</div>
                                        </div>
                                        <div class="col-md-4">
                                            <small class="text-muted">Stock minimum</small>
                                            <div>{{ $mouvement->stock->quantite_min }} {{ $mouvement->stock->unite }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions et statut -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Actions</h6>
                                </div>
                                <div class="card-body">
                                    @if($mouvement->created_at->diffInHours() < 24)
                                        <div class="alert alert-warning">
                                            <i class="fas fa-clock"></i>
                                            Ce mouvement peut être annulé car il a moins de 24h.
                                        </div>

                                        <form action="{{ route('mouvements.destroy', $mouvement) }}" method="POST"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce mouvement ? Cette action est irréversible.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger w-100">
                                                <i class="fas fa-undo"></i> Annuler ce mouvement
                                            </button>
                                        </form>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Ce mouvement ne peut plus être annulé (plus de 24h).
                                        </div>
                                    @endif

                                    <div class="mt-3">
                                        <a href="{{ route('stocks.historique', $mouvement->stock) }}" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-history"></i> Historique du produit
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Détails techniques</h6>
                                </div>
                                <div class="card-body">
                                    <p class="small mb-2">
                                        <strong>ID du mouvement :</strong> {{ $mouvement->id }}
                                    </p>
                                    <p class="small mb-2">
                                        <strong>ID du produit :</strong> {{ $mouvement->stock->id }}
                                    </p>
                                    <p class="small mb-0">
                                        <strong>Dernière modification :</strong> {{ $mouvement->updated_at->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
