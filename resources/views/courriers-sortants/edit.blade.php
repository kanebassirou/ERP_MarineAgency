@extends('layouts.app')

@section('content')
<style>
    .gradient-header {
        background: #1b5e75;
        color: white;
        padding: 2rem;
        border-radius: 15px 15px 0 0;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .form-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .form-card:hover {
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 0.2rem rgba(245, 87, 108, 0.25);
    }
    
    .required-star {
        color: #e74c3c;
        font-weight: bold;
    }
    
    .section-header {
        background: #1b5e75;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .section-header i {
        font-size: 1.5rem;
        margin-right: 1rem;
    }
    
    .sticky-sidebar {
        position: sticky;
        top: 20px;
    }
    
    .action-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .action-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.25rem;
        font-weight: 600;
    }
    
    .btn-primary {
        background: #1b5e75;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
    }
    
    .btn-outline-secondary {
        border: 2px solid #6c757d;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #ffeaa715 0%, #fbcf3315 100%);
        border: 2px solid #ffc107;
        border-radius: 10px;
    }
    
    .reference-badge {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: bold;
        font-size: 1.1rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0.75rem 0;
    }
    
    .breadcrumb-item a {
        color: #1b5e75;
        text-decoration: none;
        font-weight: 500;
    }
    
    .breadcrumb-item.active {
        color: #6c757d;
        font-weight: 600;
    }
    
    textarea.form-control {
        min-height: 200px;
    }
</style>

<div class="container-fluid px-4 py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('courriers-sortants.index') }}">
                    <i class="bi bi-house-door"></i> Courriers sortants
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('courriers-sortants.show', $courriersSortant) }}">
                    {{ $courriersSortant->reference_number }}
                </a>
            </li>
            <li class="breadcrumb-item active">Modifier</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="gradient-header mb-4">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="bi bi-pencil-square me-3" style="font-size: 2.5rem;"></i>
                <div>
                    <h2 class="mb-1">Modifier le courrier</h2>
                    <p class="mb-0 opacity-75">Référence: <strong>{{ $courriersSortant->reference_number }}</strong></p>
                </div>
            </div>
            <div>
                <span class="reference-badge">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    {{ $courriersSortant->reference_number }}
                </span>
            </div>
        </div>
    </div>

    <form action="{{ route('courriers-sortants.update', $courriersSortant) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- Section 1: Informations générales -->
                <div class="form-card mb-4">
                    <div class="section-header">
                        <i class="bi bi-info-circle-fill"></i>
                        <h5 class="mb-0">Informations générales</h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    De (From) <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       name="from" 
                                       class="form-control @error('from') is-invalid @enderror" 
                                       value="{{ old('from', $courriersSortant->from) }}"
                                       required>
                                @error('from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    Au nom des destinataires <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       name="on_behalf_of_receivers" 
                                       class="form-control @error('on_behalf_of_receivers') is-invalid @enderror" 
                                       value="{{ old('on_behalf_of_receivers', $courriersSortant->on_behalf_of_receivers) }}"
                                       required>
                                @error('on_behalf_of_receivers')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    Lieu <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       name="place" 
                                       class="form-control @error('place') is-invalid @enderror" 
                                       value="{{ old('place', $courriersSortant->place) }}"
                                       required>
                                @error('place')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    Date du courrier <span class="required-star">*</span>
                                </label>
                                <input type="date" 
                                       name="letter_date" 
                                       class="form-control @error('letter_date') is-invalid @enderror" 
                                       value="{{ old('letter_date', $courriersSortant->letter_date->format('Y-m-d')) }}"
                                       required>
                                @error('letter_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Destinataire -->
                <div class="form-card mb-4">
                    <div class="section-header">
                        <i class="bi bi-person-circle"></i>
                        <h5 class="mb-0">Informations du destinataire</h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Appellation <span class="required-star">*</span>
                                </label>
                                <select name="salutation" 
                                        class="form-select @error('salutation') is-invalid @enderror"
                                        id="salutationSelect"
                                        required>
                                    <option value="Dear Captain" {{ old('salutation', $courriersSortant->salutation) == 'Dear Captain' ? 'selected' : '' }}>Dear Captain</option>
                                    <option value="Dear Sir" {{ old('salutation', $courriersSortant->salutation) == 'Dear Sir' ? 'selected' : '' }}>Dear Sir</option>
                                    <option value="Dear Madam" {{ old('salutation', $courriersSortant->salutation) == 'Dear Madam' ? 'selected' : '' }}>Dear Madam</option>
                                    <option value="Dear Sir/Madam" {{ old('salutation', $courriersSortant->salutation) == 'Dear Sir/Madam' ? 'selected' : '' }}>Dear Sir/Madam</option>
                                    <option value="To Whom It May Concern" {{ old('salutation', $courriersSortant->salutation) == 'To Whom It May Concern' ? 'selected' : '' }}>To Whom It May Concern</option>
                                    <option value="custom">✏️ Personnalisé...</option>
                                </select>
                                @error('salutation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6" id="customSalutationDiv" style="display: none;">
                                <label class="form-label">Appellation personnalisée</label>
                                <input type="text" 
                                       id="customSalutation" 
                                       class="form-control"
                                       placeholder="Entrez votre appellation">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    Titre <span class="required-star">*</span>
                                </label>
                                <select name="to_title" 
                                        class="form-select @error('to_title') is-invalid @enderror"
                                        required>
                                    <option value="Master" {{ old('to_title', $courriersSortant->to_title) == 'Master' ? 'selected' : '' }}>Master</option>
                                    <option value="Chief Engineer" {{ old('to_title', $courriersSortant->to_title) == 'Chief Engineer' ? 'selected' : '' }}>Chief Engineer</option>
                                    <option value="Chief Officer" {{ old('to_title', $courriersSortant->to_title) == 'Chief Officer' ? 'selected' : '' }}>Chief Officer</option>
                                    <option value="Owner" {{ old('to_title', $courriersSortant->to_title) == 'Owner' ? 'selected' : '' }}>Owner</option>
                                    <option value="Operator" {{ old('to_title', $courriersSortant->to_title) == 'Operator' ? 'selected' : '' }}>Operator</option>
                                    <option value="Manager" {{ old('to_title', $courriersSortant->to_title) == 'Manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="Owners / Operators" {{ old('to_title', $courriersSortant->to_title) == 'Owners / Operators' ? 'selected' : '' }}>Owners / Operators</option>
                                </select>
                                @error('to_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    Nom du destinataire <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       name="to_name" 
                                       class="form-control @error('to_name') is-invalid @enderror" 
                                       value="{{ old('to_name', $courriersSortant->to_name) }}"
                                       required>
                                @error('to_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">
                                    Nom du navire
                                </label>
                                <input type="text" 
                                       name="to_vessel" 
                                       class="form-control @error('to_vessel') is-invalid @enderror" 
                                       value="{{ old('to_vessel', $courriersSortant->to_vessel) }}"
                                       placeholder="Ex: M/V ARUNA BERK">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> Optionnel
                                </small>
                                @error('to_vessel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Contenu -->
                <div class="form-card mb-4">
                    <div class="section-header">
                        <i class="bi bi-file-text-fill"></i>
                        <h5 class="mb-0">Contenu du courrier</h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label">
                                Sujet <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   name="subject" 
                                   class="form-control @error('subject') is-invalid @enderror" 
                                   value="{{ old('subject', $courriersSortant->subject) }}"
                                   required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Corps du message <span class="required-star">*</span>
                            </label>
                            <textarea name="body" 
                                      class="form-control @error('body') is-invalid @enderror" 
                                      rows="15"
                                      required>{{ old('body', $courriersSortant->body) }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 4: Signature -->
                <div class="form-card mb-4">
                    <div class="section-header">
                        <i class="bi bi-pen-fill"></i>
                        <h5 class="mb-0">Signature</h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Signé par <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       name="signed_by" 
                                       class="form-control @error('signed_by') is-invalid @enderror" 
                                       value="{{ old('signed_by', $courriersSortant->signed_by) }}"
                                       required>
                                @error('signed_by')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">
                                    Titre du signataire <span class="required-star">*</span>
                                </label>
                                <input type="text" 
                                       name="signed_title" 
                                       class="form-control @error('signed_title') is-invalid @enderror" 
                                       value="{{ old('signed_title', $courriersSortant->signed_title) }}"
                                       required>
                                @error('signed_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label class="form-label">
                                    Au nom de (optionnel)
                                </label>
                                <input type="text" 
                                       name="signed_on_behalf_of" 
                                       class="form-control @error('signed_on_behalf_of') is-invalid @enderror" 
                                       value="{{ old('signed_on_behalf_of', $courriersSortant->signed_on_behalf_of) }}">
                                @error('signed_on_behalf_of')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Actions -->
            <div class="col-lg-4">
                <div class="sticky-sidebar">
                    <div class="action-card mb-4">
                        <div class="action-card-header">
                            <i class="bi bi-gear-fill me-2"></i>
                            Paramètres
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <label class="form-label">
                                    Statut du courrier <span class="required-star">*</span>
                                </label>
                                <select name="status" 
                                        class="form-select @error('status') is-invalid @enderror" 
                                        required>
                                    <option value="draft" {{ old('status', $courriersSortant->status) == 'draft' ? 'selected' : '' }}>
                                        📝 Brouillon
                                    </option>
                                    <option value="sent" {{ old('status', $courriersSortant->status) == 'sent' ? 'selected' : '' }}>
                                        ✅ Envoyé
                                    </option>
                                    <option value="archived" {{ old('status', $courriersSortant->status) == 'archived' ? 'selected' : '' }}>
                                        📦 Archivé
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Attention</strong><br>
                                <small>Les modifications seront enregistrées immédiatement.</small>
                            </div>

                            <hr>

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save-fill me-2"></i>
                                    Enregistrer les modifications
                                </button>
                                <a href="{{ route('courriers-sortants.show', $courriersSortant) }}" 
                                   class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Annuler
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Informations -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="bi bi-clock-history text-primary me-2"></i>
                                Historique
                            </h6>
                            <ul class="small text-muted mb-0" style="list-style: none; padding: 0;">
                                <li class="mb-2">
                                    <strong>Créé le:</strong><br>
                                    {{ $courriersSortant->created_at->format('d/m/Y à H:i') }}
                                </li>
                                <li class="mb-2">
                                    <strong>Dernière modification:</strong><br>
                                    {{ $courriersSortant->updated_at->format('d/m/Y à H:i') }}
                                </li>
                            </ul>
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
    const salutationSelect = document.getElementById('salutationSelect');
    const customDiv = document.getElementById('customSalutationDiv');
    const customInput = document.getElementById('customSalutation');
    
    salutationSelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customDiv.style.display = 'block';
            customInput.required = true;
            customInput.focus();
        } else {
            customDiv.style.display = 'none';
            customInput.required = false;
        }
    });
    
    customInput.addEventListener('input', function() {
        if (this.value.trim()) {
            salutationSelect.value = this.value;
        }
    });
});
</script>
@endpush
@endsection