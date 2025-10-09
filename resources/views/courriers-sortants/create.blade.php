@extends('layouts.app')

@section('content')
<style>
    .gradient-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    
    .section-divider {
        border: none;
        height: 2px;
        background: linear-gradient(to right, transparent, #667eea, transparent);
        margin: 2rem 0;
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
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .required-star {
        color: #e74c3c;
        font-weight: bold;
    }
    
    .section-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 1.25rem;
        font-weight: 600;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    
    .btn-outline-secondary {
        border: 2px solid #6c757d;
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-2px);
    }
    
    .alert-info {
        background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
        border: 2px solid #667eea;
        border-radius: 10px;
    }
    
    .breadcrumb {
        background: transparent;
        padding: 0.75rem 0;
    }
    
    .breadcrumb-item a {
        color: #667eea;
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
            <li class="breadcrumb-item active">Nouveau courrier</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="gradient-header mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-envelope-plus-fill me-3" style="font-size: 2.5rem;"></i>
            <div>
                <h2 class="mb-1">Créer un nouveau courrier sortant</h2>
                <p class="mb-0 opacity-75">Remplissez les informations ci-dessous pour générer votre letter of protest</p>
            </div>
        </div>
    </div>

    <form action="{{ route('courriers-sortants.store') }}" method="POST" id="courrierForm">
        @csrf
        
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
                                       value="{{ old('from', 'Marine Intelligency & Trade S.A.S.') }}"
                                       placeholder="Nom de l'expéditeur"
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
                                       value="{{ old('on_behalf_of_receivers', 'CIMFASSO S.A.') }}"
                                       placeholder="On behalf of Receivers"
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
                                       value="{{ old('place', 'Lomé Port, berth') }}"
                                       placeholder="Lieu d'émission"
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
                                       value="{{ old('letter_date', date('Y-m-d')) }}"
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
                                    <option value="Dear Captain" selected>Dear Captain</option>
                                    <option value="Dear Sir">Dear Sir</option>
                                    <option value="Dear Madam">Dear Madam</option>
                                    <option value="Dear Sir/Madam">Dear Sir/Madam</option>
                                    <option value="To Whom It May Concern">To Whom It May Concern</option>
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
                                    <option value="Master" selected>Master</option>
                                    <option value="Chief Engineer">Chief Engineer</option>
                                    <option value="Chief Officer">Chief Officer</option>
                                    <option value="Owner">Owner</option>
                                    <option value="Operator">Operator</option>
                                    <option value="Manager">Manager</option>
                                    <option value="Owners / Operators">Owners / Operators</option>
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
                                       value="{{ old('to_name') }}"
                                       placeholder="Ex: Owners / Operators"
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
                                       value="{{ old('to_vessel') }}"
                                       placeholder="Ex: M/V ARUNA BERK">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> Optionnel - Laissez vide si non applicable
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
                                   value="{{ old('subject') }}"
                                   placeholder="Ex: Crane breakdowns causing operational delays and financial loss"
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
                                      placeholder="Rédigez le contenu de votre courrier ici..."
                                      required>{{ old('body') }}</textarea>
                            <small class="text-muted">
                                <i class="bi bi-lightbulb"></i> Astuce: Utilisez des sauts de ligne pour structurer votre message
                            </small>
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
                                       value="{{ old('signed_by', 'Capt. Tchaa PADASSE, Ph.D.') }}"
                                       placeholder="Nom du signataire"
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
                                       value="{{ old('signed_title', 'Marine Intelligency & Trade S.A.S.') }}"
                                       placeholder="Titre ou fonction"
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
                                       value="{{ old('signed_on_behalf_of', 'CIMCO S.A. & CIMFASO S.A.') }}"
                                       placeholder="Ex: CIMCO S.A. & CIMFASO S.A.">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> Optionnel - Pour signer au nom d'une organisation
                                </small>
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
                                    <option value="draft" selected>
                                        📝 Brouillon (en cours de rédaction)
                                    </option>
                                    <option value="sent">
                                        ✅ Envoyé (finalisé)
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Numéro de référence</strong><br>
                                <small>Le numéro sera généré automatiquement au format:<br>
                                <code>CAE-LOP/XXX-YY/MIT</code></small>
                            </div>

                            <hr class="section-divider">

                            <div class="d-grid gap-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save-fill me-2"></i>
                                    Enregistrer le courrier
                                </button>
                                <a href="{{ route('courriers-sortants.index') }}" 
                                   class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Annuler
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Aide rapide -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="bi bi-question-circle-fill text-primary me-2"></i>
                                Aide rapide
                            </h6>
                            <ul class="small text-muted mb-0" style="list-style: none; padding: 0;">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Les champs avec <span class="required-star">*</span> sont obligatoires
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Vous pouvez enregistrer en brouillon
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Le PDF sera généré automatiquement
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
            customInput.value = '';
        }
    });
    
    customInput.addEventListener('input', function() {
        if (this.value.trim()) {
            salutationSelect.value = this.value;
        }
    });
    
    // Animation au scroll
    const cards = document.querySelectorAll('.form-card');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    entry.target.style.transition = 'all 0.6s ease';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 100);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    cards.forEach(card => observer.observe(card));
});
</script>
@endpush
@endsection