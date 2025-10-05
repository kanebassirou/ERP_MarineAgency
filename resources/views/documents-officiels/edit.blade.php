@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800">
                <i class="bi bi-{{ $documentsOfficiel->type === 'attestation' ? 'file-text' : 'award' }} me-2"></i>
                Modifier {{ $documentsOfficiel->type_formatte }} N° {{ $documentsOfficiel->numero_document }}
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('documents-officiels.index') }}">Documents Officiels</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('documents-officiels.show', $documentsOfficiel) }}">{{ $documentsOfficiel->numero_document }}</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </nav>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('documents-officiels.show', $documentsOfficiel) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
        </div>
    </div>

    @if(!$documentsOfficiel->estModifiable())
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Attention :</strong> Ce document est {{ $documentsOfficiel->statut_formatte }} et ne peut normalement plus être modifié.
    </div>
    @endif

    <form action="{{ route('documents-officiels.update', $documentsOfficiel) }}" method="POST" id="documentForm">
        @csrf
        @method('PUT')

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
                                       value="{{ old('objet', $documentsOfficiel->objet) }}"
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
                                       value="{{ old('lieu', $documentsOfficiel->lieu) }}"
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
                                <label for="employee_id" class="form-label">Employé lié</label>
                                <select class="form-select @error('employee_id') is-invalid @enderror" 
                                        id="employee_id" 
                                        name="employee_id">
                                    <option value="">-- Aucun employé lié --</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" 
                                                data-nom="{{ $employee->nom }}"
                                                data-prenom="{{ $employee->prenom }}"
                                                data-date-naissance="{{ $employee->date_naissance ? $employee->date_naissance->format('Y-m-d') : '' }}"
                                                data-matricule="{{ $employee->matricule }}"
                                                {{ old('employee_id', $documentsOfficiel->employee_id) == $employee->id ? 'selected' : '' }}>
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
                                       value="{{ old('nom_beneficiaire', $documentsOfficiel->nom_beneficiaire) }}"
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
                                       value="{{ old('prenom_beneficiaire', $documentsOfficiel->prenom_beneficiaire) }}"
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
                                       value="{{ old('date_naissance_beneficiaire', $documentsOfficiel->date_naissance_beneficiaire?->format('Y-m-d')) }}">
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
                                       value="{{ old('matricule_beneficiaire', $documentsOfficiel->matricule_beneficiaire) }}">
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
                                       value="{{ old('poste_beneficiaire', $documentsOfficiel->poste_beneficiaire) }}">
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
                            <i class="bi bi-file-text me-2"></i>Contenu du {{ $documentsOfficiel->type }}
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
                                       value="{{ old('date_debut', $documentsOfficiel->date_debut?->format('Y-m-d')) }}">
                                @error('date_debut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">Date de fin</label>
                                <input type="date" 
                                       class="form-control @error('date_fin') is-invalid @enderror" 
                                       id="date_fin" 
                                       name="date_fin"
                                       value="{{ old('date_fin', $documentsOfficiel->date_fin?->format('Y-m-d')) }}">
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
                                      required>{{ old('contenu', $documentsOfficiel->contenu) }}</textarea>
                            @error('contenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <strong>Variables disponibles :</strong> 
                                [BENEFICIAIRE], [POSTE], [DATE_DEBUT], [DATE_FIN], [RESPONSABLE], [POSTE_RESPONSABLE], [OBJET]
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="observations" class="form-label">Observations</label>
                            <textarea class="form-control @error('observations') is-invalid @enderror" 
                                      id="observations" 
                                      name="observations"
                                      rows="3">{{ old('observations', $documentsOfficiel->observations) }}</textarea>
                            @error('observations')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale -->
            <div class="col-lg-4">
                <!-- Informations actuelles -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-info-square me-2"></i>Informations actuelles
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted">Numéro :</td>
                                <td><strong>{{ $documentsOfficiel->numero_document }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Type :</td>
                                <td>
                                    <span class="badge bg-{{ $documentsOfficiel->type === 'attestation' ? 'primary' : 'success' }}">
                                        {{ $documentsOfficiel->type_formatte }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Statut :</td>
                                <td>
                                    @php
                                        $badgeClass = [
                                            'brouillon' => 'bg-warning',
                                            'finalise' => 'bg-info',
                                            'envoye' => 'bg-success'
                                        ][$documentsOfficiel->statut] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $documentsOfficiel->statut_formatte }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Créé le :</td>
                                <td>{{ $documentsOfficiel->created_at->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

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
                                   value="{{ old('responsable', $documentsOfficiel->responsable) }}">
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
                                   value="{{ old('poste_responsable', $documentsOfficiel->poste_responsable) }}">
                            @error('poste_responsable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" name="action" value="save" class="btn btn-outline-primary">
                                <i class="bi bi-save me-1"></i> Sauvegarder les modifications
                            </button>
                            
                            @if($documentsOfficiel->statut === 'brouillon')
                            <button type="submit" name="action" value="finalize" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i> Sauvegarder et finaliser
                            </button>
                            @endif
                            
                            <a href="{{ route('documents-officiels.show', $documentsOfficiel) }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Annuler
                            </a>
                        </div>
                        
                        <hr>
                        
                        <div class="text-center">
                            <small class="text-muted">
                                Dernière modification : {{ $documentsOfficiel->updated_at->format('d/m/Y à H:i') }}
                            </small>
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
            // Demander confirmation avant de remplacer les données
            if (nomField.value || prenomField.value) {
                if (!confirm('Remplacer les informations actuelles du bénéficiaire par celles de l\'employé sélectionné ?')) {
                    return;
                }
            }
            
            nomField.value = selectedOption.dataset.nom || '';
            prenomField.value = selectedOption.dataset.prenom || '';
            dateNaissanceField.value = selectedOption.dataset.dateNaissance || '';
            matriculeField.value = selectedOption.dataset.matricule || '';
        }
    });

    // Validation des dates
    const dateDebutField = document.getElementById('date_debut');
    const dateFinField = document.getElementById('date_fin');

    function validateDates() {
        if (dateDebutField.value && dateFinField.value) {
            if (new Date(dateFinField.value) < new Date(dateDebutField.value)) {
                alert('La date de fin ne peut pas être antérieure à la date de début.');
                dateFinField.value = '';
            }
        }
    }

    dateFinField.addEventListener('change', validateDates);
    dateDebutField.addEventListener('change', validateDates);

    // Avertissement pour les modifications sur document finalisé
    @if(!$documentsOfficiel->estModifiable())
    const form = document.getElementById('documentForm');
    form.addEventListener('submit', function(e) {
        if (!confirm('Ce document est déjà finalisé. Êtes-vous sûr de vouloir le modifier ? Cela peut nécessiter une nouvelle validation.')) {
            e.preventDefault();
        }
    });
    @endif

    // Auto-save draft (optionnel)
    let autoSaveTimeout;
    const formInputs = form.querySelectorAll('input, textarea, select');
    
    formInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimeout);
            // Indiquer que des modifications non sauvegardées existent
            document.title = '* ' + document.title.replace('* ', '');
            
            // Auto-save après 30 secondes d'inactivité (optionnel)
            autoSaveTimeout = setTimeout(() => {
                // Ici on pourrait implémenter un auto-save
                console.log('Auto-save triggered');
            }, 30000);
        });
    });

    // Avertir en cas de sortie sans sauvegarder
    window.addEventListener('beforeunload', function(e) {
        if (document.title.startsWith('* ')) {
            e.preventDefault();
            e.returnValue = 'Vous avez des modifications non sauvegardées. Êtes-vous sûr de vouloir quitter ?';
        }
    });

    // Retirer l'indicateur de modifications non sauvegardées lors de la soumission
    form.addEventListener('submit', function() {
        document.title = document.title.replace('* ', '');
    });
});
</script>
@endpush
@endsection