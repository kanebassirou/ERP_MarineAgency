@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header avec gradient -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-white">
                            <h2 class="mb-2 fw-bold">
                                <i class="bi bi-envelope-paper me-2"></i>
                                Gestion des Courriers Normaux
                            </h2>
                            <p class="mb-0 opacity-75">Créez et gérez vos courriers avec des templates personnalisés</p>
                        </div>
                        <a href="{{ route('courriers-normaux.select-categorie') }}" class="btn btn-light btn-lg shadow-sm">
                            <i class="bi bi-plus-circle me-2"></i>
                            Nouveau Courrier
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

    <!-- Statistiques rapides -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                                <i class="bi bi-envelope-check text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total</h6>
                            <h3 class="mb-0 fw-bold">{{ $courriers->total() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                                <i class="bi bi-pencil-square text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Brouillons</h6>
                            <h3 class="mb-0 fw-bold">{{ $courriers->where('statut', 'brouillon')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-success bg-opacity-10 p-3">
                                <i class="bi bi-send-check text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Envoyés</h6>
                            <h3 class="mb-0 fw-bold">{{ $courriers->where('statut', 'envoye')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-info bg-opacity-10 p-3">
                                <i class="bi bi-archive text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Archivés</h6>
                            <h3 class="mb-0 fw-bold">{{ $courriers->where('statut', 'archive')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des courriers -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-list-ul me-2"></i>
                    Liste des Courriers
                </h5>
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-0 bg-light" placeholder="Rechercher...">
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 py-3">Référence</th>
                            <th class="border-0 py-3">Destinataire</th>
                            <th class="border-0 py-3">Objet</th>
                            <th class="border-0 py-3">Statut</th>
                            <th class="border-0 py-3">Date</th>
                            <th class="border-0 py-3 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courriers as $courrier)
                        <tr>
                            <td class="align-middle">
                                <span class="badge bg-secondary bg-opacity-10 text-dark fw-normal">
                                    {{ $courrier->reference }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <div>
                                    <div class="fw-semibold">{{ $courrier->destinataire_nom }}</div>
                                    <small class="text-muted">{{ $courrier->destinataire_email }}</small>
                                </div>
                            </td>
                            <td class="align-middle">
                                <span class="text-truncate d-inline-block" style="max-width: 250px;" title="{{ $courrier->objet }}">
                                    {{ $courrier->objet }}
                                </span>
                            </td>
                            <td class="align-middle">
                                {!! $courrier->statut_badge !!}
                            </td>
                            <td class="align-middle">
                                <small class="text-muted">
                                    {{ $courrier->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td class="align-middle text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('courriers-normaux.show', $courrier) }}" class="btn btn-outline-primary" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('courriers-normaux.edit', $courrier) }}" class="btn btn-outline-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('courriers-normaux.destroy', $courrier) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce courrier?')">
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
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    <p class="mb-0">Aucun courrier disponible</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($courriers->hasPages())
        <div class="card-footer bg-white border-0">
            {{ $courriers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection