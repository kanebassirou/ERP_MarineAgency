@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">Factures d'achat</h1>
                    <p class="text-muted">Gestion des factures générées à partir des achats validés</p>
                </div>
                <div>
                    <a href="{{ route('achats.module') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Retour aux achats
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>N° Facture</th>
                                    <th>N° Devis</th>
                                    <th>Client</th>
                                    <th>Achat</th>
                                    <th>Montant TTC</th>
                                    <th>Date création</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($factures as $facture)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $facture->numero_facture }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $facture->achat->numero }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $facture->client_nom }}</strong>
                                                @if($facture->client_email)
                                                    <br><small class="text-muted">{{ $facture->client_email }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $facture->achat->numero }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                {{ number_format($facture->montant_ttc, 0, ',', ' ') }} {{ $facture->devise }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $facture->date_facture->format('d/m/Y') }}
                                        </td>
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
                                                <a href="{{ route('factures-achats.show', $facture) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('factures-achat.edit', $facture) }}" 
                                                   class="btn btn-sm btn-outline-warning" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="{{ route('factures-achat.telecharger', $facture) }}" 
                                                   class="btn btn-sm btn-outline-info" title="Télécharger">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                                <form action="{{ route('factures-achat.destroy', $facture) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')">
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
                                        <td colspan="8" class="text-center text-muted py-5">
                                            <i class="bi bi-receipt display-1 text-muted"></i><br><br>
                                            <h5>Aucune facture trouvée</h5>
                                            <p class="mb-0">Les factures apparaîtront ici une fois créées à partir des achats validés.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($factures->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $factures->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection