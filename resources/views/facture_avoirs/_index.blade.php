<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête avec statistiques -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-left-primary shadow-sm h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Avoirs</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $avoirs->total() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-file-invoice-dollar fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-left-success shadow-sm h-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Montant Total</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($avoirs->sum('montant'), 0, ',', ' ') }} FCFA
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-money-bill-wave fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Actions Rapides</h6>
                                <small class="text-muted">Gérer vos factures avoir</small>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('facture_avoirs.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus-circle mr-1"></i> Nouveau Avoir
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                        <i class="fas fa-download mr-1"></i> Exporter
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="#"><i class="far fa-file-excel text-success mr-2"></i> Excel</a>
                                        <a class="dropdown-item" href="#"><i class="far fa-file-pdf text-danger mr-2"></i> PDF</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte principale -->
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
 <div class="p-3 rounded bg-danger text-white">
    <h4 class="mb-0">
        <i class="fas fa-file-invoice-dollar mr-2"></i> Liste des Factures Avoir
    </h4>
    <small class="text-light">Gérez vos avoirs et crédits clients</small>
</div>


                        <div class="d-flex align-items-center">
                            <form action="{{ route('facture_avoirs.index') }}" method="GET" class="form-inline mr-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-0">
                                            <i class="fas fa-search text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="text" name="search" class="form-control border-0 shadow-none"
                                           placeholder="Rechercher un avoir..." value="{{ request('search') }}"
                                           style="border-radius: 0 0.375rem 0.375rem 0;">
                                    <div class="input-group-append">
                                        <button class="btn btn-light border-0" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <!-- Messages d'alerte -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-3 border-0 shadow-sm" role="alert">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <i class="fas fa-check-circle fa-2x text-success"></i>
                                </div>
                                <div>
                                    <h6 class="alert-heading mb-1 font-weight-bold">Succès !</h6>
                                    <p class="mb-0">{{ session('success') }}</p>
                                </div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show m-3 border-0 shadow-sm" role="alert">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="alert-heading mb-1 font-weight-bold">Erreur !</h6>
                                    <p class="mb-0">{{ session('error') }}</p>
                                </div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Tableau -->
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 font-weight-bold text-primary py-3 px-4">
                                        <i class="fas fa-hashtag mr-2"></i>Numéro d'avoir
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3">
                                        <i class="far fa-calendar-alt mr-2"></i>Date
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3">
                                        <i class="fas fa-link mr-2"></i>Facture associée
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3">
                                        <i class="fas fa-user-tie mr-2"></i>Client
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3">
                                        <i class="fas fa-money-bill-wave mr-2"></i>Montant
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3">
                                        <i class="fas fa-comment-alt mr-2"></i>Motif
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3">
                                        <i class="fas fa-user mr-2"></i>Créé par
                                    </th>
                                    <th class="border-0 font-weight-bold text-primary py-3 text-center">
                                        <i class="fas fa-cogs mr-2"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($avoirs as $avoir)
                                    <tr class="border-bottom border-light">
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center">
<span class="badge bg-danger text-white rounded-pill px-3 py-2 fw-bold">                                                    {{ $avoir->numero_avoir }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <i class="far fa-calendar-alt text-muted mr-2"></i>
                                                <span class="font-weight-medium">{{ date('d/m/Y', strtotime($avoir->date_avoir)) }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            @if($avoir->facture)
                                                <a href="{{ route('factures.show', $avoir->facture->id) }}"
                                                   class="text-primary font-weight-bold text-decoration-none d-flex align-items-center">
                                                    <i class="fas fa-file-invoice mr-2"></i>
                                                    <span>{{ $avoir->facture->numero_facture }}</span>
                                                </a>
                                            @else
                                                <span class="text-muted d-flex align-items-center">
                                                    <i class="fas fa-times-circle mr-2"></i>
                                                    Non disponible
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            @if($avoir->facture && $avoir->facture->client)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-user-tie text-secondary mr-2"></i>
                                                    <span class="font-weight-medium">{{ $avoir->facture->client }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted d-flex align-items-center">
                                                    <i class="fas fa-times-circle mr-2"></i>
                                                    Non disponible
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            <span class="text-danger font-weight-bold h6 mb-0">
                                                <i class="fas fa-money-bill-wave mr-1"></i>
                                                {{ number_format($avoir->montant, 2, ',', ' ') }} FCFA
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-comment-alt text-info mr-2"></i>
                                                <span data-toggle="tooltip" title="{{ $avoir->motif }}" class="font-weight-medium">
                                                    {{ Str::limit($avoir->motif, 30) }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user text-primary mr-2"></i>
                                                <span data-toggle="tooltip" title="Créé par {{ $avoir->user->name ?? 'N/A' }}" class="font-weight-medium">
                                                    {{ $avoir->user->name ?? 'N/A' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('facture_avoirs.show', $avoir->id) }}"
                                                   class="btn btn-outline-info btn-sm"
                                                   title="Voir les détails" data-toggle="tooltip">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('facture_avoirs.edit', $avoir->id) }}"
                                                   class="btn btn-outline-warning btn-sm"
                                                   title="Modifier" data-toggle="tooltip">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('facture_avoirs.generate-pdf', $avoir->id) }}"
                                                   class="btn btn-outline-secondary btn-sm"
                                                   title="Télécharger PDF" target="_blank" data-toggle="tooltip">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger btn-sm"
                                                        title="Supprimer" data-toggle="tooltip"
                                                        data-target="#deleteModal{{ $avoir->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Modal de confirmation de suppression -->
                                            <div class="modal fade" id="deleteModal{{ $avoir->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered" role="document">
                                                    <div class="modal-content border-0 shadow-lg">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title">
                                                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                                                Confirmation de suppression
                                                            </h5>
                                                            <button type="button" class="close text-white" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="text-center">
                                                                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                                                <h6>Êtes-vous sûr de vouloir supprimer ?</h6>
                                                                <p class="text-muted mb-2">Avoir: <strong>{{ $avoir->numero_avoir }}</strong></p>
                                                                <p class="text-danger small">Cette action est irréversible et restaurera le solde de la facture associée.</p>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                                <i class="fas fa-times mr-1"></i> Annuler
                                                            </button>
                                                            <form action="{{ route('facture_avoirs.destroy', $avoir->id) }}" method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fas fa-trash mr-1"></i> Supprimer
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-file-invoice-dollar fa-4x text-muted mb-4"></i>
                                                <h5 class="text-muted mb-2">Aucune facture avoir trouvée</h5>
                                                <p class="text-muted mb-4">Vous n'avez pas encore créé de facture avoir.</p>
                                                <a href="{{ route('facture_avoirs.create') }}" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-plus-circle mr-2"></i> Créer votre premier avoir
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($avoirs->hasPages())
                        <div class="card-footer bg-light border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    Affichage de {{ $avoirs->firstItem() }} à {{ $avoirs->lastItem() }}
                                    sur {{ $avoirs->total() }} résultats
                                </div>
                                <div>
                                    {{ $avoirs->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Styles personnalisés pour une meilleure apparence */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(0,123,255,0.05);
    transform: scale(1.01);
    transition: all 0.2s ease;
}

.btn-group .btn {
    border-radius: 0.375rem !important;
    margin: 0 1px;
    transition: all 0.2s ease;
}

.btn-group .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.badge {
    font-size: 0.85rem;
    font-weight: 600;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 2rem;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-xs {
    font-size: 0.7rem;
}

.font-weight-medium {
    font-weight: 500;
}

/* Animation pour les cartes statistiques */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card {
    animation: fadeInUp 0.5s ease-out;
}

/* Styles pour les tooltips */
.tooltip-inner {
    background-color: #343a40;
    font-size: 0.875rem;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .btn-group {
        flex-direction: column;
        width: 100%;
    }

    .btn-group .btn {
        margin: 1px 0;
        border-radius: 0.25rem !important;
    }

    .table-responsive {
        font-size: 0.875rem;
    }
}
</style>
