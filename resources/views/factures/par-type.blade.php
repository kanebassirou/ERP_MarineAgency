@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Navigation de retour -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('factures.index') }}" class="text-decoration-none">
                                    <i class="bi bi-file-earmark-text"></i> Facturation
                                </a>
                            </li>
                            <li class="breadcrumb-item active">{{ $titre }}</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Filtres par type -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="btn-group" role="group">
                        <a href="{{ route('factures.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-list"></i> Toutes
                        </a>
                        <a href="{{ route('factures.par-type', 'pro_forma') }}" class="btn btn-outline-secondary {{ $type === 'pro_forma' ? 'active' : '' }}">
                            <i class="bi bi-file-earmark"></i> Pro Forma
                        </a>
                        <a href="{{ route('factures.par-type', 'avec_tva') }}" class="btn btn-outline-success {{ $type === 'avec_tva' ? 'active' : '' }}">
                            <i class="bi bi-receipt"></i> Avec TVA
                        </a>
                        <a href="{{ route('factures.par-type', 'sans_tva') }}" class="btn btn-outline-info {{ $type === 'sans_tva' ? 'active' : '' }}">
                            <i class="bi bi-receipt-cutoff"></i> Sans TVA
                        </a>
                        <a href="{{ route('factures.par-type', 'avoir') }}" class="btn btn-outline-danger {{ $type === 'avoir' ? 'active' : '' }}">
                            <i class="bi bi-cash-coin"></i> Avoirs
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-filter me-2"></i>
                        {{ $titre }}
                    </h4>
                    <div class="btn-group">
                        <a href="{{ route('factures.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nouvelle Facture
                        </a>
                        <a href="{{ route('vent-module') }}" class="btn btn-success">
                            <i class="bi bi-receipt"></i> Depuis Devis
                        </a>
                    </div>
                </div>

                <div class="card-body">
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

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>N° Facture</th>
                                    <th>Type</th>
                                    <th>Client</th>
                                    <th>Source</th>
                                    <th>Montant HT</th>
                                    <th>TVA</th>
                                    <th>Montant TTC</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($factures as $facture)
                                    <tr>
                                        <td>
                                            <strong>{{ $facture->numero_facture }}</strong>
                                        </td>
                                        <td>
                                            @if($facture->type === 'Pro Forma')
                                                <span class="badge bg-warning">{{ $facture->type }}</span>
                                            @elseif($facture->type === 'Avec TVA')
                                                <span class="badge bg-success">{{ $facture->type }}</span>
                                            @elseif($facture->type === 'Sans TVA')
                                                <span class="badge bg-info">{{ $facture->type }}</span>
                                            @elseif($facture->type === 'Avoir')
                                                <span class="badge bg-danger">{{ $facture->type }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $facture->type ?? 'Standard' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $facture->client ?? $facture->fournisseur->nom ?? 'N/A' }}
                                        </td>
                                        <td>
                                            @if($facture->devis)
                                                <a href="{{ route('devis.show', $facture->devis) }}" class="text-decoration-none">
                                                    <i class="bi bi-file-text"></i> {{ $facture->devis->numero }}
                                                </a>
                                            @elseif($facture->achat)
                                                <i class="bi bi-cart"></i> {{ $facture->achat->numero_demande }}
                                            @else
                                                <span class="text-muted">Manuel</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($facture->montant_ht, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ $facture->tva_taux ?? $facture->tva ?? 0 }}%</td>
                                        <td>{{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA</td>
                                        <td>
                                            {{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            @php
                                                $statut = $facture->statut_facture ?? $facture->statut_paiement ?? 'Non défini';
                                            @endphp
                                            @if($statut === 'Payée' || $statut === 'Payé')
                                                <span class="badge bg-success">{{ $statut }}</span>
                                            @elseif($statut === 'Envoyée')
                                                <span class="badge bg-info">{{ $statut }}</span>
                                            @elseif($statut === 'En retard')
                                                <span class="badge bg-danger">{{ $statut }}</span>
                                            @elseif($statut === 'Brouillon')
                                                <span class="badge bg-warning">{{ $statut }}</span>
                                            @elseif($statut === 'Annulée')
                                                <span class="badge bg-secondary">{{ $statut }}</span>
                                            @else
                                                <span class="badge bg-warning">{{ $statut }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('factures.show', $facture) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                @if(($facture->statut_facture ?? 'Brouillon') === 'Brouillon')
                                                    <a href="{{ route('factures.edit', $facture) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('factures.telecharger', $facture) }}" class="btn btn-sm btn-outline-info" title="Télécharger">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                                @if(($facture->statut_facture ?? 'Brouillon') === 'Brouillon')
                                                    <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox display-1 text-muted d-block mb-2"></i>
                                            <h5>Aucune facture de type "{{ $titre }}" trouvée</h5>
                                            <p class="text-muted">Commencez par créer des devis acceptés pour générer des factures.</p>
                                            <a href="{{ route('vent-module') }}" class="btn btn-outline-primary">
                                                <i class="bi bi-plus-circle"></i> Créer un devis
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($factures->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $factures->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
