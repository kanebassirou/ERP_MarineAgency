@extends('layouts.app')

@section('title', 'Modifier l\'Observation')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>
                            Modifier l'Observation/Remarque
                        </h1>
                        <p class="text-muted mb-0">Mettre à jour les informations de l'observation/remarque</p>
                    </div>
                    <div>
                        <a href="{{ route('navires.observations.show', $observation) }}" class="btn btn-outline-info me-2">
                            <i class="bi bi-eye me-2"></i>Voir détails
                        </a>
                        <a href="{{ route('navires.observations.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('navires.observations.update', $observation) }}" method="POST">

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form id="observationsEditForm" action="{{ route('navires.observations.update', $id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Ship Selection -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-ship me-2 text-primary"></i>
                        Navire Concerné
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <label for="ship_id" class="form-label fw-medium">Sélectionner un navire <span class="text-danger">*</span></label>
                            <select class="form-select @error('ship_id') is-invalid @enderror"
                                    id="ship_id"
                                    name="ship_id"
                                    required>
                                <option value="">-- Choisir un navire --</option>
                                <option value="atlantic-explorer" {{ old('ship_id', 'atlantic-explorer') == 'atlantic-explorer' ? 'selected' : '' }}>Atlantic Explorer</option>
                                <option value="sahel-maritime" {{ old('ship_id', 'atlantic-explorer') == 'sahel-maritime' ? 'selected' : '' }}>Sahel Maritime</option>
                                <option value="ocean-spirit" {{ old('ship_id', 'atlantic-explorer') == 'ocean-spirit' ? 'selected' : '' }}>Ocean Spirit</option>
                                <option value="west-africa-cargo" {{ old('ship_id', 'atlantic-explorer') == 'west-africa-cargo' ? 'selected' : '' }}>West Africa Cargo</option>
                                <option value="dakar-express" {{ old('ship_id', 'atlantic-explorer') == 'dakar-express' ? 'selected' : '' }}>Dakar Express</option>
                                <option value="mauritania-star" {{ old('ship_id', 'atlantic-explorer') == 'mauritania-star' ? 'selected' : '' }}>Mauritania Star</option>
                            </select>
                            @error('ship_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="entry_date" class="form-label fw-medium">Date <span class="text-danger">*</span></label>
                            <input type="date"
                                   class="form-control @error('entry_date') is-invalid @enderror"
                                   id="entry_date"
                                   name="entry_date"
                                   value="{{ old('entry_date', '2025-08-27') }}"
                                   required>
                            @error('entry_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Observations Section -->
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="text-dark fw-semibold mb-0">
                            <i class="bi bi-eye me-2 text-success"></i>
                            Observations
                        </h5>
                        <button type="button" class="btn btn-success btn-sm" onclick="addObservation()">
                            <i class="bi bi-plus-circle me-1"></i>Ajouter une observation
                        </button>
                    </div>

                    <!-- Observations Container -->
                    <div id="observationsContainer">
                        <!-- Pre-loaded observations will be added here -->
                    </div>

                    <!-- Empty State for Observations -->
                    <div id="observationsEmptyState" class="text-center py-4 border rounded-3 bg-light" style="display: none;">
                        <i class="bi bi-eye display-4 text-muted"></i>
                        <h6 class="text-muted mb-3">Aucune observation ajoutée</h6>
                        <p class="text-muted small mb-3">Les observations permettent de documenter les événements observés</p>
                        <button type="button" class="btn btn-success" onclick="addObservation()">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter votre première observation
                        </button>
                    </div>
                </div>

                <!-- Operational Remarks Section -->
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="text-dark fw-semibold mb-0">
                            <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
                            Remarques Opérationnelles
                        </h5>
                        <button type="button" class="btn btn-warning btn-sm" onclick="addRemark()">
                            <i class="bi bi-plus-circle me-1"></i>Ajouter une remarque
                        </button>
                    </div>

                    <!-- Remarks Container -->
                    <div id="remarksContainer">
                        <!-- Pre-loaded remarks will be added here -->
                    </div>

                    <!-- Empty State for Remarks -->
                    <div id="remarksEmptyState" class="text-center py-4 border rounded-3 bg-light" style="display: none;">
                        <i class="bi bi-exclamation-triangle display-4 text-muted"></i>
                        <h6 class="text-muted mb-3">Aucune remarque ajoutée</h6>
                        <p class="text-muted small mb-3">Les remarques opérationnelles documentent les incidents et problèmes</p>
                        <button type="button" class="btn btn-warning" onclick="addRemark()">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter votre première remarque
                        </button>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="border-top pt-4 mt-5">
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-between">
                        <div>
                            <!-- Delete Button -->
                            <button type="button" class="btn btn-outline-danger" onclick="confirmDelete({{ $id }})">
                                <i class="bi bi-trash me-2"></i>Supprimer cette entrée
                            </button>
                        </div>
                        <div class="d-flex flex-column flex-md-row gap-3">
                            <a href="{{ route('navires.observations.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title text-danger fw-bold" id="deleteConfirmModalLabel">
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
                <p class="mb-0">Êtes-vous sûr de vouloir supprimer définitivement cette entrée ?</p>
                <p class="text-muted small mb-0">Toutes les observations et remarques associées seront perdues.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Annuler
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
>>>>>>> rh-paie
                    @csrf
                    @method('PUT')

                    <!-- Ship Selection -->
                    <div class="mb-5">
                        <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                            <i class="bi bi-ship me-2 text-primary"></i>
                            Navire Concerné
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="navire_id" class="form-label fw-medium">Sélectionner un navire <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('navire_id') is-invalid @enderror" id="navire_id"
                                    name="navire_id" required>
                                    <option value="">-- Choisir un navire --</option>
                                    @foreach ($navires as $navire)
                                        <option value="{{ $navire->id }}"
                                            {{ old('navire_id', $observation->navire_id) == $navire->id ? 'selected' : '' }}>
                                            {{ $navire->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('navire_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="entry_date" class="form-label fw-medium">Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('entry_date') is-invalid @enderror"
                                    id="entry_date" name="entry_date"
                                    value="{{ old('entry_date', $observation->entry_date->format('Y-m-d')) }}" required>
                                @error('entry_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Observation/Remark Entry -->
                    <div class="mb-5">
                        <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                            <i class="bi bi-journal-text me-2 text-info"></i>
                            Modifier l'Observation/Remarque
                        </h5>

                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="type" class="form-label fw-medium">Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type"
                                    name="type" required>
                                    <option value="">-- Choisir un type --</option>
                                    @foreach ($types as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('type', $observation->type) == $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="time" class="form-label fw-medium">Heure <span
                                        class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('time') is-invalid @enderror"
                                    id="time" name="time" value="{{ old('time', $observation->time) }}" required>
                                @error('time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="title" class="form-label fw-medium">Titre <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $observation->title) }}"
                                    placeholder="Ex: Inspection de routine, Grue N2 indisponible..." required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label fw-medium">Description détaillée <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="4" placeholder="Décrivez l'observation ou la remarque en détail..." required>{{ old('description', $observation->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">Maximum 2000 caractères</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Operational Remarks Section -->
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h5 class="text-dark fw-semibold mb-0">
                                <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
                                Remarques Opérationnelles
                            </h5>
                            <button type="button" class="btn btn-warning btn-sm" onclick="addRemark()">
                                <i class="bi bi-plus-circle me-1"></i>Ajouter une remarque
                            </button>
                        </div>

                        <!-- Remarks Container -->
                        <div id="remarksContainer">
                            <!-- Pre-loaded remarks will be added here -->
                        </div>

                        <!-- Empty State for Remarks -->
                        <div id="remarksEmptyState" class="text-center py-4 border rounded-3 bg-light">
                            <i class="bi bi-exclamation-triangle display-4 text-muted"></i>
                            <h6 class="text-muted mb-3">Aucune remarque ajoutée</h6>
                            <p class="text-muted small mb-3">Les remarques opérationnelles documentent les incidents et problèmes</p>
                            <button type="button" class="btn btn-warning" onclick="addRemark()">
                                <i class="bi bi-plus-circle me-2"></i>Ajouter votre première remarque
                            </button>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="border-top pt-4 mt-5">
                        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between">
                            <div>
                                <!-- Delete Button -->
                                <button type="button" class="btn btn-outline-danger" onclick="confirmDelete({{ $observation->id }})">
                                    <i class="bi bi-trash me-2"></i>Supprimer cette observation
                                </button>
                            </div>
                            <div class="d-flex flex-column flex-md-row gap-3">
                                <a href="{{ route('navires.observations.show', $observation) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-2"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-circle me-2"></i>Mettre à jour
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title text-danger fw-bold" id="deleteConfirmModalLabel">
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
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label fw-medium">Heure</label>
                        <input type="time" class="form-control" name="observations[INDEX][time]" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Titre de l'observation</label>
                        <input type="text" class="form-control" name="observations[INDEX][title]"
                               placeholder="Ex: Inspection de routine" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Description détaillée</label>
                        <textarea class="form-control" name="observations[INDEX][description]" rows="3"
                                  placeholder="Décrire l'observation en détail..." required></textarea>

                    </div>
                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer définitivement cette entrée ?</p>
                    <p class="text-muted small mb-0">Toutes les observations et remarques associées seront perdues.</p>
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

    <!-- Observation Template (Hidden) -->
    <template id="observationTemplate">
        <div class="observation-entry mb-3">
            <div class="card border-start border-4 border-success">
                <div class="card-header bg-success bg-opacity-10 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold text-success">
                            <i class="bi bi-eye me-2"></i>Observation #<span class="observation-number"></span>
                        </h6>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeEntry(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label fw-medium">Heure</label>
                            <input type="time" class="form-control" name="observations[INDEX][time]" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Titre de l'observation</label>
                            <input type="text" class="form-control" name="observations[INDEX][title]"
                                placeholder="Ex: Inspection de routine" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Description détaillée</label>
                            <textarea class="form-control" name="observations[INDEX][description]" rows="3"
                                placeholder="Décrire l'observation en détail..." required></textarea>
                        </div>

            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label fw-medium">Heure</label>
                        <input type="time" class="form-control" name="remarks[INDEX][time]" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Titre de la remarque</label>
                        <input type="text" class="form-control" name="remarks[INDEX][title]"
                               placeholder="Ex: Grue N2 indisponible" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Description détaillée</label>
                        <textarea class="form-control" name="remarks[INDEX][description]" rows="3"
                                  placeholder="Ex: Grue N2 indisponible: câble cassé depuis 02:05..." required></textarea>

                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Remark Template (Hidden) -->
    <template id="remarkTemplate">
        <div class="remark-entry mb-3">
            <div class="card border-start border-4 border-warning">
                <div class="card-header bg-warning bg-opacity-10 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-semibold text-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>Remarque Opérationnelle #<span
                                class="remark-number"></span>
                        </h6>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeEntry(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label fw-medium">Heure</label>
                            <input type="time" class="form-control" name="remarks[INDEX][time]" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Titre de la remarque</label>
                            <input type="text" class="form-control" name="remarks[INDEX][title]"
                                placeholder="Ex: Grue N2 indisponible" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Description détaillée</label>
                            <textarea class="form-control" name="remarks[INDEX][description]" rows="3"
                                placeholder="Ex: Grue N2 indisponible: câble cassé depuis 02:05..." required></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>


    <script>
        let observationCounter = 0;
        let remarkCounter = 0;

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize empty states
            updateEmptyStates();
        });

        // Add new observation
        function addObservation() {
            const container = document.getElementById('observationsContainer');
            const template = document.getElementById('observationTemplate');
            const clone = template.content.cloneNode(true);

            // Replace INDEX with actual counter
            const html = clone.querySelector('.observation-entry').outerHTML.replace(/INDEX/g, observationCounter);

            // Create temporary container
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;

            // Update observation number
            const numberSpan = tempDiv.querySelector('.observation-number');
            numberSpan.textContent = observationCounter + 1;

            container.appendChild(tempDiv.firstElementChild);

            observationCounter++;
            updateEmptyStates();
        }

        // Add new remark
        function addRemark() {
            const container = document.getElementById('remarksContainer');
            const template = document.getElementById('remarkTemplate');
            const clone = template.content.cloneNode(true);

            // Replace INDEX with actual counter
            const html = clone.querySelector('.remark-entry').outerHTML.replace(/INDEX/g, remarkCounter);

            // Create temporary container
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;

            // Update remark number
            const numberSpan = tempDiv.querySelector('.remark-number');
            numberSpan.textContent = remarkCounter + 1;

            container.appendChild(tempDiv.firstElementChild);

            remarkCounter++;
            updateEmptyStates();
        }

        // Remove entry (observation or remark)
        function removeEntry(button) {
            const entry = button.closest('.observation-entry, .remark-entry');

            // Add fade out animation
            entry.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            entry.style.opacity = '0';
            entry.style.transform = 'translateY(-20px)';

            setTimeout(() => {
                entry.remove();
                reindexEntries();
                updateEmptyStates();
            }, 300);
        }

        // Reindex entries after removal
        function reindexEntries() {
            // Reindex observations
            const observations = document.querySelectorAll('.observation-entry');
            observations.forEach((entry, index) => {
                const numberSpan = entry.querySelector('.observation-number');
                numberSpan.textContent = index + 1;

                // Update form field names
                const inputs = entry.querySelectorAll('input, textarea');
                inputs.forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace(/\[\d+\]/, `[${index}]`);
                    }
                });
            });

            // Reindex remarks
            const remarks = document.querySelectorAll('.remark-entry');
            remarks.forEach((entry, index) => {
                const numberSpan = entry.querySelector('.remark-number');
                numberSpan.textContent = index + 1;

                // Update form field names
                const inputs = entry.querySelectorAll('input, textarea');
                inputs.forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace(/\[\d+\]/, `[${index}]`);
                    }
                });
            });

            observationCounter = observations.length;
            remarkCounter = remarks.length;
        }

        // Update empty states visibility
        function updateEmptyStates() {
            const observationsContainer = document.getElementById('observationsContainer');
            const observationsEmptyState = document.getElementById('observationsEmptyState');
            const remarksContainer = document.getElementById('remarksContainer');
            const remarksEmptyState = document.getElementById('remarksEmptyState');

            // Check if containers exist before trying to access them
            if (observationsContainer && observationsEmptyState) {
                // Observations empty state
                if (observationsContainer.children.length === 0) {
                    observationsEmptyState.style.display = 'block';
                } else {
                    observationsEmptyState.style.display = 'none';
                }
            }

            if (remarksContainer && remarksEmptyState) {
                // Remarks empty state
                if (remarksContainer.children.length === 0) {
                    remarksEmptyState.style.display = 'block';
                } else {
                    remarksEmptyState.style.display = 'none';
                }
            }

document.addEventListener('DOMContentLoaded', function() {
    // Load existing data for editing
    loadExistingData();

    // Form submission handling
    const form = document.getElementById('observationsEditForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            // Collect form data
            const formData = collectFormData();

            // Log to console for testing (replace with actual submission later)
            console.log('Updated Form Data:', formData);
            console.log('JSON Format:', JSON.stringify(formData, null, 2));

            // Show success message
            alert('Modifications sauvegardées avec succès! Vérifiez la console pour voir les données mises à jour.');

            // In real implementation, submit the form:
            // this.submit();
        }
    });
});

// Load existing data for editing (dummy data for demonstration)
function loadExistingData() {
    // Sample existing data based on ID
    const existingData = {
        ship_id: 'atlantic-explorer',
        entry_date: '2025-08-27',
        observations: [
            {
                time: '14:00',
                title: 'Inspection de routine',
                description: 'Inspection des équipements de sécurité et vérification de la cargaison terminée avec succès'
            }
        ],
        remarks: [
            {
                time: '02:05',
                title: 'Grue N2 indisponible',
                description: 'Grue N2 indisponible: câble cassé depuis 02:05 et réparé le 21/06/2025 à 00:45'
            },
            {
                time: '08:30',
                title: 'Retard événement imprévu',
                description: 'Retard dû à un événement imprévu: MENACE SÉCURITAIRE'
            }
        ]
    };

    // Set form values
    document.getElementById('ship_id').value = existingData.ship_id;
    document.getElementById('entry_date').value = existingData.entry_date;

    // Load observations
    existingData.observations.forEach(obsData => {
        addObservation();
        const lastObs = document.querySelector('#observationsContainer .observation-entry:last-child');
        lastObs.querySelector('input[type="time"]').value = obsData.time;
        lastObs.querySelector('input[type="text"]').value = obsData.title;
        lastObs.querySelector('textarea').value = obsData.description;
    });

    // Load remarks
    existingData.remarks.forEach(remData => {
        addRemark();
        const lastRem = document.querySelector('#remarksContainer .remark-entry:last-child');
        lastRem.querySelector('input[type="time"]').value = remData.time;
        lastRem.querySelector('input[type="text"]').value = remData.title;
        lastRem.querySelector('textarea').value = remData.description;
    });

    updateEmptyStates();
}

// Add new observation
function addObservation() {
    const container = document.getElementById('observationsContainer');
    const template = document.getElementById('observationTemplate');
    const clone = template.content.cloneNode(true);

    // Replace INDEX with actual counter
    const html = clone.querySelector('.observation-entry').outerHTML.replace(/INDEX/g, observationCounter);

    // Create temporary container
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    // Update observation number
    const numberSpan = tempDiv.querySelector('.observation-number');
    numberSpan.textContent = observationCounter + 1;

    container.appendChild(tempDiv.firstElementChild);

    observationCounter++;
    updateEmptyStates();
}

// Add new remark
function addRemark() {
    const container = document.getElementById('remarksContainer');
    const template = document.getElementById('remarkTemplate');
    const clone = template.content.cloneNode(true);

    // Replace INDEX with actual counter
    const html = clone.querySelector('.remark-entry').outerHTML.replace(/INDEX/g, remarkCounter);

    // Create temporary container
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = html;

    // Update remark number
    const numberSpan = tempDiv.querySelector('.remark-number');
    numberSpan.textContent = remarkCounter + 1;

    container.appendChild(tempDiv.firstElementChild);

    remarkCounter++;
    updateEmptyStates();
}

// Remove entry (observation or remark)
function removeEntry(button) {
    const entry = button.closest('.observation-entry, .remark-entry');

    // Add fade out animation
    entry.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    entry.style.opacity = '0';
    entry.style.transform = 'translateY(-20px)';

    setTimeout(() => {
        entry.remove();
        reindexEntries();
        updateEmptyStates();
    }, 300);
}

// Update empty states visibility
function updateEmptyStates() {
    const observationsContainer = document.getElementById('observationsContainer');
    const observationsEmptyState = document.getElementById('observationsEmptyState');
    const remarksContainer = document.getElementById('remarksContainer');
    const remarksEmptyState = document.getElementById('remarksEmptyState');

    // Observations empty state
    if (observationsContainer.children.length === 0) {
        observationsEmptyState.style.display = 'block';
    } else {
        observationsEmptyState.style.display = 'none';
    }

    // Remarks empty state
    if (remarksContainer.children.length === 0) {
        remarksEmptyState.style.display = 'block';
    } else {
        remarksEmptyState.style.display = 'none';
    }
}

// Reindex all entries after removal
function reindexEntries() {
    // Reindex observations
    const observations = document.querySelectorAll('.observation-entry');
    observations.forEach((entry, index) => {
        // Update form field names
        const inputs = entry.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name.includes('observations[')) {
                input.name = input.name.replace(/observations\[\d+\]/, `observations[${index}]`);
            }
        });

        // Update display number
        const numberSpan = entry.querySelector('.observation-number');
        if (numberSpan) {
            numberSpan.textContent = index + 1;
        }
    });

    // Reindex remarks
    const remarks = document.querySelectorAll('.remark-entry');
    remarks.forEach((entry, index) => {
        // Update form field names
        const inputs = entry.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (input.name.includes('remarks[')) {
                input.name = input.name.replace(/remarks\[\d+\]/, `remarks[${index}]`);
            }
        });

        // Update display number
        const numberSpan = entry.querySelector('.remark-number');
        if (numberSpan) {
            numberSpan.textContent = index + 1;

        }


        // Confirm delete
        function confirmDelete(id) {
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = `{{ route('navires.observations.destroy', '') }}/${id}`;

            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modal.show();
        }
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

