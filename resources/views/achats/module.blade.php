@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">Module d'Achat</h1>
                    <p class="text-muted">Demandes de prix, commandes et facturation fournisseurs</p>
                </div>
                <div>
                    <a href="{{ route('fournisseurs.create') }}" class="btn btn-dark me-2">
                        <i class="bi bi-person-plus"></i> Nouveau Fournisseur
                    </a>
                    <a href="{{ route('achats.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nouvel Achat
                    </a>
                </div>
            </div>

            <!-- Statistiques -->
            @if(isset($stats))
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $stats['total_achats'] }}</h4>
                                    <p class="mb-0">Total Achats</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-cart-check fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $stats['achats_en_attente'] }}</h4>
                                    <p class="mb-0">En Attente</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-clock fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ $stats['achats_valides'] }}</h4>
                                    <p class="mb-0">Validés</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-check-circle fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">{{ number_format($stats['montant_total'], 0, ',', ' ') }}</h4>
                                    <p class="mb-0">Montant Total (FCFA)</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="bi bi-currency-exchange fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Onglets Bootstrap -->
            <ul class="nav nav-tabs mt-4 mb-3">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#demandes">Demandes de prix</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#facturation">Facturation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#services">Services</a>
                </li>
            </ul>

            <!-- Contenus des onglets -->
            <div class="tab-content">
                <!-- Demandes de prix -->
                <div class="tab-pane fade show active" id="demandes">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Demandes de prix</h5>
                                <a href="{{ route('achats.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle"></i> Nouvelle Demande
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>N° Devis</th>
                                            <th>Fournisseur</th>
                                            <th>Produits/Services</th>
                                            <th>Montant total</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($achats ?? [] as $achat)
                                            <tr>
                                                <td><strong>{{ $achat->numero ?? 'N/A' }}</strong></td>
                                                <td>
                                                    <div>
                                                        <strong>{{ $achat->fournisseur->nom ?? 'N/A' }}</strong>
                                                        @if($achat->fournisseur)
                                                            <br><small class="text-muted">{{ $achat->fournisseur->email ?? 'N/A' }}</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($achat->servicesAchat->count())
                                                        <ul class="list-unstyled mb-0">
                                                            @foreach($achat->servicesAchat as $service)
                                                                <li>{{ $service->produit_service }} (x{{ $service->pivot->quantite }})</li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark">
                                                        {{ number_format($achat->getMontantTotal(), 0, ',', ' ') }} FCFA
                                                    </span>
                                                </td>
                                                <td>{{ $achat->created_at ? $achat->created_at->format('d/m/Y') : 'N/A' }}</td>
                                                <td>
                                                    @if($achat->statut === 'En attente')
                                                        <span class="badge bg-warning text-dark">En attente</span>
                                                    @elseif($achat->statut === 'Validé')
                                                        <span class="badge bg-success">Validé</span>
                                                    @else
                                                        <span class="badge bg-danger">Annulé</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('achats.show', $achat) }}" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('achats.edit', $achat) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        @if($achat->statut === 'Validé')
                                                            @if($achat->factureAchat)
                                                                <a href="{{ route('factures-achats.show', $achat->factureAchat) }}" class="btn btn-sm btn-outline-info" title="Voir Facture">
                                                                    <i class="bi bi-receipt"></i>
                                                                </a>
                                                            @else
                                                                <form action="{{ route('achats.creer-facture', $achat) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Créer Facture">
                                                                        <i class="bi bi-plus-circle"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        @endif
                                                        <form action="{{ route('achats.destroy', $achat) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet achat ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                                    <p class="mb-0">Aucun achat trouvé</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Facturation -->
                <div class="tab-pane fade" id="facturation">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Facturation fournisseurs</h5>
                                <a href="{{ route('factures-achats.index') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-list"></i> Toutes les factures
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>N° Facture</th>
                                            <th>N° Devis</th>
                                            <th>Fournisseur</th>
                                            <th>Achat</th>
                                            <th>Montant TTC</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($factures ?? [] as $facture)
                                            <tr>
                                                <td><strong class="text-primary">{{ $facture->numero_facture }}</strong></td>
                                                <td><span class="badge bg-info">{{ $facture->numero_devis }}</span></td>
                                                <td>{{ $facture->achat->fournisseur->nom ?? 'N/A' }}</td>
                                                <td><span class="badge bg-secondary">{{ $facture->achat->numero ?? 'N/A' }}</span></td>
                                                <td><span class="badge bg-success fs-6">{{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA</span></td>
                                                <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                                <td>
                                                    @if($facture->statut === 'Validé')
                                                        <span class="badge bg-success">Validé</span>
                                                    @elseif($facture->statut === 'En cours')
                                                        <span class="badge bg-warning text-dark">En cours</span>
                                                    @else
                                                        <span class="badge bg-primary">Payé</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('factures-achats.show', $facture) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('factures-achats.edit', $facture) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="{{ route('factures-achats.telecharger', $facture) }}" class="btn btn-sm btn-outline-info" title="Télécharger">
                                                            <i class="bi bi-download"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">
                                                    <i class="bi bi-receipt display-4 d-block mb-3"></i>
                                                    <p class="mb-0">Aucune facture trouvée</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Services -->
                <div class="tab-pane fade" id="services">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Liste des services/produits</h5>
                                <a href="{{ route('services-achat.create') }}" class="btn btn-success btn-sm">
                                    <i class="bi bi-plus-circle"></i> Nouveau Service
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produit/Service</th>
                                            <th>Description</th>
                                            <th>Prix unitaire</th>
                                            <th>Quantité</th>
                                            <th>TVA</th>
                                            <th>Unité</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($servicesAchat ?? [] as $service)
                                            <tr>
                                                <td>
                                                    <strong>{{ $service->produit_service }}</strong>
                                                </td>
                                                <td>
                                                    @if($service->description)
                                                        {{ Str::limit($service->description, 50) }}
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge bg-light text-dark">{{ number_format($service->prix_unitaire, 0, ',', ' ') }} FCFA</span></td>
                                                <td>{{ $service->quantite }}</td>
                                                <td>{{ $service->tva }}%</td>
                                                <td>{{ $service->unite ?? 'N/A' }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('services-achat.show', $service) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('services-achat.edit', $service) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <form action="{{ route('services-achat.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    <i class="bi bi-box-seam display-4 d-block mb-3"></i>
                                                    <p class="mb-0">Aucun service trouvé</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
