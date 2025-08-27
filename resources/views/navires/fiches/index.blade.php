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
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" 
                               class="form-control border-start-0" 
                               id="searchInput"
                               placeholder="Rechercher un navire..."
                               style="box-shadow: none;">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="pavillonFilter">
                        <option value="">Tous les pavillons</option>
                        <option value="Sénégal">Sénégal</option>
                        <option value="Mauritanie">Mauritanie</option>
                        <option value="Mali">Mali</option>
                        <option value="Guinée">Guinée</option>
                        <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                        <option value="Ghana">Ghana</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="typeFilter">
                        <option value="">Tous les types</option>
                        <option value="Cargo">Cargo</option>
                        <option value="Pétrolier">Pétrolier</option>
                        <option value="Porte-conteneurs">Porte-conteneurs</option>
                        <option value="Vraquier">Vraquier</option>
                        <option value="Passagers">Passagers</option>
                        <option value="Pêche">Pêche</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if(isset($navires) && $navires->count() > 0)
                <!-- Table with horizontal scroll -->
                <div class="table-responsive" style="max-height: 600px;">
                    <table class="table table-hover mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th scope="col" class="fw-semibold text-dark border-0 ps-4 text-center" style="min-width: 60px;">#</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 180px;">Nom du Navire</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 120px;">Type</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 150px;">Port d'Immatriculation</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 120px;">Pavillon</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 140px;">Indicatif d'Appel</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 120px;">Numéro OMI</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">MMSI</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 130px;">Numéro Officiel</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">L.O.A</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 150px;">Nom du Capitaine</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 200px;">Email</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 130px;">Téléphone</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">Soutes</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">FO</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">DO</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 80px;">FW</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">Drafts AV</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 100px;">Drafts AFT</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 160px;">Cargaison Totale à Bord</th>
                                <th scope="col" class="fw-semibold text-dark border-0" style="min-width: 180px;">Cargaison à Décharger (selon BL)</th>
                                <th scope="col" class="fw-semibold text-dark border-0 text-center pe-4" style="min-width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($navires as $index => $navire)
                            <tr class="border-bottom">
                                <td class="ps-4 align-middle text-center">
                                    <span class="badge bg-light text-dark fw-bold px-2 py-1 rounded-circle" style="min-width: 32px;">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>
                                <td class="align-middle">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bi bi-ship text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $navire->nom }}</h6>
                                            <small class="text-muted">{{ $navire->numero_officiel ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1 rounded-pill">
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
                                    <code class="bg-light px-2 py-1 rounded">{{ $navire->numero_omi ?? 'N/A' }}</code>
                                </td>
                                <td class="align-middle">
                                    <code class="bg-light px-2 py-1 rounded">{{ $navire->mmsi ?? 'N/A' }}</code>
                                </td>
                                <td class="align-middle">{{ $navire->numero_officiel ?? 'N/A' }}</td>
                                <td class="align-middle">
                                    <span class="fw-semibold">{{ $navire->loa ?? 'N/A' }}</span>
                                    @if($navire->loa)
                                        <small class="text-muted d-block">m</small>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <div>
                                        <div class="fw-semibold">{{ $navire->nom_capitaine ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    @if($navire->email_capitaine)
                                        <a href="mailto:{{ $navire->email_capitaine }}" class="text-decoration-none">
                                            {{ $navire->email_capitaine }}
                                        </a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if($navire->telephone_capitaine)
                                        <a href="tel:{{ $navire->telephone_capitaine }}" class="text-decoration-none">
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
                                    @if($navire->drafts_av)
                                        <small class="text-muted d-block">m</small>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <span class="fw-semibold">{{ $navire->drafts_aft ?? 'N/A' }}</span>
                                    @if($navire->drafts_aft)
                                        <small class="text-muted d-block">m</small>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <span class="fw-semibold text-warning">{{ $navire->cargaison_totale ?? 'N/A' }}</span>
                                    @if($navire->cargaison_totale)
                                        <small class="text-muted d-block">tonnes</small>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <span class="fw-semibold text-danger">{{ $navire->cargaison_decharger ?? 'N/A' }}</span>
                                    @if($navire->cargaison_decharger)
                                        <small class="text-muted d-block">tonnes</small>
                                    @endif
                                </td>
                                <td class="align-middle text-center pe-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('navires.fiches.show', $navire->id) }}" 
                                           class="btn btn-outline-primary btn-sm" 
                                           data-bs-toggle="tooltip" 
                                           title="Voir les détails">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('navires.fiches.edit', $navire->id) }}" 
                                           class="btn btn-outline-secondary btn-sm" 
                                           data-bs-toggle="tooltip" 
                                           title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm" 
                                                data-bs-toggle="tooltip" 
                                                title="Supprimer"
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

                <!-- Pagination if needed -->
                @if(method_exists($navires, 'links'))
                    <div class="d-flex justify-content-center pt-3 pb-2">
                        {{ $navires->links() }}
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
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Initialize search and filter functionality
        initializeFilters();
    });

    // Delete confirmation function
    function confirmDelete(navireId, navireNom) {
        document.getElementById('navireNom').textContent = navireNom;
        document.getElementById('deleteForm').action = `/navires/fiches/${navireId}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    // Search and filter functionality
    function initializeFilters() {
        const searchInput = document.getElementById('searchInput');
        const pavillonFilter = document.getElementById('pavillonFilter');
        const typeFilter = document.getElementById('typeFilter');
        const tableRows = document.querySelectorAll('tbody tr');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedPavillon = pavillonFilter.value;
            const selectedType = typeFilter.value;

            let visibleRowCount = 0;

            tableRows.forEach(function(row) {
                const navireNom = row.querySelector('h6').textContent.toLowerCase();
                const pavillonBadge = row.querySelector('td:nth-child(5) .badge');
                const typeBadge = row.querySelector('td:nth-child(3) .badge');
                
                const pavillon = pavillonBadge ? pavillonBadge.textContent : '';
                const type = typeBadge ? typeBadge.textContent : '';

                const matchesSearch = navireNom.includes(searchTerm);
                const matchesPavillon = !selectedPavillon || pavillon === selectedPavillon;
                const matchesType = !selectedType || type === selectedType;

                if (matchesSearch && matchesPavillon && matchesType) {
                    row.style.display = '';
                    visibleRowCount++;
                    // Update row number
                    const numberBadge = row.querySelector('.badge');
                    if (numberBadge) {
                        numberBadge.textContent = visibleRowCount;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide empty state
            const tableContainer = document.querySelector('.table-responsive');
            const emptyState = document.querySelector('.text-center.py-5');
            
            if (visibleRowCount === 0 && (searchTerm || selectedPavillon || selectedType)) {
                if (tableContainer) tableContainer.style.display = 'none';
                showNoResultsMessage();
            } else {
                if (tableContainer) tableContainer.style.display = 'block';
                hideNoResultsMessage();
            }
        }

        function showNoResultsMessage() {
            let noResultsDiv = document.getElementById('noResults');
            if (!noResultsDiv) {
                noResultsDiv = document.createElement('div');
                noResultsDiv.id = 'noResults';
                noResultsDiv.className = 'text-center py-5';
                noResultsDiv.innerHTML = `
                    <div class="mb-4">
                        <i class="bi bi-search display-1 text-muted opacity-50"></i>
                    </div>
                    <h4 class="text-muted mb-3">Aucun résultat trouvé</h4>
                    <p class="text-muted mb-4">Aucun navire ne correspond à vos critères de recherche.</p>
                    <button class="btn btn-outline-secondary" onclick="clearFilters()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser les filtres
                    </button>
                `;
                document.querySelector('.card-body').appendChild(noResultsDiv);
            }
            noResultsDiv.style.display = 'block';
        }

        function hideNoResultsMessage() {
            const noResultsDiv = document.getElementById('noResults');
            if (noResultsDiv) {
                noResultsDiv.style.display = 'none';
            }
        }

        // Event listeners
        searchInput.addEventListener('input', filterTable);
        pavillonFilter.addEventListener('change', filterTable);
        typeFilter.addEventListener('change', filterTable);
    }

    // Clear all filters
    function clearFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('pavillonFilter').value = '';
        document.getElementById('typeFilter').value = '';
        
        // Trigger filter to reset the table
        const event = new Event('input');
        document.getElementById('searchInput').dispatchEvent(event);
    }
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
    
    .row.g-3 > .col-md-6,
    .row.g-3 > .col-md-3 {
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
