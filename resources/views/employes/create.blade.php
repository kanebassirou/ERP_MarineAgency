@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- En-tête -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('employes.index') }}">Employés</a>
                    </li>
                    <li class="breadcrumb-item active">Nouvel employé</li>
                </ol>
            </nav>
            
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-person-plus me-2 text-primary"></i>
                Nouvel Employé
            </h1>
            <p class="text-muted">Ajouter un nouvel employé au système</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Formulaire principal -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-person-vcard me-2"></i>
                        Informations de l'employé
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('employes.store') }}" method="POST">
                        @csrf
                        
                        <!-- Informations personnelles -->
                        <div class="card mb-4 border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="m-0">
                                    <i class="bi bi-person me-2"></i>Informations Personnelles
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="numero_employe" class="form-label fw-bold">
                                            <i class="bi bi-hash me-1"></i>Numéro Employé
                                        </label>
                                        <input type="text" class="form-control bg-light" id="numero_employe" 
                                               value="{{ $numeroEmploye }}" readonly>
                                        <small class="text-muted">Généré automatiquement</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date_embauche" class="form-label fw-bold">
                                            <i class="bi bi-calendar me-1"></i>Date d'embauche
                                        </label>
                                        <input type="date" class="form-control @error('date_embauche') is-invalid @enderror" 
                                               id="date_embauche" name="date_embauche" value="{{ old('date_embauche') }}">
                                        @error('date_embauche')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nom" class="form-label fw-bold">
                                            <i class="bi bi-person me-1"></i>Nom <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                               id="nom" name="nom" value="{{ old('nom') }}" required>
                                        @error('nom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="prenom" class="form-label fw-bold">
                                            <i class="bi bi-person me-1"></i>Prénom <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                               id="prenom" name="prenom" value="{{ old('prenom') }}" required>
                                        @error('prenom')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label fw-bold">
                                            <i class="bi bi-envelope me-1"></i>Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="telephone" class="form-label fw-bold">
                                            <i class="bi bi-telephone me-1"></i>Téléphone
                                        </label>
                                        <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                               id="telephone" name="telephone" value="{{ old('telephone') }}">
                                        @error('telephone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations professionnelles -->
                        <div class="card mb-4 border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="m-0">
                                    <i class="bi bi-briefcase me-2"></i>Informations Professionnelles
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="poste" class="form-label fw-bold">
                                            <i class="bi bi-award me-1"></i>Poste
                                        </label>
                                        <input type="text" class="form-control @error('poste') is-invalid @enderror" 
                                               id="poste" name="poste" value="{{ old('poste') }}"
                                               placeholder="Ex: Développeur, Manager, Comptable...">
                                        @error('poste')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="departement" class="form-label fw-bold">
                                            <i class="bi bi-building me-1"></i>Département
                                        </label>
                                        <select class="form-select @error('departement') is-invalid @enderror" 
                                                id="departement" name="departement">
                                            <option value="">Sélectionner un département</option>
                                            <option value="Direction" {{ old('departement') == 'Direction' ? 'selected' : '' }}>Direction</option>
                                            <option value="Ressources Humaines" {{ old('departement') == 'Ressources Humaines' ? 'selected' : '' }}>Ressources Humaines</option>
                                            <option value="Comptabilité" {{ old('departement') == 'Comptabilité' ? 'selected' : '' }}>Comptabilité</option>
                                            <option value="Commercial" {{ old('departement') == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                            <option value="Technique" {{ old('departement') == 'Technique' ? 'selected' : '' }}>Technique</option>
                                            <option value="Logistique" {{ old('departement') == 'Logistique' ? 'selected' : '' }}>Logistique</option>
                                            <option value="Marketing" {{ old('departement') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                            <option value="Autre" {{ old('departement') == 'Autre' ? 'selected' : '' }}>Autre</option>
                                        </select>
                                        @error('departement')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="salaire" class="form-label fw-bold">
                                            <i class="bi bi-currency-euro me-1"></i>Salaire (optionnel)
                                        </label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" min="0" 
                                                   class="form-control @error('salaire') is-invalid @enderror" 
                                                   id="salaire" name="salaire" value="{{ old('salaire') }}">
                                            <span class="input-group-text">€</span>
                                        </div>
                                        @error('salaire')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Information confidentielle pour la gestion RH</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employes.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-save me-1"></i>
                                Enregistrer l'employé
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
                        <i class="bi bi-lightbulb me-2"></i>Informations importantes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">
                            <i class="bi bi-info-circle me-1"></i>Champs obligatoires
                        </h6>
                        <ul class="list-unstyled small">
                            <li class="mb-2">
                                <i class="bi bi-dot text-muted"></i>
                                Nom et prénom sont requis
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-dot text-muted"></i>
                                L'email doit être unique
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-dot text-muted"></i>
                                Le numéro d'employé est généré automatiquement
                            </li>
                        </ul>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-shield-check me-2"></i>
                        <strong>Confidentialité</strong><br>
                        <small>Les informations salariales sont confidentielles et ne sont visibles que par les RH et la direction.</small>
                    </div>
                </div>
            </div>

            <!-- Départements disponibles -->
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-building me-2"></i>Départements
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small">
                        <div class="mb-2">
                            <span class="badge bg-primary me-2">Direction</span>
                            <small class="text-muted">Management général</small>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-success me-2">Commercial</span>
                            <small class="text-muted">Ventes et relations clients</small>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-info me-2">Technique</span>
                            <small class="text-muted">Développement et IT</small>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-warning me-2">Comptabilité</span>
                            <small class="text-muted">Gestion financière</small>
                        </div>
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

.border-info {
    border-color: #36b9cc !important;
}

.border-success {
    border-color: #1cc88a !important;
}
</style>
@endsection