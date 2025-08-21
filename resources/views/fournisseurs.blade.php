@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">Gestion des Fournisseurs</h1>
                    <p class="text-muted">Gestion des fournisseurs, contacts et informations</p>
                </div>
                <div>
                    <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Nouveau Fournisseur
                    </a>
                </div>
            </div>

            <!-- Onglets Bootstrap -->
            <ul class="nav nav-tabs mt-4 mb-3">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#liste">Liste des Fournisseurs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#statistiques">Statistiques</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#import">Import/Export</a>
                </li>
            </ul>

            <!-- Contenus des onglets -->
            <div class="tab-content">
                <!-- Liste des Fournisseurs -->
                <div class="tab-pane fade show active" id="liste">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5>Liste des Fournisseurs</h5>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control form-control-sm" id="searchFournisseur" placeholder="Rechercher un fournisseur..." style="width: 250px;">
                                    <select class="form-select form-select-sm" id="filterVille" style="width: 150px;">
                                        <option value="">Toutes les villes</option>
                                        @foreach($villes ?? [] as $ville)
                                            <option value="{{ $ville }}">{{ $ville }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover" id="fournisseursTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>
                                                <input type="checkbox" class="form-check-input" id="selectAll">
                                            </th>
                                            <th>Nom</th>
                                            <th>Email</th>
                                            <th>Téléphone</th>
                                            <th>Ville</th>
                                            <th>Pays</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($fournisseurs ?? [] as $fournisseur)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" class="form-check-input fournisseur-checkbox" value="{{ $fournisseur->id }}">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2">
                                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 32px; height: 32px;">
                                                                {{ strtoupper(substr($fournisseur->nom, 0, 1)) }}
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <strong>{{ $fournisseur->nom }}</strong>
                                                            @if($fournisseur->adresse)
                                                                <br><small class="text-muted">{{ Str::limit($fournisseur->adresse, 30) }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <a href="mailto:{{ $fournisseur->email }}" class="text-decoration-none">
                                                        {{ $fournisseur->email }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="tel:{{ $fournisseur->telephone }}" class="text-decoration-none">
                                                        {{ $fournisseur->telephone }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark">{{ $fournisseur->ville ?? 'N/A' }}</span>
                                                </td>
                                                <td>{{ $fournisseur->pays ?? 'Sénégal' }}</td>
                                                <td>
                                                    @if($fournisseur->statut === 'Actif')
                                                        <span class="badge bg-success">Actif</span>
                                                    @elseif($fournisseur->statut === 'Inactif')
                                                        <span class="badge bg-secondary">Inactif</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">En attente</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('fournisseurs.show', $fournisseur) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-outline-info" title="Contacter" onclick="contacterFournisseur('{{ $fournisseur->email }}', '{{ $fournisseur->telephone }}')">
                                                            <i class="bi bi-telephone"></i>
                                                        </button>
                                                        <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce fournisseur ?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-4">
                                                    <i class="bi bi-people display-4 d-block mb-3"></i>
                                                    <p class="mb-0">Aucun fournisseur trouvé</p>
                                                    <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary mt-2">
                                                        <i class="bi bi-plus-circle"></i> Ajouter le premier fournisseur
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Actions en lot -->
                            @if(($fournisseurs ?? collect())->count() > 0)
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="exportSelected" disabled>
                                            <i class="bi bi-download"></i> Exporter la sélection
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="deleteSelected" disabled>
                                            <i class="bi bi-trash"></i> Supprimer la sélection
                                        </button>
                                    </div>
                                    <div class="text-muted">
                                        <small>{{ ($fournisseurs ?? collect())->count() }} fournisseur(s) au total</small>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="tab-pane fade" id="statistiques">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">{{ ($fournisseurs ?? collect())->count() }}</h4>
                                            <p class="mb-0">Total Fournisseurs</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="bi bi-people display-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">{{ ($fournisseurs ?? collect())->where('statut', 'Actif')->count() }}</h4>
                                            <p class="mb-0">Fournisseurs Actifs</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="bi bi-check-circle display-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">{{ ($fournisseurs ?? collect())->where('statut', 'En attente')->count() }}</h4>
                                            <p class="mb-0">En Attente</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="bi bi-clock display-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-0">{{ ($fournisseurs ?? collect())->unique('ville')->count() }}</h4>
                                            <p class="mb-0">Villes</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="bi bi-geo-alt display-6"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Répartition par Ville</h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Graphique de répartition par ville à implémenter
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Évolution des Fournisseurs</h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Graphique d'évolution à implémenter
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Import/Export -->
                <div class="tab-pane fade" id="import">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Importer des Fournisseurs</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('fournisseurs.import') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="file" class="form-label">Fichier Excel/CSV</label>
                                            <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                                            <div class="form-text">Formats acceptés : Excel (.xlsx, .xls) ou CSV</div>
                                        </div>
                                        <div class="mb-3">
                                            <a href="{{ route('fournisseurs.template') }}" class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-download"></i> Télécharger le modèle
                                            </a>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-upload"></i> Importer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Exporter des Fournisseurs</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('fournisseurs.export') }}" class="btn btn-success">
                                            <i class="bi bi-download"></i> Exporter tous les fournisseurs
                                        </a>
                                        <button type="button" class="btn btn-outline-success" id="exportFiltered" disabled>
                                            <i class="bi bi-download"></i> Exporter la sélection
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page des fournisseurs chargée');
    
    // Gestion de la sélection multiple
    const selectAll = document.getElementById('selectAll');
    const fournisseurCheckboxes = document.querySelectorAll('.fournisseur-checkbox');
    const exportSelected = document.getElementById('exportSelected');
    const deleteSelected = document.getElementById('deleteSelected');
    const exportFiltered = document.getElementById('exportFiltered');
    
    // Sélectionner/désélectionner tous
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            fournisseurCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateActionButtons();
        });
    }
    
    // Mise à jour des boutons d'action
    fournisseurCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateActionButtons);
    });
    
    function updateActionButtons() {
        const selectedCount = document.querySelectorAll('.fournisseur-checkbox:checked').length;
        exportSelected.disabled = selectedCount === 0;
        deleteSelected.disabled = selectedCount === 0;
        exportFiltered.disabled = selectedCount === 0;
    }
    
    // Recherche en temps réel
    const searchInput = document.getElementById('searchFournisseur');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#fournisseursTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    // Filtre par ville
    const filterVille = document.getElementById('filterVille');
    if (filterVille) {
        filterVille.addEventListener('change', function() {
            const selectedVille = this.value.toLowerCase();
            const rows = document.querySelectorAll('#fournisseursTable tbody tr');
            
            rows.forEach(row => {
                const villeCell = row.querySelector('td:nth-child(5)');
                if (villeCell) {
                    const ville = villeCell.textContent.toLowerCase();
                    row.style.display = !selectedVille || ville.includes(selectedVille) ? '' : 'none';
                }
            });
        });
    }
});

// Fonction pour contacter un fournisseur
function contacterFournisseur(email, telephone) {
    const message = `Comment souhaitez-vous contacter ce fournisseur ?\n\nEmail: ${email}\nTéléphone: ${telephone}`;
    const choice = confirm(message);
    
    if (choice) {
        // Ouvrir l'email
        window.open(`mailto:${email}`, '_blank');
    } else {
        // Appeler le téléphone
        window.open(`tel:${telephone}`, '_blank');
    }
}
</script>
@endpush

@push('styles')
<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.01);
    transition: all 0.2s ease;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: 0.375rem;
}

.btn-group .btn {
    margin-right: 0.25rem;
    border-radius: 0.375rem;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transition: box-shadow 0.15s ease-in-out;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
</style>
@endpush
@endsection
