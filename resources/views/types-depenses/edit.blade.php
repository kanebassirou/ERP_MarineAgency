@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-pencil me-2 text-warning"></i>
                Modifier le Type de Dépense
            </h1>
            <p class="text-muted">Modifiez les informations du type de dépense</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('types-depenses.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Retour à la liste
            </a>
            @if(isset($typeDepense) && $typeDepense->id)
                <a href="{{ route('types-depenses.show', $typeDepense->id) }}" class="btn btn-info">
                    <i class="bi bi-eye me-2"></i>
                    Voir détails
                </a>
            @endif
        </div>
    </div>

    @if(isset($typeDepense))
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h6 class="m-0 font-weight-bold">
                    <i class="bi bi-pencil me-2"></i>
                    Formulaire de Modification
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('types-depenses.update', $typeDepense->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Nom du type de dépense -->
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label fw-bold">
                                <i class="bi bi-tag me-1"></i>
                                Nom du type <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nom') is-invalid @enderror" 
                                   id="nom" 
                                   name="nom" 
                                   value="{{ old('nom', $typeDepense->nom) }}" 
                                   placeholder="Ex: Transport, Hébergement, Repas..."
                                   required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Statut -->
                        <div class="col-md-6 mb-3">
                            <label for="actif" class="form-label fw-bold">
                                <i class="bi bi-toggle-on me-1"></i>
                                Statut
                            </label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="actif" 
                                       name="actif"
                                       {{ old('actif', $typeDepense->actif) ? 'checked' : '' }}>
                                <label class="form-check-label" for="actif">
                                    Type de dépense actif
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Les types inactifs ne peuvent pas être sélectionnés pour de nouvelles dépenses
                            </small>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">
                            <i class="bi bi-text-paragraph me-1"></i>
                            Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="Description détaillée du type de dépense...">{{ old('description', $typeDepense->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Maximum 1000 caractères</small>
                    </div>

                    <div class="row">
                        <!-- TVA Obligatoire -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-white">
                                    <h6 class="mb-0">
                                        <i class="bi bi-percent me-1"></i>
                                        Configuration TVA
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="avec_tva_obligatoire" 
                                               name="avec_tva_obligatoire"
                                               {{ old('avec_tva_obligatoire', $typeDepense->avec_tva_obligatoire) ? 'checked' : '' }}
                                               onchange="toggleTvaFields()">
                                        <label class="form-check-label fw-bold" for="avec_tva_obligatoire">
                                            TVA obligatoire
                                        </label>
                                    </div>

                                    <div id="tva-fields" style="{{ old('avec_tva_obligatoire', $typeDepense->avec_tva_obligatoire) ? '' : 'display: none;' }}">
                                        <label for="taux_tva_defaut" class="form-label">
                                            Taux TVA par défaut (%)
                                        </label>
                                        <input type="number" 
                                               class="form-control @error('taux_tva_defaut') is-invalid @enderror" 
                                               id="taux_tva_defaut" 
                                               name="taux_tva_defaut" 
                                               value="{{ old('taux_tva_defaut', $typeDepense->taux_tva_defaut) }}" 
                                               min="0" 
                                               max="100" 
                                               step="0.01"
                                               placeholder="Ex: 20.00">
                                        @error('taux_tva_defaut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Taux appliqué par défaut (optionnel)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Plafond et Justificatif -->
                        <div class="col-md-6 mb-3">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">
                                        <i class="bi bi-shield-check me-1"></i>
                                        Contrôles et Limites
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Plafond -->
                                    <div class="mb-3">
                                        <label for="plafond_montant" class="form-label">
                                            <i class="bi bi-currency-euro me-1"></i>
                                            Plafond de montant
                                        </label>
                                        <input type="number" 
                                               class="form-control @error('plafond_montant') is-invalid @enderror" 
                                               id="plafond_montant" 
                                               name="plafond_montant" 
                                               value="{{ old('plafond_montant', $typeDepense->plafond_montant) }}" 
                                               min="0" 
                                               step="0.01"
                                               placeholder="Ex: 500.00">
                                        @error('plafond_montant')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            Montant maximum autorisé (optionnel)
                                        </small>
                                    </div>

                                    <!-- Justificatif obligatoire -->
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="justificatif_obligatoire" 
                                               name="justificatif_obligatoire"
                                               {{ old('justificatif_obligatoire', $typeDepense->justificatif_obligatoire) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="justificatif_obligatoire">
                                            <i class="bi bi-paperclip me-1"></i>
                                            Justificatif obligatoire
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Oblige l'utilisateur à joindre un justificatif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations sur l'utilisation -->
                    @if($typeDepense->depenses && $typeDepense->depenses->count() > 0)
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="bi bi-info-circle me-2"></i>
                                Informations d'utilisation
                            </h6>
                            <p class="mb-0">
                                Ce type de dépense est actuellement utilisé dans 
                                <strong>{{ $typeDepense->depenses->count() }}</strong> 
                                dépense(s). Les modifications peuvent affecter les dépenses existantes.
                            </p>
                        </div>
                    @endif

                    <!-- Boutons d'action -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <a href="{{ route('types-depenses.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-lg me-2"></i>
                                        Annuler
                                    </a>
                                </div>
                                <div>
                                    <button type="reset" class="btn btn-outline-warning me-2">
                                        <i class="bi bi-arrow-clockwise me-2"></i>
                                        Réinitialiser
                                    </button>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-check-lg me-2"></i>
                                        Mettre à jour
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="alert alert-danger">
            <h4>Erreur</h4>
            <p>Le type de dépense à modifier n'a pas pu être trouvé.</p>
            <a href="{{ route('types-depenses.index') }}" class="btn btn-primary">
                Retour à la liste
            </a>
        </div>
    @endif
</div>

<script>
function toggleTvaFields() {
    const checkbox = document.getElementById('avec_tva_obligatoire');
    const tvaFields = document.getElementById('tva-fields');
    const tauxInput = document.getElementById('taux_tva_defaut');
    
    if (checkbox.checked) {
        tvaFields.style.display = 'block';
    } else {
        tvaFields.style.display = 'none';
        tauxInput.value = '';
    }
}

// Validation côté client
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const nomInput = document.getElementById('nom');
    const plafondInput = document.getElementById('plafond_montant');
    const tauxTvaInput = document.getElementById('taux_tva_defaut');

    // Validation en temps réel
    nomInput.addEventListener('input', function() {
        if (this.value.length > 255) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
        }
    });

    plafondInput.addEventListener('input', function() {
        if (this.value < 0) {
            this.value = 0;
        }
    });

    tauxTvaInput.addEventListener('input', function() {
        if (this.value < 0) {
            this.value = 0;
        } else if (this.value > 100) {
            this.value = 100;
        }
    });

    // Confirmation avant réinitialisation
    document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
        if (!confirm('Êtes-vous sûr de vouloir réinitialiser le formulaire ?')) {
            e.preventDefault();
        }
    });
});
</script>

<style>
.form-check-input:checked {
    background-color: #ffc107;
    border-color: #ffc107;
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.btn {
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.form-control:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
}

.is-invalid {
    border-color: #dc3545;
}

.is-valid {
    border-color: #28a745;
}

@media (max-width: 768px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .d-flex.justify-content-between > div {
        text-align: center;
    }
}
</style>
@endsection