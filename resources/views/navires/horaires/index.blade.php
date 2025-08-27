@extends('layouts.app')

@section('title', 'Fiche Horaire')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-2 text-dark fw-bold">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        Fiche Horaire
                    </h1>
                    <p class="text-muted mb-0">Chronologie et planification des opérations des navires</p>
                </div>
                <div>
                    <a href="{{ route('navires.horaires.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nouvelle Fiche Horaire
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="dateRange" class="form-label fw-medium">Période</label>
                    <input type="date" 
                           class="form-control" 
                           id="dateRange"
                           value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label for="vesselFilter" class="form-label fw-medium">Navire</label>
                    <select class="form-select" id="vesselFilter">
                        <option value="">Tous les navires</option>
                        <option value="atlantic-explorer">Atlantic Explorer</option>
                        <option value="sahel-maritime">Sahel Maritime</option>
                        <option value="ocean-spirit">Ocean Spirit</option>
                        <option value="west-africa-cargo">West Africa Cargo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="operationFilter" class="form-label fw-medium">Type d'opération</label>
                    <select class="form-select" id="operationFilter">
                        <option value="">Toutes les opérations</option>
                        <option value="arrivee">Arrivée</option>
                        <option value="depart">Départ</option>
                        <option value="chargement">Chargement</option>
                        <option value="dechargement">Déchargement</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="douane">Formalités douanières</option>
                        <option value="pilotage">Pilotage</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" onclick="clearFilters()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline Content -->
    <div id="timelineContent">
        <!-- Timeline Days Container -->
        <div class="timeline-container">
                <!-- Day 1: Mardi 10 juin 2025 -->
                <div class="day-timeline mb-4" data-date="2025-06-10">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="bi bi-calendar-date me-2 text-primary"></i>
                                    Mardi 10 juin 2025
                                </h5>
                                <span class="badge bg-primary px-3 py-2 rounded-pill">5 événements</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="timeline">
                                <!-- Event 1 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="arrivee">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-success text-white">06:00</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-ship me-2 text-primary"></i>
                                                    Atlantic Explorer - Arrivée au port
                                                </h6>
                                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Arrivée du navire Atlantic Explorer en provenance de Casablanca. 
                                            Pilote embarqué à 05:45. Mouillage au poste 3. 
                                            Conditions météo: mer calme, vent faible NE 5 kt.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 2 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="douane">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-warning text-white">08:30</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-file-earmark-check me-2 text-warning"></i>
                                                    Formalités douanières
                                                </h6>
                                                <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill">
                                                    <i class="bi bi-clipboard-check me-1"></i>Douane
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Visite douanière et contrôle sanitaire effectués. 
                                            Manifeste cargo vérifié - 2500T de marchandises diverses. 
                                            Autorisation de déchargement accordée.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 3 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="dechargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-info text-white">10:00</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-box-arrow-down me-2 text-info"></i>
                                                    Début déchargement - Grues 1 & 2
                                                </h6>
                                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-up-circle me-1"></i>Déchargement
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Démarrage opérations de déchargement avec grues mobiles 1 et 2. 
                                            Équipe de 12 dockers mobilisée. Objectif: 300T déchargées avant 18h00. 
                                            Priorité: conteneurs réfrigérés.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 4 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="maintenance">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-secondary text-white">14:30</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-pause-circle me-2 text-secondary"></i>
                                                    Arrêt temporaire - Maintenance grue
                                                </h6>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill">
                                                    <i class="bi bi-tools me-1"></i>Maintenance
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Intervention technique sur grue 2 - problème hydraulique. 
                                            Opérations poursuivies avec grue 1 uniquement. 
                                            Temps d'arrêt estimé: 45 minutes. Technicien sur place.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 5 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="dechargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-success text-white">18:00</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-check-circle me-2 text-success"></i>
                                                    Fin de déchargement journalier
                                                </h6>
                                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                    <i class="bi bi-check2-circle me-1"></i>Terminé
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Objectif atteint: 320T déchargées. Progression: 13% du cargo total. 
                                            Marchandises stockées en zone 7-A. 
                                            Reprise prévue demain 08:00. Sécurisation du navire pour la nuit.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day 2: Mercredi 11 juin 2025 -->
                <div class="day-timeline mb-4" data-date="2025-06-11">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="bi bi-calendar-date me-2 text-primary"></i>
                                    Mercredi 11 juin 2025
                                </h5>
                                <span class="badge bg-primary px-3 py-2 rounded-pill">4 événements</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="timeline">
                                <!-- Event 1 -->
                                <div class="timeline-item" data-vessel="sahel-maritime" data-operation="arrivee">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-success text-white">07:15</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-ship me-2 text-primary"></i>
                                                    Sahel Maritime - Arrivée prévue
                                                </h6>
                                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Arrivée prévue du pétrolier Sahel Maritime. 
                                            Cargo: 4200T de fuel oil destiné aux réservoirs portuaires. 
                                            Poste d'accostage: Terminal pétrolier B.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 2 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="dechargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-info text-white">08:00</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-box-arrow-down me-2 text-info"></i>
                                                    Reprise déchargement Atlantic Explorer
                                                </h6>
                                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-up-circle me-1"></i>Déchargement
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Reprise des opérations après maintenance nocturne. 
                                            Grues 1, 2 et 3 opérationnelles. Équipe renforcée: 18 dockers. 
                                            Objectif journalier: 500T.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 3 -->
                                <div class="timeline-item" data-vessel="sahel-maritime" data-operation="chargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-warning text-white">12:30</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-fuel-pump me-2 text-warning"></i>
                                                    Début pompage Sahel Maritime
                                                </h6>
                                                <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-down-circle me-1"></i>Déchargement
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Début des opérations de pompage du fuel oil. 
                                            Débit: 200T/h. Durée estimée: 21 heures. 
                                            Contrôle qualité effectué - conformité OK.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 4 -->
                                <div class="timeline-item" data-vessel="atlantic-explorer" data-operation="depart">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-danger text-white">19:30</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-ship me-2 text-danger"></i>
                                                    Atlantic Explorer - Départ prévu
                                                </h6>
                                                <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-up-circle me-1"></i>Départ
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Départ prévu après déchargement complet (2180T déchargées). 
                                            Destination: Abidjan. Pilote embarqué à 19:15. 
                                            Conditions météo favorables pour l'appareillage.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day 3: Jeudi 12 juin 2025 -->
                <div class="day-timeline mb-4" data-date="2025-06-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="bi bi-calendar-date me-2 text-primary"></i>
                                    Jeudi 12 juin 2025
                                </h5>
                                <span class="badge bg-primary px-3 py-2 rounded-pill">6 événements</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="timeline">
                                <!-- Event 1 -->
                                <div class="timeline-item" data-vessel="ocean-spirit" data-operation="arrivee">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-success text-white">05:30</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-ship me-2 text-primary"></i>
                                                    Ocean Spirit - Arrivée conteneurs
                                                </h6>
                                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Arrivée du porte-conteneurs Ocean Spirit en provenance de Hambourg. 
                                            450 EVP à décharger, 280 EVP à charger. Accostage poste conteneurs Sud. 
                                            Pilotage effectué sans incident.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 2 -->
                                <div class="timeline-item" data-vessel="sahel-maritime" data-operation="dechargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-warning text-white">09:15</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-fuel-pump me-2 text-warning"></i>
                                                    Fin pompage Sahel Maritime
                                                </h6>
                                                <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill">
                                                    <i class="bi bi-check-circle me-1"></i>Terminé
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Achèvement du déchargement de fuel oil - 4200T transférées vers les réservoirs. 
                                            Contrôle qualité final validé. Nettoyage des conduites en cours. 
                                            Préparation départ pour 15h00.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 3 -->
                                <div class="timeline-item" data-vessel="ocean-spirit" data-operation="dechargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-info text-white">10:45</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-boxes me-2 text-info"></i>
                                                    Déchargement conteneurs - Portiques 1&2
                                                </h6>
                                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-up-circle me-1"></i>Déchargement
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Début déchargement conteneurs avec portiques sur rails 1 et 2. 
                                            Cadence: 25 mouvements/heure. Priorité aux conteneurs frigorifiques 
                                            et marchandises périssables. 8 grutiers mobilisés.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 4 -->
                                <div class="timeline-item" data-vessel="west-africa-cargo" data-operation="arrivee">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-success text-white">13:20</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-ship me-2 text-primary"></i>
                                                    West Africa Cargo - Escale technique
                                                </h6>
                                                <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Arrivée pour escale technique et avitaillement. Pas de cargo à manipuler. 
                                            Embarquement de 650T de fuel, 120T d'eau douce, vivres pour 15 jours. 
                                            Réparation mineure de l'hélice de queue prévue.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 5 -->
                                <div class="timeline-item" data-vessel="sahel-maritime" data-operation="depart">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-danger text-white">15:00</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-ship me-2 text-danger"></i>
                                                    Sahel Maritime - Appareillage
                                                </h6>
                                                <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-up-circle me-1"></i>Départ
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Appareillage du pétrolier vers Lomé après déchargement complet. 
                                            Pilote larguage à la bouée 4. Prochaine escale prévue dans 18h. 
                                            Route maritime dégagée, conditions optimales.
                                        </div>
                                    </div>
                                </div>

                                <!-- Event 6 -->
                                <div class="timeline-item" data-vessel="ocean-spirit" data-operation="chargement">
                                    <div class="timeline-time">
                                        <span class="time-badge bg-primary text-white">16:30</span>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div class="timeline-header">
                                                <h6 class="mb-1 fw-semibold text-dark">
                                                    <i class="bi bi-box-arrow-up me-2 text-primary"></i>
                                                    Début chargement export Ocean Spirit
                                                </h6>
                                                <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill">
                                                    <i class="bi bi-arrow-down-circle me-1"></i>Chargement
                                                </span>
                                            </div>
                                        </div>
                                        <div class="timeline-description text-muted">
                                            Démarrage chargement conteneurs export: cacao, café, coton vers l'Europe. 
                                            280 EVP prévus, dont 45 conteneurs frigorifiques. 
                                            Contrôles phytosanitaires effectués. Fin prévue 22h00.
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeFilters();
});

