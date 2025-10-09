@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <i class="bi bi-envelope-paper text-primary me-2"></i>
                                Gestion des Courriers Normaux
                    </h1>
                    <p class="text-muted mb-0">Lettres de protestation et courriers officiels</p>
                        </div>
                <div class="btn-group" id="nouveau-courrier-group">
                    <a href="{{ route('courriers-normaux.create') }}" class="btn btn-success" id="btn-nouveau-courrier">
                        <i class="bi bi-plus-circle me-2"></i>Nouveau Courrier
                    </a>
                    <button type="button"
                            class="btn btn-success dropdown-toggle dropdown-toggle-split"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="true"
                            aria-expanded="false"
                            id="btn-dropdown-courrier">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu"
                        id="dropdown-courrier"
                        aria-labelledby="btn-dropdown-courrier"
                        style="max-height: 400px; overflow-y: auto;">
                        <li><h6 class="dropdown-header"><i class="bi bi-shield-exclamation me-2"></i>Courriers Maritimes</h6></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'letter_of_protest']) }}">
                            <i class="bi bi-exclamation-triangle me-2"></i>Lettre de Protestation
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'inspection_request']) }}">
                            <i class="bi bi-search me-2"></i>Demande d'Inspection
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'incident_report']) }}">
                            <i class="bi bi-file-earmark-medical me-2"></i>Rapport d'Incident
                        </a></li>
                        <li><hr class="dropdown-divider"></li>

                        <li><h6 class="dropdown-header"><i class="bi bi-patch-check me-2"></i>Certificats & Conformité</h6></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'compliance_certificate']) }}">
                            <i class="bi bi-patch-check-fill me-2"></i>Certificat de Conformité
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'non_compliance_notice']) }}">
                            <i class="bi bi-x-circle me-2"></i>Avis de Non-Conformité
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'service_certificate']) }}">
                            <i class="bi bi-award me-2"></i>Attestation de Service
                        </a></li>
                        <li><hr class="dropdown-divider"></li>

                        <li><h6 class="dropdown-header"><i class="bi bi-cart me-2"></i>Achats & Commandes</h6></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'quotation_request']) }}">
                            <i class="bi bi-calculator me-2"></i>Demande de Devis
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'purchase_order']) }}">
                            <i class="bi bi-receipt me-2"></i>Bon de Commande
                        </a></li>
                        <li><hr class="dropdown-divider"></li>

                        <li><h6 class="dropdown-header"><i class="bi bi-calendar me-2"></i>Communications</h6></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'delay_notice']) }}">
                            <i class="bi bi-clock-history me-2"></i>Avis de Retard
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'meeting_invitation']) }}">
                            <i class="bi bi-people me-2"></i>Convocation à Réunion
                        </a></li>
                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'official_letter']) }}">
                            <i class="bi bi-envelope me-2"></i>Lettre Officielle
                        </a></li>
                        <li><hr class="dropdown-divider"></li>

                        <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'custom']) }}">
                            <i class="bi bi-pencil-square me-2"></i>Courrier Personnalisé
                        </a></li>
                    </ul>
                </div>

                <!-- Bouton alternatif si dropdown ne fonctionne pas -->
                <button type="button" class="btn btn-outline-success ms-2" data-bs-toggle="modal" data-bs-target="#templateModal">
                    <i class="bi bi-list-ul me-2"></i>Choisir un Template
                </button>
            </div>

            <!-- Modal pour sélectionner un template -->
            <div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="templateModalLabel">
                                <i class="bi bi-file-text me-2"></i>Choisir un Type de Courrier
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Courriers Maritimes -->
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-shield-exclamation me-2"></i>Courriers Maritimes
                            </h6>
                            <div class="row mb-4">
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'letter_of_protest']) }}" class="btn btn-outline-primary w-100 text-start">
                                        <i class="bi bi-exclamation-triangle me-2"></i>Lettre de Protestation
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'inspection_request']) }}" class="btn btn-outline-primary w-100 text-start">
                                        <i class="bi bi-search me-2"></i>Demande d'Inspection
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'incident_report']) }}" class="btn btn-outline-primary w-100 text-start">
                                        <i class="bi bi-file-earmark-medical me-2"></i>Rapport d'Incident
                                    </a>
                                </div>
                            </div>

                            <!-- Certificats & Conformité -->
                            <h6 class="text-success mb-3">
                                <i class="bi bi-patch-check me-2"></i>Certificats & Conformité
                            </h6>
                            <div class="row mb-4">
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'compliance_certificate']) }}" class="btn btn-outline-success w-100 text-start">
                                        <i class="bi bi-patch-check-fill me-2"></i>Certificat de Conformité
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'non_compliance_notice']) }}" class="btn btn-outline-success w-100 text-start">
                                        <i class="bi bi-x-circle me-2"></i>Avis de Non-Conformité
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'service_certificate']) }}" class="btn btn-outline-success w-100 text-start">
                                        <i class="bi bi-award me-2"></i>Attestation de Service
                                    </a>
                                </div>
                            </div>

                            <!-- Achats & Commandes -->
                            <h6 class="text-warning mb-3">
                                <i class="bi bi-cart me-2"></i>Achats & Commandes
                            </h6>
                            <div class="row mb-4">
                                <div class="col-md-6 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'quotation_request']) }}" class="btn btn-outline-warning w-100 text-start">
                                        <i class="bi bi-calculator me-2"></i>Demande de Devis
                                    </a>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'purchase_order']) }}" class="btn btn-outline-warning w-100 text-start">
                                        <i class="bi bi-receipt me-2"></i>Bon de Commande
                                    </a>
        </div>
    </div>

                            <!-- Communications -->
                            <h6 class="text-info mb-3">
                                <i class="bi bi-calendar me-2"></i>Communications
                            </h6>
                            <div class="row mb-4">
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'delay_notice']) }}" class="btn btn-outline-info w-100 text-start">
                                        <i class="bi bi-clock-history me-2"></i>Avis de Retard
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'meeting_invitation']) }}" class="btn btn-outline-info w-100 text-start">
                                        <i class="bi bi-people me-2"></i>Convocation à Réunion
                                    </a>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'official_letter']) }}" class="btn btn-outline-info w-100 text-start">
                                        <i class="bi bi-envelope me-2"></i>Lettre Officielle
                                    </a>
                                </div>
        </div>

                            <!-- Courrier Personnalisé -->
                            <div class="row">
                                <div class="col-md-12 mb-2">
                                    <a href="{{ route('courriers-normaux.create', ['template' => 'custom']) }}" class="btn btn-outline-secondary w-100 text-start">
                                        <i class="bi bi-pencil-square me-2"></i>Courrier Personnalisé
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="row mb-4">
        <div class="col-md-3">
                    <div class="card border-0 shadow-sm">

             <div class="card-body text-center">
                            <h3 class="text-primary">{{ $stats['total'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-warning">{{ $stats['brouillons'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Brouillons</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-success">{{ $stats['envoyes'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Envoyés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <h3 class="text-info">{{ $stats['protestations'] ?? 0 }}</h3>
                            <p class="text-muted mb-0">Protestations</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtres -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('courriers-normaux.index') }}">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">Statut</label>
                                <select name="status" class="form-select">
                                    <option value="">Tous les statuts</option>
                                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Envoyé</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Type</label>
                                <select name="template_type" class="form-select">
                                    <option value="">Tous les types</option>
                                    <option value="letter_of_protest" {{ request('template_type') == 'letter_of_protest' ? 'selected' : '' }}>Lettre de Protestation</option>
                                    <option value="official_letter" {{ request('template_type') == 'official_letter' ? 'selected' : '' }}>Lettre Officielle</option>
                                    <option value="custom" {{ request('template_type') == 'custom' ? 'selected' : '' }}>Personnalisé</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Recherche</label>
                                <input type="text" name="search" class="form-control"
                                       value="{{ request('search') }}" placeholder="Référence, destinataire, sujet...">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date début</label>
                                <input type="date" name="date_debut" class="form-control"
                                       value="{{ request('date_debut') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date fin</label>
                                <input type="date" name="date_fin" class="form-control"
                                       value="{{ request('date_fin') }}">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
        </div>
    </div>

    <!-- Liste des courriers -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($courriers->count() > 0)
            <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Référence</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Destinataire</th>
                                        <th>Sujet</th>
                                        <th>Statut</th>
                                        <th>Pièces jointes</th>
                                        <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                                    @foreach($courriers as $courrier)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $courrier->reference_number }}</strong>
                                        </td>
                                        <td>{{ $courrier->letter_date->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge bg-info">
                                                @switch($courrier->template_type)
                                                    @case('letter_of_protest')
                                                        Lettre de Protestation
                                                        @break
                                                    @case('official_letter')
                                                        Lettre Officielle
                                                        @break
                                                    @default
                                                        Personnalisé

                                     @endswitch
                                </span>
                            </td>
                                        <td>
                                <div>
                                                <strong>{{ $courrier->to_name }}</strong>
                                                @if($courrier->to_vessel)
                                                    <br><small class="text-muted">{{ $courrier->to_vessel }}</small>
                                                @endif
                                </div>
                            </td>
                                        <td>
                                            <span class="text-truncate d-inline-block" style="max-width: 250px;"
                                                  title="{{ $courrier->subject }}">
                                                {{ $courrier->subject }}
                                </span>
                            </td>
                                        <td>
                                            @if($courrier->status == 'draft')
                                                <span class="badge bg-warning">Brouillon</span>
                                            @elseif($courrier->status == 'sent')
                                                <span class="badge bg-success">Envoyé</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($courrier->status) }}</span>
                                            @endif
                            </td>
                                        <td>
                                            @if($courrier->attachments && count($courrier->attachments) > 0)
                                                <span class="badge bg-primary">{{ count($courrier->attachments) }} fichier(s)</span>
                                            @else
                                                <span class="text-muted">Aucun</span>
                                            @endif
                            </td>
                                        <td>
                                <div class="btn-group btn-group-sm">
                                                <a href="{{ route('courriers-normaux.show', $courrier) }}"
                                                   class="btn btn-outline-primary" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                                <a href="{{ route('courriers-normaux.edit', $courrier) }}"
                                                   class="btn btn-outline-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                                <a href="{{ route('courriers-normaux.preview', $courrier) }}"
                                                   class="btn btn-outline-info" title="Prévisualiser">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                                <a href="{{ route('courriers-normaux.pdf', $courrier) }}"
                                                   class="btn btn-outline-success" title="Télécharger PDF">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
                                                @if($courrier->status == 'draft')
                                                    <form method="POST" action="{{ route('courriers-normaux.send', $courrier) }}"
                                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir envoyer ce courrier ?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-success" title="Envoyer">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form method="POST" action="{{ route('courriers-normaux.destroy', $courrier) }}"
                                                      class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce courrier ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                                    @endforeach
                    </tbody>
                </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $courriers->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-envelope-paper display-1 text-muted"></i>
                            <h5 class="mt-3">Aucun courrier trouvé</h5>
                            <p class="text-muted">Commencez par créer votre premier courrier officiel.</p>
                            <a href="{{ route('courriers-normaux.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>Nouveau courrier
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('=== INITIALISATION BOUTON NOUVEAU COURRIER ===');

    // Vérifier que Bootstrap est chargé
    if (typeof bootstrap === 'undefined') {
        console.error('❌ Bootstrap JavaScript non chargé');
        return;
    }

    console.log('✅ Bootstrap JavaScript chargé');

    // Initialiser le dropdown manuellement
    const dropdownElement = document.getElementById('btn-dropdown-courrier');
    if (dropdownElement) {
        try {
            const dropdown = new bootstrap.Dropdown(dropdownElement);
            console.log('✅ Dropdown initialisé avec succès');

            // Test du clic
            dropdownElement.addEventListener('click', function(e) {
                console.log('🖱️ Clic sur le bouton dropdown');
                e.preventDefault();
                dropdown.toggle();
            });

        } catch (error) {
            console.error('❌ Erreur initialisation dropdown:', error);
        }
    } else {
        console.error('❌ Élément dropdown non trouvé');
    }

    // Test des liens directs
    const btnNouveauCourrier = document.getElementById('btn-nouveau-courrier');
    if (btnNouveauCourrier) {
        btnNouveauCourrier.addEventListener('click', function(e) {
            console.log('🖱️ Clic sur "Nouveau Courrier"');
            console.log('📍 URL:', this.href);
        });
    }

    // Test des liens dropdown
    const dropdownItems = document.querySelectorAll('#dropdown-courrier .dropdown-item');
    dropdownItems.forEach((item, index) => {
        item.addEventListener('click', function(e) {
            console.log('🖱️ Clic sur item dropdown:', index, this.textContent.trim());
            console.log('📍 URL:', this.href);
        });
    });

    console.log('=== INITIALISATION TERMINÉE ===');
});

