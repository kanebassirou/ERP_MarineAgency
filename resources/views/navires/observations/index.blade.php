@extends('layouts.app')

@section('title', 'Observations et Remarques Opérationnelles')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-journal-text me-2 text-info"></i>
                            Observations et Remarques Opérationnelles
                        </h1>
                        <p class="text-muted mb-0">Gestion des observations et remarques par navire</p>
                    </div>
                    <div>
                        <a href="{{ route('navires.observations.create') }}" class="btn btn-info">
                            <i class="bi bi-plus-circle me-2"></i>Nouvelle Observation/Remarque
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('navires.observations.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="navire_id" class="form-label fw-medium">Navire</label>
                            <select class="form-select" id="navire_id" name="navire_id"
                                onchange="document.getElementById('filterForm').submit()">
                                <option value="">-- Tous les navires --</option>
                                @foreach ($navires as $navire)
                                    <option value="{{ $navire->id }}"
                                        {{ request('navire_id') == $navire->id ? 'selected' : '' }}>
                                        {{ $navire->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="type" class="form-label fw-medium">Type</label>
                            <select class="form-select" id="type" name="type"
                                onchange="document.getElementById('filterForm').submit()">
                                <option value="">Tous les types</option>
                                @foreach ($types as $key => $label)
                                    <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label fw-medium">Date début</label>
                            <input type="date" class="form-control" id="date_from" name="date_from"
                                value="{{ request('date_from') }}"
                                onchange="document.getElementById('filterForm').submit()">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label fw-medium">Date fin</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                value="{{ request('date_to') }}" onchange="document.getElementById('filterForm').submit()">
                        </div>
                        <div class="col-md-2">
                            <label for="q" class="form-label fw-medium">Recherche</label>
                            <input type="text" class="form-control" id="q" name="q"
                                value="{{ request('q') }}" placeholder="Titre, description...">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <label for="sort" class="form-label fw-medium">Trier par</label>
                            <select class="form-select" id="sort" name="sort"
                                onchange="document.getElementById('filterForm').submit()">
                                <option value="entry_date:desc"
                                    {{ request('sort') == 'entry_date:desc' ? 'selected' : '' }}>Date (récent)</option>
                                <option value="entry_date:asc" {{ request('sort') == 'entry_date:asc' ? 'selected' : '' }}>
                                    Date (ancien)</option>
                                <option value="title:asc" {{ request('sort') == 'title:asc' ? 'selected' : '' }}>Titre A-Z
                                </option>
                                <option value="title:desc" {{ request('sort') == 'title:desc' ? 'selected' : '' }}>Titre
                                    Z-A</option>
                                <option value="type:asc" {{ request('sort') == 'type:asc' ? 'selected' : '' }}>Type
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="per_page" class="form-label fw-medium">Par page</label>
                            <select class="form-select" id="per_page" name="per_page"
                                onchange="document.getElementById('filterForm').submit()">
                                <option value="15" {{ request('per_page') == '15' ? 'selected' : '' }}>15</option>
                                <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                            </select>
                        </div>
                        <div class="col-md-7 d-flex align-items-end">
                            <a href="{{ route('navires.observations.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Count and Active Filters -->
        @if ($observations->total() > 0)
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <small class="text-muted">
                        {{ $observations->total() }} résultat{{ $observations->total() > 1 ? 's' : '' }}
                        trouvé{{ $observations->total() > 1 ? 's' : '' }}
                        (page {{ $observations->currentPage() }} sur {{ $observations->lastPage() }})
                    </small>
                </div>
                @if (request()->hasAny(['navire_id', 'type', 'date_from', 'date_to', 'q']))
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-muted">Filtres actifs:</small>
                        @if (request('navire_id'))
                            @php $selectedNavire = $navires->firstWhere('id', request('navire_id')); @endphp
                            @if ($selectedNavire)
                                <span class="badge bg-primary">{{ $selectedNavire->nom }}</span>
                            @endif
                        @endif
                        @if (request('type'))
                            <span class="badge bg-success">{{ $types[request('type')] ?? request('type') }}</span>
                        @endif
                        @if (request('date_from'))
                            <span class="badge bg-info">Du {{ request('date_from') }}</span>
                        @endif
                        @if (request('date_to'))
                            <span class="badge bg-info">Au {{ request('date_to') }}</span>
                        @endif
                        @if (request('q'))
                            <span class="badge bg-warning">{{ request('q') }}</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <!-- Observations Content -->
        @if ($observations->count() > 0)
            <!-- Observations List -->
            <div class="row">
                @foreach ($observations as $observation)
                    <div class="col-12 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-center">
                                        @if ($observation->type === 'observation')
                                            <div class="badge bg-success bg-opacity-10 text-success me-3 p-2">
                                                <i class="bi bi-eye fs-5"></i>
                                            </div>
                                        @else
                                            <div class="badge bg-warning bg-opacity-10 text-warning me-3 p-2">
                                                <i class="bi bi-exclamation-triangle fs-5"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $observation->title }}</h6>
                                            <div class="d-flex align-items-center text-muted small">
                                                <i class="bi bi-ship me-1"></i>
                                                <span class="me-3">{{ $observation->navire->nom }}</span>
                                                <i class="bi bi-calendar3 me-1"></i>
                                                <span
                                                    class="me-3">{{ $observation->entry_date->format('d/m/Y') }}</span>
                                                <i class="bi bi-clock me-1"></i>
                                                <span>{{ $observation->time }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($observation->type === 'observation')
                                            <span class="badge bg-success">{{ $observation->type_label }}</span>
                                        @else
                                            <span class="badge bg-warning">{{ $observation->type_label }}</span>
                                        @endif
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('navires.observations.show', $observation) }}">
                                                        <i class="bi bi-eye me-2"></i>Voir détails
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('navires.observations.edit', $observation) }}">
                                                        <i class="bi bi-pencil me-2"></i>Modifier
                                                    </a>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        onclick="confirmDelete({{ $observation->id }}, '{{ addslashes($observation->title) }}')">
                                                        <i class="bi bi-trash me-2"></i>Supprimer
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-2">{{ Str::limit($observation->description, 200) }}</p>
                                @if (strlen($observation->description) > 200)
                                    <a href="{{ route('navires.observations.show', $observation) }}"
                                        class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-arrow-right me-1"></i>Lire plus
                                    </a>
                                @endif
                                <div class="border-top pt-2 mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Créé le {{ $observation->created_at->format('d/m/Y à H:i') }}
                                        @if ($observation->updated_at != $observation->created_at)
                                            • Modifié le {{ $observation->updated_at->format('d/m/Y à H:i') }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($observations->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        {{ $observations->appends(request()->query())->links('custom.pagination') }}
                    </div>
                </div>
            @endif
        @else
            <!-- No Observations Message -->
            <div class="text-center py-5">
                <div class="card border-0 bg-light">
                    <div class="card-body py-5">
                        <i class="bi bi-journal-x display-1 text-muted mb-3"></i>
                        <h4 class="text-muted mb-3">Aucune observation trouvée</h4>
                        <p class="text-muted">
                            @if (request()->hasAny(['navire_id', 'type', 'date_from', 'date_to', 'q']))
                                Aucun résultat ne correspond à vos critères de recherche. Essayez de modifier les filtres.
                            @else
                                Aucune observation ou remarque opérationnelle n'a encore été créée.
                            @endif
                        </p>
                        <div class="mt-4">
                            @if (request()->hasAny(['navire_id', 'type', 'date_from', 'date_to', 'q']))
                                <a href="{{ route('navires.observations.index') }}"
                                    class="btn btn-outline-secondary me-2">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Voir toutes les observations
                                </a>
                            @endif
                            <a href="{{ route('navires.observations.create') }}" class="btn btn-info">
                                <i class="bi bi-plus-circle me-2"></i>Ajouter une observation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title text-danger fw-bold" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle me-2 text-warning"></i>
                            <div>
                                <strong>Attention !</strong> Cette action est irréversible.
                            </div>
                        </div>
                    </div>
                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer définitivement cette observation/remarque ?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Annuler
                    </button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Bootstrap JS CDN before your script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm delete function
        function confirmDelete(observationId, title) {
            document.getElementById('deleteForm').action = '{{ route('navires.observations.index') }}/' + observationId;
            document.querySelector('#deleteModal .modal-body p').innerHTML =
                'Êtes-vous sûr de vouloir supprimer définitivement l\'observation/remarque "<strong>' + title +
                '</strong>" ?';

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>


    <style>
        /* Custom styles for observations */
        .observation-item {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .observation-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .observation-item[data-type="observation"] {
            border-left-color: #28a745;
        }

        .observation-item[data-type="remarque"] {
            border-left-color: #ffc107;
        }

        .date-badge {
            min-width: 60px;
            font-family: 'Courier New', monospace;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .observation-actions {
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .observation-item:hover .observation-actions {
            opacity: 1;
        }

        .observation-actions .btn {
            border-radius: 6px;
            padding: 0.25rem 0.5rem;
        }

        .observation-actions .btn:hover {
            transform: translateY(-1px);
        }

        .observation-description {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid #dee2e6;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .card {
            border-radius: 12px;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .observation-item .d-flex {
                flex-direction: column;
            }

            .observation-actions {
                opacity: 1;
                margin-top: 1rem;
                align-self: flex-start;
            }
        }

        /* Animation for new elements */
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

        .observation-item {
            animation: fadeInUp 0.3s ease;
        }
    </style>
@endsection
