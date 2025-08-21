@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-contract"></i> Bon de Commande {{ $bonDeCommande->numero }}
                    </h5>
                    <div>
                        <a href="{{ route('bons-de-commande.edit', $bonDeCommande) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('bons-de-commande.index') }}" class="btn btn-secondary btn-sm">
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
                                    <strong>Numéro :</strong> <code>{{ $bonDeCommande->numero }}</code>
                                </div>
                                <div class="col-md-6">
                                    <strong>Statut :</strong>
                                    <span class="badge bg-{{ $bonDeCommande->statut_color }} fs-6">
                                        {{ $bonDeCommande->statut_label }}
                                    </span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Fournisseur :</strong> {{ $bonDeCommande->fournisseur }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Montant total :</strong> {{ number_format($bonDeCommande->montant_total, 0, ',', ' ') }} FCFA
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Date de commande :</strong> {{ $bonDeCommande->date_commande->format('d/m/Y') }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Date de livraison prévue :</strong>
                                    @if($bonDeCommande->date_livraison_prevue)
                                        {{ $bonDeCommande->date_livraison_prevue->format('d/m/Y') }}
                                        <br><small class="text-muted">{{ $bonDeCommande->delai_livraison }}</small>
                                    @else
                                        <em>Non définie</em>
                                    @endif
                                </div>
                            </div>

                            @if($bonDeCommande->description)
                                <div class="mb-3">
                                    <strong>Description :</strong>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        {{ $bonDeCommande->description }}
                                    </div>
                                </div>
                            @endif

                            @if($bonDeCommande->notes)
                                <div class="mb-3">
                                    <strong>Notes internes :</strong>
                                    <div class="mt-2 p-3 bg-light rounded">
                                        {{ $bonDeCommande->notes }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Actions et informations secondaires -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Actions rapides</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        @if($bonDeCommande->statut == 'en_attente')
                                            <form action="{{ route('bons-de-commande.update-statut', $bonDeCommande) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="statut" value="valide">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Valider
                                                </button>
                                            </form>
                                        @elseif($bonDeCommande->statut == 'valide')
                                            <form action="{{ route('bons-de-commande.update-statut', $bonDeCommande) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="statut" value="expedie">
                                                <button type="submit" class="btn btn-info btn-sm">
                                                    <i class="fas fa-shipping-fast"></i> Marquer expédié
                                                </button>
                                            </form>
                                        @elseif($bonDeCommande->statut == 'expedie')
                                            <form action="{{ route('bons-de-commande.update-statut', $bonDeCommande) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="statut" value="livre">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-box"></i> Marquer livré
                                                </button>
                                            </form>
                                        @endif

                                        @if($bonDeCommande->statut != 'annule' && $bonDeCommande->statut != 'livre')
                                            <form action="{{ route('bons-de-commande.update-statut', $bonDeCommande) }}" method="POST"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="statut" value="annule">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-times"></i> Annuler
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Informations</h6>
                                </div>
                                <div class="card-body">
                                    <p class="small mb-2">
                                        <strong>Créé par :</strong>
                                        @if($bonDeCommande->user)
                                            {{ $bonDeCommande->user->name }}
                                        @else
                                            <em>Utilisateur supprimé</em>
                                        @endif
                                    </p>
                                    <p class="small mb-2">
                                        <strong>Créé le :</strong> {{ $bonDeCommande->created_at->format('d/m/Y à H:i') }}
                                    </p>
                                    <p class="small mb-0">
                                        <strong>Modifié le :</strong> {{ $bonDeCommande->updated_at->format('d/m/Y à H:i') }}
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
