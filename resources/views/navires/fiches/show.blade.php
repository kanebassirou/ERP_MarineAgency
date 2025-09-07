@extends('layouts.app')

@section('title', 'Détails du Navire')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-2 text-dark fw-bold">
                        <i class="bi bi-eye me-2 text-primary"></i>
                        Détails du Navire
                    </h1>
                    <p class="text-muted mb-0">Consultation des informations détaillées du navire</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('navires.fiches.edit', $id ?? 1) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                    <a href="{{ route('navires.fiches.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Ship Details Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <!-- Ship Header Info -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex align-items-center bg-primary bg-opacity-10 rounded-3 p-4">
                        <div class="bg-primary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 80px; height: 80px;">
                            <i class="bi bi-ship display-6 text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="fw-bold text-dark mb-1" id="shipName">Atlantic Explorer</h3>
                            <div class="d-flex flex-wrap gap-3">
                                <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2 rounded-pill" id="shipType">
                                    <i class="bi bi-tag me-1"></i>Cargo
                                </span>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill" id="shipFlag">
                                    <i class="bi bi-flag me-1"></i>Sénégal
                                </span>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill" id="shipStatus">
                                    <i class="bi bi-check-circle me-1"></i>Actif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 1: Informations Générales -->
            <div class="mb-5">
                <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                    <i class="bi bi-info-circle me-2 text-primary"></i>
                    Informations Générales
                </h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Nom du Navire</label>
                            <div class="info-value fw-semibold" id="displayNom">Atlantic Explorer</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Type</label>
                            <div class="info-value fw-semibold" id="displayType">Cargo</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Port d'Immatriculation</label>
                            <div class="info-value fw-semibold" id="displayPortImmatriculation">Dakar</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Pavillon</label>
                            <div class="info-value fw-semibold" id="displayPavillon">Sénégal</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Identification Technique -->
            <div class="mb-5">
                <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                    <i class="bi bi-gear me-2 text-success"></i>
                    Identification Technique
                </h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Indicatif d'Appel</label>
                            <div class="info-value fw-semibold" id="displayIndicatifAppel">ATL001</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Numéro OMI</label>
                            <div class="info-value">
                                <code class="bg-light px-2 py-1 rounded" id="displayNumeroOmi">1234567</code>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">MMSI</label>
                            <div class="info-value">
                                <code class="bg-light px-2 py-1 rounded" id="displayMmsi">987654321</code>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Numéro Officiel</label>
                            <div class="info-value fw-semibold" id="displayNumeroOfficiel">SN-2025-001</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">L.O.A</label>
                            <div class="info-value fw-semibold" id="displayLoa">125.5 <small class="text-muted">mètres</small></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Informations du Capitaine -->
            <div class="mb-5">
                <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                    <i class="bi bi-person me-2 text-info"></i>
                    Informations du Capitaine
                </h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Nom du Capitaine</label>
                            <div class="info-value fw-semibold" id="displayNomCapitaine">Capitaine Diallo</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Email</label>
                            <div class="info-value">
                                <a href="mailto:diallo@atlantic.sn" class="text-decoration-none" id="displayEmailCapitaine">diallo@atlantic.sn</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <label class="form-label fw-medium text-muted">Téléphone</label>
                            <div class="info-value">
                                <a href="tel:+221771234567" class="text-decoration-none" id="displayTelephoneCapitaine">+221 77 123 45 67</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Carburants et Fluides -->
            <div class="mb-5">
                <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                    <i class="bi bi-fuel-pump me-2 text-warning"></i>
                    Carburants et Fluides
                </h5>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">Soutes</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4 text-warning" id="displaySoutes">450</span>
                                <small class="text-muted d-block">tonnes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">FO (Fuel Oil)</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4 text-success" id="displayFo">320</span>
                                <small class="text-muted d-block">tonnes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">DO (Diesel Oil)</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4 text-info" id="displayDo">45</span>
                                <small class="text-muted d-block">tonnes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">FW (Fresh Water)</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4 text-primary" id="displayFw">85</span>
                                <small class="text-muted d-block">tonnes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Navigation et Cargaison -->
            <div class="mb-5">
                <h5 class="text-dark fw-semibold mb-3 border-bottom pb-2">
                    <i class="bi bi-boxes me-2 text-danger"></i>
                    Navigation et Cargaison
                </h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">Drafts AV (Avant)</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4" id="displayDraftsAv">8.2</span>
                                <small class="text-muted d-block">mètres</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">Drafts AFT (Arrière)</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4" id="displayDraftsAft">8.5</span>
                                <small class="text-muted d-block">mètres</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">Cargaison Totale à Bord</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4 text-warning" id="displayCargaisonTotale">2500</span>
                                <small class="text-muted d-block">tonnes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item text-center">
                            <label class="form-label fw-medium text-muted">Cargaison à Décharger</label>
                            <div class="info-value">
                                <span class="fw-bold fs-4 text-danger" id="displayCargaisonDecharger">1800</span>
                                <small class="text-muted d-block">tonnes (selon BL)</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="border-top pt-4 mt-5">
                <div class="d-flex flex-column flex-md-row gap-3 justify-content-end">
                    <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                        <i class="bi bi-trash me-2"></i>Supprimer
                    </button>
                    <a href="{{ route('navires.fiches.edit', $id ?? 1) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-2"></i>Modifier ce navire
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer le navire <strong id="shipNameModal">Atlantic Explorer</strong> ?</p>
                <p class="text-danger mb-0"><small>Cette action est irréversible et supprimera toutes les données associées.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Placeholder data - will be replaced with real data from controller
    loadShipData();
});

