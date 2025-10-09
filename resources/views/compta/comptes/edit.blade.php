@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0">
                    <i class="bi bi-pencil text-warning me-2"></i>
                    Modifier le Compte {{ $compte->code }}
                </h2>
                <a href="{{ route('comptes-comptables.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>

            <!-- Formulaire -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Modifier le Compte
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('comptes-comptables.update', $compte) }}">
                        @csrf
                        @method('PUT')

                        <!-- Code (non modifiable) -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Code du Compte</label>
                            <input type="text"
                                   class="form-control bg-light"
                                   value="{{ $compte->code }}"
                                   disabled>
                            <small class="form-text text-muted">
                                <i class="bi bi-lock me-1"></i>
                                Le code ne peut pas être modifié pour maintenir l'intégrité comptable
                            </small>
                        </div>

                        <!-- Intitulé -->
                        <div class="mb-4">
                            <label for="intitule" class="form-label fw-semibold">
                                Intitulé du Compte <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('intitule') is-invalid @enderror"
                                   id="intitule"
                                   name="intitule"
                                   value="{{ old('intitule', $compte->intitule) }}"
                                   required>
                            @error('intitule')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description <span class="text-muted">(optionnel)</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description"
                                      name="description"
                                      rows="3">{{ old('description', $compte->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info -->
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Attention :</strong> La modification de l'intitulé ne modifie pas les écritures existantes.
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('comptes-comptables.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-warning text-dark">
                                <i class="bi bi-save me-2"></i>Enregistrer les Modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

