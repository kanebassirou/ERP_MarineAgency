@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.index') }}">Courriers Normaux</a></li>
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.show', $courrier) }}">{{ $courrier->reference }}</a></li>
            <li class="breadcrumb-item active">Modifier</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Formulaire principal -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('courriers-normaux.update', $courrier) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Section Destinataire -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-person-badge text-primary me-2"></i>
                                Informations du Destinataire
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nom complet <span class="text-danger">*</span></label>
                                    <input type="text" name="destinataire_nom" class="form-control @error('destinataire_nom') is-invalid @enderror" 
                                           value="{{ old('destinataire_nom', $courrier->destinataire_nom) }}" required>
                                    @error('destinataire_nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="destinataire_email" class="form-control @error('destinataire_email') is-invalid @enderror" 
                                           value="{{ old('destinataire_email', $courrier->destinataire_email) }}" required>
                                    @error('destinataire_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Téléphone</label>
                                    <input type="text" name="destinataire_telephone" class="form-control @error('destinataire_telephone') is-invalid @enderror" 
                                           value="{{ old('destinataire_telephone', $courrier->destinataire_telephone) }}">
                                    @error('destinataire_telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Adresse</label>
                                    <input type="text" name="destinataire_adresse" class="form-control @error('destinataire_adresse') is-invalid @enderror" 
                                           value="{{ old('destinataire_adresse', $courrier->destinataire_adresse) }}">
                                    @error('destinataire_adresse')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section Contenu -->
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="bi bi-file-text text-primary me-2"></i>
                                Contenu du Courrier
                            </h5>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Objet <span class="text-danger">*</span></label>
                                <input type="text" name="objet" class="form-control @error('objet') is-invalid @enderror" 
                                       value="{{ old('objet', $courrier->objet) }}" required>
                                @error('objet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Contenu <span class="text-danger">*</span></label>
                                <textarea name="contenu" id="contenu" rows="12" 
                                          class="form-control @error('contenu') is-invalid @enderror" 
                                          required>{{ old('contenu', $courrier->contenu) }}</textarea>
                                @error('contenu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pièce jointe</label>
                                
                                @if($courrier->piece_jointe)
                                <div class="alert alert-info d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <i class="bi bi-paperclip me-2"></i>
                                        <small>Pièce jointe actuelle: {{ basename($courrier->piece_jointe) }}</small>
                                    </div>
                                    <a href="{{ route('courriers-normaux.download', $courrier) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                                @endif

                                <input type="file" name="piece_jointe" class="form-control @error('piece_jointe') is-invalid @enderror" 
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <small class="text-muted">
                                    Formats acceptés: PDF, DOC, DOCX, JPG, PNG (Max: 10MB)
                                    @if($courrier->piece_jointe)
                                        <br><em>Laissez vide pour conserver la pièce jointe actuelle</em>
                                    @endif
                                </small>
                                @error('piece_jointe')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                                <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                                    <option value="brouillon" {{ old('statut', $courrier->statut) == 'brouillon' ? 'selected' : '' }}>
                                        Brouillon
                                    </option>
                                    <option value="envoye" {{ old('statut', $courrier->statut) == 'envoye' ? 'selected' : '' }}>
                                        Envoyé
                                    </option>
                                    <option value="archive" {{ old('statut', $courrier->statut) == 'archive' ? 'selected' : '' }}>
                                        Archivé
                                    </option>
                                </select>
                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('courriers-normaux.show', $courrier) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Informations -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informations
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Référence</small>
                        <strong>{{ $courrier->reference }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Créé le</small>
                        <strong>{{ $courrier->created_at->format('d/m/Y à H:i') }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Dernière modification</small>
                        <strong>{{ $courrier->updated_at->format('d/m/Y à H:i') }}</strong>
                    </div>

                    @if($courrier->template)
                    <div class="mb-0">
                        <small class="text-muted d-block mb-1">Template utilisé</small>
                        <strong>{{ $courrier->template->titre }}</strong>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Aide -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="bi bi-lightbulb text-warning me-2"></i>
                        Conseils de modification
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Relisez attentivement avant de sauvegarder
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Vous pouvez remplacer la pièce jointe
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Changez le statut selon l'avancement
                        </li>
                        <li>
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Les modifications sont historisées
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
#contenu {
    font-family: 'Courier New', monospace;
    font-size: 14px;
}
</style>
@endsection