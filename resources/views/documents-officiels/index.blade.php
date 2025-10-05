@extends('layouts.app')

@section('content')
<div class="container-fluid documents-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800">Documents Officiels</h1>
            <p class="text-muted">Gestion des attestations et certificats</p>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('documents-officiels.create', ['type' => 'attestation']) }}" 
               class="btn btn-primary">
                <i class="bi bi-file-plus me-1"></i> Nouvelle Attestation
            </a>
            <a href="{{ route('documents-officiels.create', ['type' => 'certificat']) }}" 
               class="btn btn-success">
                <i class="bi bi-award me-1"></i> Nouveau Certificat
            </a>
        </div>
    </div>

    <!-- Actions en lot -->
    <div id="bulkActions" class="card mb-4" style="display: none;">
        <div class="card-body bg-light">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h6 class="mb-0">
                        <i class="bi bi-check-square me-2"></i>
                        <span id="selectedCount">0</span> document(s) sélectionné(s)
                    </h6>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group" role="group">
                        <button type="button" 
                                class="btn btn-outline-success btn-sm" 
                                id="bulkDownload">
                            <i class="bi bi-download me-1"></i> Télécharger la sélection
                        </button>
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm" 
                                id="bulkDelete">
                            <i class="bi bi-trash me-1"></i> Supprimer la sélection
                        </button>
                        <button type="button" 
                                class="btn btn-outline-secondary btn-sm"
                                onclick="clearAllSelections()">
                            <i class="bi bi-x-circle me-1"></i> Désélectionner tout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('documents-officiels.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Recherche</label>
                    <input type="text" 
                           class="form-control" 
                           id="search" 
                           name="search"
                           placeholder="N°, nom, prénom ou objet..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Tous</option>
                        <option value="attestation" {{ request('type') === 'attestation' ? 'selected' : '' }}>
                            Attestation
                        </option>
                        <option value="certificat" {{ request('type') === 'certificat' ? 'selected' : '' }}>
                            Certificat
                        </option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous</option>
                        <option value="brouillon" {{ request('statut') === 'brouillon' ? 'selected' : '' }}>
                            Brouillon
                        </option>
                        <option value="finalise" {{ request('statut') === 'finalise' ? 'selected' : '' }}>
                            Finalisé
                        </option>
                        <option value="envoye" {{ request('statut') === 'envoye' ? 'selected' : '' }}>
                            Envoyé
                        </option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                    <a href="{{ route('documents-officiels.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <i class="bi bi-file-text display-4 text-primary"></i>
                    <h4 class="mt-2">{{ $documents->where('type', 'attestation')->count() }}</h4>
                    <p class="text-muted mb-0">Attestations</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <i class="bi bi-award display-4 text-success"></i>
                    <h4 class="mt-2">{{ $documents->where('type', 'certificat')->count() }}</h4>
                    <p class="text-muted mb-0">Certificats</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <i class="bi bi-clock display-4 text-warning"></i>
                    <h4 class="mt-2">{{ $documents->where('statut', 'brouillon')->count() }}</h4>
                    <p class="text-muted mb-0">En brouillon</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center bg-light">
                <div class="card-body">
                    <i class="bi bi-check-circle display-4 text-info"></i>
                    <h4 class="mt-2">{{ $documents->where('statut', 'finalise')->count() }}</h4>
                    <p class="text-muted mb-0">Finalisés</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des documents -->
    <div class="card">
        <div class="card-body">
            @if($documents->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="30">
                                    <div class="form-check">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="selectAll">
                                        <label class="form-check-label" for="selectAll">
                                            <span class="visually-hidden">Tout sélectionner</span>
                                        </label>
                                    </div>
                                </th>
                                <th>N° Document</th>
                                <th>Type</th>
                                <th>Bénéficiaire</th>
                                <th>Objet</th>
                                <th>Date d'émission</th>
                                <th>Statut</th>
                                <th>Créé par</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($documents as $document)
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input item-checkbox" 
                                                   type="checkbox" 
                                                   value="{{ $document->id }}"
                                                   id="check_{{ $document->id }}">
                                            <label class="form-check-label" for="check_{{ $document->id }}">
                                                <span class="visually-hidden">Sélectionner ce document</span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>{{ $document->numero_document }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $document->type === 'attestation' ? 'primary' : 'success' }}">
                                            {{ $document->type_formatte }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $document->nom_complet_beneficiaire }}</strong>
                                            @if($document->poste_beneficiaire)
                                                <br><small class="text-muted">{{ $document->poste_beneficiaire }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ Str::limit($document->objet, 50) }}</td>
                                    <td>{{ $document->date_emission_formattee }}</td>
                                    <td>
                                        @php
                                            $badgeClass = [
                                                'brouillon' => 'bg-warning',
                                                'finalise' => 'bg-info',
                                                'envoye' => 'bg-success'
                                            ][$document->statut] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $document->statut_formatte }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $document->createdBy->name ?? 'N/A' }}
                                        <br><small class="text-muted">{{ $document->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <!-- Voir -->
                                            <a href="{{ route('documents-officiels.show', $document) }}" 
                                               class="btn btn-outline-info" 
                                               title="Voir">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Modifier -->
                                            @if($document->estModifiable())
                                                <a href="{{ route('documents-officiels.edit', $document) }}" 
                                                   class="btn btn-outline-warning" 
                                                   title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endif

                                            <!-- Télécharger -->
                                            @if($document->estFinalise())
                                                <a href="{{ route('documents-officiels.download', $document) }}" 
                                                   class="btn btn-outline-success" 
                                                   title="Télécharger"
                                                   target="_blank">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            @endif

                                            <!-- Menu dropdown pour plus d'actions -->
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    @if($document->estModifiable())
                                                        <li>
                                                            <button class="dropdown-item" 
                                                                    onclick="finalizeDocument({{ $document->id }})">
                                                                <i class="bi bi-check-circle me-2"></i>Finaliser
                                                            </button>
                                                        </li>
                                                    @endif
                                                    
                                                    @if($document->estFinalise())
                                                        <li>
                                                            <a class="dropdown-item" 
                                                               href="{{ route('documents-officiels.preview', $document) }}" 
                                                               target="_blank">
                                                                <i class="bi bi-eye me-2"></i>Prévisualiser PDF
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item" 
                                                                    onclick="markAsSent({{ $document->id }})">
                                                                <i class="bi bi-send me-2"></i>Marquer comme envoyé
                                                            </button>
                                                        </li>
                                                    @endif

                                                    <li>
                                                        <a class="dropdown-item" 
                                                           href="{{ route('documents-officiels.duplicate', $document) }}">
                                                            <i class="bi bi-files me-2"></i>Dupliquer
                                                        </a>
                                                    </li>

                                                    @if($document->statut !== 'envoye')
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item text-danger" 
                                                                    onclick="confirmDelete({{ $document->id }}, '{{ $document->numero_document }}')">
                                                                <i class="bi bi-trash me-2"></i>Supprimer
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $documents->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-file-text display-1 text-muted"></i>
                    <h4 class="mt-3">Aucun document trouvé</h4>
                    <p class="text-muted">Commencez par créer votre premier document officiel.</p>
                    <div class="mt-3">
                        <a href="{{ route('documents-officiels.create', ['type' => 'attestation']) }}" 
                           class="btn btn-primary me-2">
                            <i class="bi bi-file-plus me-1"></i> Créer une attestation
                        </a>
                        <a href="{{ route('documents-officiels.create', ['type' => 'certificat']) }}" 
                           class="btn btn-success">
                            <i class="bi bi-award me-1"></i> Créer un certificat
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Confirmer la suppression
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning border-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Attention !</strong> Cette action est irréversible.
                </div>
                <p class="mb-3">Êtes-vous sûr de vouloir supprimer le document <strong id="documentNumber"></strong> ?</p>
                <div class="bg-light p-3 rounded">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Le document et tous ses fichiers associés seront définitivement supprimés de la base de données.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-1"></i> Supprimer définitivement
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour suppression en lot -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-labelledby="bulkDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="bulkDeleteModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Suppression en lot
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger border-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Attention !</strong> Vous êtes sur le point de supprimer plusieurs documents.
                </div>
                <p class="mb-3">
                    Êtes-vous sûr de vouloir supprimer <strong id="bulkDeleteCount">0</strong> document(s) sélectionné(s) ?
                </p>
                <div class="bg-light p-3 rounded">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Cette action est irréversible. Tous les documents et leurs fichiers seront définitivement supprimés.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Annuler
                </button>
                <button type="button" class="btn btn-danger" id="confirmBulkDeleteBtn">
                    <i class="bi bi-trash me-1"></i> Supprimer la sélection
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.documents-index .table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
}

.documents-index .badge {
    font-size: 0.75em;
    padding: 0.375em 0.75em;
}

.documents-index .btn-group .btn {
    border: 1px solid #dee2e6;
}

.documents-index .btn-group .btn:hover {
    z-index: 2;
}

.documents-index .timeline {
    position: relative;
    padding-left: 30px;
}

.documents-index .timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.documents-index .timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.documents-index .timeline-marker {
    position: absolute;
    left: -23px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
}

.documents-index .alert {
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 1rem;
}

.documents-index .alert-success {
    background-color: #d4edda;
    border-left: 4px solid #28a745;
    color: #155724;
}

.documents-index .alert-danger {
    background-color: #f8d7da;
    border-left: 4px solid #dc3545;
    color: #721c24;
}

.documents-index .alert-warning {
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
    color: #856404;
}

.documents-index .modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.documents-index .modal-header.bg-danger {
    border-bottom: none;
    border-radius: 12px 12px 0 0;
}

.documents-index .modal-footer {
    border-top: 1px solid #e9ecef;
    border-radius: 0 0 12px 12px;
}

.documents-index .btn:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

.documents-index .loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #007bff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.documents-index .card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
    transition: box-shadow 0.15s ease-in-out;
}

