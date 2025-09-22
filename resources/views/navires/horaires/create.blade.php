@extends('layouts.app')

@section('title', 'Nouvelle Fiche Horaire - Optimisée')

@section('content')
<div class="container-fluid py-2">
    <!-- Compact Header Section -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-1 text-dark fw-bold">
                        <i class="bi bi-plus-circle me-1 text-primary"></i>
                        Nouvelle Fiche Horaire
                    </h1>
                    <p class="text-muted mb-0 small">Planification des activités navire</p>
                </div>
                <div>
                    <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Compact Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
            <form action="{{ route('navires.horaires.store') }}" method="POST" id="ficheHoraireForm">
                @csrf

                <!-- Compact Vessel Selection -->
                <div class="mb-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">

                            <label for="navire_id" class="form-label small fw-medium mb-1">Navire <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm @error('navire_id') is-invalid @enderror"
                                    id="navire_id"
                                    name="navire_id"

                                    required>
                                <option value="">-- Choisir un navire --</option>
                                @if(isset($navires))
                                    @foreach($navires as $navire)
                                        <option value="{{ $navire->id }}" {{ old('navire_id', $selectedNavireId) == $navire->id ? 'selected' : '' }}>
                                            {{ $navire->nom }} ({{ $navire->type }})
                                        </option>
                                    @endforeach
                                @else
                                    <!-- Fallback static options for when controller is not used -->
                                    <option value="1" {{ old('navire_id') == '1' ? 'selected' : '' }}>Atlantic Explorer</option>
                                    <option value="2" {{ old('navire_id') == '2' ? 'selected' : '' }}>Sahel Maritime</option>
                                    <option value="3" {{ old('navire_id') == '3' ? 'selected' : '' }}>Ocean Spirit</option>
                                    <option value="4" {{ old('navire_id') == '4' ? 'selected' : '' }}>West Africa Cargo</option>
                                    <option value="5" {{ old('navire_id') == '5' ? 'selected' : '' }}>Dakar Express</option>
                                    <option value="6" {{ old('navire_id') == '6' ? 'selected' : '' }}>Mauritania Star</option>
                                @endif
                            </select>
                            @error('navire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-success btn-sm w-100" onclick="addDateBlock()">
                                <i class="bi bi-plus-circle me-1"></i>Ajouter Date
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Compact Schedules Section -->
                <div class="mb-3">
                    <!-- Dates Container with Tabs -->
                    <div id="datesContainer">
                        <ul class="nav nav-tabs nav-pills nav-fill" id="datesTab" role="tablist">
                            <!-- Tabs will be added here -->
                        </ul>
                        <div class="tab-content border border-top-0 rounded-bottom" id="datesTabContent">
                            <!-- Tab panes will be added here -->
                        </div>
                    </div>

                    <!-- Add Date Button for Empty State -->
                    <div id="emptyState" class="text-center py-3 border rounded bg-light">
                        <div class="mb-2">
                            <i class="bi bi-calendar-plus display-6 text-muted"></i>
                        </div>
                        <h6 class="text-muted mb-2 small">Aucune date ajoutée</h6>
                        <p class="text-muted small mb-2">Commencez par ajouter une date pour planifier les activités</p>
                        <button type="button" class="btn btn-success btn-sm" onclick="addDateBlock()">
                            <i class="bi bi-plus-circle me-1"></i>Ajouter votre première date
                        </button>
                    </div>
                </div>

                <!-- Compact Form Actions -->
                <div class="border-top pt-2 mt-3">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-circle me-1"></i>Annuler
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-check-circle me-1"></i>Enregistrer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Date Tab Template (Hidden) -->
<template id="dateTabTemplate">
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="date-tab-INDEX" data-bs-toggle="tab" data-bs-target="#date-pane-INDEX" type="button" role="tab">
            <div class="d-flex align-items-center justify-content-between w-100">
                <span class="date-label small">Date</span>
                <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeDateBlock(INDEX)" title="Supprimer cette date">
                    <i class="bi bi-trash"></i>
                </button>

<!-- Date Block Template (Hidden) -->
<template id="dateBlockTemplate">
    <div class="date-block mb-4">
        <div class="card border-start border-4 border-success">
            <div class="card-header bg-success bg-opacity-10 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar-date me-2 text-success"></i>
                        <input type="date"
                               class="form-control form-control-sm border-0 bg-transparent fw-semibold text-dark"
                               name="dates[INDEX][date]"
                               required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-info btn-sm" onclick="addTimeSlot(this)">
                            <i class="bi bi-clock-history me-1"></i>Ajouter un créneau
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeDateBlock(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>

            </div>
        </button>
    </li>
</template>

<!-- Date Pane Template (Hidden) -->
<template id="datePaneTemplate">
    <div class="tab-pane fade" id="date-pane-INDEX" role="tabpanel">
        <div class="p-2">
            <!-- Date Header -->
            <div class="row g-2 mb-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-medium mb-1">Date <span class="text-danger">*</span></label>
                    <input type="date"
                           class="form-control form-control-sm"
                           name="dates[INDEX][date]"
                           onchange="updateTabLabel(INDEX, this.value)"
                           required>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-info btn-sm w-100" onclick="addTimeSlot(INDEX)">
                        <i class="bi bi-clock-history me-1"></i>Ajouter Créneau
                    </button>
                </div>
            </div>

            <!-- Time Slots Container -->
            <div class="time-slots-container" id="slots-container-INDEX">
                <!-- Time slots will be added here -->
            </div>

            <!-- Empty slots state -->
            <div class="empty-slots text-center py-3 bg-light rounded" id="empty-slots-INDEX">
                <i class="bi bi-clock text-muted"></i>
                <p class="mb-1 small text-muted">Aucun créneau horaire ajouté</p>
                <button type="button" class="btn btn-outline-info btn-sm" onclick="addTimeSlot(INDEX)">
                    <i class="bi bi-plus-circle me-1"></i>Ajouter le premier créneau
                </button>
            </div>
        </div>
    </div>
</template>

<!-- Time Slot Template (Hidden) -->
<template id="timeSlotTemplate">
    <div class="time-slot border rounded mb-2 p-2 bg-white">
        <div class="row g-2">
            <div class="col-md-2">

                <label class="form-label small text-muted mb-1">Heure <span class="text-danger">*</span></label>
                <input type="time"
                       class="form-control form-control-sm"
                       name="dates[DATE_INDEX][slots][SLOT_INDEX][time]"
                       required>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Type opération <span class="text-danger">*</span></label>
                <select class="form-select form-select-sm" name="dates[DATE_INDEX][slots][SLOT_INDEX][type]" required>
                    <option value="">-- Choisir le type --</option>
                    <option value="arrivee">Arrivée</option>
                    <option value="depart">Départ</option>
                    <option value="chargement">Chargement</option>
                    <option value="dechargement">Déchargement</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="douane">Douane</option>
                    <option value="pilotage">Pilotage</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted mb-1">Description <span class="text-danger">*</span></label>
                <textarea class="form-control form-control-sm"
                          name="dates[DATE_INDEX][slots][SLOT_INDEX][description]"
                          rows="2"
                          placeholder="Détails de l'opération..."
                          required></textarea>

                <label class="form-label fw-medium text-muted small">Heure</label>
                <input type="time"
                       class="form-control"
                       name="dates[DATE_INDEX][slots][SLOT_INDEX][time]"
                       required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-medium text-muted small">Titre du créneau</label>
                <input type="text"
                       class="form-control"
                       name="dates[DATE_INDEX][slots][SLOT_INDEX][title]"
                       placeholder="Ex: Début déchargement"
                       required>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-medium text-muted small">Description complète</label>
                <textarea class="form-control"
                          name="dates[DATE_INDEX][slots][SLOT_INDEX][description]"
                          rows="2"
                          placeholder="Détails de l'opération, équipements utilisés, conditions météo, etc."></textarea>

            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeTimeSlot(this)" title="Supprimer ce créneau">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    updateEmptyState();

    // Form validation
    const form = document.getElementById('ficheHoraireForm');
    form.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
        }
    });
});

