@extends('layouts.app')

@section('title', 'Factures Avoir')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-file-invoice-dollar mr-2"></i> Liste des Factures Avoir</h4>
                    <a href="{{ route('facture_avoirs.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus-circle mr-1"></i> Créer un avoir
                    </a>
                </div>
                <div class="card-body">
                    <div class="mb-4 d-flex justify-content-between flex-wrap">
                        <div class="d-flex align-items-center mb-2 mb-md-0">
                            <div class="bg-light rounded-pill px-3 py-1 d-flex align-items-center">
                                <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>
                                <span>Total: <strong class="text-primary">{{ $avoirs->total() }}</strong> avoirs</span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap">
                            <form action="{{ route('facture_avoirs.index') }}" method="GET" class="form-inline mr-2 mb-2 mb-md-0">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0">
                                            <i class="fas fa-search text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="search" class="form-control border-left-0" placeholder="Rechercher un avoir..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            Rechercher
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-download mr-1"></i> Exporter
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-sm" aria-labelledby="exportDropdown">
                                    <h6 class="dropdown-header">Télécharger au format</h6>
                                    <a class="dropdown-item" href="#"><i class="far fa-file-excel text-success mr-2"></i> Excel</a>
                                    <a class="dropdown-item" href="#"><i class="far fa-file-pdf text-danger mr-2"></i> PDF</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-left border-success border-0 rounded-0 shadow-sm" role="alert" style="border-left-width: 4px !important;">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="alert-heading mb-1">Succès!</h5>
                                    <p class="mb-0">{{ session('success') }}</p>
                                </div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-left border-danger border-0 rounded-0 shadow-sm" role="alert" style="border-left-width: 4px !important;">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="alert-heading mb-1">Erreur!</h5>
                                    <p class="mb-0">{{ session('error') }}</p>
                                </div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover border">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-top-0">Numéro d'avoir</th>
                                    <th class="border-top-0">Date</th>
                                    <th class="border-top-0">Facture associée</th>
                                    <th class="border-top-0">Client</th>
                                    <th class="border-top-0">Montant</th>
                                    <th class="border-top-0">Motif</th>
                                    <th class="border-top-0">Créé par</th>
                                    <th class="border-top-0 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($avoirs as $avoir)
                                    <tr>
                                        <td>
                                            <span class="badge badge-info rounded-pill px-3 py-2">{{ $avoir->numero_avoir }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="far fa-calendar-alt text-muted mr-2"></i>
                                                {{ date('d/m/Y', strtotime($avoir->date_avoir)) }}
                                            </div>
                                        </td>
                                        <td>
                                            @if($avoir->facture)
                                                <a href="{{ route('factures.show', $avoir->facture->id) }}" class="text-primary font-weight-bold">
                                                    <i class="fas fa-file-invoice mr-1"></i>
                                                    {{ $avoir->facture->numero_facture }}
                                                </a>
                                            @else
                                                <span class="text-muted"><i class="fas fa-times-circle mr-1"></i> Non disponible</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($avoir->facture && $avoir->facture->client)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user-tie text-secondary mr-2"></i>
                                                    <span>{{ $avoir->facture->client->nom ?? 'N/A' }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted"><i class="fas fa-times-circle mr-1"></i> Non disponible</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-danger font-weight-bold"><i class="fas fa-money-bill-wave mr-1"></i> {{ number_format($avoir->montant, 2, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td>
    <div class="d-flex align-items-center">
        <i class="fas fa-comment-alt text-info mr-2"></i>
        <span data-toggle="tooltip" title="{{ $avoir->motif }}">
            {{ Str::limit($avoir->motif, 30) }}
        </span>
    </div>
</td>
                                        <td>
    <div class="d-flex align-items-center">
        <i class="fas fa-user text-primary mr-2"></i>
        <span data-toggle="tooltip" title="Créé par {{ $avoir->user->name ?? 'N/A' }}">
            {{ $avoir->user->name ?? 'N/A' }}
        </span>
    </div>
</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('facture_avoirs.show', $avoir->id) }}" class="btn btn-sm btn-info" title="Voir" data-toggle="tooltip">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('facture_avoirs.edit', $avoir->id) }}" class="btn btn-sm btn-warning" title="Modifier" data-toggle="tooltip">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('facture_avoirs.generate-pdf', $avoir->id) }}" class="btn btn-sm btn-secondary" title="Télécharger PDF" target="_blank">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" title="Supprimer" data-toggle="modal" data-tooltip="tooltip" data-target="#deleteModal{{ $avoir->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Modal de confirmation de suppression -->
                                            <div class="modal fade" id="deleteModal{{ $avoir->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $avoir->id }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title" id="deleteModalLabel{{ $avoir->id }}">Confirmation de suppression</h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Êtes-vous sûr de vouloir supprimer l'avoir <strong>{{ $avoir->numero_avoir }}</strong> ?
                                                            <p class="text-danger mt-2"><small>Cette action est irréversible et restaurera le solde de la facture associée.</small></p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                            <form action="{{ route('facture_avoirs.destroy', $avoir->id) }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-file-invoice-dollar fa-3x text-muted mb-3"></i>
                                                <h5>Aucune facture avoir trouvée</h5>
                                                <p class="text-muted">Vous n'avez pas encore créé de facture avoir.</p>
                                                <a href="{{ route('facture_avoirs.create') }}" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus-circle mr-1"></i> Créer un avoir
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $avoirs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    .badge-info {
        background-color: #17a2b8;
        font-size: 0.9rem;
        padding: 0.4rem 0.6rem;
    }
</style>
@endsection
