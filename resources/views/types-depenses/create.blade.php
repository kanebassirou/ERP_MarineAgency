@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('types-depenses.index') }}">Types de dépenses</a>
                    </li>
                    <li class="breadcrumb-item active">Nouveau type</li>
                </ol>
            </nav>
            
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-tag-fill me-2 text-primary"></i>
                Nouveau Type de Dépense
            </h1>
            <p class="text-muted">Créer un nouveau type de dépense pour les notes de frais</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Formulaire principal -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-gear me-2"></i>
                        Configuration du type de dépense
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('types-depenses.store') }}" method="POST">
                        @csrf
                        
                        <!-- Informations de base -->
                        <div class="card mb-4 border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="m-0">
                                    <i class="bi bi-info-circle me-2"></i>Informations Générales
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="nom" class="form-label fw-bold">
                                        <i class="bi bi-tag me-1"></i>Nom du type <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" name="nom" value="{{ old('nom') }}" 
                                           placeholder="Ex: Transport, Hébergement, Restauration..." required>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label fw-bold">
                                        <i class="bi bi-chat-text me-1"></i>Description
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3" 
                                              placeholder="Décrivez ce type de dépense...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Configuration TVA -->
                        <div class="card mb-4 border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="m-0">
                                    <i class="bi bi-percent me-2"></i>Configuration TVA
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="avec_tva_obligatoire" name="avec_tva_obligatoire" value="1"
                                                   {{ old('avec_tva_obligatoire') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold" for="avec_tva_obligatoire">
                                                TVA obligatoire pour ce type
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="taux_tva_defaut" class="form-label fw-bold">Taux TVA par défaut (%)</label>
                                        <input type="number" step="0.01" min="0" max="100" 
                                               class="form-control @error('taux_tva_defaut') is-invalid @enderror" 
                                               id="taux_tva_defaut" name="taux_tva_defaut" 
                                               value="{{ old('taux_tva_defaut', 20) }}">
                                        @error('taux_tva_defaut')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Règles et limites -->
                        <div class="card mb-4 border-danger">
                            <div class="card-header bg-danger text-white">
                                <h6 class="m-0">
                                    <i class="bi bi-shield-exclamation me-2"></i>Règles et Limites
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" 
                                                   id="justificatif_obligatoire" name="justificatif_obligatoire" value="1"
                                                   {{ old('justificatif_obligatoire', true) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold" for="justificatif_obligatoire">
                                                Justificatif obligatoire
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="plafond_montant" class="form-label fw-bold">Plafond de montant (FCFA)</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" min="0" 
                                                   class="form-control @error('plafond_montant') is-invalid @enderror" 
                                                   id="plafond_montant" name="plafond_montant" 
                                                   value="{{ old('plafond_montant') }}"
                                                   placeholder="Laisser vide pour aucune limite">
                                            <span class="input-group-text">FCFA</span>
                                        </div>
                                        @error('plafond_montant')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                   
                                    </div>
                                     <div class="col-md-6">
        <label for="ttc" class="form-label fw-bold">Montant TTC (calculé)</label>
        <div class="input-group">
            <input type="text" id="montant_ttc" class="form-control" readonly>
            <span class="input-group-text">FCFA</span>
        </div>
    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('types-depenses.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-1"></i>
                                Créer le type de dépense
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar d'aide -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-lightbulb me-2"></i>Exemples de types
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-3">
                            <h6 class="text-primary">Types courants :</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-car-front me-1 text-info"></i> Transport</li>
                                <li><i class="bi bi-building me-1 text-info"></i> Hébergement</li>
                                <li><i class="bi bi-cup-hot me-1 text-info"></i> Restauration</li>
                                <li><i class="bi bi-fuel-pump me-1 text-info"></i> Carburant</li>
                                <li><i class="bi bi-telephone me-1 text-info"></i> Télécommunication</li>
                                <li><i class="bi bi-pencil me-1 text-info"></i> Fournitures</li>
                                <li><i class="bi bi-book me-1 text-info"></i> Formation</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-exclamation-triangle me-2"></i>Conseils
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-1"></i>
                                Utilisez des noms clairs et explicites
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-1"></i>
                                Définissez des plafonds pour contrôler les dépenses
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-1"></i>
                                Activez les justificatifs obligatoires pour la transparence
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
    border: 1px solid #e3e6f0;
}

.form-label {
    color: #5a5c69;
    font-weight: 600;
}

.input-group-text {
    background-color: #f8f9fc;
    border-color: #d1d3e2;
    color: #6e707e;
}

.btn {
    font-weight: 600;
}

.text-danger {
    color: #e74a3b !important;
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const plafondInput = document.getElementById("plafond_montant");
    const tvaInput = document.getElementById("taux_tva_defaut");
    const ttcInput = document.getElementById("montant_ttc");

    function calculerTTC() {
        const montantHT = parseFloat(plafondInput.value) || 0;
        const tauxTVA = parseFloat(tvaInput.value) || 0;
        const montantTVA = montantHT * (tauxTVA / 100);
        const montantTTC = montantHT + montantTVA;
        ttcInput.value = montantTTC.toFixed(2);
    }

    plafondInput.addEventListener("input", calculerTTC);
    tvaInput.addEventListener("input", calculerTTC);
});
</script>

@endsection