let dateBlockCounter = 0;

function addDateBlock() {

    const tabsContainer = document.getElementById('datesTab');
    const panesContainer = document.getElementById('datesTabContent');

    // Create tab
    const tabTemplate = document.getElementById('dateTabTemplate');
    const tabClone = tabTemplate.content.cloneNode(true);
    let tabHtml = tabClone.querySelector('.nav-item').outerHTML;
    tabHtml = tabHtml.replace(/INDEX/g, dateBlockCounter);

    // Create pane
    const paneTemplate = document.getElementById('datePaneTemplate');
    const paneClone = paneTemplate.content.cloneNode(true);
    let paneHtml = paneClone.querySelector('.tab-pane').outerHTML;
    paneHtml = paneHtml.replace(/INDEX/g, dateBlockCounter);

    // Add to DOM
    const tempTabDiv = document.createElement('div');
    tempTabDiv.innerHTML = tabHtml;
    tabsContainer.appendChild(tempTabDiv.firstElementChild);

    const tempPaneDiv = document.createElement('div');
    tempPaneDiv.innerHTML = paneHtml;
    panesContainer.appendChild(tempPaneDiv.firstElementChild);

    // Activate the new tab
    const newTabButton = document.getElementById(`date-tab-${dateBlockCounter}`);
    const newTab = new bootstrap.Tab(newTabButton);
    newTab.show();

    dateBlockCounter++;
    updateEmptyState();
    updateTabsVisibility();

    // Focus on date input
    setTimeout(() => {
        const dateInput = document.querySelector(`#date-pane-${dateBlockCounter - 1} input[type="date"]`);
        if (dateInput) dateInput.focus();
    }, 100);
}

