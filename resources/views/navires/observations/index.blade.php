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

    <!-- Ship Selection and Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="shipSelect" class="form-label fw-medium">Navire</label>
                    <select class="form-select" id="shipSelect" onchange="loadObservationsForShip()">
                        <option value="">-- Sélectionner un navire --</option>
                        <option value="atlantic-explorer">Atlantic Explorer</option>
                        <option value="sahel-maritime">Sahel Maritime</option>
                        <option value="ocean-spirit">Ocean Spirit</option>
                        <option value="west-africa-cargo">West Africa Cargo</option>
                        <option value="dakar-express">Dakar Express</option>
                        <option value="mauritania-star">Mauritania Star</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="dateFilter" class="form-label fw-medium">Date</label>
                    <input type="date" class="form-control" id="dateFilter" onchange="filterObservations()">
                </div>
                <div class="col-md-3">
                    <label for="typeFilter" class="form-label fw-medium">Type</label>
                    <select class="form-select" id="typeFilter" onchange="filterObservations()">
                        <option value="">Tous les types</option>
                        <option value="observation">Observations</option>
                        <option value="remarque">Remarques Opérationnelles</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" onclick="clearFilters()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Observations Content -->
    <div id="observationsContent">
        <!-- Ship Selection Prompt -->
        <div id="shipSelectionPrompt" class="text-center py-5">
            <div class="card border-0 bg-light">
                <div class="card-body py-5">
                    <i class="bi bi-ship display-1 text-muted mb-3"></i>
                    <h4 class="text-muted mb-3">Sélectionnez un navire</h4>
                    <p class="text-muted">Choisissez un navire dans la liste ci-dessus pour afficher ses observations et remarques opérationnelles.</p>
                </div>
            </div>
        </div>

        <!-- Observations List -->
        <div id="observationsList" style="display: none;">
            <!-- Dynamic content will be loaded here -->
        </div>

        <!-- No Observations Message -->
        <div id="noObservations" class="text-center py-5" style="display: none;">
            <div class="card border-0 bg-light">
                <div class="card-body py-5">
                    <i class="bi bi-journal-x display-1 text-muted mb-3"></i>
                    <h4 class="text-muted mb-3">Aucune observation trouvée</h4>
                    <p class="text-muted">Ce navire n'a pas encore d'observations ou de remarques opérationnelles.</p>
                    <a href="{{ route('navires.observations.create') }}" class="btn btn-info">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter la première observation
                    </a>
                </div>
            </div>
        </div>
    </div>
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

<script>
// Dummy data for testing - will be replaced with backend data
const dummyObservations = {
    'atlantic-explorer': [
        {
            id: 1,
            ship: 'Atlantic Explorer',
            type: 'remarque',
            title: 'Grue N2 indisponible',
            description: 'Grue N2 indisponible: câble cassé depuis 02:05 et réparé le 21/06/2025 à 00:45',
            date: '2025-08-27',
            time: '02:05',
            author: 'Technicien Maintenance',
            created_at: '2025-08-27T02:05:00'
        },
        {
            id: 2,
            ship: 'Atlantic Explorer',
            type: 'observation',
            title: 'Retard événement imprévu',
            description: 'Retard dû à un événement imprévu: MENACE SÉCURITAIRE',
            date: '2025-08-27',
            time: '08:30',
            author: 'Capitaine Diallo',
            created_at: '2025-08-27T08:30:00'
        },
        {
            id: 3,
            ship: 'Atlantic Explorer',
            type: 'observation',
            title: 'Inspection de routine',
            description: 'Inspection des équipements de sécurité et vérification de la cargaison terminée avec succès',
            date: '2025-08-26',
            time: '14:00',
            author: 'Inspecteur Port',
            created_at: '2025-08-26T14:00:00'
        }
    ],
    'sahel-maritime': [
        {
            id: 4,
            ship: 'Sahel Maritime',
            type: 'remarque',
            title: 'Changement de poste',
            description: 'Navire déplacé du poste d\'amarrage n°6 au poste d\'amarrage n°5 pour optimisation des opérations',
            date: '2025-08-27',
            time: '10:15',
            author: 'Chef de Port',
            created_at: '2025-08-27T10:15:00'
        },
        {
            id: 5,
            ship: 'Sahel Maritime',
            type: 'observation',
            title: 'Arrivée personnel technique',
            description: 'Embarquement de 3 techniciens spécialisés pour maintenance des systèmes de pompage',
            date: '2025-08-26',
            time: '16:20',
            author: 'Agent Maritime',
            created_at: '2025-08-26T16:20:00'
        }
    ],
    'ocean-spirit': [
        {
            id: 6,
            ship: 'Ocean Spirit',
            type: 'remarque',
            title: 'Retard météorologique',
            description: 'Opérations de chargement retardées de 2 heures en raison de vents forts (>25 nœuds)',
            date: '2025-08-27',
            time: '06:45',
            author: 'Capitaine Martinez',
            created_at: '2025-08-27T06:45:00'
        }
    ]
};