function initializeFilters() {
    const dateFilter = document.getElementById('dateRange');
    const vesselFilter = document.getElementById('vesselFilter');
    const operationFilter = document.getElementById('operationFilter');
    
    function filterTimeline() {
        const selectedDate = dateFilter.value;
        const selectedVessel = vesselFilter.value;
        const selectedOperation = operationFilter.value;
        
        // Get all timeline days and items
        const dayTimelines = document.querySelectorAll('.day-timeline');
        const timelineItems = document.querySelectorAll('.timeline-item');
        
        dayTimelines.forEach(day => {
            let hasVisibleItems = false;
            const dayDate = day.dataset.date;
            
            // Check if day matches date filter
            const dayMatches = !selectedDate || dayDate >= selectedDate;
            
            if (dayMatches) {
                // Filter items within this day
                const dayItems = day.querySelectorAll('.timeline-item');
                dayItems.forEach(item => {
                    const vessel = item.dataset.vessel;
                    const operation = item.dataset.operation;
                    
                    const vesselMatches = !selectedVessel || vessel === selectedVessel;
                    const operationMatches = !selectedOperation || operation === selectedOperation;
                    
                    if (vesselMatches && operationMatches) {
                        item.style.display = 'flex';
                        hasVisibleItems = true;
                    } else {
                        item.style.display = 'none';
                    }
                });
            }
            
            // Show/hide entire day based on visible items
            if (hasVisibleItems && dayMatches) {
                day.style.display = 'block';
                // Update event counter
                const visibleCount = day.querySelectorAll('.timeline-item:not([style*="display: none"])').length;
                const badge = day.querySelector('.badge');
                badge.textContent = `${visibleCount} événement${visibleCount > 1 ? 's' : ''}`;
            } else {
                day.style.display = 'none';
            }
        });
        
        // Check if any days are visible
        const visibleDays = document.querySelectorAll('.day-timeline:not([style*="display: none"])');
        if (visibleDays.length === 0) {
            showNoResults();
        } else {
            hideNoResults();
        }
    }
    
    function showNoResults() {
        let noResultsDiv = document.getElementById('noResults');
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResults';
            noResultsDiv.className = 'text-center py-5';
            noResultsDiv.innerHTML = `
                <div class="mb-4">
                    <i class="bi bi-search display-1 text-muted opacity-50"></i>
                </div>
                <h4 class="text-muted mb-3">Aucun résultat trouvé</h4>
                <p class="text-muted mb-4">Aucune fiche horaire ne correspond à vos critères de recherche.</p>
                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                    <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser les filtres
                </button>
            `;
            document.getElementById('timelineContent').appendChild(noResultsDiv);
        }
        noResultsDiv.style.display = 'block';
    }
    
    function hideNoResults() {
        const noResultsDiv = document.getElementById('noResults');
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }
    
    // Event listeners
    dateFilter.addEventListener('change', filterTimeline);
    vesselFilter.addEventListener('change', filterTimeline);
    operationFilter.addEventListener('change', filterTimeline);
}

