@extends('layouts.app')

@section('title', 'Modifier un Navire')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-2 text-dark fw-bold">
                        <i class="bi bi-pencil me-2 text-primary"></i>
                        Modifier un Navire
                    </h1>
                    <p class="text-muted mb-0">Modifier les informations du navire</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('navires.fiches.show', $navire) }}" class="btn btn-outline-info">
                        <i class="bi bi-eye me-2"></i>Voir détails
                    </a>
                    <a href="{{ route('navires.fiches.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('navires.fiches.update', $navire) }}" method="POST" id="navireForm">
                @csrf
                @method('PUT')

                <!-- Section 1: Informations Générales -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Informations Générales
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label fw-medium">Nom du Navire <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nom') is-invalid @enderror" 
                                   id="nom" 
                                   name="nom" 
                                   value="{{ old('nom', $navire->nom) }}" 
                                   required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="type" class="form-label fw-medium">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" 
                                    name="type" 
                                    required>
                                <option value="">Sélectionner un type</option>
                                <option value="Cargo" {{ old('type') == 'Cargo' ? 'selected' : '' }}>Cargo</option>
                                <option value="Pétrolier" {{ old('type') == 'Pétrolier' ? 'selected' : '' }}>Pétrolier</option>
                                <option value="Porte-conteneurs" {{ old('type') == 'Porte-conteneurs' ? 'selected' : '' }}>Porte-conteneurs</option>
                                <option value="Vraquier" {{ old('type') == 'Vraquier' ? 'selected' : '' }}>Vraquier</option>
                                <option value="Passagers" {{ old('type') == 'Passagers' ? 'selected' : '' }}>Passagers</option>
                                <option value="Pêche" {{ old('type') == 'Pêche' ? 'selected' : '' }}>Pêche</option>
                                <option value="Autres" {{ old('type') == 'Autres' ? 'selected' : '' }}>Autres</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="port_immatriculation" class="form-label fw-medium">Port d'Immatriculation</label>
                            <input type="text" 
                                   class="form-control @error('port_immatriculation') is-invalid @enderror" 
                                   id="port_immatriculation" 
                                   name="port_immatriculation" 
                                   value="{{ old('port_immatriculation') }}">
                            @error('port_immatriculation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="pavillon" class="form-label fw-medium">Pavillon</label>
                            <select class="form-select @error('pavillon') is-invalid @enderror" 
                                    id="pavillon" 
                                    name="pavillon">
                                <option value="">Sélectionner un pavillon</option>
                                <option value="Sénégal" {{ old('pavillon') == 'Sénégal' ? 'selected' : '' }}>Sénégal</option>
                                <option value="Mauritanie" {{ old('pavillon') == 'Mauritanie' ? 'selected' : '' }}>Mauritanie</option>
                                <option value="Mali" {{ old('pavillon') == 'Mali' ? 'selected' : '' }}>Mali</option>
                                <option value="Guinée" {{ old('pavillon') == 'Guinée' ? 'selected' : '' }}>Guinée</option>
                                <option value="Côte d'Ivoire" {{ old('pavillon') == "Côte d'Ivoire" ? 'selected' : '' }}>Côte d'Ivoire</option>
                                <option value="Ghana" {{ old('pavillon') == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                <option value="Burkina Faso" {{ old('pavillon') == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                                <option value="Niger" {{ old('pavillon') == 'Niger' ? 'selected' : '' }}>Niger</option>
                            </select>
                            @error('pavillon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Identification Technique -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-gear me-2 text-success"></i>
                        Identification Technique
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="indicatif_appel" class="form-label fw-medium">Indicatif d'Appel</label>
                            <input type="text" 
                                   class="form-control @error('indicatif_appel') is-invalid @enderror" 
                                   id="indicatif_appel" 
                                   name="indicatif_appel" 
                                   value="{{ old('indicatif_appel') }}">
                            @error('indicatif_appel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="numero_omi" class="form-label fw-medium">Numéro OMI</label>
                            <input type="text" 
                                   class="form-control @error('numero_omi') is-invalid @enderror" 
                                   id="numero_omi" 
                                   name="numero_omi" 
                                   value="{{ old('numero_omi') }}"
                                   pattern="[0-9]{7}"
                                   title="Le numéro OMI doit contenir 7 chiffres">
                            <div class="form-text">Numéro à 7 chiffres</div>
                            @error('numero_omi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="mmsi" class="form-label fw-medium">MMSI</label>
                            <input type="text" 
                                   class="form-control @error('mmsi') is-invalid @enderror" 
                                   id="mmsi" 
                                   name="mmsi" 
                                   value="{{ old('mmsi') }}"
                                   pattern="[0-9]{9}"
                                   title="Le MMSI doit contenir 9 chiffres">
                            <div class="form-text">Numéro à 9 chiffres</div>
                            @error('mmsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="numero_officiel" class="form-label fw-medium">Numéro Officiel</label>
                            <input type="text" 
                                   class="form-control @error('numero_officiel') is-invalid @enderror" 
                                   id="numero_officiel" 
                                   name="numero_officiel" 
                                   value="{{ old('numero_officiel') }}">
                            @error('numero_officiel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="loa" class="form-label fw-medium">L.O.A (mètres)</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('loa') is-invalid @enderror" 
                                       id="loa" 
                                       name="loa" 
                                       value="{{ old('loa') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">m</span>
                            </div>
                            @error('loa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 3: Informations du Capitaine -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-person me-2 text-info"></i>
                        Informations du Capitaine
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom_capitaine" class="form-label fw-medium">Nom du Capitaine</label>
                            <input type="text" 
                                   class="form-control @error('nom_capitaine') is-invalid @enderror" 
                                   id="nom_capitaine" 
                                   name="nom_capitaine" 
                                   value="{{ old('nom_capitaine') }}">
                            @error('nom_capitaine')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email_capitaine" class="form-label fw-medium">Email</label>
                            <input type="email" 
                                   class="form-control @error('email_capitaine') is-invalid @enderror" 
                                   id="email_capitaine" 
                                   name="email_capitaine" 
                                   value="{{ old('email_capitaine') }}">
                            @error('email_capitaine')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="telephone_capitaine" class="form-label fw-medium">Téléphone</label>
                            <input type="tel" 
                                   class="form-control @error('telephone_capitaine') is-invalid @enderror" 
                                   id="telephone_capitaine" 
                                   name="telephone_capitaine" 
                                   value="{{ old('telephone_capitaine') }}">
                            @error('telephone_capitaine')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 4: Carburants et Fluides -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-fuel-pump me-2 text-warning"></i>
                        Carburants et Fluides
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="soutes" class="form-label fw-medium">Soutes</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('soutes') is-invalid @enderror" 
                                       id="soutes" 
                                       name="soutes" 
                                       value="{{ old('soutes') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">tonnes</span>
                            </div>
                            @error('soutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="fo" class="form-label fw-medium">FO (Fuel Oil)</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('fo') is-invalid @enderror" 
                                       id="fo" 
                                       name="fo" 
                                       value="{{ old('fo') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">tonnes</span>
                            </div>
                            @error('fo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="do" class="form-label fw-medium">DO (Diesel Oil)</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('do') is-invalid @enderror" 
                                       id="do" 
                                       name="do" 
                                       value="{{ old('do') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">tonnes</span>
                            </div>
                            @error('do')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="fw" class="form-label fw-medium">FW (Fresh Water)</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('fw') is-invalid @enderror" 
                                       id="fw" 
                                       name="fw" 
                                       value="{{ old('fw') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">tonnes</span>
                            </div>
                            @error('fw')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 5: Navigation et Cargaison -->
                <div class="mb-5">
                    <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                        <i class="bi bi-boxes me-2 text-danger"></i>
                        Navigation et Cargaison
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="drafts_av" class="form-label fw-medium">Drafts AV (Avant)</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('drafts_av') is-invalid @enderror" 
                                       id="drafts_av" 
                                       name="drafts_av" 
                                       value="{{ old('drafts_av') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">m</span>
                            </div>
                            @error('drafts_av')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="drafts_aft" class="form-label fw-medium">Drafts AFT (Arrière)</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('drafts_aft') is-invalid @enderror" 
                                       id="drafts_aft" 
                                       name="drafts_aft" 
                                       value="{{ old('drafts_aft') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">m</span>
                            </div>
                            @error('drafts_aft')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="cargaison_totale" class="form-label fw-medium">Cargaison Totale à Bord</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('cargaison_totale') is-invalid @enderror" 
                                       id="cargaison_totale" 
                                       name="cargaison_totale" 
                                       value="{{ old('cargaison_totale') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">tonnes</span>
                            </div>
                            @error('cargaison_totale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="cargaison_decharger" class="form-label fw-medium">Cargaison à Décharger selon BL</label>
                            <div class="input-group">
                                <input type="number" 
                                       class="form-control @error('cargaison_decharger') is-invalid @enderror" 
                                       id="cargaison_decharger" 
                                       name="cargaison_decharger" 
                                       value="{{ old('cargaison_decharger') }}"
                                       step="0.1"
                                       min="0">
                                <span class="input-group-text">tonnes</span>
                            </div>
                            @error('cargaison_decharger')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="border-top pt-4 mt-5">
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-end">
                        <a href="" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-2"></i>Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load existing ship data for editing
    loadShipDataForEdit();
    
    // Form validation styling
    const form = document.getElementById('navireForm');
    
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first invalid field
            const firstInvalid = form.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
        }
    });
    
    // Real-time validation for required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
        
        field.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
    });
    
    // Number input validation
    const numberInputs = form.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });
});

function loadShipDataForEdit() {
    // Simulated ship data - this will be replaced with real data from the controller
    const shipData = {
        nom: 'Atlantic Explorer',
        type: 'Cargo',
        port_immatriculation: 'Dakar',
        pavillon: 'Sénégal',
        indicatif_appel: 'ATL001',
        numero_omi: '1234567',
        mmsi: '987654321',
        numero_officiel: 'SN-2025-001',
        loa: '125.5',
        nom_capitaine: 'Capitaine Diallo',
        email_capitaine: 'diallo@atlantic.sn',
        telephone_capitaine: '+221 77 123 45 67',
        soutes: '450',
        fo: '320',
        do: '45',
        fw: '85',
        drafts_av: '8.2',
        drafts_aft: '8.5',
        cargaison_totale: '2500',
        cargaison_decharger: '1800'
    };

    // Populate the form fields with existing data
    document.getElementById('nom').value = shipData.nom;
    document.getElementById('type').value = shipData.type;
    document.getElementById('port_immatriculation').value = shipData.port_immatriculation;
    document.getElementById('pavillon').value = shipData.pavillon;
    document.getElementById('indicatif_appel').value = shipData.indicatif_appel;
    document.getElementById('numero_omi').value = shipData.numero_omi;
    document.getElementById('mmsi').value = shipData.mmsi;
    document.getElementById('numero_officiel').value = shipData.numero_officiel;
    document.getElementById('loa').value = shipData.loa;
    document.getElementById('nom_capitaine').value = shipData.nom_capitaine;
    document.getElementById('email_capitaine').value = shipData.email_capitaine;
    document.getElementById('telephone_capitaine').value = shipData.telephone_capitaine;
    document.getElementById('soutes').value = shipData.soutes;
    document.getElementById('fo').value = shipData.fo;
    document.getElementById('do').value = shipData.do;
    document.getElementById('fw').value = shipData.fw;
    document.getElementById('drafts_av').value = shipData.drafts_av;
    document.getElementById('drafts_aft').value = shipData.drafts_aft;
    document.getElementById('cargaison_totale').value = shipData.cargaison_totale;
    document.getElementById('cargaison_decharger').value = shipData.cargaison_decharger;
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

.input-group-text {
    background-color: #f8f9fa;
    border-color: #ced4da;
    color: #6c757d;
    font-size: 0.875rem;
}

.border-bottom {
    border-color: #dee2e6 !important;
}

.form-text {
    font-size: 0.75rem;
    color: #6c757d;
}

.card {
    border-radius: 12px;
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
}

/* Form validation styling */
.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
}

/* Loading state for submit button */
.btn-primary:disabled {
    opacity: 0.6;
}

/* Highlight edited fields */
.form-control:not(:placeholder-shown) {
    background-color: rgba(13, 110, 253, 0.02);
}

.form-select:not([value=""]) {
    background-color: rgba(13, 110, 253, 0.02);
}
</style>
@endsection
