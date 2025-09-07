@extends('layouts.app')

@section('title', 'Détails de l\'Observation')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            @if ($observation->type === 'observation')
                                <i class="bi bi-eye me-2 text-success"></i>
                            @else
                                <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
                            @endif
                            {{ $observation->title }}
                        </h1>
                        <p class="text-muted mb-0">{{ $observation->type_label }} - {{ $observation->navire->nom }}</p>
                    </div>
                    <div>
                        <a href="{{ route('navires.observations.edit', $observation) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil me-2"></i>Modifier
                        </a>
                        <a href="{{ route('navires.observations.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Observation Details -->
        <div class="row">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            @if ($observation->type === 'observation')
                                <div class="badge bg-success bg-opacity-10 text-success me-3 p-2">
                                    <i class="bi bi-eye fs-4"></i>
                                </div>
                            @else
                                <div class="badge bg-warning bg-opacity-10 text-warning me-3 p-2">
                                    <i class="bi bi-exclamation-triangle fs-4"></i>
                                </div>
                            @endif
                            <div>
                                <h5 class="mb-1 fw-bold">{{ $observation->title }}</h5>
                                <div class="d-flex align-items-center text-muted">
                                    @if ($observation->type === 'observation')
                                        <span class="badge bg-success me-2">{{ $observation->type_label }}</span>
                                    @else
                                        <span class="badge bg-warning me-2">{{ $observation->type_label }}</span>
                                    @endif
                                    <small>{{ $observation->formatted_date_time }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">Description</h6>
                        <div class="bg-light rounded p-3">
                            <p class="mb-0">{{ $observation->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Information Panel -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-info-circle me-2"></i>Informations
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="small text-muted fw-medium">Navire</label>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-ship me-2 text-primary"></i>
                                    <strong>{{ $observation->navire->nom }}</strong>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="small text-muted fw-medium">Date</label>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-calendar3 me-2 text-info"></i>
                                    <span>{{ $observation->entry_date->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="small text-muted fw-medium">Heure</label>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-clock me-2 text-info"></i>
                                    <span>{{ $observation->time }}</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="small text-muted fw-medium">Type</label>
                                <div class="d-flex align-items-center">
                                    @if ($observation->type === 'observation')
                                        <i class="bi bi-eye me-2 text-success"></i>
                                        <span class="badge bg-success">{{ $observation->type_label }}</span>
                                    @else
                                        <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
                                        <span class="badge bg-warning">{{ $observation->type_label }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <small class="text-muted">
                            <i class="bi bi-clock-history me-1"></i>
                            Créé le {{ $observation->created_at->format('d/m/Y à H:i') }}
                            @if ($observation->updated_at != $observation->created_at)
                                <br><i class="bi bi-pencil me-1"></i>
                                Modifié le {{ $observation->updated_at->format('d/m/Y à H:i') }}
                            @endif
                        </small>
                    </div>
                </div>

                <!-- Actions Panel -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-bottom">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-gear me-2"></i>Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('navires.observations.edit', $observation) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Modifier cette observation
                            </a>
                            <a href="{{ route('navires.observations.create', ['navire_id' => $observation->navire_id]) }}"
                                class="btn btn-outline-info">
                                <i class="bi bi-plus-circle me-2"></i>Nouvelle observation pour ce navire
                            </a>
                            <a href="{{ route('navires.observations.index', ['navire_id' => $observation->navire_id]) }}"
                                class="btn btn-outline-secondary">
                                <i class="bi bi-list me-2"></i>Toutes les observations du navire
                            </a>
                            <hr class="my-2">
                            <button class="btn btn-outline-danger" onclick="confirmDelete()">
                                <i class="bi bi-trash me-2"></i>Supprimer cette observation
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-2">
                    <h5 class="modal-title text-danger fw-bold" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Confirmer la suppression
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle me-2 text-warning"></i>
                            <div>
                                <strong>Attention !</strong> Cette action est irréversible.
                            </div>
                        </div>
                    </div>
                    <p class="mb-0">Êtes-vous sûr de vouloir supprimer définitivement l'observation/remarque
                        "<strong>{{ $observation->title }}</strong>" ?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Annuler
                    </button>
                    <form method="POST" action="{{ route('navires.observations.destroy', $observation) }}"
                        style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
@endsection
