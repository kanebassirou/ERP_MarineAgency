@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center text-white">
                        <div>
                            <h2 class="mb-2 fw-bold">
                                <i class="bi bi-grid-3x3-gap me-2"></i>
                                Gestion des Catégories de Templates
                            </h2>
                            <p class="mb-0 opacity-75">Organisez vos templates par catégories</p>
                        </div>
                        <a href="{{ route('admin.templates.categories.create') }}" class="btn btn-light btn-lg shadow-sm">
                            <i class="bi bi-plus-circle me-2"></i>
                            Nouvelle Catégorie
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-x-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Liste des catégories -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-list-ul me-2"></i>
                Liste des Catégories
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-3" style="width: 50px;">Ordre</th>
                            <th class="border-0 py-3" style="width: 80px;">Icône</th>
                            <th class="border-0 py-3">Nom</th>
                            <th class="border-0 py-3">Description</th>
                            <th class="border-0 py-3" style="width: 100px;">Templates</th>
                            <th class="border-0 py-3" style="width: 100px;">Statut</th>
                            <th class="border-0 py-3 text-end" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td class="align-middle">
                                <span class="badge bg-secondary">{{ $category->ordre }}</span>
                            </td>
                            <td class="align-middle">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; background: {{ $category->couleur }}20;">
                                    <i class="bi {{ $category->icone }}" style="color: {{ $category->couleur }}; font-size: 1.2rem;"></i>
                                </div>
                            </td>
                            <td class="align-middle">
                                <strong>{{ $category->nom }}</strong>
                            </td>
                            <td class="align-middle">
                                <small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                            </td>
                            <td class="align-middle text-center">
                                <span class="badge rounded-pill" style="background: {{ $category->couleur }}20; color: {{ $category->couleur }};">
                                    {{ $category->templates_count }}
                                </span>
                            </td>
                            <td class="align-middle">
                                @if($category->actif)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </td>
                            <td class="align-middle text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.templates.categories.edit', $category) }}" 
                                       class="btn btn-outline-primary" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.templates.categories.destroy', $category) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    <p class="mb-0">Aucune catégorie disponible</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categories->hasPages())
        <div class="card-footer bg-white border-0">
            {{ $categories->links() }}
        </div>
        @endif
    </div>

    <!-- Lien vers gestion des templates -->
    <div class="mt-4">
        <a href="{{ route('admin.templates.templates.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-text me-2"></i>
            Gérer les Templates
        </a>
    </div>
</div>

<style>
.bg-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>
@endsection