function loadShipData() {
    // Simulated ship data - this will be replaced with real data from the controller
    const shipData = {
        nom: 'Atlantic Explorer',
        type: 'Cargo',
        port_immatriculation: 'Dakar',
        pavillon: 'Sénégal',
        indicatif_appel: 'ATL001',
        numero_omi: '1234567',
        mmsi: '987654321',
        numero_officiel: 'SN-2025-001',
        loa: '125.5',
        nom_capitaine: 'Capitaine Diallo',
        email_capitaine: 'diallo@atlantic.sn',
        telephone_capitaine: '+221 77 123 45 67',
        soutes: '450',
        fo: '320',
        do: '45',
        fw: '85',
        drafts_av: '8.2',
        drafts_aft: '8.5',
        cargaison_totale: '2500',
        cargaison_decharger: '1800'
    };

    // Populate the display fields
    document.getElementById('shipName').textContent = shipData.nom;
    document.getElementById('shipType').innerHTML = `<i class="bi bi-tag me-1"></i>${shipData.type}`;
    document.getElementById('shipFlag').innerHTML = `<i class="bi bi-flag me-1"></i>${shipData.pavillon}`;
    document.getElementById('displayNom').textContent = shipData.nom;
    document.getElementById('displayType').textContent = shipData.type;
    document.getElementById('displayPortImmatriculation').textContent = shipData.port_immatriculation;
    document.getElementById('displayPavillon').textContent = shipData.pavillon;
    document.getElementById('displayIndicatifAppel').textContent = shipData.indicatif_appel;
    document.getElementById('displayNumeroOmi').textContent = shipData.numero_omi;
    document.getElementById('displayMmsi').textContent = shipData.mmsi;
    document.getElementById('displayNumeroOfficiel').textContent = shipData.numero_officiel;
    document.getElementById('displayLoa').innerHTML = `${shipData.loa} <small class="text-muted">mètres</small>`;
    document.getElementById('displayNomCapitaine').textContent = shipData.nom_capitaine;
    document.getElementById('displayEmailCapitaine').textContent = shipData.email_capitaine;
    document.getElementById('displayEmailCapitaine').href = `mailto:${shipData.email_capitaine}`;
    document.getElementById('displayTelephoneCapitaine').textContent = shipData.telephone_capitaine;
    document.getElementById('displayTelephoneCapitaine').href = `tel:${shipData.telephone_capitaine.replace(/\s/g, '')}`;
    document.getElementById('displaySoutes').textContent = shipData.soutes;
    document.getElementById('displayFo').textContent = shipData.fo;
    document.getElementById('displayDo').textContent = shipData.do;
    document.getElementById('displayFw').textContent = shipData.fw;
    document.getElementById('displayDraftsAv').textContent = shipData.drafts_av;
    document.getElementById('displayDraftsAft').textContent = shipData.drafts_aft;
    document.getElementById('displayCargaisonTotale').textContent = shipData.cargaison_totale;
    document.getElementById('displayCargaisonDecharger').textContent = shipData.cargaison_decharger;
    document.getElementById('shipNameModal').textContent = shipData.nom;
}

function confirmDelete() {
    document.getElementById('deleteForm').action = `/navires/fiches/{{ $id ?? 1 }}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>

<style>
.info-item {
    margin-bottom: 1rem;
}

.info-value {
    font-size: 1rem;
    color: #495057;
    padding: 0.5rem 0;
}

.form-label {
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.border-bottom {
    border-color: #dee2e6 !important;
}

.card {
    border-radius: 12px;
}

.badge {
    font-size: 0.875rem;
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
}

.bg-opacity-20 {
    background-color: rgba(var(--bs-primary-rgb), 0.2) !important;
}

code {
    font-size: 0.875rem;
    font-weight: 600;
}

/* Section icons styling */
.border-bottom i {
    font-size: 1.1rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .d-flex.flex-column.flex-md-row {
        flex-direction: column;
    }
    
    .d-flex.flex-column.flex-md-row .btn {
        width: 100%;
    }
    
    .info-item.text-center {
        text-align: left !important;
        margin-bottom: 1.5rem;
    }
}

/* Hover effects */
.info-item:hover {
    background-color: rgba(0, 123, 255, 0.02);
    border-radius: 8px;
    padding: 0.5rem;
    margin: 0 -0.5rem;
    transition: all 0.3s ease;
}
</style>
@endsection
