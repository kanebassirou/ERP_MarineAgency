@extends('layouts.app')

@section('title', 'Fiche Horaire - Optimisée')

@section('content')
<div class="container-fluid py-2">
    <!-- Compact Header Section -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-1 text-dark fw-bold">
                        <i class="bi bi-clock-history me-1 text-primary"></i>
                        Fiche Horaire
                    </h1>
                    <p class="text-muted mb-0 small">Planification et suivi des opérations navires</p>
                </div>
                <div>
                    <a href="{{ route('navires.horaires.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Nouvelle Fiche
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Compact Filters Section -->
    <div class="card border-0 shadow-sm mb-2">
        <div class="card-body py-2 px-3">
            <div class="row g-2">
                <div class="col-md-2">
                    <label for="dateRange" class="form-label small fw-medium mb-1">Période</label>
                    <input type="date" 
                           class="form-control form-control-sm" 
                           id="dateRange"
                           value="{{ request('date_from', date('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label for="vesselFilter" class="form-label small fw-medium mb-1">Navire</label>
                    <select class="form-select form-select-sm" id="vesselFilter">
                        <option value="">Tous les navires</option>
                        @foreach($navires as $navire)
                            <option value="{{ $navire->id }}" 
                                    {{ request('navire_id') == $navire->id ? 'selected' : '' }}>
                                {{ $navire->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="operationFilter" class="form-label small fw-medium mb-1">Type d'opération</label>
                    <select class="form-select form-select-sm" id="operationFilter">
                        <option value="">Toutes les opérations</option>
                        @foreach($operationTypes as $key => $type)
                            <option value="{{ $key }}" 
                                    {{ request('type') == $key ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Statut</label>
                    <select class="form-select form-select-sm" id="statusFilter">
                        <option value="">Tous les statuts</option>
                        @foreach($statuses as $key => $status)
                            <option value="{{ $key }}" 
                                    {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="clearFilters()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Compact Timeline Content with Accordions -->
    <div id="timelineContent">
        <div class="accordion" id="timelineAccordion">
            
            @forelse($groupedHoraires as $date => $dayHoraires)
                @php
                    $formattedDate = \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('dddd D MMMM Y');
                    $dayId = 'day_' . \Carbon\Carbon::parse($date)->format('Ymd');
                    $eventCount = $dayHoraires->count();
                    $uniqueNavires = $dayHoraires->pluck('navire.nom')->unique()->count();
                @endphp
                
                <!-- Day: {{ $formattedDate }} -->
                <div class="accordion-item border-0 shadow-sm mb-2" data-date="{{ $date }}">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed py-2 px-3" type="button" onclick="toggleAccordion('{{ $dayId }}')">
                            <div class="d-flex justify-content-between w-100 me-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-calendar-date me-2 text-primary"></i>
                                    <span class="fw-semibold">{{ ucfirst($formattedDate) }}</span>
                                </div>
                                <div class="d-flex gap-2">
                                    <span class="badge bg-primary px-2 py-1 rounded-pill small">{{ $eventCount }} événement{{ $eventCount > 1 ? 's' : '' }}</span>
                                    <span class="badge bg-success px-2 py-1 rounded-pill small">{{ $uniqueNavires }} navire{{ $uniqueNavires > 1 ? 's' : '' }}</span>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="{{ $dayId }}" class="accordion-collapse collapse" style="display: none;">
                        <div class="accordion-body p-2">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="table-light">
                                        <tr class="small">
                                            <th style="width: 80px;">Heure</th>
                                            <th style="width: 120px;">Navire</th>
                                            <th style="width: 100px;">Opération</th>
                                            <th>Description</th>
                                            <th style="width: 80px;">Statut</th>
                                            <th style="width: 60px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        @foreach($dayHoraires as $horaire)
                                            @php
                                                $statusBadgeClass = match($horaire->status) {
                                                    'planned' => 'bg-warning',
                                                    'in_progress' => 'bg-primary',
                                                    'completed' => 'bg-success',
                                                    'cancelled' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                                
                                                $operationBadgeClass = match($horaire->type) {
                                                    'arrivee' => 'bg-success bg-opacity-10 text-success',
                                                    'depart' => 'bg-danger bg-opacity-10 text-danger',
                                                    'chargement' => 'bg-primary bg-opacity-10 text-primary',
                                                    'dechargement' => 'bg-info bg-opacity-10 text-info',
                                                    'maintenance' => 'bg-secondary bg-opacity-10 text-secondary',
                                                    'douane' => 'bg-warning bg-opacity-10 text-warning',
                                                    'pilotage' => 'bg-dark bg-opacity-10 text-dark',
                                                    default => 'bg-light text-dark'
                                                };
                                                
                                                $operationIcon = match($horaire->type) {
                                                    'arrivee' => 'bi-arrow-down-circle',
                                                    'depart' => 'bi-arrow-up-circle',
                                                    'chargement' => 'bi-box-arrow-up',
                                                    'dechargement' => 'bi-box-arrow-down',
                                                    'maintenance' => 'bi-tools',
                                                    'douane' => 'bi-clipboard-check',
                                                    'pilotage' => 'bi-compass',
                                                    default => 'bi-circle'
                                                };
                                            @endphp
                                            <tr data-vessel="{{ strtolower(str_replace(' ', '-', $horaire->navire->nom)) }}" data-operation="{{ $horaire->type }}">
                                                <td>
                                                    <span class="badge bg-success text-white px-2 py-1">{{ \Carbon\Carbon::parse($horaire->time)->format('H:i') }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-ship me-1 text-primary"></i>
                                                        <span class="fw-medium">{{ $horaire->navire->nom }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $operationBadgeClass }} px-2 py-1 rounded-pill">
                                                        <i class="bi {{ $operationIcon }} me-1"></i>{{ $horaire->formatted_type }}
                                                    </span>
                                                </td>
                                                <td class="text-muted">
                                                    {{ $horaire->description }}
                                                    @if($horaire->location)
                                                        <br><small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $horaire->location }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge {{ $statusBadgeClass }} px-2 py-1 rounded-pill">{{ $horaire->formatted_status }}</span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('navires.horaires.edit', $horaire) }}" class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Aucun horaire trouvé</h4>
                    <p class="text-muted">Il n'y a pas d'horaires pour les critères sélectionnés.</p>
                    <a href="{{ route('navires.horaires.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Créer le premier horaire
                    </a>
                </div>
            @endforelse

        </div>
    </div>

    <!-- Pagination -->
    @if($horaires->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                {{ $horaires->appends(request()->query())->links('custom.pagination') }}
            </div>
        </div>
    @endif
</div>

<!-- Quick Actions Floating Button -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <div class="btn-group-vertical" role="group">
        <button type="button" class="btn btn-primary btn-sm shadow" data-bs-toggle="tooltip" title="Nouvelle fiche horaire">
            <i class="bi bi-plus-circle"></i>
        </button>
        <button type="button" class="btn btn-info btn-sm shadow" data-bs-toggle="tooltip" title="Exporter PDF" onclick="exportToPDF()">
            <i class="bi bi-file-earmark-pdf"></i>
        </button>
        <button type="button" class="btn btn-success btn-sm shadow" data-bs-toggle="tooltip" title="Actualiser" onclick="refreshTimeline()">
            <i class="bi bi-arrow-clockwise"></i>
        </button>
    </div>
</div>


<style>
/* Compact spacing */
.container-fluid {
    max-width: 100%;
}

/* Accordion optimizations */
.accordion-button {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.accordion-button:not(.collapsed) {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

/* Table optimizations */
.table-sm td, .table-sm th {
    padding: 0.3rem;
    vertical-align: middle;
}

.table-hover tbody tr:hover td {
    background-color: #f8f9fa;
}

/* Badge optimizations */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Button group optimizations */
.btn-group .btn {
    padding: 0.25rem 0.4rem;
    font-size: 0.75rem;
}

/* Compact form controls */
.form-control-sm, .form-select-sm {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
}

/* Floating button optimizations */
.btn-group-vertical .btn {
    margin-bottom: 0.25rem;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Responsive optimizations */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-group .btn {
        padding: 0.2rem 0.3rem;
        font-size: 0.7rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
    }
}

/* Animation for smooth filtering */
tbody tr {
    transition: opacity 0.3s ease;
}

tbody tr[style*="display: none"] {
    opacity: 0;
}

/* Status-based row highlighting */
tr:has(.badge:contains("En retard")) {
    background-color: #fff2f2 !important;
}

tr:has(.badge:contains("En cours")) {
    background-color: #f0f8ff !important;
}

tr:has(.badge:contains("Terminé")) {
    background-color: #f0fff0 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeFilters();
    initializeTooltips();
});

function toggleAccordion(dayId) {
    const content = document.getElementById(dayId);
    const button = document.querySelector(`[onclick="toggleAccordion('${dayId}')"]`);
    
    if (content.style.display === 'none' || content.style.display === '') {
        // Open the accordion
        content.style.display = 'block';
        button.classList.remove('collapsed');
        button.setAttribute('aria-expanded', 'true');
    } else {
        // Close the accordion
        content.style.display = 'none';
        button.classList.add('collapsed');
        button.setAttribute('aria-expanded', 'false');
    }
}

function initializeFilters() {
    const dateFilter = document.getElementById('dateRange');
    const vesselFilter = document.getElementById('vesselFilter');
    const operationFilter = document.getElementById('operationFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    // Set initial values from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('date_from')) {
        dateFilter.value = urlParams.get('date_from');
    }
    if (urlParams.get('navire_id')) {
        vesselFilter.value = urlParams.get('navire_id');
    }
    if (urlParams.get('type')) {
        operationFilter.value = urlParams.get('type');
    }
    if (urlParams.get('status')) {
        statusFilter.value = urlParams.get('status');
    }
    
    // Add event listeners for filter changes
    [dateFilter, vesselFilter, operationFilter, statusFilter].forEach(filter => {
        filter.addEventListener('change', applyFilters);
    });
}

function applyFilters() {
    const dateFilter = document.getElementById('dateRange');
    const vesselFilter = document.getElementById('vesselFilter');
    const operationFilter = document.getElementById('operationFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    // Build query string
    const params = new URLSearchParams();
    
    if (dateFilter.value) {
        params.set('date_from', dateFilter.value);
        params.set('date_to', dateFilter.value); // For now, filter by single date
    }
    if (vesselFilter.value) {
        params.set('navire_id', vesselFilter.value);
    }
    if (operationFilter.value) {
        params.set('type', operationFilter.value);
    }
    if (statusFilter.value) {
        params.set('status', statusFilter.value);
    }
    
    // Redirect to apply filters
    const newUrl = new URL(window.location);
    newUrl.search = params.toString();
    window.location.href = newUrl.toString();
}

function clearFilters() {
    // Reset all filter fields
    document.getElementById('dateRange').value = '';
    document.getElementById('vesselFilter').value = '';
    document.getElementById('operationFilter').value = '';
    document.getElementById('statusFilter').value = '';
    
    // Redirect to clear all filters
    window.location.href = '{{ route("navires.horaires.index") }}';
}

function initializeTooltips() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

function refreshTimeline() {
    window.location.reload();
}

function exportToPDF() {
    // This function would implement PDF export
    // For now, show a placeholder message
    alert('Fonctionnalité d\'export PDF en développement');
}

// Client-side filtering for better UX (works on loaded data)
function filterTimeline() {
    const vesselFilter = document.getElementById('vesselFilter').value;
    const operationFilter = document.getElementById('operationFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    
    // Get all timeline items
    const timelineItems = document.querySelectorAll('tbody tr[data-vessel]');
    
    timelineItems.forEach(item => {
        let visible = true;
        
        // Check vessel filter
        if (vesselFilter && !item.dataset.vessel.includes(vesselFilter)) {
            visible = false;
        }
        
        // Check operation filter
        if (operationFilter && item.dataset.operation !== operationFilter) {
            visible = false;
        }
        
        // Show/hide the item
        item.style.display = visible ? '' : 'none';
    });
    
    // Hide days with no visible items
    const dayAccordions = document.querySelectorAll('.accordion-item');
    dayAccordions.forEach(day => {
        const visibleItems = day.querySelectorAll('tbody tr[data-vessel]:not([style*="display: none"])');
        if (visibleItems.length === 0) {
            day.style.display = 'none';
        } else {
            day.style.display = '';
            
            // Update the badge counts
            const eventBadge = day.querySelector('.badge.bg-primary');
            const navireBadge = day.querySelector('.badge.bg-success');
            
            if (eventBadge) {
                const count = visibleItems.length;
                eventBadge.textContent = `${count} événement${count > 1 ? 's' : ''}`;
            }
            
            if (navireBadge) {
                const uniqueNavires = new Set();
                visibleItems.forEach(item => uniqueNavires.add(item.dataset.vessel));
                const count = uniqueNavires.size;
                navireBadge.textContent = `${count} navire${count > 1 ? 's' : ''}`;
            }
        }
    });
}
</script>
@endsection