.documents-index .card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.documents-index .form-check-input:checked {
    background-color: #007bff;
    border-color: #007bff;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuration globale
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (!csrfToken) {
        console.error('Token CSRF non trouvé ! Assurez-vous d\'avoir <meta name="csrf-token" content="{{ csrf_token() }}"> dans votre layout.');
        return;
    }

    let selectedIds = new Set();
    let currentDocumentId = null;
    let currentDocumentNumber = null;

    // =====================================
    // GESTION DES SÉLECTIONS
    // =====================================
    
    function initializeSelections() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');

        // Gestion du "Tout sélectionner"
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const checked = this.checked;
                itemCheckboxes.forEach(checkbox => {
                    checkbox.checked = checked;
                    toggleSelection(checkbox.value, checked);
                });
            });
        }

        // Gestion des sélections individuelles
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                toggleSelection(this.value, this.checked);
                updateSelectAllState();
            });
        });
    }

    function toggleSelection(id, selected) {
        if (selected) {
            selectedIds.add(id);
        } else {
            selectedIds.delete(id);
        }
        updateBulkActionsVisibility();
    }

    function updateSelectAllState() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;

        if (!selectAllCheckbox) return;

        if (checkedCount === 0) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = false;
        } else if (checkedCount === itemCheckboxes.length) {
            selectAllCheckbox.indeterminate = false;
            selectAllCheckbox.checked = true;
        } else {
            selectAllCheckbox.indeterminate = true;
            selectAllCheckbox.checked = false;
        }
    }

    function updateBulkActionsVisibility() {
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');

        if (bulkActions) {
            if (selectedIds.size > 0) {
                bulkActions.style.display = 'block';
                if (selectedCount) {
                    selectedCount.textContent = selectedIds.size;
                }
            } else {
                bulkActions.style.display = 'none';
            }
        }
    }

    // Fonction globale pour désélectionner tout
    window.clearAllSelections = function() {
        selectedIds.clear();
        document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selectAll').checked = false;
        updateBulkActionsVisibility();
    };

    // =====================================
    // SUPPRESSION INDIVIDUELLE
    // =====================================

    window.confirmDelete = function(id, numero) {
        console.log('confirmDelete appelée:', { id, numero });
        
        currentDocumentId = id;
        currentDocumentNumber = numero;
        
        document.getElementById('documentNumber').textContent = numero;
        
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Supprimer définitivement';
        
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    };

    // Gestionnaire du bouton de confirmation
    document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
        if (!currentDocumentId) {
            console.error('Aucun document sélectionné');
            return;
        }
        performDelete(currentDocumentId, currentDocumentNumber);
    });

    function performDelete(id, numero) {
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const originalText = confirmBtn.innerHTML;
        
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<span class="loading me-1"></span> Suppression en cours...';

        console.log('Suppression du document ID:', id);

        fetch(`/documents-officiels/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            console.log('Statut de la réponse:', response.status);
            
            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}: ${response.statusText}`);
            }
            
            return response.json().catch(() => {
                console.log('Réponse non-JSON, rechargement de la page');
                window.location.reload();
                return null;
            });
        })
        .then(data => {
            if (data === null) return;
            
            console.log('Données reçues:', data);
            
            if (data.success) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
                if (modal) modal.hide();
                
                showAlert(data.message || `Document ${numero} supprimé avec succès.`, 'success');
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                throw new Error(data.error || 'Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Erreur suppression:', error);
            showAlert(`Erreur lors de la suppression: ${error.message}`, 'danger');
            
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalText;
        });
    }

    // =====================================
    // SUPPRESSION EN LOT
    // =====================================

    document.getElementById('bulkDelete')?.addEventListener('click', function() {
        if (selectedIds.size === 0) {
            showAlert('Veuillez sélectionner au moins un document.', 'warning');
            return;
        }

        document.getElementById('bulkDeleteCount').textContent = selectedIds.size;
        const modal = new bootstrap.Modal(document.getElementById('bulkDeleteModal'));
        modal.show();
    });

    document.getElementById('confirmBulkDeleteBtn')?.addEventListener('click', function() {
        performBulkDelete();
    });

    function performBulkDelete() {
        const confirmBtn = document.getElementById('confirmBulkDeleteBtn');
        const originalText = confirmBtn.innerHTML;
        
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<span class="loading me-1"></span> Suppression en cours...';

        fetch('/documents-officiels/bulk-destroy', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                ids: Array.from(selectedIds)
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('bulkDeleteModal'));
                if (modal) modal.hide();
                
                showAlert(data.message, 'success');
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                throw new Error(data.error || 'Erreur lors de la suppression');
            }
        })
        .catch(error => {
            console.error('Erreur suppression en lot:', error);
            showAlert(`Erreur lors de la suppression: ${error.message}`, 'danger');
        })
        .finally(() => {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalText;
        });
    }

    // =====================================
    // AUTRES ACTIONS
    // =====================================

    window.finalizeDocument = function(id) {
        if (confirm('Êtes-vous sûr de vouloir finaliser ce document ? Il ne pourra plus être modifié après.')) {
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            
            button.disabled = true;
            button.innerHTML = '<span class="loading"></span>';
            
            fetch(`/documents-officiels/${id}/finalize`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur: ' + (data.error || 'Une erreur est survenue'));
                }
            })
            .catch(error => {
                alert('Erreur: ' + error.message);
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = originalText;
            });
        }
    };

    window.markAsSent = function(id) {
        if (confirm('Marquer ce document comme envoyé ?')) {
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            
            button.disabled = true;
            button.innerHTML = '<span class="loading"></span>';
            
            fetch(`/documents-officiels/${id}/mark-as-sent`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erreur: ' + (data.error || 'Une erreur est survenue'));
                }
            })
            .catch(error => {
                alert('Erreur: ' + error.message);
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = originalText;
            });
        }
    };

    // =====================================
    // TÉLÉCHARGEMENT EN LOT
    // =====================================

    document.getElementById('bulkDownload')?.addEventListener('click', async function() {
        if (selectedIds.size === 0) {
            showAlert('Veuillez sélectionner au moins un document.', 'warning');
            return;
        }

        const button = this;
        const originalText = button.innerHTML;
        
        try {
            button.disabled = true;
            button.innerHTML = '<span class="loading me-1"></span> Génération...';

            const response = await fetch('/documents-officiels/bulk-download', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    ids: Array.from(selectedIds)
                })
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.error || `Erreur HTTP ${response.status}`);
            }

            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = `documents_${new Date().toISOString().split('T')[0]}.zip`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);

            showAlert('Téléchargement terminé.', 'success');
        } catch (error) {
            console.error('Erreur téléchargement:', error);
            showAlert('Erreur lors du téléchargement: ' + error.message, 'danger');
        } finally {
            button.disabled = false;
            button.innerHTML = originalText;
        }
    });

    // =====================================
    // UTILITAIRES
    // =====================================

    function showAlert(message, type = 'info') {
        // Supprimer les alertes existantes
        document.querySelectorAll('.alert-dismissible').forEach(alert => alert.remove());
        
        const iconMap = {
            'success': 'check-circle-fill',
            'danger': 'exclamation-triangle-fill', 
            'warning': 'exclamation-triangle-fill',
            'info': 'info-circle-fill'
        };
        
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="bi bi-${iconMap[type] || 'info-circle-fill'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        const container = document.querySelector('.container-fluid, .container');
        if (container) {
            const alertDiv = document.createElement('div');
            alertDiv.innerHTML = alertHtml;
            container.insertBefore(alertDiv, container.firstChild);
            
            if (type === 'success') {
                setTimeout(() => {
                    const alert = alertDiv.querySelector('.alert');
                    if (alert && document.body.contains(alert)) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            }
        }
    }

    // =====================================
    // FONCTIONS DE DEBUG
    // =====================================

    window.testDelete = function(id) {
        console.log('Test de suppression pour ID:', id);
        
        fetch(`/documents-officiels/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Status:', response.status);
            return response.text();
        })
        .then(text => {
            console.log('Réponse:', text);
            try {
                const data = JSON.parse(text);
                console.log('JSON parsé:', data);
            } catch (e) {
                console.log('Pas de JSON valide');
            }
        })
        .catch(error => {
            console.error('Erreur test:', error);
        });
    };

    window.debugInfo = function() {
        console.log('=== DEBUG INFO ===');
        console.log('Token CSRF:', csrfToken ? 'Présent' : 'Absent');
        console.log('Bootstrap:', typeof bootstrap !== 'undefined' ? 'Chargé' : 'Absent');
        console.log('Documents sélectionnés:', selectedIds.size);
        console.log('IDs sélectionnés:', Array.from(selectedIds));
    };

    // =====================================
    // INITIALISATION
    // =====================================

    initializeSelections();
    
    console.log('Script documents-officiels chargé avec succès');
    console.log('Token CSRF:', csrfToken ? 'OK' : 'MANQUANT');
    console.log('Bootstrap:', typeof bootstrap !== 'undefined' ? 'OK' : 'MANQUANT');
});
</script>
@endpush

@endsection