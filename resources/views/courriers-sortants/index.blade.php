@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="mb-0">
                    <i class="bi bi-envelope-paper me-2"></i>
                    Courriers Sortants
                </h2>
                <a href="{{ route('courriers-sortants.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>
                    Nouveau courrier
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('courriers-sortants.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Rechercher</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Référence, destinataire, navire, sujet..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Statut</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Tous</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillons</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Envoyés</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archivés</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary me-2">
                        <i class="bi bi-search me-1"></i> Filtrer
                    </button>
                    <a href="{{ route('courriers-sortants.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total</p>
                            <h4 class="mb-0">{{ \App\Models\CourrierSortant::count() }}</h4>
                        </div>
                        <i class="bi bi-envelope-paper fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Brouillons</p>
                            <h4 class="mb-0">{{ \App\Models\CourrierSortant::drafts()->count() }}</h4>
                        </div>
                        <i class="bi bi-pencil-square fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Envoyés</p>
                            <h4 class="mb-0">{{ \App\Models\CourrierSortant::sent()->count() }}</h4>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-secondary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Archivés</p>
                            <h4 class="mb-0">{{ \App\Models\CourrierSortant::where('status', 'archived')->count() }}</h4>
                        </div>
                        <i class="bi bi-archive fs-1 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des courriers -->
    <div class="card">
        <div class="card-body">
            @if($courriers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Date</th>
                                <th>Destinataire</th>
                                <th>Navire</th>
                                <th>Sujet</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courriers as $courrier)
                                <tr>
                                    <td>
                                        <strong>{{ $courrier->reference_number }}</strong>
                                    </td>
                                    <td>{{ $courrier->letter_date->format('d/m/Y') }}</td>
                                    <td>
                                        <div>{{ $courrier->to_name }}</div>
                                        <small class="text-muted">{{ $courrier->to_title }}</small>
                                    </td>
                                    <td>{{ $courrier->to_vessel ?? '-' }}</td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 300px;" 
                                             title="{{ $courrier->subject }}">
                                            {{ $courrier->subject }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($courrier->status === 'draft')
                                            <span class="badge bg-warning">Brouillon</span>
                                        @elseif($courrier->status === 'sent')
                                            <span class="badge bg-success">Envoyé</span>
                                        @else
                                            <span class="badge bg-secondary">Archivé</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('courriers-sortants.show', $courrier) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('courriers-sortants.preview', $courrier) }}" 
                                               class="btn btn-sm btn-outline-info"
                                               title="Prévisualiser"
                                               target="_blank">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </a>
                                            <a href="{{ route('courriers-sortants.pdf', $courrier) }}" 
                                               class="btn btn-sm btn-outline-danger"
                                               title="Télécharger PDF">
                                                <i class="bi bi-file-pdf"></i>
                                            </a>
                                            <a href="{{ route('courriers-sortants.edit', $courrier) }}" 
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer"
                                                    onclick="confirmDelete('{{ $courrier->id }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <form id="delete-form-{{ $courrier->id }}" 
                                              action="{{ route('courriers-sortants.destroy', $courrier) }}" 
                                              method="POST" 
                                              class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $courriers->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-envelope-paper display-1 text-muted"></i>
                    <p class="mt-3 text-muted">Aucun courrier sortant trouvé</p>
                    <a href="{{ route('courriers-sortants.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        Créer le premier courrier
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce courrier ?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
@endsection