// Initialisation spécifique pour le nouveau menu de templates
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔧 Initialisation du menu templates...');

    // Vérifier Bootstrap
    if (typeof bootstrap === 'undefined') {
        console.error('❌ Bootstrap non disponible');
        return;
    }

    // Trouver tous les boutons dropdown
    const dropdownButtons = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    console.log('📊 Nombre de dropdowns trouvés:', dropdownButtons.length);

    dropdownButtons.forEach((button, index) => {
        console.log(`  → Dropdown ${index}:`, button.id || 'sans ID');

        // Forcer l'initialisation
        try {
            const dropdown = new bootstrap.Dropdown(button, {
                autoClose: true,
                boundary: 'viewport'
            });

            // Ajouter un listener de clic
            button.addEventListener('click', function(e) {
                console.log('🖱️ Clic détecté sur:', button.id);
            });

            // Ajouter des listeners pour les événements Bootstrap
            button.addEventListener('show.bs.dropdown', function () {
                console.log('✅ Menu s\'ouvre');
            });

            button.addEventListener('shown.bs.dropdown', function () {
                console.log('✅ Menu ouvert complètement');
            });

        } catch (error) {
            console.error('❌ Erreur initialisation dropdown:', error);
        }
    });

    console.log('✅ Initialisation menu templates terminée');
});
</script>
@endsection