function removeDateBlock(index) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette date et tous ses créneaux ?')) {
        const tab = document.getElementById(`date-tab-${index}`).closest('.nav-item');
        const pane = document.getElementById(`date-pane-${index}`);

        tab.remove();
        pane.remove();


    const container = document.getElementById('datesContainer');
    const template = document.getElementById('dateBlockTemplate');
    const clone = template.content.cloneNode(true);

    // Replace INDEX with actual counter
    const html = clone.querySelector('.date-block').outerHTML.replace(/INDEX/g, dateBlockCounter);

    // Create a temporary container to hold the HTML
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    container.appendChild(tempDiv.firstElementChild);

    dateBlockCounter++;
    updateEmptyState();

    // Scroll to the new date block
    setTimeout(() => {
        const newBlock = container.lastElementChild;
        newBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Focus on the date input
        const dateInput = newBlock.querySelector('input[type="date"]');
        if (dateInput) {
            dateInput.focus();
        }
    }, 100);
}

function removeDateBlock(button) {
    const dateBlock = button.closest('.date-block');

    // Add fade out animation
    dateBlock.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    dateBlock.style.opacity = '0';
    dateBlock.style.transform = 'translateY(-20px)';

    setTimeout(() => {
        dateBlock.remove();

        updateEmptyState();
        updateTabsVisibility();

        // Activate first available tab
        const firstTab = document.querySelector('#datesTab .nav-link');
        if (firstTab) {
            const tab = new bootstrap.Tab(firstTab);
            tab.show();
        }
    }
}

function addTimeSlot(dateIndex) {
    const container = document.getElementById(`slots-container-${dateIndex}`);
    const template = document.getElementById('timeSlotTemplate');
    const clone = template.content.cloneNode(true);


    const currentSlots = container.querySelectorAll('.time-slot').length;

    let html = clone.querySelector('.time-slot').outerHTML;
    html = html.replace(/DATE_INDEX/g, dateIndex);
    html = html.replace(/SLOT_INDEX/g, currentSlots);

    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;
    container.appendChild(tempDiv.firstElementChild);

    updateSlotsEmptyState(dateIndex);



    // Get date block index
    const dateIndex = Array.from(dateBlock.parentNode.children).indexOf(dateBlock);

    // Get current slot count for this date
    const currentSlots = container.querySelectorAll('.time-slot').length;

    // Replace placeholders
    let html = clone.querySelector('.time-slot').outerHTML;
    html = html.replace(/DATE_INDEX/g, dateIndex);
    html = html.replace(/SLOT_INDEX/g, currentSlots);

    // Create temporary container
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    container.appendChild(tempDiv.firstElementChild);

    // Hide/show empty state
    updateTimeSlotsEmptyState(dateBlock);


    // Focus on time input
    const newSlot = container.lastElementChild;
    const timeInput = newSlot.querySelector('input[type="time"]');
    if (timeInput) timeInput.focus();
}

function removeTimeSlot(button) {

    if (confirm('Supprimer ce créneau horaire ?')) {
        const timeSlot = button.closest('.time-slot');
        const pane = button.closest('.tab-pane');
        const dateIndex = pane.id.split('-')[2];


    const timeSlot = button.closest('.time-slot');
    const dateBlock = button.closest('.date-block');

    // Add fade out animation
    timeSlot.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    timeSlot.style.opacity = '0';
    timeSlot.style.transform = 'translateX(-20px)';

    setTimeout(() => {

        timeSlot.remove();
        updateSlotsEmptyState(dateIndex);
        reindexTimeSlots(dateIndex);
    }
}

function updateTabLabel(index, dateValue) {
    const tabButton = document.getElementById(`date-tab-${index}`);
    const dateLabel = tabButton.querySelector('.date-label');

    if (dateValue) {
        const date = new Date(dateValue);
        const options = {
            weekday: 'short',
            day: '2-digit',
            month: 'short'
        };
        dateLabel.textContent = date.toLocaleDateString('fr-FR', options);
    } else {
        dateLabel.textContent = 'Date';
    }
}

function updateEmptyState() {
    const tabsContainer = document.getElementById('datesTab');
    const emptyState = document.getElementById('emptyState');

    const datesContainer = document.getElementById('datesContainer');

    if (tabsContainer.children.length === 0) {
        emptyState.style.display = 'block';
        datesContainer.style.display = 'none';
    } else {
        emptyState.style.display = 'none';
        datesContainer.style.display = 'block';
    }
}

function updateTabsVisibility() {
    const tabsContainer = document.getElementById('datesTab');
    if (tabsContainer.children.length > 0) {
        tabsContainer.style.display = 'flex';
    } else {
        tabsContainer.style.display = 'none';
    }
}

function updateSlotsEmptyState(dateIndex) {
    const container = document.getElementById(`slots-container-${dateIndex}`);
    const emptyState = document.getElementById(`empty-slots-${dateIndex}`);


    if (container.children.length === 0) {
        emptyState.style.display = 'block';
    } else {
        emptyState.style.display = 'none';
    }
}


function reindexTimeSlots(dateIndex) {
    const container = document.getElementById(`slots-container-${dateIndex}`);
    const slots = container.querySelectorAll('.time-slot');

    slots.forEach((slot, index) => {
        const inputs = slot.querySelectorAll('input, select, textarea');

function updateTimeSlotsEmptyState(dateBlock) {
    const container = dateBlock.querySelector('.time-slots-container');
    const emptyState = dateBlock.querySelector('.empty-slots');

    if (container.children.length === 0) {
        emptyState.style.display = 'block';
    } else {
        emptyState.style.display = 'none';
    }
}

function reindexDateBlocks() {
    const dateBlocks = document.querySelectorAll('.date-block');

    dateBlocks.forEach((block, dateIndex) => {
        // Update date input name
        const dateInput = block.querySelector('input[type="date"]');
        if (dateInput) {
            dateInput.name = `dates[${dateIndex}][date]`;
        }

        // Update all time slots in this date block
        reindexTimeSlots(block);
    });
}

function reindexTimeSlots(dateBlock) {
    const dateIndex = Array.from(dateBlock.parentNode.children).indexOf(dateBlock);
    const timeSlots = dateBlock.querySelectorAll('.time-slot');

    timeSlots.forEach((slot, slotIndex) => {
        const inputs = slot.querySelectorAll('input, textarea');

        inputs.forEach(input => {
            if (input.name) {
                input.name = input.name.replace(/\[slots\]\[\d+\]/, `[slots][${index}]`);
            }
        });
    });
}

function validateForm() {

    const dateBlocks = document.querySelectorAll('.tab-pane');


    const navireSelect = document.getElementById('navire_id');
    const dateBlocks = document.querySelectorAll('.date-block');

    // check if vessel is selected
    if (!navireSelect.value) {
        alert('Veuillez sélectionner un navire.');
        navireSelect.focus();
        return false;
    }

    // check if at least one date is added

    if (dateBlocks.length === 0) {
        alert('Veuillez ajouter au moins une date.');
        return false;
    }



    // Validate each date block

    for (let i = 0; i < dateBlocks.length; i++) {
        const dateBlock = dateBlocks[i];
        const dateInput = dateBlock.querySelector('input[type="date"]');
        const timeSlots = dateBlock.querySelectorAll('.time-slot');




        // check if date is filled

        if (!dateInput.value) {
            alert(`Veuillez renseigner la date pour l'onglet ${i + 1}.`);
            dateInput.focus();
            return false;
        }


        // check if at least one time slot exists

        if (timeSlots.length === 0) {
            alert(`Veuillez ajouter au moins un créneau horaire pour la date ${dateInput.value}.`);
            return false;
        }


        for (let j = 0; j < timeSlots.length; j++) {
            const timeSlot = timeSlots[j];
            const timeInput = timeSlot.querySelector('input[type="time"]');
            const typeSelect = timeSlot.querySelector('select[name*="[type]"]');
            const descriptionTextarea = timeSlot.querySelector('textarea[name*="[description]"]');



        // Validate time slots
        for (let j = 0; j < timeSlots.length; j++) {
            const timeSlot = timeSlots[j];
            const timeInput = timeSlot.querySelector('input[type="time"]');
            const titleInput = timeSlot.querySelector('input[type="text"]');


            if (!timeInput.value) {
                alert(`Veuillez renseigner l'heure pour le créneau ${j + 1} de la date ${dateInput.value}.`);
                timeInput.focus();
                return false;
            }


            if (!typeSelect.value) {
                alert(`Veuillez choisir le type d'opération pour le créneau ${j + 1} de la date ${dateInput.value}.`);
                typeSelect.focus();
                return false;
            }

            if (!descriptionTextarea.value.trim()) {
                alert(`Veuillez renseigner la description pour le créneau ${j + 1} de la date ${dateInput.value}.`);
                descriptionTextarea.focus();


            if (!titleInput.value.trim()) {
                alert(`Veuillez renseigner le titre pour le créneau ${j + 1} de la date ${dateInput.value}.`);
                titleInput.focus();

                return false;
            }
        }
    }

    return true;
}

// Auto-save functionality
let autoSaveTimer;
function autoSave() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
        const formData = new FormData(document.getElementById('ficheHoraireForm'));
        localStorage.setItem('ficheHoraire_draft', JSON.stringify(Object.fromEntries(formData)));
        console.log('Brouillon sauvegardé automatiquement');
    }, 2000);
}

// Attach auto-save to all form inputs
document.addEventListener('input', autoSave);
document.addEventListener('change', autoSave);
</script>

<style>
/* Compact spacing */
.container-fluid {
    max-width: 100%;
}

/* Tab optimizations */
.nav-tabs {
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 0;
}

.nav-tabs .nav-link {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
    border: 1px solid transparent;
    border-radius: 0.375rem 0.375rem 0 0;
}

.nav-tabs .nav-link:hover {
    border-color: #e9ecef #e9ecef #dee2e6;
    isolation: isolate;
}

.nav-tabs .nav-link.active {
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
}

/* Time slot optimizations */
.time-slot {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef !important;
}

.time-slot:hover {
    border-color: #b0c4de !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Form control optimizations */
.form-control-sm, .form-select-sm {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
    height: auto;
    min-height: 30px;
}

.form-label.small {
    font-size: 0.75rem;
    font-weight: 500;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

/* Button optimizations */
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
    border-radius: 0.25rem;
}

/* Empty state optimizations */
.empty-slots, #emptyState {
    border: 1px dashed #ced4da;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* Tab content optimizations */
.tab-content {
    background-color: #fff;
    min-height: 200px;
}

.tab-pane {
    padding: 0;
}

/* Responsive optimizations */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }


    .nav-tabs .nav-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
    }

    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.75rem;
    }

    .form-control-sm, .form-select-sm {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;


    .d-flex.flex-column.flex-md-row .btn {
        width: 100%;

    }

    .col-md-1 {

        margin-top: 0.5rem;

        margin-top: 1rem;
    }

    .col-md-1 .btn {
        width: auto;
        min-width: 44px;

    }
}

/* Animation for new elements */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.time-slot,
.tab-pane {
    animation: fadeInUp 0.3s ease;
}

/* Status indicators */
.nav-link .btn-outline-danger {
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.nav-link:hover .btn-outline-danger {
    opacity: 1;
}

/* Validation styling */
.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.invalid-feedback {
    font-size: 0.75rem;
}
</style>
@endsection
