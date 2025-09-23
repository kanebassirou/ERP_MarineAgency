@extends('layouts.app')

@section('title', 'Fiche Navires')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-ship me-2 text-primary"></i>
                            Fiche Navires
                        </h1>
                        <p class="text-muted mb-0">Gérer les informations et caractéristiques des navires</p>
                    </div>
                    <div>
                        <a href="{{ route('navires.fiches.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Nouveau Navire
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('navires.fiches.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" id="searchInput" name="search"
                                    value="{{ request('search') }}" placeholder="Rechercher un navire..."
                                    style="box-shadow: none;">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="pavillonFilter" name="pavillon">
                                <option value="">Tous les pavillons</option>
                                @foreach ($flags as $flag)
                                    <option value="{{ $flag }}"
                                        {{ request('pavillon') == $flag ? 'selected' : '' }}>
                                        {{ $flag }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" id="typeFilter" name="type">
                                <option value="">Tous les types</option>
                                @foreach ($shipTypes as $type)
                                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select" name="sort_by" id="sortBy">
                                <option value="nom" {{ request('sort_by') == 'nom' ? 'selected' : '' }}>Nom</option>
                                <option value="type" {{ request('sort_by') == 'type' ? 'selected' : '' }}>Type</option>
                                <option value="pavillon" {{ request('sort_by') == 'pavillon' ? 'selected' : '' }}>Pavillon
                                </option>
                                <option value="nom_capitaine"
                                    {{ request('sort_by') == 'nom_capitaine' ? 'selected' : '' }}>Capitaine</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date
                                    création</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <select class="form-select" name="sort_order" id="sortOrder">
                                <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>↑</option>
                                <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>↓</option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Results info and per page selector -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Affichage de {{ $navires->firstItem() ?? 0 }} à {{ $navires->lastItem() ?? 0 }}
                                sur {{ $navires->total() }} navires
                            </small>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <small class="text-muted">Afficher:</small>
                                <select class="form-select form-select-sm" name="per_page" id="perPage"
                                    style="width: auto;" onchange="this.form.submit()">
                                    <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15
                                    </option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                </select>
                                <small class="text-muted">par page</small>
                            </div>
                        </div>
                    </div>

                    @if (request('search') || request('pavillon') || request('type'))
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center gap-2">
                                    <small class="text-muted">Filtres actifs:</small>
                                    @if (request('search'))
                                        <span class="badge bg-primary">Recherche: {{ request('search') }}</span>
                                    @endif
                                    @if (request('pavillon'))
                                        <span class="badge bg-info">Pavillon: {{ request('pavillon') }}</span>
                                    @endif
                                    @if (request('type'))
                                        <span class="badge bg-success">Type: {{ request('type') }}</span>
                                    @endif
                                    <a href="{{ route('navires.fiches.index') }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-x-circle"></i> Effacer
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Content Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                @if (isset($navires) && $navires->count() > 0)
                    <!-- Table with horizontal scroll -->
                    <div class="table-responsive" style="max-height: 600px;">
                        <table class="table table-hover mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th scope="col" class="fw-semibold text-dark border-0 ps-4 text-center"
                                        style="min-width: 60px;">#</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 180px;">Nom
                                        du Navire</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 120px;">Type
                                    </th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 150px;">
                                        Port d'Immatriculation</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 120px;">
                                        Pavillon</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 140px;">
                                        Indicatif d'Appel</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 120px;">
                                        Numéro OMI</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">
                                        MMSI</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 130px;">
                                        Numéro Officiel</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">
                                        L.O.A</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 150px;">
                                        Nom du Capitaine</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 200px;">
                                        Email</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 130px;">
                                        Téléphone</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">
                                        Soutes</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">FO
                                    </th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">DO
                                    </th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">FW
                                    </th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">
                                        Drafts AV</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">
                                        Drafts AFT</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 160px;">
                                        Cargaison Totale à Bord</th>
                                    <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 180px;">
                                        Cargaison à Décharger (selon BL)</th>
                                    <th scope="col" class="fw-semibold text-dark border-0 text-center pe-4"
                                        style="min-width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($navires as $index => $navire)
                                    <tr class="border-bottom">
                                        <td class="ps-4 align-middle text-center">
                                            <span class="badge bg-light text-dark fw-bold px-2 py-1 rounded-circle"
                                                style="min-width: 32px;">
                                                {{ ($navires->currentPage() - 1) * $navires->perPage() + $loop->iteration }}
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="bi bi-ship text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-semibold">{{ $navire->nom }}</h6>
                                                    <small
                                                        class="text-muted">{{ $navire->numero_officiel ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span
                                                class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1 rounded-pill">
                                                {{ $navire->type ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="align-middle">{{ $navire->port_immatriculation ?? 'N/A' }}</td>
                                        <td class="align-middle">
                                            <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                {{ $navire->pavillon ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="align-middle">{{ $navire->indicatif_appel ?? 'N/A' }}</td>
                                        <td class="align-middle">
                                            <code
                                                class="bg-light px-2 py-1 rounded">{{ $navire->numero_omi ?? 'N/A' }}</code>
                                        </td>
                                        <td class="align-middle">
                                            <code class="bg-light px-2 py-1 rounded">{{ $navire->mmsi ?? 'N/A' }}</code>
                                        </td>
                                        <td class="align-middle">{{ $navire->numero_officiel ?? 'N/A' }}</td>
                                        <td class="align-middle">
                                            <span class="fw-semibold">{{ $navire->loa ?? 'N/A' }}</span>
                                            @if ($navire->loa)
                                                <small class="text-muted d-block">m</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <div class="fw-semibold">{{ $navire->nom_capitaine ?? 'N/A' }}</div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            @if ($navire->email_capitaine)
                                                <a href="mailto:{{ $navire->email_capitaine }}"
                                                    class="text-decoration-none">
                                                    {{ $navire->email_capitaine }}
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            @if ($navire->telephone_capitaine)
                                                <a href="tel:{{ $navire->telephone_capitaine }}"
                                                    class="text-decoration-none">
                                                    {{ $navire->telephone_capitaine }}
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold text-warning">{{ $navire->soutes ?? 'N/A' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold text-success">{{ $navire->fo ?? 'N/A' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold text-info">{{ $navire->do ?? 'N/A' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold text-primary">{{ $navire->fw ?? 'N/A' }}</span>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold">{{ $navire->drafts_av ?? 'N/A' }}</span>
                                            @if ($navire->drafts_av)
                                                <small class="text-muted d-block">m</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-semibold">{{ $navire->drafts_aft ?? 'N/A' }}</span>
                                            @if ($navire->drafts_aft)
                                                <small class="text-muted d-block">m</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <span
                                                class="fw-semibold text-warning">{{ $navire->cargaison_totale ?? 'N/A' }}</span>
                                            @if ($navire->cargaison_totale)
                                                <small class="text-muted d-block">tonnes</small>
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            <span
                                                class="fw-semibold text-danger">{{ $navire->cargaison_decharger ?? 'N/A' }}</span>
                                            @if ($navire->cargaison_decharger)
                                                <small class="text-muted d-block">tonnes</small>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center pe-4">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('navires.fiches.show', $navire->id) }}"
                                                    class="btn btn-outline-primary btn-sm" data-bs-toggle="tooltip"
                                                    title="Voir les détails">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('navires.fiches.edit', $navire->id) }}"
                                                    class="btn btn-outline-secondary btn-sm" data-bs-toggle="tooltip"
                                                    title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="{{ route('navires.fiches.export-pdf', $navire->id) }}"
                                                    class="btn btn-outline-success btn-sm" data-bs-toggle="tooltip"
                                                    title="Exporter en PDF" target="_blank">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger btn-sm"
                                                    data-bs-toggle="tooltip" title="Supprimer"
                                                    onclick="confirmDelete({{ $navire->id }}, '{{ $navire->nom }}')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Custom Pagination -->
                    @if (method_exists($navires, 'links'))
                        <div class="pt-3 pb-2">
                            {{ $navires->appends(request()->query())->links('custom.pagination') }}
                        </div>
                    @endif
                @else
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="bi bi-ship display-1 text-muted opacity-50"></i>
                        </div>
                        <h4 class="text-muted mb-3">Aucun navire trouvé</h4>
                        <p class="text-muted mb-4">Commencez par ajouter votre premier navire à la flotte.</p>
                        <a href="{{ route('navires.fiches.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter le premier navire
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le navire <strong id="navireNom"></strong> ?</p>
                    <p class="text-danger mb-0"><small>Cette action est irréversible.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            const form = document.getElementById('filterForm');
            const searchInput = document.getElementById('searchInput');
            const pavillonFilter = document.getElementById('pavillonFilter');
            const typeFilter = document.getElementById('typeFilter');
            const sortBy = document.getElementById('sortBy');
            const sortOrder = document.getElementById('sortOrder');

            // Auto-submit form when filters change (with debounce for search)
            let searchTimeout;

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    form.submit();
                }, 500); // Wait 500ms after user stops typing
            });

            pavillonFilter.addEventListener('change', () => form.submit());
            typeFilter.addEventListener('change', () => form.submit());
            sortBy.addEventListener('change', () => form.submit());
            sortOrder.addEventListener('change', () => form.submit());
        });

        // Delete confirmation function
        function confirmDelete(navireId, navireName) {
            document.getElementById('navireNom').textContent = navireName;
            document.getElementById('deleteForm').action = `/navires/fiches/${navireId}`;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        // Clear filters function
        function clearFilters() {
            window.location.href = '{{ route('navires.fiches.index') }}';
        }
    </script>
    </script>

    <style>
        .table-responsive {
            border-radius: 8px;
        }

        .table thead th {
            border-bottom: 2px solid #dee2e6;
            font-size: 0.875rem;
            letter-spacing: 0.025em;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.02);
        }

        .btn-group .btn {
            border-radius: 6px;
            margin: 0 1px;
        }

        .btn-group .btn:first-child {
            margin-left: 0;
        }

        .btn-group .btn:last-child {
            margin-right: 0;
        }

        code {
            font-size: 0.875rem;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
        }

        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        /* Filter section styling */
        .input-group-text {
            border-right: none;
        }

        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        /* Row number badge styling */
        .badge.rounded-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.875rem;
            }

            .btn-group .btn {
                padding: 0.25rem 0.4rem;
            }

            .row.g-3>.col-md-6,
            .row.g-3>.col-md-3 {
                margin-bottom: 1rem;
            }
        }

        /* Animation for row filtering */
        tbody tr {
            transition: opacity 0.3s ease;
        }

        tbody tr[style*="display: none"] {
            opacity: 0;
        }
    </style>
@endsection
