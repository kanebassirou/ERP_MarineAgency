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
</style>
@endpush

@push('scripts')
<script>
function confirmDelete(id, numero) {
    document.getElementById('documentNumber').textContent = numero;
    document.getElementById('deleteForm').action = `/documents-officiels/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function finalizeDocument(id) {
    if (confirm('Êtes-vous sûr de vouloir finaliser ce document ? Il ne pourra plus être modifié après.')) {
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
        });
    }
}

function markAsSent(id) {
    if (confirm('Marquer ce document comme envoyé ?')) {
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
        });
    }
}
</script>
@endpush
@endsection