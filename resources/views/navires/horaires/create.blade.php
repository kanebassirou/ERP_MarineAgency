@extends('layouts.app')

@section('title', 'Nouvelle Fiche Horaire')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-2 text-dark fw-bold">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>
                        Nouvelle Fiche Horaire
                    </h1>
                    <p class="text-muted mb-0">Ajouter les horaires et activités d'un navire</p>
                </div>
                <div>
                    <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('navires.horaires.store') }}" method="POST" id="ficheHoraireForm">
                @csrf

                <!-- Vessel Selection -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-ship me-2 text-primary"></i>
                        Navire Concerné
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="navire_id" class="form-label fw-medium">Sélectionner un navire <span class="text-danger">*</span></label>
                            <select class="form-select @error('navire_id') is-invalid @enderror" 
                                    id="navire_id" 
                                    name="navire_id" 
                                    required>
                                <option value="">-- Choisir un navire --</option>
                                <option value="1" {{ old('navire_id') == '1' ? 'selected' : '' }}>Atlantic Explorer</option>
                                <option value="2" {{ old('navire_id') == '2' ? 'selected' : '' }}>Sahel Maritime</option>
                                <option value="3" {{ old('navire_id') == '3' ? 'selected' : '' }}>Ocean Spirit</option>
                                <option value="4" {{ old('navire_id') == '4' ? 'selected' : '' }}>West Africa Cargo</option>
                                <option value="5" {{ old('navire_id') == '5' ? 'selected' : '' }}>Dakar Express</option>
                                <option value="6" {{ old('navire_id') == '6' ? 'selected' : '' }}>Mauritania Star</option>
                            </select>
                            @error('navire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Schedules Section -->
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="text-dark fw-semibold mb-0">
                            <i class="bi bi-calendar-week me-2 text-success"></i>
                            Planning des Activités
                        </h5>
                        <button type="button" class="btn btn-success btn-sm" onclick="addDateBlock()">
                            <i class="bi bi-plus-circle me-1"></i>Ajouter une date
                        </button>
                    </div>

                    <!-- Dates Container -->
                    <div id="datesContainer">
                        <!-- Initial date block will be added by JavaScript -->
                    </div>

                    <!-- Add Date Button for Empty State -->
                    <div id="emptyState" class="text-center py-5 border rounded-3 bg-light">
                        <div class="mb-3">
                            <i class="bi bi-calendar-plus display-4 text-muted"></i>
                        </div>
                        <h6 class="text-muted mb-3">Aucune date ajoutée</h6>
                        <p class="text-muted small mb-3">Commencez par ajouter une date pour planifier les activités du navire</p>
                        <button type="button" class="btn btn-success" onclick="addDateBlock()">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter votre première date
                        </button>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="border-top pt-4 mt-5">
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-end">
                        <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Enregistrer la fiche horaire
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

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
            <div class="card-body p-0">
                <div class="time-slots-container">
                    <!-- Time slots will be added here -->
                </div>
                <div class="empty-slots text-center py-4 text-muted">
                    <i class="bi bi-clock display-6 text-muted opacity-50"></i>
                    <p class="mb-2">Aucun créneau horaire ajouté</p>
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="addTimeSlot(this.closest('.date-block'))">
                        <i class="bi bi-plus-circle me-1"></i>Ajouter le premier créneau
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<!-- Time Slot Template (Hidden) -->
<template id="timeSlotTemplate">
    <div class="time-slot p-3 border-bottom">
        <div class="row g-3">
            <div class="col-md-2">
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
                <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeTimeSlot(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize with one date block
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
        reindexDateBlocks();
    }, 300);
}

function addTimeSlot(element) {
    const dateBlock = element.closest ? element.closest('.date-block') : element;
    const container = dateBlock.querySelector('.time-slots-container');
    const template = document.getElementById('timeSlotTemplate');
    const clone = template.content.cloneNode(true);
    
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
    if (timeInput) {
        timeInput.focus();
    }
}