// Validate form
function validateForm() {
    const shipSelect = document.getElementById('ship_id');
    const dateInput = document.getElementById('entry_date');
    const observations = document.querySelectorAll('.observation-entry');
    const remarks = document.querySelectorAll('.remark-entry');

    // check ship selection
    if (!shipSelect.value) {
        alert('Veuillez sélectionner un navire.');
        shipSelect.focus();
        return false;
    }

    // check date
    if (!dateInput.value) {
        alert('Veuillez sélectionner une date.');
        dateInput.focus();
        return false;
    }

    // check that at least one observation or remark exists
    if (observations.length === 0 && remarks.length === 0) {
        alert('Veuillez conserver au moins une observation ou une remarque.');
        return false;
    }

    // Validate observations
    for (let i = 0; i < observations.length; i++) {
        const entry = observations[i];
        const time = entry.querySelector('input[type="time"]').value;
        const title = entry.querySelector('input[type="text"]').value.trim();
        const description = entry.querySelector('textarea').value.trim();

        if (!time || !title || !description) {
            alert(`Veuillez remplir tous les champs de l'observation ${i + 1}.`);
            return false;
        }
    }

    // Validate remarks
    for (let i = 0; i < remarks.length; i++) {
        const entry = remarks[i];
        const time = entry.querySelector('input[type="time"]').value;
        const title = entry.querySelector('input[type="text"]').value.trim();
        const description = entry.querySelector('textarea').value.trim();

        if (!time || !title || !description) {
            alert(`Veuillez remplir tous les champs de la remarque ${i + 1}.`);
            return false;
        }
    }

    return true;
}

