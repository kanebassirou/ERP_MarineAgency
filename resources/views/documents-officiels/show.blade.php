@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800">
                <i class="bi bi-{{ $documentsOfficiel->type === 'attestation' ? 'file-text' : 'award' }} me-2"></i>
                {{ $documentsOfficiel->type_formatte }} N° {{ $documentsOfficiel->numero_document }}
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('documents-officiels.index') }}">Documents Officiels</a></li>
                    <li class="breadcrumb-item active">{{ $documentsOfficiel->numero_document }}</li>
                </ol>
            </nav>
        </div>
        <div class="btn-group" role="group">
            <a href="{{ route('documents-officiels.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
            @if($documentsOfficiel->estModifiable())
                <a href="{{ route('documents-officiels.edit', $documentsOfficiel) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Modifier
                </a>
            @endif
            @if($documentsOfficiel->estFinalise())
                <a href="{{ route('documents-officiels.download', $documentsOfficiel) }}" class="btn btn-success">
                    <i class="bi bi-download me-1"></i> Télécharger PDF
                </a>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- Colonne principale -->
        <div class="col-lg-8">
            <!-- Informations principales -->
            <div class="card mb-4">
                <div class="card-header bg-{{ $documentsOfficiel->type === 'attestation' ? 'primary' : 'success' }} text-white">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>Informations du document
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">Type :</td>
                                    <td>
                                        <span class="badge bg-{{ $documentsOfficiel->type === 'attestation' ? 'primary' : 'success' }}">
                                            {{ $documentsOfficiel->type_formatte }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Numéro :</td>
                                    <td><strong>{{ $documentsOfficiel->numero_document }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Objet :</td>
                                    <td>{{ $documentsOfficiel->objet }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Date d'émission :</td>
                                    <td>{{ $documentsOfficiel->date_emission_formattee }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Lieu :</td>
                                    <td>{{ $documentsOfficiel->lieu }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted">Statut :</td>
                                    <td>
                                        @php
                                            $badgeClass = [
                                                'brouillon' => 'bg-warning',
                                                'finalise' => 'bg-info',
                                                'envoye' => 'bg-success'
                                            ][$documentsOfficiel->statut] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $documentsOfficiel->statut_formatte }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Créé par :</td>
                                    <td>{{ $documentsOfficiel->createdBy->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Créé le :</td>
                                    <td>{{ $documentsOfficiel->created_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @if($documentsOfficiel->updated_at != $documentsOfficiel->created_at)
                                <tr>
                                    <td class="fw-bold text-muted">Modifié le :</td>
                                    <td>{{ $documentsOfficiel->updated_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations du bénéficiaire -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person me-2"></i>Bénéficiaire
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-placeholder me-3">
                                    <i class="bi bi-person-circle display-4 text-muted"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $documentsOfficiel->nom_complet_beneficiaire }}</h5>
                                    @if($documentsOfficiel->poste_beneficiaire)
                                        <p class="text-muted mb-0">{{ $documentsOfficiel->poste_beneficiaire }}</p>
                                    @endif
                                </div>
                            </div>

                            <table class="table table-sm table-borderless">
                                @if($documentsOfficiel->matricule_beneficiaire)
                                <tr>
                                    <td class="fw-bold text-muted">Matricule :</td>
                                    <td>{{ $documentsOfficiel->matricule_beneficiaire }}</td>
                                </tr>
                                @endif
                                @if($documentsOfficiel->date_naissance_beneficiaire)
                                <tr>
                                    <td class="fw-bold text-muted">Date de naissance :</td>
                                    <td>{{ $documentsOfficiel->date_naissance_beneficiaire->format('d/m/Y') }}</td>
                                </tr>
                                @endif
                                @if($documentsOfficiel->employee_id && $documentsOfficiel->employee)
                                <tr>
                                    <td class="fw-bold text-muted">Employé lié :</td>
                                    <td>
                                        <a href="#" class="text-decoration-none">
                                            {{ $documentsOfficiel->employee->nom }} {{ $documentsOfficiel->employee->prenom }}
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            @if($documentsOfficiel->date_debut || $documentsOfficiel->date_fin)
                            <div class="alert alert-info">
                                <h6 class="alert-heading">
                                    <i class="bi bi-calendar-range me-2"></i>Période concernée
                                </h6>
                                @if($documentsOfficiel->date_debut && $documentsOfficiel->date_fin)
                                    <strong>Du {{ $documentsOfficiel->date_debut->format('d/m/Y') }} 
                                    au {{ $documentsOfficiel->date_fin->format('d/m/Y') }}</strong>
                                    <br><small class="text-muted">
                                        Durée : {{ $documentsOfficiel->date_debut->diffInDays($documentsOfficiel->date_fin) + 1 }} jours
                                    </small>
                                @elseif($documentsOfficiel->date_debut)
                                    <strong>À partir du {{ $documentsOfficiel->date_debut->format('d/m/Y') }}</strong>
                                @elseif($documentsOfficiel->date_fin)
                                    <strong>Jusqu'au {{ $documentsOfficiel->date_fin->format('d/m/Y') }}</strong>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contenu du document -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-text me-2"></i>Contenu du document
                    </h5>
                </div>
                <div class="card-body">
                    <div class="document-content p-3 bg-light rounded">
                        {!! nl2br(e($documentsOfficiel->contenu)) !!}
                    </div>
                </div>
            </div>

            <!-- Observations -->
            @if($documentsOfficiel->observations)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-chat-text me-2"></i>Observations
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-secondary mb-0">
                        {!! nl2br(e($documentsOfficiel->observations)) !!}
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Colonne latérale -->
        <div class="col-lg-4">
            <!-- Actions rapides -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-lightning me-2"></i>Actions rapides
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($documentsOfficiel->estModifiable())
                            <button class="btn btn-outline-primary" onclick="finalizeDocument({{ $documentsOfficiel->id }})">
                                <i class="bi bi-check-circle me-1"></i> Finaliser
                            </button>
                        @endif

                        @if($documentsOfficiel->estFinalise())
                            <a href="{{ route('documents-officiels.preview', $documentsOfficiel) }}" 
                               class="btn btn-outline-info" target="_blank">
                                <i class="bi bi-eye me-1"></i> Prévisualiser PDF
                            </a>
                            <a href="{{ route('documents-officiels.download', $documentsOfficiel) }}" 
                               class="btn btn-success">
                                <i class="bi bi-download me-1"></i> Télécharger PDF
                            </a>
                            @if($documentsOfficiel->statut !== 'envoye')
                                <button class="btn btn-outline-success" onclick="markAsSent({{ $documentsOfficiel->id }})">
                                    <i class="bi bi-send me-1"></i> Marquer comme envoyé
                                </button>
                            @endif
                        @endif

                        <a href="{{ route('documents-officiels.duplicate', $documentsOfficiel) }}" 
                           class="btn btn-outline-secondary">
                            <i class="bi bi-files me-1"></i> Dupliquer
                        </a>

                        @if($documentsOfficiel->statut !== 'envoye')
                            <button class="btn btn-outline-danger" 
                                    onclick="confirmDelete({{ $documentsOfficiel->id }}, '{{ $documentsOfficiel->numero_document }}')">
                                <i class="bi bi-trash me-1"></i> Supprimer
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informations de signature -->
            @if($documentsOfficiel->responsable || $documentsOfficiel->poste_responsable)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-pen me-2"></i>Signature
                    </h5>
                </div>
                <div class="card-body">
                    @if($documentsOfficiel->responsable)
                        <div class="mb-2">
                            <strong class="text-muted">Signataire :</strong><br>
                            {{ $documentsOfficiel->responsable }}
                        </div>
                    @endif
                    @if($documentsOfficiel->poste_responsable)
                        <div class="mb-2">
                            <strong class="text-muted">Poste :</strong><br>
                            {{ $documentsOfficiel->poste_responsable }}
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Historique -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history me-2"></i>Historique
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Document créé</h6>
                                <p class="text-muted mb-0 small">
                                    {{ $documentsOfficiel->created_at->format('d/m/Y à H:i') }}
                                    <br>par {{ $documentsOfficiel->createdBy->name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>

                        @if($documentsOfficiel->updated_at != $documentsOfficiel->created_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Dernière modification</h6>
                                <p class="text-muted mb-0 small">
                                    {{ $documentsOfficiel->updated_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>
                        @endif

                        @if($documentsOfficiel->statut === 'finalise')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Document finalisé</h6>
                                <p class="text-muted mb-0 small">PDF généré et prêt</p>
                            </div>
                        </div>
                        @endif

                        @if($documentsOfficiel->statut === 'envoye')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Document envoyé</h6>
                                <p class="text-muted mb-0 small">Marqué comme envoyé</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up me-2"></i>Statistiques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary">{{ \App\Models\DocumentOfficiel::where('type', $documentsOfficiel->type)->count() }}</h4>
                                <small class="text-muted">{{ $documentsOfficiel->type_formatte }}s créés</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-success">{{ \App\Models\DocumentOfficiel::where('created_by', $documentsOfficiel->created_by)->count() }}</h4>
                            <small class="text-muted">Par cet utilisateur</small>
                        </div>
                    </div>
                </div>
            </div>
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

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
}

.timeline-content {
    background: #f8f9fa;
    padding: 12px;
    border-radius: 6px;
    border-left: 3px solid #dee2e6;
}

.document-content {
    font-family: 'Georgia', serif;
    line-height: 1.6;
    font-size: 14px;
}

.avatar-placeholder i {
    font-size: 3rem;
}

.alert {
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.alert-success {
    background-color: #d4edda;
    border-left: 4px solid #28a745;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    border-left: 4px solid #dc3545;
    color: #721c24;
}

.alert-warning {
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
    color: #856404;
}

.modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header.bg-danger {
    border-bottom: none;
    border-radius: 12px 12px 0 0;
}

.modal-footer {
    border-top: 1px solid #e9ecef;
    border-radius: 0 0 12px 12px;
}

.btn:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

.loading {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #007bff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
    transition: box-shadow 0.15s ease-in-out;
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configuration
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (!csrfToken) {
        console.error('Token CSRF non trouvé !');
        return;
    }

    let currentDocumentId = null;
    let currentDocumentNumber = null;

    // =====================================
    // FONCTIONS GLOBALES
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

    window.finalizeDocument = function(id) {
        if (confirm('Êtes-vous sûr de vouloir finaliser ce document ? Il ne pourra plus être modifié après.')) {
            const button = event.target.closest('button');
            const originalText = button.innerHTML;
            
            button.disabled = true;
            button.innerHTML = '<span class="loading me-1"></span> Finalisation...';
            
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
                    showAlert(data.message || 'Document finalisé avec succès !', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    throw new Error(data.error || 'Une erreur est survenue');
                }
            })
            .catch(error => {
                console.error('Erreur finalisation:', error);
                showAlert('Erreur: ' + error.message, 'danger');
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
            button.innerHTML = '<span class="loading me-1"></span> Marquage...';
            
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
                    showAlert(data.message || 'Document marqué comme envoyé !', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    throw new Error(data.error || 'Une erreur est survenue');
                }
            })
            .catch(error => {
                console.error('Erreur marquage:', error);
                showAlert('Erreur: ' + error.message, 'danger');
            })
            .finally(() => {
                button.disabled = false;
                button.innerHTML = originalText;
            });
        }
    };

    // =====================================
    // GESTION DE LA SUPPRESSION
    // =====================================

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
                console.log('Réponse non-JSON, redirection vers index');
                window.location.href = '/documents-officiels';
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
                    window.location.href = '/documents-officiels';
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
            
            // Auto-fermeture pour les messages de succès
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

    // Fonction de test pour debug
    window.testDelete = function(id) {
        console.log('Test suppression pour ID:', id);
        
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
        })
        .catch(error => {
            console.error('Erreur test:', error);
        });
    };

    // Initialisation
    console.log('Script show chargé avec succès');
    console.log('Token CSRF:', csrfToken ? 'OK' : 'MANQUANT');
    console.log('Bootstrap:', typeof bootstrap !== 'undefined' ? 'OK' : 'MANQUANT');
});
</script>
@endpush

@endsection