@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-calendar3 me-2"></i>Agenda des Tâches</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nouvelleTacheModal">
            <i class="bi bi-plus-lg me-2"></i>Nouvelle Tâche
        </button>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total'] }}</h3>
                    <p class="mb-0">Total des tâches</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['en_attente'] }}</h3>
                    <p class="mb-0">En attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['en_cours'] }}</h3>
                    <p class="mb-0">En cours</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['terminee'] }}</h3>
                    <p class="mb-0">Terminées</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Colonnes Drag & Drop -->
    <div class="row">
        <!-- Colonne En Attente -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock me-2"></i>En Attente 
                        <span class="badge bg-light text-dark">{{ count($taches['en_attente']) }}</span>
                    </h5>
                </div>
                <div class="card-body kanban-col p-2" id="colonne-en-attente" data-statut="en_attente">
                    @foreach($taches['en_attente'] as $tache)
                        <div class="card tache-card mb-2" data-tache-id="{{ $tache->id }}" draggable="true">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">{{ $tache->titre }}</h6>
                                    <span class="badge bg-{{ $tache->priorite_color }}">{{ ucfirst($tache->priorite) }}</span>
                                </div>
                                @if($tache->description)
                                    <p class="card-text small text-muted">{{ Str::limit($tache->description, 80) }}</p>
                                @endif
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $tache->employe->prenom }} {{ $tache->employe->nom }}
                                    </small>
                                    @if($tache->date_echeance)
                                        <small class="text-danger">
                                            <i class="bi bi-calendar me-1"></i>{{ $tache->date_echeance->format('d/m/Y') }}
                                        </small>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-info me-1" onclick="voirTache({{ $tache->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="supprimerTache({{ $tache->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Colonne En Cours -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-play-circle me-2"></i>En Cours 
                        <span class="badge bg-light text-dark">{{ count($taches['en_cours']) }}</span>
                    </h5>
                </div>
                <div class="card-body kanban-col p-2" id="colonne-en-cours" data-statut="en_cours">
                    @foreach($taches['en_cours'] as $tache)
                        <div class="card tache-card mb-2" data-tache-id="{{ $tache->id }}" draggable="true">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">{{ $tache->titre }}</h6>
                                    <span class="badge bg-{{ $tache->priorite_color }}">{{ ucfirst($tache->priorite) }}</span>
                                </div>
                                @if($tache->description)
                                    <p class="card-text small text-muted">{{ Str::limit($tache->description, 80) }}</p>
                                @endif
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $tache->employe->prenom }} {{ $tache->employe->nom }}
                                    </small>
                                    @if($tache->date_echeance)
                                        <small class="text-danger">
                                            <i class="bi bi-calendar me-1"></i>{{ $tache->date_echeance->format('d/m/Y') }}
                                        </small>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-info me-1" onclick="voirTache({{ $tache->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="supprimerTache({{ $tache->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Colonne Terminée -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-check-circle me-2"></i>Terminées 
                        <span class="badge bg-light text-dark">{{ count($taches['terminee']) }}</span>
                    </h5>
                </div>
                <div class="card-body kanban-col p-2" id="colonne-terminee" data-statut="terminee">
                    @foreach($taches['terminee'] as $tache)
                        <div class="card tache-card mb-2" data-tache-id="{{ $tache->id }}" draggable="true">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">{{ $tache->titre }}</h6>
                                    <span class="badge bg-{{ $tache->priorite_color }}">{{ ucfirst($tache->priorite) }}</span>
                                </div>
                                @if($tache->description)
                                    <p class="card-text small text-muted">{{ Str::limit($tache->description, 80) }}</p>
                                @endif
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $tache->employe->prenom }} {{ $tache->employe->nom }}
                                    </small>
                                    @if($tache->date_completion)
                                        <small class="text-success">
                                            <i class="bi bi-check me-1"></i>{{ $tache->date_completion->format('d/m/Y') }}
                                        </small>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-info me-1" onclick="voirTache({{ $tache->id }})">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" onclick="supprimerTache({{ $tache->id }})">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nouvelle Tâche -->
<div class="modal fade" id="nouvelleTacheModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nouvelle Tâche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formNouvelleTache">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Titre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="titre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Employé <span class="text-danger">*</span></label>
                        <select class="form-select" name="employe_id" required>
                            <option value="">Sélectionner un employé</option>
                            @foreach($employes as $employe)
                                <option value="{{ $employe->id }}">{{ $employe->prenom }} {{ $employe->nom }} - {{ $employe->poste }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Priorité</label>
                        <select class="form-select" name="priorite">
                            <option value="normale">Normale</option>
                            <option value="basse">Basse</option>
                            <option value="haute">Haute</option>
                            <option value="urgente">Urgente</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date d'échéance</label>
                        <input type="date" class="form-control" name="date_echeance" min="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Créer la tâche</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Détails Tâche -->
<div class="modal fade" id="detailsTacheModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails de la Tâche</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenuDetailsTache">
                <!-- Contenu chargé dynamiquement -->
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.tache-card {
    cursor: grab;
    transition: all 0.3s ease;
    border-left: 4px solid transparent;
}

.tache-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.tache-card.dragging {
    opacity: 0.5;
    cursor: grabbing;
}

.drop-zone {
    border: 2px dashed #007bff;
    background-color: rgba(0, 123, 255, 0.1);
    min-height: 100px;
}

.drop-zone.dragover {
    border-color: #28a745;
    background-color: rgba(40, 167, 69, 0.1);
}

.priorite-basse { border-left-color: #28a745 !important; }
.priorite-normale { border-left-color: #007bff !important; }
.priorite-haute { border-left-color: #ffc107 !important; }
.priorite-urgente { border-left-color: #dc3545 !important; }

/* Les colonnes grandissent librement (pas de scroll interne) */
.kanban-col {
  max-height: none;
  overflow: visible;
}

/* Quand la colonne est vide : on affiche une zone de drop confortable */
.kanban-col.is-empty {
  min-height: 140px;            /* juste pour attraper le drop */
  border: 2px dashed #dee2e6;
  background: #f8f9fa;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Petit message (optionnel) */
.kanban-col.is-empty::after {
  content: "Déposez des tâches ici";
  color: #6c757d;
  font-size: .9rem;
}

</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Configuration du drag & drop
    initDragAndDrop();
    
    // Formulaire nouvelle tâche
    $('#formNouvelleTache').on('submit', function(e) {
        e.preventDefault();
        creerTache();
    });
});

function initDragAndDrop() {
    // Rendre les tâches draggables
    $('.tache-card').each(function() {
        this.addEventListener('dragstart', handleDragStart);
        this.addEventListener('dragend', handleDragEnd);
        
        // Ajouter la classe de priorité
        const tacheId = $(this).data('tache-id');
        // Cette logique devrait être adaptée selon vos données
    });

    // Configuration des zones de drop
    $('.card-body[data-statut]').each(function() {
        this.addEventListener('dragover', handleDragOver);
        this.addEventListener('drop', handleDrop);
        this.addEventListener('dragenter', handleDragEnter);
        this.addEventListener('dragleave', handleDragLeave);
    });
}

function handleDragStart(e) {
    this.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/html', this.outerHTML);
    e.dataTransfer.setData('text/plain', this.dataset.tacheId);
}

function handleDragEnd(e) {
    this.classList.remove('dragging');
}

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    return false;
}

function handleDragEnter(e) {
    this.classList.add('dragover');
}

function handleDragLeave(e) {
    this.classList.remove('dragover');
}

function handleDrop(e) {
    e.preventDefault();
    this.classList.remove('dragover');
    
    const tacheId = e.dataTransfer.getData('text/plain');
    const nouveauStatut = this.dataset.statut;
    const tacheElement = document.querySelector(`[data-tache-id="${tacheId}"]`);
    
    if (tacheElement) {
        // Déplacer visuellement la tâche
        this.appendChild(tacheElement);
        
        // Mettre à jour le statut via AJAX
        mettreAJourStatut(tacheId, nouveauStatut);
    }
    
    return false;
}

function mettreAJourStatut(tacheId, nouveauStatut) {
    $.ajax({
        url: `/agenda/taches/${tacheId}/statut`,
        method: 'PATCH',
        data: {
            statut: nouveauStatut,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                
                // MISE À JOUR EN TEMPS RÉEL
                mettreAJourInterfaceApresChangement(tacheId, nouveauStatut, response.tache);
                
            } else {
                showAlert('error', response.message);
                location.reload(); // Recharger en cas d'erreur
            }
        },
        error: function(xhr) {
            console.error('Erreur AJAX:', xhr);
            showAlert('error', 'Erreur lors de la mise à jour du statut');
            location.reload();
        }
    });
}

/**
 * Met à jour l'interface après un changement de statut
 */
function mettreAJourInterfaceApresChangement(tacheId, nouveauStatut, tacheData) {
    console.log('Mise à jour interface pour tâche', tacheId, 'vers', nouveauStatut);
    
    // 1. Mettre à jour les compteurs dans les en-têtes
    mettreAJourCompteurs();
    
    // 2. Mettre à jour les détails de la carte tâche
    const $tacheCard = $(`.tache-card[data-tache-id="${tacheId}"]`);
    if ($tacheCard.length > 0 && tacheData) {
        mettreAJourCarteTache($tacheCard, tacheData, nouveauStatut);
    }
    
    // 3. Réinitialiser le drag & drop pour les nouvelles positions
    initDragAndDrop();
}

/**
 * Met à jour les compteurs dans les en-têtes des colonnes
 */
function mettreAJourCompteurs() {
    // Compter les tâches dans chaque colonne
    const compteurs = {
        en_attente: $('#colonne-en-attente .tache-card').length,
        en_cours: $('#colonne-en-cours .tache-card').length,
        terminee: $('#colonne-terminee .tache-card').length
    };
    
    const total = compteurs.en_attente + compteurs.en_cours + compteurs.terminee;
    
    // Mettre à jour les badges dans les en-têtes
    $('#colonne-en-attente').prev('.card-header').find('.badge').text(compteurs.en_attente);
    $('#colonne-en-cours').prev('.card-header').find('.badge').text(compteurs.en_cours);
    $('#colonne-terminee').prev('.card-header').find('.badge').text(compteurs.terminee);
    
    // Mettre à jour les statistiques en haut
    $('.card.bg-primary h3').text(total);
    $('.card.bg-secondary h3').text(compteurs.en_attente);
    $('.card.bg-warning h3').text(compteurs.en_cours);
    $('.card.bg-success h3').text(compteurs.terminee);
    
    console.log('Compteurs mis à jour:', compteurs);
}

/**
 * Met à jour les détails d'une carte tâche selon son nouveau statut
 */
function mettreAJourCarteTache($tacheCard, tacheData, nouveauStatut) {
    const $cardBody = $tacheCard.find('.card-body');
    
    // Mettre à jour la date selon le statut
    const $dateInfo = $cardBody.find('small').last();
    
    if (nouveauStatut === 'en_cours' && tacheData.date_demarrage) {
        const dateFormatee = new Date(tacheData.date_demarrage).toLocaleDateString('fr-FR');
        $dateInfo.html(`<i class="bi bi-play me-1"></i>${dateFormatee}`);
        $dateInfo.removeClass('text-danger text-success').addClass('text-warning');
        
    } else if (nouveauStatut === 'terminee' && tacheData.date_completion) {
        const dateFormatee = new Date(tacheData.date_completion).toLocaleDateString('fr-FR');
        $dateInfo.html(`<i class="bi bi-check me-1"></i>${dateFormatee}`);
        $dateInfo.removeClass('text-danger text-warning').addClass('text-success');
        
    } else if (nouveauStatut === 'en_attente' && tacheData.date_echeance) {
        const dateFormatee = new Date(tacheData.date_echeance).toLocaleDateString('fr-FR');
        $dateInfo.html(`<i class="bi bi-calendar me-1"></i>${dateFormatee}`);
        $dateInfo.removeClass('text-warning text-success').addClass('text-danger');
    }
}

function creerTache() {
    const formData = new FormData(document.getElementById('formNouvelleTache'));
    
    $.ajax({
        url: '{{ route("agenda.store") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                $('#nouvelleTacheModal').modal('hide');
                showAlert('success', response.message);
                location.reload(); // Recharger pour afficher la nouvelle tâche
            } else {
                showAlert('error', response.message);
            }
        },
        error: function(xhr) {
            console.error('Erreur création tâche:', xhr);
            if (xhr.status === 422) {
                // Erreurs de validation
                const errors = xhr.responseJSON.errors;
                let errorMessage = 'Erreurs de validation:\n';
                Object.keys(errors).forEach(key => {
                    errorMessage += `- ${errors[key][0]}\n`;
                });
                showAlert('error', errorMessage);
            } else {
                showAlert('error', 'Erreur lors de la création de la tâche');
            }
        }
    });
}

function voirTache(tacheId) {
    $.ajax({
        url: `/agenda/taches/${tacheId}`,
        method: 'GET',
        success: function(tache) {
            let contenu = `
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="bi bi-card-text me-2"></i>Titre</h6>
                        <p>${tache.titre}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-flag me-2"></i>Priorité</h6>
                        <span class="badge bg-${getPrioriteColor(tache.priorite)}">${tache.priorite}</span>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6><i class="bi bi-person me-2"></i>Employé</h6>
                        <p>${tache.employe.prenom} ${tache.employe.nom}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="bi bi-info-circle me-2"></i>Statut</h6>
                        <span class="badge bg-${getStatutColor(tache.statut)}">${getStatutText(tache.statut)}</span>
                    </div>
                </div>
                
                ${tache.description ? `
                <div class="row mt-3">
                    <div class="col-12">
                        <h6><i class="bi bi-text-paragraph me-2"></i>Description</h6>
                        <p>${tache.description}</p>
                    </div>
                </div>
                ` : ''}
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6><i class="bi bi-calendar me-2"></i>Date d'assignation</h6>
                        <p>${formatDate(tache.date_assignation)}</p>
                    </div>
                    ${tache.date_echeance ? `
                    <div class="col-md-6">
                        <h6><i class="bi bi-calendar-event me-2"></i>Date d'échéance</h6>
                        <p class="text-danger">${formatDate(tache.date_echeance)}</p>
                    </div>
                    ` : ''}
                </div>
                
                ${tache.date_demarrage ? `
                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6><i class="bi bi-play me-2"></i>Date de démarrage</h6>
                        <p>${formatDate(tache.date_demarrage)}</p>
                    </div>
                </div>
                ` : ''}
                
                ${tache.date_completion ? `
                <div class="row mt-3">
                    <div class="col-md-6">
                        <h6><i class="bi bi-check me-2"></i>Date de completion</h6>
                        <p class="text-success">${formatDate(tache.date_completion)}</p>
                    </div>
                </div>
                ` : ''}
            `;
            
            $('#contenuDetailsTache').html(contenu);
            $('#detailsTacheModal').modal('show');
        },
        error: function(xhr) {
            console.error('Erreur chargement tâche:', xhr);
            showAlert('error', 'Erreur lors du chargement des détails');
        }
    });
}

function supprimerTache(tacheId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')) {
        $.ajax({
            url: `/agenda/taches/${tacheId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    $(`[data-tache-id="${tacheId}"]`).remove();
                    showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function(xhr) {
                console.error('Erreur suppression:', xhr);
                showAlert('error', 'Erreur lors de la suppression');
            }
        });
    }
}

// Fonctions utilitaires
function getPrioriteColor(priorite) {
    const colors = {
        'basse': 'success',
        'normale': 'primary',
        'haute': 'warning',
        'urgente': 'danger'
    };
    return colors[priorite] || 'primary';
}

function getStatutColor(statut) {
    const colors = {
        'en_attente': 'secondary',
        'en_cours': 'warning',
        'terminee': 'success'
    };
    return colors[statut] || 'secondary';
}

function getStatutText(statut) {
    const texts = {
        'en_attente': 'En attente',
        'en_cours': 'En cours',
        'terminee': 'Terminée'
    };
    return texts[statut] || statut;
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Ajouter l'alerte en haut de la page
    $('.container-fluid').prepend(alertHtml);
    
    // Supprimer l'alerte après 5 secondes
    setTimeout(() => {
        $('.alert').fadeOut();
    }, 5000);
}

function refreshEmptyStates() {
  $('.kanban-col').each(function () {
    const isEmpty = $(this).find('.tache-card').length === 0;
    $(this).toggleClass('is-empty', isEmpty);
  });
}

$(document).ready(function () {
  initDragAndDrop();
  $('#formNouvelleTache').on('submit', function (e) {
    e.preventDefault();
    creerTache();
  });

  // Au chargement initial
  refreshEmptyStates();
});

// Après un drop, on met à jour l’état “empty”
function handleDrop(e) {
  e.preventDefault();
  this.classList.remove('dragover');

  const tacheId = e.dataTransfer.getData('text/plain');
  const nouveauStatut = this.dataset.statut;
  const tacheElement = document.querySelector(`[data-tache-id="${tacheId}"]`);

  if (tacheElement) {
    this.appendChild(tacheElement);
    refreshEmptyStates(); // <<< important
    mettreAJourStatut(tacheId, nouveauStatut);
  }
  return false;
}

// Quand on supprime une tâche, rafraîchir aussi
function supprimerTache(tacheId) {
  if (confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')) {
    $.ajax({
      url: `/agenda/taches/${tacheId}`,
      method: 'DELETE',
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function (response) {
        if (response.success) {
          const $card = $(`[data-tache-id="${tacheId}"]`);
          $card.remove();
          refreshEmptyStates(); // <<< important
          showAlert('success', response.message);
        } else {
          showAlert('error', response.message);
        }
      },
      error: function (xhr) {
        console.error('Erreur suppression:', xhr);
        showAlert('error', 'Erreur lors de la suppression');
      }
    });
  }
}

// Et après MAJ statut (tu as déjà cette fonction), on ajoute :
function mettreAJourInterfaceApresChangement(tacheId, nouveauStatut, tacheData) {
  mettreAJourCompteurs();
  const $tacheCard = $(`.tache-card[data-tache-id="${tacheId}"]`);
  if ($tacheCard.length > 0 && tacheData) {
    mettreAJourCarteTache($tacheCard, tacheData, nouveauStatut);
  }
  initDragAndDrop();
  refreshEmptyStates(); // <<< important
}

</script>
@endpush
@endsection