function removeTimeSlot(button) {
    const timeSlot = button.closest('.time-slot');
    const dateBlock = button.closest('.date-block');
    
    // Add fade out animation
    timeSlot.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    timeSlot.style.opacity = '0';
    timeSlot.style.transform = 'translateX(-20px)';
    
    setTimeout(() => {
        timeSlot.remove();
        updateTimeSlotsEmptyState(dateBlock);
        reindexTimeSlots(dateBlock);
    }, 300);
}

function updateEmptyState() {
    const container = document.getElementById('datesContainer');
    const emptyState = document.getElementById('emptyState');
    
    if (container.children.length === 0) {
        emptyState.style.display = 'block';
    } else {
        emptyState.style.display = 'none';
    }
}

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
            const name = input.name;
            if (name.includes('dates[') && name.includes('][slots][')) {
                // Replace the indices
                input.name = name.replace(/dates\[\d+\]\[slots\]\[\d+\]/, `dates[${dateIndex}][slots][${slotIndex}]`);
            }
        });
    });
}

function validateForm() {
    const navireSelect = document.getElementById('navire_id');
    const dateBlocks = document.querySelectorAll('.date-block');
    
    // Check if vessel is selected
    if (!navireSelect.value) {
        alert('Veuillez sélectionner un navire.');
        navireSelect.focus();
        return false;
    }
    
    // Check if at least one date is added
    if (dateBlocks.length === 0) {
        alert('Veuillez ajouter au moins une date.');
        return false;
    }
    
    // Validate each date block
    for (let i = 0; i < dateBlocks.length; i++) {
        const dateBlock = dateBlocks[i];
        const dateInput = dateBlock.querySelector('input[type="date"]');
        const timeSlots = dateBlock.querySelectorAll('.time-slot');
        
        // Check if date is filled
        if (!dateInput.value) {
            alert(`Veuillez renseigner la date pour le bloc ${i + 1}.`);
            dateInput.focus();
            return false;
        }
        
        // Check if at least one time slot exists
        if (timeSlots.length === 0) {
            alert(`Veuillez ajouter au moins un créneau horaire pour la date ${dateInput.value}.`);
            return false;
        }
        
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
            
            if (!titleInput.value.trim()) {
                alert(`Veuillez renseigner le titre pour le créneau ${j + 1} de la date ${dateInput.value}.`);
                titleInput.focus();
                return false;
            }
        }
    }
    
    return true;
}

// Add first date block on page load if none exist
window.addEventListener('load', function() {
    if (document.querySelectorAll('.date-block').length === 0) {
        // Don't add automatically, let user decide
    }
});
</script>

<style>
.form-label {
    color: #495057;
    margin-bottom: 0.5rem;
}

.form-control:focus,
.form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.border-bottom {
    border-color: #dee2e6 !important;
}

.card {
    border-radius: 12px;
}

/* Date block styling */
.date-block {
    transition: all 0.3s ease;
}

.date-block:hover {
    transform: translateY(-2px);
}

/* Time slot styling */
.time-slot {
    transition: all 0.3s ease;
    background: #fafafa;
}

.time-slot:hover {
    background: #f0f8ff;
}

.time-slot:last-child {
    border-bottom: none !important;
}

/* Empty state styling */
.empty-slots {
    background: #f8f9fa;
    margin: 0;
}

#emptyState {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px dashed #ced4da;
}

/* Button animations */
.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

/* Form validation styling */
.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
}

/* Section icons styling */
.border-bottom i {
    font-size: 1.1rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .d-flex.flex-column.flex-md-row {
        flex-direction: column;
    }
    
    .d-flex.flex-column.flex-md-row .btn {
        width: 100%;
    }
    
    .col-md-1 {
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
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.date-block,
.time-slot {
    animation: fadeInUp 0.3s ease;
}
</style>
@endsection
