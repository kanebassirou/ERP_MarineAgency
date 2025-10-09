@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.index') }}">Courriers Normaux</a></li>
            <li class="breadcrumb-item active">Nouveau Courrier</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body p-4">
            <div class="d-flex align-items-center text-white">
                <i class="bi bi-file-earmark-plus fs-1 me-3"></i>
                <div>
                    <h2 class="mb-1 fw-bold">Nouveau Courrier</h2>
                    @if($template)
                    <p class="mb-0 opacity-75">
                        <i class="bi bi-bookmark-check me-1"></i>
                        Basé sur le template : <strong>{{ $template->nom }}</strong>
                    </p>
                    @else
                    <p class="mb-0 opacity-75">Création d'un courrier personnalisé</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('courriers-normaux.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($template)
            <input type="hidden" name="template_id" value="{{ $template->id }}">
        @endif

        <div class="row g-4">
            <!-- Colonne principale -->
            <div class="col-lg-8">
                <!-- Informations Destinataire -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                            Informations du Destinataire
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                                <input type="text" name="destinataire_nom" class="form-control @error('destinataire_nom') is-invalid @enderror" 
                                       value="{{ old('destinataire_nom') }}" required>
                                @error('destinataire_nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="destinataire_email" class="form-control @error('destinataire_email') is-invalid @enderror" 
                                       value="{{ old('destinataire_email') }}" required>
                                @error('destinataire_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Téléphone</label>
                                <input type="tel" name="destinataire_telephone" class="form-control @error('destinataire_telephone') is-invalid @enderror" 
                                       value="{{ old('destinataire_telephone') }}">
                                @error('destinataire_telephone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Adresse</label>
                                <textarea name="destinataire_adresse" rows="1" class="form-control @error('destinataire_adresse') is-invalid @enderror">{{ old('destinataire_adresse') }}</textarea>
                                @error('destinataire_adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contenu du Courrier -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-envelope-paper me-2 text-success"></i>
                            Contenu du Courrier
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Objet <span class="text-danger">*</span></label>
                            <input type="text" name="objet" class="form-control @error('objet') is-invalid @enderror" 
                                   value="{{ old('objet', $template->objet ?? '') }}" required>
                            @error('objet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Contenu <span class="text-danger">*</span></label>
                            <textarea name="contenu" rows="15" class="form-control @error('contenu') is-invalid @enderror" 
                                      required>{{ old('contenu', $template->contenu ?? '') }}</textarea>
                            @error('contenu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Vous pouvez modifier le contenu selon vos besoins
                            </small>
                        </div>

                        @if($template && !empty($template->extractVariables()))
                        <div class="alert alert-info border-0">
                            <div class="d-flex">
                                <i class="bi bi-lightbulb fs-5 me-2"></i>
                                <div>
                                    <strong>Variables disponibles dans ce template :</strong>
                                    <div class="mt-2">
                                        @foreach($template->extractVariables() as $var)
                                        <span class="badge bg-white text-dark border me-1 mb-1">{!! '{' . $var . '}' !!}</span>
                                        @endforeach
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Remplacez ces variables par vos valeurs dans le contenu ci-dessus
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Pièce Jointe -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-paperclip me-2 text-warning"></i>
                            Pièce Jointe
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Fichier (optionnel)</label>
                            <input type="file" name="piece_jointe" class="form-control @error('piece_jointe') is-invalid @enderror" 
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            @error('piece_jointe')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Formats acceptés : PDF, DOC, DOCX, JPG, PNG (Max: 10 Mo)
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne latérale -->
            <div class="col-lg-4">
                <!-- Actions -->
                <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-gear me-2"></i>
                            Actions
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                            <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                                <option value="brouillon" {{ old('statut') == 'brouillon' ? 'selected' : '' }}>
                                    Brouillon
                                </option>
                                <option value="envoye" {{ old('statut') == 'envoye' ? 'selected' : '' }}>
                                    Envoyer maintenant
                                </option>
                            </select>
                            @error('statut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>
                                Créer le Courrier
                            </button>
                            <a href="{{ route('courriers-normaux.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>
                                Annuler
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Aide -->
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-question-circle me-2 text-info"></i>
                            Aide rapide
                        </h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Les champs marqués d'un <span class="text-danger">*</span> sont obligatoires
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Vous pouvez modifier le contenu du template
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check text-success me-2"></i>
                                Le statut "Brouillon" vous permet de sauvegarder sans envoyer
                            </li>
                            <li>
                                <i class="bi bi-check text-success me-2"></i>
                                Une référence unique sera générée automatiquement
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.sticky-top {
    position: sticky;
    top: 20px;
}
</style>
@endsection