function clearFilters() {
    document.getElementById('dateRange').value = '';
    document.getElementById('vesselFilter').value = '';
    document.getElementById('operationFilter').value = '';
    
    // Show all items
    document.querySelectorAll('.day-timeline').forEach(day => {
        day.style.display = 'block';
        const totalItems = day.querySelectorAll('.timeline-item').length;
        const badge = day.querySelector('.badge');
        badge.textContent = `${totalItems} événement${totalItems > 1 ? 's' : ''}`;
    });
    
    document.querySelectorAll('.timeline-item').forEach(item => {
        item.style.display = 'flex';
    });
    
    // Hide no results message
    const noResultsDiv = document.getElementById('noResults');
    if (noResultsDiv) {
        noResultsDiv.style.display = 'none';
    }
}
</script>

<style>
/* Timeline Styles */
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(to bottom, #007bff, #6c757d);
    border-radius: 2px;
}

.timeline-item {
    position: relative;
    display: flex;
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #f8f9fa;
}

.timeline-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -2.5rem;
    top: 0.5rem;
    width: 12px;
    height: 12px;
    background: #007bff;
    border: 3px solid #fff;
    border-radius: 50%;
    box-shadow: 0 0 0 3px #e3f2fd;
}

.timeline-time {
    min-width: 80px;
    margin-right: 1.5rem;
}

