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
                                            <th>Numero Tel</th>
                                            <th>Contact</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($achats ?? [] as $achat)
                                            <tr>
                                                <td><strong>{{ $achat->numero_demande ?? $achat->numero }}</strong></td>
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
                                                <td>{{ $achat->date_demande ? $achat->date_demande->format('d/m/Y') : ($achat->created_at ? $achat->created_at->format('d/m/Y') : 'N/A') }}</td>
                                                <td>{{ $achat->fournisseur->telephone ?? 'N/A' }}</td>
                                                <td>
                                                    @if($achat->fournisseur && ($achat->fournisseur->telephone || $achat->fournisseur->email))
                                                        <div>
                                                            @if($achat->fournisseur->telephone)
                                                                <div><i class="bi bi-telephone"></i> {{ $achat->fournisseur->telephone }}</div>
                                                            @endif
                                                            @if($achat->fournisseur->email)
                                                                <div><i class="bi bi-envelope"></i> {{ $achat->fournisseur->email }}</div>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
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
                                                        <a href="{{ route('achats.edit', $achat) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        @if($achat->statut === 'Validé')
                                                            @if($achat->facture ?? false)
                                                                <a href="{{ route('factures.show', $achat->facture) }}" class="btn btn-sm btn-outline-info" title="Voir Facture">
                                                                    <i class="bi bi-eye"></i>
                                                                </a>
                                                            @else
                                                                <a href="#" class="btn btn-sm btn-outline-secondary disabled" title="Créer Facture (non disponible)">
                                                                    <i class="bi bi-plus-circle"></i>
                                                                </a>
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
                                                <td colspan="9" class="text-center text-muted py-4">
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
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>N° Facture</th>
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
                                                <td><strong>{{ $facture->numero_facture }}</strong></td>
                                                <td>{{ $facture->fournisseur->nom ?? 'N/A' }}</td>
                                                <td>{{ $facture->achat->numero_demande ?? $facture->achat->numero ?? 'N/A' }}</td>
                                                <td><span class="badge bg-light text-dark">{{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA</span></td>
                                                <td>{{ $facture->date_facture->format('d/m/Y') }}</td>
                                                <td>
                                                    @if($facture->statut_paiement === 'En attente')
                                                        <span class="badge bg-warning text-dark">En attente</span>
                                                    @elseif($facture->statut_paiement === 'Payé')
                                                        <span class="badge bg-success">Payé</span>
                                                    @else
                                                        <span class="badge bg-danger">En retard</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('factures.show', $facture) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('factures.edit', $facture) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="{{ route('factures.telecharger', $facture) }}" class="btn btn-sm btn-outline-info" title="Télécharger">
                                                            <i class="bi bi-download"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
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
                                 <a href="{{ route('services-achat.index') }}" class="btn btn-success btn-sm">
                                    <i class="bi bi-plus-circle"></i> Liste des achats
                                </a>
                                
                            </div>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> <strong>Note :</strong> Les services ne sont plus liés à des fournisseurs spécifiques. Tous les services sont maintenant disponibles pour tous les fournisseurs.
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Produit/Service</th>
                                            <th>Prix unitaire</th>
                                            <th>Quantité</th>
                                            <th>TVA</th>
                                            <th>Montant total</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($servicesAchat ?? [] as $service)
                                            <tr>
                                                <td>
                                                    <strong>{{ $service->produit_service }}</strong>
                                                    @if($service->description)
                                                        <br><small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                                                    @endif
                                                </td>
                                                <td><span class="badge bg-light text-dark">{{ number_format($service->prix_unitaire, 0, ',', ' ') }} FCFA</span></td>
                                                <td>{{ $service->quantite }}</td>
                                                <td>{{ $service->tva }}%</td>
                                                <td><span class="badge bg-success">{{ number_format($service->montant, 0, ',', ' ') }} FCFA</span></td>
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
                                                <td colspan="6" class="text-center text-muted py-4">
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