// Collect form data for submission
function collectFormData() {
    const shipId = document.getElementById('ship_id').value;
    const entryDate = document.getElementById('entry_date').value;

    const observations = [];
    const remarks = [];

    // Collect observations
    document.querySelectorAll('.observation-entry').forEach((entry, index) => {
        const time = entry.querySelector('input[type="time"]').value;
        const title = entry.querySelector('input[type="text"]').value;
        const description = entry.querySelector('textarea').value;

        observations.push({
            time: time,
            title: title,
            description: description
        });
    });

    // Collect remarks
    document.querySelectorAll('.remark-entry').forEach((entry, index) => {
        const time = entry.querySelector('input[type="time"]').value;
        const title = entry.querySelector('input[type="text"]').value;
        const description = entry.querySelector('textarea').value;

        remarks.push({
            time: time,
            title: title,
            description: description
        });
    });

    return {
        id: {{ $id }},
        ship_id: shipId,
        entry_date: entryDate,
        observations: observations,
        remarks: remarks,
        total_entries: observations.length + remarks.length
    };
}

// Confirm delete
function confirmDelete(id) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `{{ route('navires.observations.destroy', '') }}/${id}`;

    const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    modal.show();
}
</script>


        .card {
            border-radius: 12px;
        }

        /* Entry styling - warning theme for edit */
        .observation-entry,
        .remark-entry {
            transition: all 0.3s ease;
        }

        .observation-entry:hover,
        .remark-entry:hover {
            transform: translateY(-2px);
        }

        /* Empty state styling */
        .text-center {
            background: #f8f9fa;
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

        /* Modal styling */
        .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        /* Delete button styling */
        .btn-outline-danger:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .d-flex.flex-column.flex-md-row {
                flex-direction: column;
            }

            .d-flex.flex-column.flex-md-row .btn {
                width: 100%;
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

/* Responsive adjustments */
@media (max-width: 768px) {
    .d-flex.flex-column.flex-md-row {
        flex-direction: column;
    }

    .d-flex.flex-column.flex-md-row .btn {
        width: 100%;
    }
}


        .observation-entry,
        .remark-entry {
            animation: fadeInUp 0.3s ease;
        }
    </style>
@endsection
