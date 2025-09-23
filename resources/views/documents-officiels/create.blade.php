@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800">
                <i class="bi bi-{{ $type === 'attestation' ? 'file-text' : 'award' }} me-2"></i>
                Nouveau {{ ucfirst($type) }}
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('documents-officiels.index') }}">Documents Officiels</a></li>
                    <li class="breadcrumb-item active">Nouveau {{ ucfirst($type) }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('documents-officiels.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <form action="{{ route('documents-officiels.store') }}" method="POST" id="documentForm">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">

        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- Informations générales -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-info-circle me-2"></i>Informations générales
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="objet" class="form-label">
                                    Objet <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('objet') is-invalid @enderror" 
                                       id="objet" 
                                       name="objet"
                                       value="{{ old('objet') }}"
                                       placeholder="Ex: Attestation de travail, Certificat de stage..."
                                       required>
                                @error('objet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lieu" class="form-label">
                                    Lieu d'émission <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('lieu') is-invalid @enderror" 
                                       id="lieu" 
                                       name="lieu"
                                       value="{{ old('lieu', 'Dakar') }}"
                                       required>
                                @error('lieu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations du bénéficiaire -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-person me-2"></i>Informations du bénéficiaire
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Sélection employé existant -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="employee_id" class="form-label">Sélectionner un employé existant</label>
                                <select class="form-select @error('employee_id') is-invalid @enderror" 
                                        id="employee_id" 
                                        name="employee_id">
                                    <option value="">-- Sélectionner un employé ou saisir manuellement --</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" 
                                                data-nom="{{ $employee->nom }}"
                                                data-prenom="{{ $employee->prenom }}"
                                                data-date-naissance="{{ $employee->date_naissance ? $employee->date_naissance->format('Y-m-d') : '' }}"
                                                data-matricule="{{ $employee->matricule }}"
                                                {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->nom }} {{ $employee->prenom }} - {{ $employee->matricule }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label for="nom_beneficiaire" class="form-label">
                                    Nom <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('nom_beneficiaire') is-invalid @enderror" 
                                       id="nom_beneficiaire" 
                                       name="nom_beneficiaire"
                                       value="{{ old('nom_beneficiaire') }}"
                                       required>
                                @error('nom_beneficiaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="prenom_beneficiaire" class="form-label">
                                    Prénom <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('prenom_beneficiaire') is-invalid @enderror" 
                                       id="prenom_beneficiaire" 
                                       name="prenom_beneficiaire"
                                       value="{{ old('prenom_beneficiaire') }}"
                                       required>
                                @error('prenom_beneficiaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-4">
                                <label for="date_naissance_beneficiaire" class="form-label">Date de naissance</label>
                                <input type="date" 
                                       class="form-control @error('date_naissance_beneficiaire') is-invalid @enderror" 
                                       id="date_naissance_beneficiaire" 
                                       name="date_naissance_beneficiaire"
                                       value="{{ old('date_naissance_beneficiaire') }}">
                                @error('date_naissance_beneficiaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="matricule_beneficiaire" class="form-label">Matricule</label>
                                <input type="text" 
                                       class="form-control @error('matricule_beneficiaire') is-invalid @enderror" 
                                       id="matricule_beneficiaire" 
                                       name="matricule_beneficiaire"
                                       value="{{ old('matricule_beneficiaire') }}">
                                @error('matricule_beneficiaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="poste_beneficiaire" class="form-label">Poste occupé</label>
                                <input type="text" 
                                       class="form-control @error('poste_beneficiaire') is-invalid @enderror" 
                                       id="poste_beneficiaire" 
                                       name="poste_beneficiaire"
                                       value="{{ old('poste_beneficiaire') }}"
                                       placeholder="Ex: Développeur, Comptable...">
                                @error('poste_beneficiaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contenu du document -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-file-text me-2"></i>Contenu du {{ $type }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="date_debut" class="form-label">Date de début</label>
                                <input type="date" 
                                       class="form-control @error('date_debut') is-invalid @enderror" 
                                       id="date_debut" 
                                       name="date_debut"
                                       value="{{ old('date_debut') }}">
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Pour stages, formations, période de travail, etc.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">Date de fin</label>
                                <input type="date" 
                                       class="form-control @error('date_fin') is-invalid @enderror" 
                                       id="date_fin" 
                                       name="date_fin"
                                       value="{{ old('date_fin') }}">
                                @error('date_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="contenu" class="form-label">
                                Contenu du document <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('contenu') is-invalid @enderror" 
                                      id="contenu" 
                                      name="contenu"
                                      rows="8"
                                      placeholder="Rédigez ici le contenu de votre {{ $type }}..."
                                      required>{{ old('contenu', $type === 'attestation' ? 
                                      "Je soussigné(e), [RESPONSABLE], [POSTE_RESPONSABLE] de l'entreprise Marine Agency, atteste par la présente que [BENEFICIAIRE] a travaillé au sein de notre entreprise du [DATE_DEBUT] au [DATE_FIN] en qualité de [POSTE].\n\nCette attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit." : 
                                      "Je soussigné(e), [RESPONSABLE], [POSTE_RESPONSABLE] de l'entreprise Marine Agency, certifie par la présente que [BENEFICIAIRE] a suivi avec succès [OBJET] du [DATE_DEBUT] au [DATE_FIN].\n\nCe certificat lui est délivré en reconnaissance de ses compétences et de son engagement.") }}</textarea>
                            @error('contenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <strong>Variables disponibles :</strong> 
                                [BENEFICIAIRE], [POSTE], [DATE_DEBUT], [DATE_FIN], [RESPONSABLE], [POSTE_RESPONSABLE], [OBJET]
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="observations" class="form-label">Observations (optionnel)</label>
                            <textarea class="form-control @error('observations') is-invalid @enderror" 
                                      id="observations" 
                                      name="observations"
                                      rows="3"
                                      placeholder="Notes internes, commentaires...">{{ old('observations') }}</textarea>
                            @error('observations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale -->
            <div class="col-lg-4">
                <!-- Informations de signature -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-pen me-2"></i>Signature
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="responsable" class="form-label">Nom du signataire</label>
                            <input type="text" 
                                   class="form-control @error('responsable') is-invalid @enderror" 
                                   id="responsable" 
                                   name="responsable"
                                   value="{{ old('responsable') }}"
                                   placeholder="Nom complet du responsable">
                            @error('responsable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="poste_responsable" class="form-label">Poste du signataire</label>
                            <input type="text" 
                                   class="form-control @error('poste_responsable') is-invalid @enderror" 
                                   id="poste_responsable" 
                                   name="poste_responsable"
                                   value="{{ old('poste_responsable') }}"
                                   placeholder="Ex: Directeur Général, DRH...">
                            @error('poste_responsable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Aide -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-question-circle me-2"></i>Aide
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6>Différence entre attestation et certificat :</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>Attestation :</strong> 
                                <small class="text-muted">Document qui atteste d'un fait (emploi, stage, présence...)</small>
                            </li>
                            <li>
                                <strong>Certificat :</strong> 
                                <small class="text-muted">Document qui certifie des compétences ou une formation</small>
                            </li>
                        </ul>

                        <h6 class="mt-4">Variables automatiques :</h6>
                        <ul class="list-unstyled small text-muted">
                            <li><code>[BENEFICIAIRE]</code> : Nom complet</li>
                            <li><code>[POSTE]</code> : Poste occupé</li>
                            <li><code>[DATE_DEBUT]</code> : Date de début</li>
                            <li><code>[DATE_FIN]</code> : Date de fin</li>
                            <li><code>[RESPONSABLE]</code> : Nom signataire</li>
                            <li><code>[POSTE_RESPONSABLE]</code> : Poste signataire</li>
                            <li><code>[OBJET]</code> : Objet du document</li>
                        </ul>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" name="action" value="save" class="btn btn-outline-primary">
                                <i class="bi bi-save me-1"></i> Enregistrer en brouillon
                            </button>
                            <button type="submit" name="action" value="finalize" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i> Créer et finaliser
                            </button>
                            <a href="{{ route('documents-officiels.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Annuler
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employee_id');
    const nomField = document.getElementById('nom_beneficiaire');
    const prenomField = document.getElementById('prenom_beneficiaire');
    const dateNaissanceField = document.getElementById('date_naissance_beneficiaire');
    const matriculeField = document.getElementById('matricule_beneficiaire');

    employeeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            nomField.value = selectedOption.dataset.nom || '';
            prenomField.value = selectedOption.dataset.prenom || '';
            dateNaissanceField.value = selectedOption.dataset.dateNaissance || '';
            matriculeField.value = selectedOption.dataset.matricule || '';
        } else {
            // Réinitialiser les champs si aucun employé n'est sélectionné
            nomField.value = '';
            prenomField.value = '';
            dateNaissanceField.value = '';
            matriculeField.value = '';
        }
    });

    // Validation de la date de fin
    const dateDebutField = document.getElementById('date_debut');
    const dateFinField = document.getElementById('date_fin');

    dateFinField.addEventListener('change', function() {
        if (dateDebutField.value && dateFinField.value) {
            if (new Date(dateFinField.value) < new Date(dateDebutField.value)) {
                alert('La date de fin ne peut pas être antérieure à la date de début.');
                dateFinField.value = '';
            }
        }
    });

    // Aperçu du contenu avec variables remplacées
    const contenuField = document.getElementById('contenu');
    let previewTimeout;

    function updatePreview() {
        // Ici on pourrait ajouter un aperçu en temps réel
        // Pour l'instant, on se contente de la validation
    }

    [nomField, prenomField, dateDebutField, dateFinField].forEach(field => {
        field.addEventListener('input', function() {
            clearTimeout(previewTimeout);
            previewTimeout = setTimeout(updatePreview, 500);
        });
    });
});
</script>
@endpush
@endsection 