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
                        <a href="{{ route('navires.fiches.export-pdf', $navire) }}" class="btn btn-success" target="_blank"
                            data-bs-toggle="tooltip" title="Exporter toutes les données en PDF">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Exporter PDF
                        </a>
                        <a href="{{ route('navires.fiches.edit', $navire) }}" class="btn btn-outline-primary">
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
                            <div class="bg-primary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-4"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-ship display-6 text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h3 class="fw-bold text-dark mb-1" id="shipName">{{ $navire->nom }}</h3>
                                <div class="d-flex flex-wrap gap-3">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark px-3 py-2 rounded-pill"
                                        id="shipType">
                                        <i class="bi bi-tag me-1"></i>{{ $navire->type }}
                                    </span>
                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill"
                                        id="shipFlag">
                                        <i class="bi bi-flag me-1"></i>{{ $navire->pavillon ?: 'N/A' }}
                                    </span>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill"
                                        id="shipStatus">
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
                                <div class="info-value fw-semibold" id="displayNom">{{ $navire->nom }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Type</label>
                                <div class="info-value fw-semibold" id="displayType">{{ $navire->type }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Port d'Immatriculation</label>
                                <div class="info-value fw-semibold" id="displayPortImmatriculation">
                                    {{ $navire->port_immatriculation ?: 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Pavillon</label>
                                <div class="info-value fw-semibold" id="displayPavillon">{{ $navire->pavillon ?: 'N/A' }}
                                </div>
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
                                <div class="info-value fw-semibold" id="displayIndicatifAppel">
                                    {{ $navire->indicatif_appel ?: 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Numéro OMI</label>
                                <div class="info-value">
                                    <code class="bg-light px-2 py-1 rounded"
                                        id="displayNumeroOmi">{{ $navire->numero_omi ?: 'N/A' }}</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">MMSI</label>
                                <div class="info-value">
                                    <code class="bg-light px-2 py-1 rounded"
                                        id="displayMmsi">{{ $navire->mmsi ?: 'N/A' }}</code>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Numéro Officiel</label>
                                <div class="info-value fw-semibold" id="displayNumeroOfficiel">
                                    {{ $navire->numero_officiel ?: 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">L.O.A</label>
                                <div class="info-value fw-semibold" id="displayLoa">
                                    {{ $navire->loa ? number_format($navire->loa, 1) . ' mètres' : 'N/A' }}</div>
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
                                <div class="info-value fw-semibold" id="displayNomCapitaine">
                                    {{ $navire->nom_capitaine ?: 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Email</label>
                                <div class="info-value">
                                    @if ($navire->email_capitaine)
                                        <a href="mailto:{{ $navire->email_capitaine }}" class="text-decoration-none"
                                            id="displayEmailCapitaine">{{ $navire->email_capitaine }}</a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="form-label fw-medium text-muted">Téléphone</label>
                                <div class="info-value">
                                    @if ($navire->telephone_capitaine)
                                        <a href="tel:{{ str_replace(' ', '', $navire->telephone_capitaine) }}"
                                            class="text-decoration-none"
                                            id="displayTelephoneCapitaine">{{ $navire->telephone_capitaine }}</a>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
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
                                    <span class="fw-bold fs-4 text-warning"
                                        id="displaySoutes">{{ $navire->soutes ? number_format($navire->soutes, 1) : 'N/A' }}</span>
                                    <small class="text-muted d-block">tonnes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item text-center">
                                <label class="form-label fw-medium text-muted">FO (Fuel Oil)</label>
                                <div class="info-value">
                                    <span class="fw-bold fs-4 text-success"
                                        id="displayFo">{{ $navire->fo ? number_format($navire->fo, 1) : 'N/A' }}</span>
                                    <small class="text-muted d-block">tonnes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item text-center">
                                <label class="form-label fw-medium text-muted">DO (Diesel Oil)</label>
                                <div class="info-value">
                                    <span class="fw-bold fs-4 text-info"
                                        id="displayDo">{{ $navire->do ? number_format($navire->do, 1) : 'N/A' }}</span>
                                    <small class="text-muted d-block">tonnes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-item text-center">
                                <label class="form-label fw-medium text-muted">FW (Fresh Water)</label>
                                <div class="info-value">
                                    <span class="fw-bold fs-4 text-primary"
                                        id="displayFw">{{ $navire->fw ? number_format($navire->fw, 1) : 'N/A' }}</span>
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
                                    <span class="fw-bold fs-4"
                                        id="displayDraftsAv">{{ $navire->drafts_av ? number_format($navire->drafts_av, 1) : 'N/A' }}</span>
                                    <small class="text-muted d-block">mètres</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item text-center">
                                <label class="form-label fw-medium text-muted">Drafts AFT (Arrière)</label>
                                <div class="info-value">
                                    <span class="fw-bold fs-4"
                                        id="displayDraftsAft">{{ $navire->drafts_aft ? number_format($navire->drafts_aft, 1) : 'N/A' }}</span>
                                    <small class="text-muted d-block">mètres</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item text-center">
                                <label class="form-label fw-medium text-muted">Cargaison Totale à Bord</label>
                                <div class="info-value">
                                    <span class="fw-bold fs-4 text-warning"
                                        id="displayCargaisonTotale">{{ $navire->cargaison_totale ? number_format($navire->cargaison_totale, 1) : 'N/A' }}</span>
                                    <small class="text-muted d-block">tonnes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item text-center">
                                <label class="form-label fw-medium text-muted">Cargaison à Décharger</label>
                                <div class="info-value">
                                    <span class="fw-bold fs-4 text-danger"
                                        id="displayCargaisonDecharger">{{ $navire->cargaison_decharger ? number_format($navire->cargaison_decharger, 1) : 'N/A' }}</span>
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
                        <a href="{{ route('navires.fiches.edit', $navire) }}" class="btn btn-primary">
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
                    <p>Êtes-vous sûr de vouloir supprimer le navire <strong
                            id="shipNameModal">{{ $navire->nom }}</strong> ?</p>
                    <p class="text-danger mb-0"><small>Cette action est irréversible et supprimera toutes les données
                            associées.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteForm" action="{{ route('navires.fiches.destroy', $navire) }}" method="POST"
                        style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete() {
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
