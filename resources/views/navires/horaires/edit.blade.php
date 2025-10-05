@extends('layouts.app')

@section('title', 'Modifier Fiche Horaire')

@section('content')
    <div class="container-fluid py-2">
        <!-- Compact Header Section -->
        <div class="row mb-2">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h4 mb-1 text-dark fw-bold">
                            <i class="bi bi-pencil-square me-1 text-primary"></i>
                            Modifier Fiche Horaire
                        </h1>
                        <p class="text-muted mb-0 small">
                            Modification du créneau {{ $horaire->formatted_date_time }} - {{ $horaire->navire->nom }}
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3">
                <form action="{{ route('navires.horaires.update', $horaire) }}" method="POST" id="editHoraireForm">
                    @csrf
                    @method('PUT')

                    <!-- Navigation breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('navires.horaires.index') }}">Horaires</a></li>
                            <li class="breadcrumb-item active">Modifier</li>
                        </ol>
                    </nav>

                    <!-- Ship and Basic Info -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="navire_id" class="form-label small fw-medium mb-1">
                                Navire <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm @error('navire_id') is-invalid @enderror"
                                id="navire_id" name="navire_id" required>
                                <option value="">-- Choisir un navire --</option>
                                @foreach ($navires as $navire)
                                    <option value="{{ $navire->id }}"
                                        {{ old('navire_id', $horaire->navire_id) == $navire->id ? 'selected' : '' }}>
                                        {{ $navire->nom }} ({{ $navire->type }})
                                    </option>
                                @endforeach
                            </select>
                            @error('navire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label small fw-medium mb-1">
                                Statut <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm @error('status') is-invalid @enderror" id="status"
                                name="status" required>
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}"
                                        {{ old('status', $horaire->status) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Date and Time -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="date" class="form-label small fw-medium mb-1">
                                Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control form-control-sm @error('date') is-invalid @enderror"
                                id="date" name="date"
                                value="{{ old('date', $horaire->date instanceof \Carbon\Carbon ? $horaire->date->format('Y-m-d') : $horaire->date) }}"
                                required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="time" class="form-label small fw-medium mb-1">
                                Heure <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control form-control-sm @error('time') is-invalid @enderror"
                                id="time" name="time" value="{{ old('time', $horaire->time) }}" required>
                            @error('time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- <div class="col-md-4">
                            <label for="estimated_duration" class="form-label small fw-medium mb-1">
                                Durée estimée (heures)
                            </label>
                            <input type="number" step="0.25" min="0" max="24"
                                class="form-control form-control-sm @error('estimated_duration') is-invalid @enderror"
                                id="estimated_duration" name="estimated_duration"
                                value="{{ old('estimated_duration', $horaire->estimated_duration) }}"
                                placeholder="Ex: 2.5">
                            @error('estimated_duration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}
                    </div>

                    <!-- Operation Type and Location -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="type" class="form-label small fw-medium mb-1">
                                Type d'opération <span class="text-danger">*</span>
                            </label>
                            <select class="form-select form-select-sm @error('type') is-invalid @enderror" id="type"
                                name="type" required>
                                <option value="">-- Choisir le type --</option>
                                @foreach ($operationTypes as $key => $label)
                                    <option value="{{ $key }}"
                                        {{ old('type', $horaire->type) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- <div class="col-md-6">
                            <label for="location" class="form-label small fw-medium mb-1">
                                Lieu de l'opération
                            </label>
                            <input type="text"
                                class="form-control form-control-sm @error('location') is-invalid @enderror" id="location"
                                name="location" value="{{ old('location', $horaire->location) }}"
                                placeholder="Ex: Quai n°5, Terminal conteneurs">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label small fw-medium mb-1">
                            Description <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control form-control-sm @error('description') is-invalid @enderror" id="description"
                            name="description" rows="3" required placeholder="Décrivez les détails de l'opération...">{{ old('description', $horaire->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <!-- Form Actions -->
                    <div class="border-top pt-3">
                        <div class="d-flex gap-2 justify-content-between">
                            <div>
                                <!-- Delete button -->
                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                    <i class="bi bi-trash me-1"></i>Supprimer
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-x-circle me-1"></i>Annuler
                                </a>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-check-circle me-1"></i>Mettre à jour
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Current Schedule Info Card -->
        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Informations du créneau
                </h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-3 small">
                    <div class="col-md-3">
                        <strong>Créé le:</strong><br>
                        <span class="text-muted">{{ $horaire->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>Modifié le:</strong><br>
                        <span class="text-muted">{{ $horaire->updated_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    <div class="col-md-3">
                        <strong>Statut actuel:</strong><br>
                        <span
                            class="badge bg-{{ $horaire->status === 'completed'
                                ? 'success'
                                : ($horaire->status === 'in_progress'
                                    ? 'primary'
                                    : ($horaire->status === 'cancelled'
                                        ? 'danger'
                                        : 'secondary')) }}">
                            {{ $horaire->formatted_status }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <strong>Dans le passé:</strong><br>
                        <span class="text-muted">{{ $horaire->isPast() ? 'Oui' : 'Non' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer ce créneau horaire ?</p>
                    <div class="alert alert-warning">
                        <strong>Navire:</strong> {{ $horaire->navire->nom }}<br>
                        <strong>Date:</strong> {{ \Carbon\Carbon::parse($horaire->date)->format('d/m/Y') }}<br>
                        <strong>Heure:</strong> {{ $horaire->time }}<br>
                        <strong>Opération:</strong> {{ $horaire->formatted_type }}
                    </div>
                    <p class="text-danger small">
                        <i class="bi bi-info-circle me-1"></i>
                        Cette action est irréversible.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Annuler
                    </button>
                    <form action="{{ route('navires.horaires.destroy', $horaire) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const form = document.getElementById('editHoraireForm');

            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                }
            });

            // Auto-save draft functionality
            let autoSaveTimer;

            function autoSave() {
                clearTimeout(autoSaveTimer);
                autoSaveTimer = setTimeout(() => {
                    const formData = new FormData(form);
                    localStorage.setItem('horaire_edit_draft_{{ $horaire->id }}', JSON.stringify(Object
                        .fromEntries(formData)));
                    console.log('Brouillon sauvegardé automatiquement');
                }, 2000);
            }

            // Attach auto-save to form inputs
            form.addEventListener('input', autoSave);
            form.addEventListener('change', autoSave);

            // Load draft if available
            const draft = localStorage.getItem('horaire_edit_draft_{{ $horaire->id }}');
            if (draft) {
                try {
                    const draftData = JSON.parse(draft);
                    const confirmRestore = confirm(
                        'Un brouillon non sauvegardé a été trouvé. Voulez-vous le restaurer ?');

                    if (confirmRestore) {
                        Object.entries(draftData).forEach(([key, value]) => {
                            const element = form.querySelector(`[name="${key}"]`);
                            if (element) {
                                element.value = value;
                            }
                        });
                    }
                } catch (e) {
                    console.error('Erreur lors de la restauration du brouillon:', e);
                }
            }

            // Clear draft on successful submit
            form.addEventListener('submit', function() {
                if (validateForm()) {
                    localStorage.removeItem('horaire_edit_draft_{{ $horaire->id }}');
                }
            });
        });

        function validateForm() {
            const requiredFields = ['navire_id', 'date', 'time', 'type', 'description', 'status'];

            for (const fieldName of requiredFields) {
                const field = document.querySelector(`[name="${fieldName}"]`);
                if (!field.value.trim()) {
                    field.focus();
                    alert(
                        `Veuillez renseigner le champ: ${field.previousElementSibling.textContent.replace('*', '').trim()}`
                    );
                    return false;
                }
            }

            // Validate date is not in the past for new schedules
            const dateField = document.querySelector('[name="date"]');
            const timeField = document.querySelector('[name="time"]');
            const statusField = document.querySelector('[name="status"]');

            // if (statusField.value === 'planned') {
            //     const selectedDateTime = new Date(dateField.value + 'T' + timeField.value);
            //     const now = new Date();

            //     if (selectedDateTime < now) {
            //         alert('Une opération planifiée ne peut pas être programmée dans le passé.');
            //         dateField.focus();
            //         return false;
            //     }
            // }

            return true;
        }

        // Auto-update status badge color based on selection
        document.addEventListener('change', function(e) {
            if (e.target.name === 'status') {
                const statusSelect = e.target;
                const statusValue = statusSelect.value;

                // Update any status display elements
                const statusBadges = document.querySelectorAll('.status-badge');
                statusBadges.forEach(badge => {
                    badge.className = 'badge status-badge bg-' + getStatusClass(statusValue);
                    badge.textContent = statusSelect.options[statusSelect.selectedIndex].text;
                });
            }
        });

        function getStatusClass(status) {
            switch (status) {
                case 'completed':
                    return 'success';
                case 'in_progress':
                    return 'primary';
                case 'cancelled':
                    return 'danger';
                default:
                    return 'secondary';
            }
        }
    </script>

    <style>
        /* Form styling enhancements */
        .form-control-sm,
        .form-select-sm {
            font-size: 0.85rem;
            padding: 0.375rem 0.75rem;
        }

        .form-label.small {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.25rem;
        }

        .card {
            border-radius: 0.5rem;
        }

        .badge {
            font-size: 0.75rem;
        }

        /* Status badge styling */
        .status-badge {
            transition: all 0.3s ease;
        }

        /* Modal enhancements */
        .modal-header {
            border-bottom: 1px solid #dee2e6;
            padding: 1rem 1.25rem;
        }

        .modal-footer {
            border-top: 1px solid #dee2e6;
            padding: 1rem 1.25rem;
        }

        /* Breadcrumb styling */
        .breadcrumb {
            font-size: 0.875rem;
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #6c757d;
        }

        /* Alert enhancements */
        .alert {
            border-radius: 0.375rem;
            font-size: 0.875rem;
        }

        /* Animation for form changes */
        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            transition: all 0.15s ease-in-out;
        }

        .btn {
            transition: all 0.15s ease-in-out;
        }

        .btn:hover {
            transform: translateY(-1px);
        }
    </style>
@endsection
