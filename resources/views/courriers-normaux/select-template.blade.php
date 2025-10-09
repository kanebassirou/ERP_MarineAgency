@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.index') }}">Courriers Normaux</a></li>
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.select-categorie') }}">Catégories</a></li>
            <li class="breadcrumb-item active">{{ $category->nom }}</li>
        </ol>
    </nav>

    <!-- Header avec catégorie -->
    <div class="card border-0 shadow-sm mb-5" style="background: linear-gradient(135deg, {{ $category->couleur }}15 0%, {{ $category->couleur }}05 100%);">
        <div class="card-body p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle p-3 me-3 shadow-sm" style="background: {{ $category->couleur }};">
                    <i class="bi {{ $category->icone }} fs-1 text-white"></i>
                </div>
                <div>
                    <h2 class="mb-2 fw-bold">{{ $category->nom }}</h2>
                    <p class="mb-0 text-muted">{{ $category->description }}</p>
                    <small class="text-muted">
                        <i class="bi bi-file-text me-1"></i>
                        {{ $templates->count() }} template(s) disponible(s)
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Templates Grid -->
    <div class="row g-4">
        @forelse($templates as $template)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 template-card" style="transition: all 0.3s ease;">
                <div class="card-body p-4">
                    <!-- Header du template -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h5 class="card-title fw-bold mb-2">{{ $template->nom }}</h5>
                            <p class="card-text text-muted small">{{ $template->description }}</p>
                        </div>
                        @if($template->utilisation_count > 0)
                        <span class="badge bg-light text-dark ms-2">
                            <i class="bi bi-graph-up me-1"></i>
                            {{ $template->utilisation_count }}
                        </span>
                        @endif
                    </div>

                    <!-- Aperçu du contenu -->
                    <div class="mb-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted d-block mb-2">
                                <i class="bi bi-envelope me-1"></i>
                                <strong>Objet :</strong>
                            </small>
                            <small class="d-block text-truncate">{{ $template->objet }}</small>
                        </div>
                    </div>

                    <!-- Variables du template -->
                    @php
                        $variables = $template->extractVariables();
                    @endphp
                    @if(!empty($variables))
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2">
                            <i class="bi bi-code-square me-1"></i>
                            Variables requises :
                        </small>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(array_slice($variables, 0, 4) as $var)
                            <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $var }}</span>
                            @endforeach
                            @if(count($variables) > 4)
                            <span class="badge bg-secondary bg-opacity-10 text-dark">+{{ count($variables) - 4 }}</span>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('courriers-normaux.create', ['template_id' => $template->id]) }}" 
                           class="btn btn-primary">
                            <i class="bi bi-file-earmark-plus me-2"></i>
                            Utiliser ce template
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#previewModal{{ $template->id }}">
                            <i class="bi bi-eye me-1"></i>
                            Aperçu complet
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Aperçu -->
        <div class="modal fade" id="previewModal{{ $template->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header" style="background: {{ $category->couleur }}15;">
                        <h5 class="modal-title fw-bold">{{ $template->nom }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Objet :</label>
                            <div class="p-3 bg-light rounded">{{ $template->objet }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contenu :</label>
                            <div class="p-3 bg-light rounded" style="white-space: pre-wrap;">{{ $template->contenu }}</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <a href="{{ route('courriers-normaux.create', ['template_id' => $template->id]) }}" 
                           class="btn btn-primary">
                            <i class="bi bi-file-earmark-plus me-2"></i>
                            Utiliser
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                    <h5 class="text-muted">Aucun template disponible</h5>
                    <p class="text-muted mb-4">Il n'y a pas encore de templates dans cette catégorie</p>
                    <a href="{{ route('courriers-normaux.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        Créer sans template
                    </a>
                </div>
            </div>
        </div>
        @endforelse

        <!-- Option créer sans template -->
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('courriers-normaux.create') }}" class="text-decoration-none">
                <div class="card border-2 border-dashed h-100" style="border-color: #dee2e6; transition: all 0.3s ease;">
                    <div class="card-body p-4 d-flex flex-column justify-content-center align-items-center text-center">
                        <div class="rounded-circle bg-light p-4 mb-3">
                            <i class="bi bi-file-earmark-plus fs-1 text-muted"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Créer sans template</h5>
                        <p class="text-muted small mb-0">Commencez avec un courrier vierge</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
.template-card {
    transition: all 0.3s ease;
}
.template-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 2rem rgba(0,0,0,.15) !important;
}
.card.border-dashed {
    transition: all 0.3s ease;
}
.card.border-dashed:hover {
    border-color: #6c757d !important;
    background-color: #f8f9fa;
    transform: scale(1.02);
}
</style>
@endsection