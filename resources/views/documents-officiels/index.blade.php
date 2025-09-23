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
                                onclick="window.documentsBulkOps.selectedIds.clear(); window.documentsBulkOps.selectAll(false)">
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
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer le document <strong id="documentNumber"></strong> ?</p>
                <p class="text-danger"><small>Cette action est irréversible.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script >
    // Script pour les opérations en lot sur les documents
class DocumentsBulkOperations {
    constructor() {
        this.selectedIds = new Set();
        this.init();
    }

    init() {
        this.setupCheckboxes();
        this.setupBulkActions();
        this.updateBulkActionsVisibility();
    }

    setupCheckboxes() {
        // Checkbox "Tout sélectionner"
        const selectAllCheckbox = document.getElementById('selectAll');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', (e) => {
                this.selectAll(e.target.checked);
            });
        }

        // Checkboxes individuelles
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                this.toggleSelection(e.target.value, e.target.checked);
            });
        });
    }

    setupBulkActions() {
        // Bouton téléchargement en lot
        const bulkDownloadBtn = document.getElementById('bulkDownload');
        if (bulkDownloadBtn) {
            bulkDownloadBtn.addEventListener('click', () => {
                this.bulkDownload();
            });
        }

        // Bouton suppression en lot
        const bulkDeleteBtn = document.getElementById('bulkDelete');
        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener('click', () => {
                this.bulkDelete();
            });
        }
    }

    selectAll(checked) {
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = checked;
            this.toggleSelection(checkbox.value, checked);
        });
    }

    toggleSelection(id, selected) {
        if (selected) {
            this.selectedIds.add(id);
        } else {
            this.selectedIds.delete(id);
        }

        this.updateBulkActionsVisibility();
        this.updateSelectAllState();
    }

    updateSelectAllState() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        
        if (selectAllCheckbox && itemCheckboxes.length > 0) {
            const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
            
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
    }

    updateBulkActionsVisibility() {
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        
        if (bulkActions) {
            if (this.selectedIds.size > 0) {
                bulkActions.style.display = 'block';
                if (selectedCount) {
                    selectedCount.textContent = this.selectedIds.size;
                }
            } else {
                bulkActions.style.display = 'none';
            }
        }
    }

    async bulkDownload() {
        if (this.selectedIds.size === 0) {
            this.showAlert('Veuillez sélectionner au moins un document', 'warning');
            return;
        }

        const button = document.getElementById('bulkDownload');
        const originalText = button.innerHTML;
        
        try {
            // Désactiver le bouton et afficher un loader
            button.disabled = true;
            button.innerHTML = '<i class="bi bi-hourglass-split"></i> Génération...';

            const response = await fetch('/documents-officiels/bulk-download', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({
                    ids: Array.from(this.selectedIds)
                })
            });

            if (response.ok) {
                // Créer un lien de téléchargement temporaire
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

                this.showAlert('Téléchargement en cours...', 'success');
            } else {
                const errorData = await response.json();
                throw new Error(errorData.error || 'Erreur lors du téléchargement');
            }
        } catch (error) {
            console.error('Erreur téléchargement:', error);
            this.showAlert('Erreur lors du téléchargement: ' + error.message, 'danger');
        } finally {
            // Réactiver le bouton
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    async bulkDelete() {
        if (this.selectedIds.size === 0) {
            this.showAlert('Veuillez sélectionner au moins un document', 'warning');
            return;
        }

        const count = this.selectedIds.size;
        const confirmMessage = `Êtes-vous sûr de vouloir supprimer ${count} document(s) sélectionné(s) ?\n\nCette action est irréversible.`;
        
        if (!confirm(confirmMessage)) {
            return;
        }

        const button = document.getElementById('bulkDelete');
        const originalText = button.innerHTML;
        
        try {
            button.disabled = true;
            button.innerHTML = '<i class="bi bi-hourglass-split"></i> Suppression...';

            const response = await fetch('/documents-officiels/bulk-destroy', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({
                    ids: Array.from(this.selectedIds)
                })
            });

            const data = await response.json();

            if (data.success) {
                this.showAlert(data.message, 'success');
                
                // Recharger la page après un délai
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                throw new Error(data.error || 'Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur suppression:', error);
            this.showAlert('Erreur lors de la suppression: ' + error.message, 'danger');
            button.disabled = false;
            button.innerHTML = originalText;
        }
    }

    showAlert(message, type = 'info') {
        // Créer une alerte Bootstrap
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        // Insérer l'alerte au début du container
        const container = document.querySelector('.container-fluid');
        if (container) {
            const alertDiv = document.createElement('div');
            alertDiv.innerHTML = alertHtml;
            container.insertBefore(alertDiv, container.firstChild);

            // Auto-fermeture après 5 secondes
            setTimeout(() => {
                const alert = alertDiv.querySelector('.alert');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }
    }

    // Méthode pour vérifier le statut d'un téléchargement
    async checkDownloadStatus(documentId) {
        try {
            const response = await fetch(`/documents-officiels/${documentId}/download-status`);
            const status = await response.json();
            return status;
        } catch (error) {
            console.error('Erreur statut téléchargement:', error);
            return null;
        }
    }
}

// Initialiser les opérations en lot quand le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.documents-index')) {
        window.documentsBulkOps = new DocumentsBulkOperations();
    }
});

// Fonctions globales pour compatibilité avec l'existant
function confirmDelete(id, numero) {
    document.getElementById('documentNumber').textContent = numero;
    document.getElementById('deleteForm').action = `/documents-officiels/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function finalizeDocument(id) {
    if (confirm('Êtes-vous sûr de vouloir finaliser ce document ? Il ne pourra plus être modifié après.')) {
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        
        fetch(`/documents-officiels/${id}/finalize`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
}

function markAsSent(id) {
    if (confirm('Marquer ce document comme envoyé ?')) {
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        
        fetch(`/documents-officiels/${id}/mark-as-sent`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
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
}

async bulkDownload() {
    const ids = this.getSelectedIds();
    if (ids.length === 0) {
        this.showAlert('Veuillez sélectionner au moins un document.', 'warning');
        return;
    }

    try {
        this.showLoading('Téléchargement des attestations...');
        const response = await fetch('/documents-officiels/bulk-download', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': this.getCsrfToken()
            },
            body: JSON.stringify({ ids })
        });

        if (!response.ok) throw new Error('Erreur lors du téléchargement');

        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'attestations.zip';
        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);

        this.showAlert('Téléchargement terminé.');
    } catch (error) {
        console.error(error);
        this.showAlert('Erreur lors du téléchargement.', 'danger');
    } finally {
        this.hideLoading();
    }
}

</script>
@endpush
@endsection