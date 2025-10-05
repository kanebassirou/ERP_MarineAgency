@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Détails de l'Achat #{{ $achat->numero }}</h4>
                    <div>
                        @if($achat->statut === 'En attente')
                            <span class="badge bg-warning text-dark fs-6">{{ $achat->statut }}</span>
                        @elseif($achat->statut === 'Validé')
                            <span class="badge bg-success fs-6">{{ $achat->statut }}</span>
                        @else
                            <span class="badge bg-danger fs-6">{{ $achat->statut }}</span>
                        @endif

                        @if($achat->isExpired())
                            <span class="badge bg-danger fs-6 ms-2">Expiré</span>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Informations générales -->
                        <div class="col-md-6">
                            <h5><i class="bi bi-info-circle me-2"></i>Informations générales</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Numéro d'achat :</strong></td>
                                    <td>{{ $achat->numero }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type :</strong></td>
                                    <td>
                                        @if($achat->particulier_entreprise)
                                            <span class="badge bg-info">{{ ucfirst($achat->particulier_entreprise) }}</span>
                                        @else
                                            <span class="text-muted">Non spécifié</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Statut :</strong></td>
                                    <td>
                                        @if($achat->statut === 'En attente')
                                            <span class="badge bg-warning text-dark">{{ $achat->statut }}</span>
                                        @elseif($achat->statut === 'Validé')
                                            <span class="badge bg-success">{{ $achat->statut }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ $achat->statut }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Date de validité :</strong></td>
                                    <td>
                                        {{ $achat->date_validite->format('d/m/Y') }}
                                        @if($achat->isExpired())
                                            <span class="badge bg-danger ms-2">Expiré</span>
                                        @else
                                            <span class="text-success ms-2">
                                                ({{ $achat->date_validite->diffInDays(now()) }} jours restants)
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Créé le :</strong></td>
                                    <td>{{ $achat->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Modifié le :</strong></td>
                                    <td>{{ $achat->updated_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Informations fournisseur -->
                        <div class="col-md-6">
                            <h5><i class="bi bi-person-check me-2"></i>Fournisseur</h5>
                            @if($achat->fournisseur)
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $achat->fournisseur->nom }}</h6>
                                        <p class="card-text">
                                            <i class="bi bi-envelope"></i> {{ $achat->fournisseur->email }}<br>
                                            <i class="bi bi-telephone"></i> {{ $achat->fournisseur->telephone ?? 'N/A' }}<br>
                                            <i class="bi bi-geo-alt"></i> {{ $achat->fournisseur->ville ?? 'N/A' }}
                                        </p>
                                        <a href="{{ route('fournisseurs.show', $achat->fournisseur) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Voir détails
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Aucun fournisseur associé
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <!-- Informations service/produit -->
                    <div class="row">
                        <div class="col-12">
                            <h5><i class="bi bi-box-seam me-2"></i>Service/Produit</h5>
                            @if($achat->serviceAchat)
                                <div class="card border-success">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <h6 class="card-title">{{ $achat->serviceAchat->produit_service }}</h6>
                                                @if($achat->serviceAchat->description)
                                                    <p class="card-text">{{ $achat->serviceAchat->description }}</p>
                                                @endif
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small class="text-muted">
                                                            <strong>Quantité :</strong> {{ $achat->serviceAchat->quantite }}<br>
                                                            <strong>Prix unitaire :</strong> {{ number_format($achat->serviceAchat->prix_unitaire, 0, ',', ' ') }} FCFA<br>
                                                            <strong>TVA :</strong> {{ $achat->serviceAchat->tva }}%
                                                        </small>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted">
                                                            <strong>Remise :</strong> {{ $achat->serviceAchat->remise ?? 0 }}%<br>
                                                            <strong>Montant total :</strong>
                                                            <span class="fw-bold text-success">
                                                                {{ number_format($achat->serviceAchat->montant, 0, ',', ' ') }} FCFA
                                                            </span>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <div class="display-6 text-success fw-bold">
                                                    {{ number_format($achat->serviceAchat->montant, 0, ',', ' ') }} FCFA
                                                </div>
                                                <small class="text-muted">Montant TTC</small>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <a href="{{ route('services-achat.show', $achat->serviceAchat) }}"
                                               class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-eye"></i> Voir détails du service
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Aucun service/produit associé
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Informations entreprise (si applicable) -->
                    @if($achat->isEntreprise)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h5><i class="bi bi-building me-2"></i>Informations Entreprise</h5>
                                <div class="card border-info">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <strong>Site web :</strong><br>
                                                @if($achat->entreprise_site_url)
                                                    <a href="{{ $achat->entreprise_site_url }}" target="_blank" class="text-decoration-none">
                                                        {{ $achat->entreprise_site_url }} <i class="bi bi-box-arrow-up-right"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Référence :</strong><br>
                                                <span class="badge bg-light text-dark">{{ $achat->entreprise_reference ?? 'N/A' }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <strong>Numéro de TVA :</strong><br>
                                                <code>{{ $achat->entreprise_numero_tva ?? 'N/A' }}</code>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('achats.module') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour à la liste
                        </a>
                        <div>
                            @if($achat->canBeValidated())
                                <form action="{{ route('achats.valider', $achat) }}" method="POST" style="display: inline;"
                                      onsubmit="return confirm('Voulez-vous valider cet achat ?')">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-success me-2">
                                        <i class="bi bi-check-circle"></i> Valider
                                    </button>
                                </form>
                            @endif

                            @if($achat->canBeCanceled())
                                <form action="{{ route('achats.cancel', $achat) }}" method="POST" style="display: inline;"
                                      onsubmit="return confirm('Voulez-vous annuler cet achat ?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-warning me-2">
                                        <i class="bi bi-x-circle"></i> Annuler
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('achats.edit', $achat) }}" class="btn btn-primary me-2">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>

                            <form action="{{ route('achats.destroy', $achat) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet achat définitivement ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
