@extends('layouts.app')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.templates.categories.index') }}">Catégories</a></li>
            <li class="breadcrumb-item active">{{ isset($category) ? 'Modifier' : 'Nouvelle' }} Catégorie</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient text-white py-3">
                    <h4 class="mb-0">
                        <i class="bi bi-{{ isset($category) ? 'pencil-square' : 'plus-circle' }} me-2"></i>
                        {{ isset($category) ? 'Modifier la Catégorie' : 'Nouvelle Catégorie' }}
                    </h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ isset($category) ? route('admin.templates.categories.update', $category) : route('admin.templates.categories.store') }}" 
                          method="POST">
                        @csrf
                        @if(isset($category))
                            @method('PUT')
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Nom de la catégorie <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nom" 
                                   class="form-control @error('nom') is-invalid @enderror" 
                                   value="{{ old('nom', $category->nom ?? '') }}" 
                                   required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="3">{{ old('description', $category->description ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Brève description de la catégorie</small>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Icône Bootstrap <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="icone" 
                                       class="form-control @error('icone') is-invalid @enderror" 
                                       value="{{ old('icone', $category->icone ?? 'bi-file-text') }}" 
                                       placeholder="bi-file-text"
                                       required>
                                @error('icone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    <a href="https://icons.getbootstrap.com/" target="_blank">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Voir les icônes disponibles
                                    </a>
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Couleur <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="color" name="couleur" 
                                           class="form-control form-control-color @error('couleur') is-invalid @enderror" 
                                           value="{{ old('couleur', $category->couleur ?? '#0d6efd') }}" 
                                           required>
                                    <input type="text" 
                                           class="form-control" 
                                           value="{{ old('couleur', $category->couleur ?? '#0d6efd') }}"
                                           readonly>
                                </div>
                                @error('couleur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Couleur de la catégorie (hex)</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Ordre d'affichage</label>
                            <input type="number" name="ordre" 
                                   class="form-control @error('ordre') is-invalid @enderror" 
                                   value="{{ old('ordre', $category->ordre ?? 1) }}" 
                                   min="0">
                            @error('ordre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Plus le nombre est petit, plus la catégorie apparaît en premier</small>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="actif" 
                                       class="form-check-input" 
                                       id="actif"
                                       {{ old('actif', $category->actif ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="actif">
                                    Catégorie active
                                </label>
                            </div>
                            <small class="text-muted">Les catégories inactives ne sont pas visibles lors de la création de courriers</small>
                        </div>

                        <!-- Aperçu -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Aperçu</label>
                            <div class="card border-0 shadow-sm" id="preview">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0">
                                            <div class="rounded-circle p-3 shadow-sm" id="preview-icon-container">
                                                <i class="bi bi-file-text fs-2" id="preview-icon"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h5 class="card-title fw-bold mb-2" id="preview-title">Nom de la catégorie</h5>
                                            <p class="card-text text-muted small mb-0" id="preview-desc">Description de la catégorie</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('admin.templates.categories.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>
                                {{ isset($category) ? 'Mettre à jour' : 'Créer la catégorie' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nomInput = document.querySelector('input[name="nom"]');
    const descInput = document.querySelector('textarea[name="description"]');
    const iconeInput = document.querySelector('input[name="icone"]');
    const couleurInput = document.querySelector('input[name="couleur"]');
    
    const previewTitle = document.getElementById('preview-title');
    const previewDesc = document.getElementById('preview-desc');
    const previewIcon = document.getElementById('preview-icon');
    const previewIconContainer = document.getElementById('preview-icon-container');
    
    function updatePreview() {
        previewTitle.textContent = nomInput.value || 'Nom de la catégorie';
        previewDesc.textContent = descInput.value || 'Description de la catégorie';
        
        // Mise à jour de l'icône
        const iconClass = iconeInput.value || 'bi-file-text';
        previewIcon.className = `bi ${iconClass} fs-2`;
        
        // Mise à jour de la couleur
        const couleur = couleurInput.value;
        previewIcon.style.color = couleur;
        previewIconContainer.style.background = couleur + '15';
        
        // Mise à jour du texte de la couleur
        const couleurText = couleurInput.nextElementSibling;
        couleurText.value = couleur;
    }
    
    nomInput.addEventListener('input', updatePreview);
    descInput.addEventListener('input', updatePreview);
    iconeInput.addEventListener('input', updatePreview);
    couleurInput.addEventListener('input', updatePreview);
    
    // Initialisation
    updatePreview();
});
</script>
@endsection