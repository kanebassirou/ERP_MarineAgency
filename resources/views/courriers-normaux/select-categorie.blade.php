@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('courriers-normaux.index') }}">Courriers Normaux</a></li>
            <li class="breadcrumb-item active">Sélectionner une catégorie</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold mb-3">
            <i class="bi bi-grid-3x3-gap text-primary me-2"></i>
            Choisissez une Catégorie
        </h1>
        <p class="lead text-muted">Sélectionnez le type de courrier que vous souhaitez créer</p>
    </div>

    <!-- Catégories Grid -->
    <div class="row g-4">
        @foreach($categories as $category)
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('courriers-normaux.select-template', $category->id) }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm h-100 category-card" style="transition: all 0.3s ease;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle p-3 shadow-sm" style="background: {{ $category->couleur }}15;">
                                    <i class="bi {{ $category->icone }} fs-2" style="color: {{ $category->couleur }};"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title fw-bold mb-2">{{ $category->nom }}</h5>
                                <p class="card-text text-muted small mb-0">{{ $category->description }}</p>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <div>
                                <span class="badge rounded-pill" style="background: {{ $category->couleur }}20; color: {{ $category->couleur }};">
                                    <i class="bi bi-file-text me-1"></i>
                                    {{ $category->templates_actifs_count }} template(s)
                                </span>
                            </div>
                            <i class="bi bi-arrow-right-circle fs-5" style="color: {{ $category->couleur }};"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach

        <!-- Option pour créer sans template -->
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
.category-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
}

.card.border-dashed:hover {
    border-color: #6c757d !important;
    background-color: #f8f9fa;
}
</style>
@endsection