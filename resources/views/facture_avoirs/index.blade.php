@extends('layouts.app')

@section('title', 'Factures Avoir - MarineAgencie')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>
                Gestion des Factures Avoir
            </h1>
            <p class="text-muted mb-0">Gérez vos avoirs et crédits clients</p>
        </div>
        <div class="d-flex">
            <a href="{{ route('facture_avoirs.create') }}" class="btn btn-primary btn-lg shadow-sm mr-2">
                <i class="fas fa-plus-circle fa-sm text-white-50 mr-2"></i>
                Nouveau Avoir
            </a>

            <!-- Bouton Export Excel direct -->
            <a href="{{ route('facture_avoirs.export.excel', request()->query()) }}"
               class="btn btn-success btn-lg shadow-sm mr-2"
               title="Exporter tous les avoirs vers Excel">
                <i class="fas fa-file-excel fa-sm text-white-50 mr-2"></i>
                Export Excel
            </a>

            <div class="dropdown">
                {{-- <button class="btn btn-outline-secondary btn-lg dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-ellipsis-h fa-sm text-gray-400 mr-2"></i>
                    Plus
                </button> --}}

            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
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

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Ce Mois</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $avoirs->where('created_at', '>=', now()->startOfMonth())->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                En Attente</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $avoirs->where('status', 'pending')->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i>
                Liste des Factures Avoir
            </h6>
            <div class="d-flex align-items-center">
                <form action="{{ route('facture_avoirs.index') }}" method="GET" class="form-inline">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-light border-0 small"
                               placeholder="Rechercher un avoir..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    <strong>Succès!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Erreur!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Data Table -->
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th class="text-center">
                                <i class="fas fa-hashtag mr-1"></i>
                                Numéro d'avoir
                            </th>
                            <th>
                                <i class="far fa-calendar-alt mr-1"></i>
                                Date
                            </th>
                            <th>
                                <i class="fas fa-link mr-1"></i>
                                Facture associée
                            </th>
                            <th>
                                <i class="fas fa-user-tie mr-1"></i>
                                Client
                            </th>
                            <th class="text-right">
                                <i class="fas fa-money-bill-wave mr-1"></i>
                                Montant
                            </th>
                            <th>
                                <i class="fas fa-comment-alt mr-1"></i>
                                Motif
                            </th>
                            <th>
                                <i class="fas fa-user mr-1"></i>
                                Créé par
                            </th>
                            <th class="text-center">
                                <i class="fas fa-cogs mr-1"></i>
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($avoirs->count())
                            @foreach($avoirs as $avoir)
                                <tr class="hover-row">
                                <td class="text-center">
                                  <span class="badge  text-dark px-3 py-2 fs-5">

                                   {{-- <span class="badge bg-info text-dark px-3 py-2 fs-5"> --}}
                                        {{ $avoir->numero_avoir }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="far fa-calendar-alt text-muted mr-2"></i>
                                        <span class="font-weight-medium">{{ date('d/m/Y', strtotime($avoir->date_avoir)) }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($avoir->facture)
                                        <a href="{{ route('factures.show', $avoir->facture->id) }}"
                                           class="text-primary font-weight-bold text-decoration-none">
                                            <i class="fas fa-file-invoice mr-1"></i>
                                            {{ $avoir->facture->numero_facture }}
                                        </a>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Non disponible
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($avoir->facture && $avoir->facture->client)
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-tie text-secondary mr-2"></i>
                                            <span class="font-weight-medium">{{ $avoir->facture->client }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Non disponible
                                        </span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <span class="text-danger font-weight-bold h6 mb-0">
                                        {{ number_format($avoir->montant, 2, ',', ' ') }} FCFA
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-comment-alt text-info mr-2"></i>
                                        <span data-bs-toggle="tooltip" title="{{ $avoir->motif }}" class="font-weight-medium">
                                            {{ Str::limit($avoir->motif, 30) }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user text-primary mr-2"></i>
                                        <span data-bs-toggle="tooltip" title="Créé par {{ $avoir->user->name ?? 'N/A' }}" class="font-weight-medium">
                                            {{ $avoir->user->name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('facture_avoirs.show', $avoir->id) }}" class="btn btn-outline-info btn-sm" title="Voir les détails" data-bs-toggle="tooltip">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('facture_avoirs.edit', $avoir->id) }}" class="btn btn-outline-warning btn-sm" title="Modifier" data-bs-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('facture_avoirs.generate-pdf', $avoir->id) }}" class="btn btn-outline-secondary btn-sm" title="Télécharger PDF" target="_blank" data-bs-toggle="tooltip">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Supprimer" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $avoir->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>

                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-file-invoice-dollar fa-5x text-muted mb-4"></i>
                                        <h4 class="text-muted mb-3">Aucune facture avoir trouvée</h4>
                                        <p class="text-muted mb-4">Vous n'avez pas encore créé de facture avoir. Commencez par créer votre premier avoir.</p>
                                        <a href="{{ route('facture_avoirs.create') }}" class="btn btn-primary btn-lg shadow">
                                            <i class="fas fa-plus-circle mr-2"></i> Créer votre premier avoir
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Push modals to a Blade stack so they're rendered at the end of <body> (avoid stacking/context issues) -->
            @push('modals')
                @if($avoirs->count())
                    @foreach($avoirs as $avoir)
                        <div class="modal fade" id="deleteModal{{ $avoir->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            Confirmation de suppression
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center">
                                            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                            <h6>êtes-vous sûr de vouloir supprimer ?</h6>
                                            <p class="text-muted mb-2">Avoir: <strong>{{ $avoir->numero_avoir }}</strong></p>
                                            <p class="text-danger small">Cette action est irréversible et restaurera le solde de la facture associée.</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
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
                    @endforeach
                @endif
            @endpush

                    <!-- Pagination -->
                    @if($avoirs->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted small">
                                Affichage de {{ $avoirs->firstItem() }} à {{ $avoirs->lastItem() }}
                                sur {{ $avoirs->total() }} résultats
                            </div>
                            <div>
                                {{ $avoirs->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Styles personnalisés pour une meilleure apparence */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
}

.hover-row:hover {
    background-color: rgba(0,123,255,0.05) !important;
    transform: scale(1.005);
    transition: all 0.2s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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

.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
}

.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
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

    .d-sm-flex {
        flex-direction: column !important;
    }

    .d-sm-flex .btn {
        margin-bottom: 0.5rem;
    }
}

/* Custom scrollbar */
.table-responsive::-webkit-scrollbar {
    height: 8px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Enhanced table styling */
.table thead th {
    border-bottom: 2px solid #e3e6f0;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table tbody td {
    border-bottom: 1px solid #e3e6f0;
    vertical-align: middle;
}

/* Gradient backgrounds */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

/* Shadow effects */
.shadow {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}

.shadow-lg {
    box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
}
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize Bootstrap 5 tooltips (native)
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl)
    })

    // Add smooth scrolling to pagination links
    $('.pagination a').on('click', function() {
        $('html, body').animate({
            scrollTop: $('.card').offset().top - 20
        }, 500);
    });

    // Add loading state to action buttons
    $('.btn-group .btn').on('click', function() {
        if ($(this).attr('href') && !$(this).attr('target')) {
            $(this).addClass('disabled').html('<i class="fas fa-spinner fa-spin mr-1"></i>');
        }
    });

    // Améliorer l'expérience utilisateur pour l'export
    $('a[href*="export/excel"]').on('click', function(e) {
        const $btn = $(this);
        const originalText = $btn.html();

        // Montrer le loading
        $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Préparation...');
        $btn.addClass('disabled');

        // Restaurer le bouton après 3 secondes
        setTimeout(function() {
            $btn.html(originalText);
            $btn.removeClass('disabled');

            // Afficher une notification de succès
            if (typeof toastr !== 'undefined') {
                toastr.success('Export Excel généré avec succès !', 'Téléchargement');
            } else {
                // Fallback si toastr n'est pas disponible
                const notification = $('<div class="alert alert-success alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999;">' +
                    '<i class="fas fa-check-circle mr-2"></i>Export Excel généré avec succès !' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                $('body').append(notification);

                setTimeout(function() {
                    notification.remove();
                }, 4000);
            }
        }, 3000);
    });
});
</script>
@endsection