let currentShip = '';
let filteredObservations = [];

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dummy observations data:', dummyObservations);
});

// Load observations for selected ship
function loadObservationsForShip() {
    const shipSelect = document.getElementById('shipSelect');
    const selectedShip = shipSelect.value;
    currentShip = selectedShip;
    
    const shipSelectionPrompt = document.getElementById('shipSelectionPrompt');
    const observationsList = document.getElementById('observationsList');
    const noObservations = document.getElementById('noObservations');
    
    if (!selectedShip) {
        // Show ship selection prompt
        shipSelectionPrompt.style.display = 'block';
        observationsList.style.display = 'none';
        noObservations.style.display = 'none';
        return;
    }
    
    const observations = dummyObservations[selectedShip] || [];
    
    if (observations.length === 0) {
        // Show no observations message
        shipSelectionPrompt.style.display = 'none';
        observationsList.style.display = 'none';
        noObservations.style.display = 'block';
        return;
    }
    
    // Show observations list
    shipSelectionPrompt.style.display = 'none';
    noObservations.style.display = 'none';
    observationsList.style.display = 'block';
    
    filteredObservations = observations;
    renderObservations(observations);
}

// Filter observations based on date and type
function filterObservations() {
    if (!currentShip) return;
    
    const dateFilter = document.getElementById('dateFilter').value;
    const typeFilter = document.getElementById('typeFilter').value;
    const allObservations = dummyObservations[currentShip] || [];
    
    let filtered = allObservations.filter(obs => {
        let matchesDate = !dateFilter || obs.date === dateFilter;
        let matchesType = !typeFilter || obs.type === typeFilter;
        return matchesDate && matchesType;
    });
    
    filteredObservations = filtered;
    renderObservations(filtered);
}

// Render observations in the UI
function renderObservations(observations) {
    const observationsList = document.getElementById('observationsList');
    
    if (observations.length === 0) {
        observationsList.innerHTML = `
            <div class="text-center py-5">
                <div class="card border-0 bg-light">
                    <div class="card-body py-5">
                        <i class="bi bi-search display-1 text-muted mb-3"></i>
                        <h4 class="text-muted mb-3">Aucun résultat</h4>
                        <p class="text-muted">Aucune observation ne correspond aux critères de filtrage.</p>
                        <button class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser les filtres
                        </button>
                    </div>
                </div>
            </div>
        `;
        return;
    }
    
    const observationsHtml = observations.map(obs => {
        const typeIcon = obs.type === 'observation' ? 'bi-eye' : 'bi-exclamation-triangle';
        const typeBadgeClass = obs.type === 'observation' ? 'bg-success' : 'bg-warning';
        const typeLabel = obs.type === 'observation' ? 'Observation' : 'Remarque Opérationnelle';
        const formattedDate = new Date(obs.created_at).toLocaleDateString('fr-FR');
        const formattedTime = obs.time;
        
        return `
            <div class="card border-0 shadow-sm mb-3 observation-item" data-type="${obs.type}" data-date="${obs.date}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <div class="date-badge bg-primary text-white rounded text-center p-2">
                                    <div class="fw-bold">${new Date(obs.date).getDate()}</div>
                                    <div class="small">${new Date(obs.date).toLocaleDateString('fr-FR', {month: 'short'}).toUpperCase()}</div>
                                </div>
                            </div>
                            <div>
                                <span class="badge ${typeBadgeClass} bg-opacity-15 text-${obs.type === 'observation' ? 'success' : 'warning'} px-3 py-2 rounded-pill mb-2">
                                    <i class="bi ${typeIcon} me-1"></i>${typeLabel}
                                </span>
                                <h5 class="mb-1 fw-semibold text-dark">${obs.title}</h5>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>${formattedTime} • 
                                    <i class="bi bi-person me-1"></i>${obs.author}
                                </small>
                            </div>
                        </div>
                        <div class="observation-actions">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('navires.observations.edit', '') }}/${obs.id}" 
                                   class="btn btn-outline-warning btn-sm" 
                                   title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-outline-danger btn-sm" 
                                        onclick="confirmDelete(${obs.id})"
                                        title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="observation-description">
                        <p class="mb-0 text-muted">${obs.description}</p>
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    observationsList.innerHTML = `
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 text-dark fw-semibold">
                        <i class="bi bi-ship me-2 text-info"></i>
                        ${observations[0].ship}
                    </h5>
                    <span class="badge bg-info px-3 py-2 rounded-pill">
                        ${observations.length} entrée${observations.length > 1 ? 's' : ''}
                    </span>
                </div>
                ${observationsHtml}
            </div>
        </div>
    `;
}

// Clear all filters
function clearFilters() {
    document.getElementById('dateFilter').value = '';
    document.getElementById('typeFilter').value = '';
    
    if (currentShip) {
        loadObservationsForShip();
    }
}

// Confirm delete
function confirmDelete(id) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `{{ route('navires.observations.destroy', '') }}/${id}`;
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