.time-badge {
    display: inline-block;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    font-weight: 600;
    border-radius: 8px;
    font-family: 'Courier New', monospace;
}

.timeline-content {
    flex: 1;
    background: #f8f9fa;
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.timeline-content:hover {
    background: #e3f2fd;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.1);
}

.timeline-header h6 {
    color: #495057;
    margin-bottom: 0.5rem;
}

.timeline-description {
    font-size: 0.95rem;
    line-height: 1.6;
    color: #6c757d;
}

/* Card Enhancements */
.card {
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    border-bottom: 1px solid #e9ecef;
}

/* Badge Styling */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Filter Section */
.form-label {
    color: #495057;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.form-control:focus,
.form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

/* Responsive Design */
@media (max-width: 768px) {
    .timeline {
        padding-left: 1.5rem;
    }
    
    .timeline-item::before {
        left: -2rem;
    }
    
    .timeline-item {
        flex-direction: column;
    }
    
    .timeline-time {
        margin-right: 0;
        margin-bottom: 1rem;
        min-width: auto;
    }
    
    .timeline-content {
        padding: 1rem;
    }
}

/* Animation for filtered items */
.timeline-item {
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.timeline-item[style*="display: none"] {
    opacity: 0;
    transform: translateY(-10px);
}

/* Scrollable Container */
.timeline-container {
    max-height: 80vh;
    overflow-y: auto;
    padding-right: 0.5rem;
}

.timeline-container::-webkit-scrollbar {
    width: 6px;
}

.timeline-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.timeline-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.timeline-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endsection
