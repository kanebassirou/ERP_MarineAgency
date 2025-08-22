@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            
            <!-- Messages -->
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

            <!-- Titre et boutons -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">Services / Produits Achat</h1>
                    <p class="text-muted">Gestion des services et produits pour les achats</p>
                </div>
                <div>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                    <a href="{{ route('services-achat.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nouveau Service
                    </a>
                </div>
            </div>

            <!-- Tableau des services -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-list-ul me-2"></i>Liste des Services / Produits
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fournisseur</th>
                                    <th>Produit / Service</th>
                                    <th>Quantité</th>
                                    <th>Prix unitaire</th>
                                    <th>TVA(%)</th>
                                    <th>Remise(%)</th>
                                    <th>Montant TTC</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services as $service)
                                    <tr>
                                        <td>
                                            <strong>{{ $service->fournisseur->nom ?? 'N/A' }}</strong><br>
                                            <small class="text-muted">{{ $service->fournisseur->telephone ?? '' }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $service->produit_service }}</strong>
                                            @if($service->description)
                                                <br><small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $service->quantite }}</td>
                                        <td>{{ number_format($service->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                                        <td>{{ $service->tva }}%</td>
                                        <td>{{ $service->remise ?? 0 }}%</td>
                                        <td class="fw-bold text-success">{{ number_format($service->montant, 2, ',', ' ') }} FCFA</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('services-achat.show', $service) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('services-achat.edit', $service) }}" 
                                                   class="btn btn-sm btn-outline-warning" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('services-achat.destroy', $service) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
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
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox display-1 text-muted"></i><br>
                                            Aucun service d'achat enregistré.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($services->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $services->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection