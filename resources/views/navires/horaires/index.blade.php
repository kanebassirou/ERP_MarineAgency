@extends('layouts.app')

@section('title', 'Fiche Horaire - Optimisée')

@section('content')
<div class="container-fluid py-2">
    <!-- Compact Header Section -->
    <div class="row mb-2">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-1 text-dark fw-bold">
                        <i class="bi bi-clock-history me-1 text-primary"></i>
                        Fiche Horaire
                    </h1>
                    <p class="text-muted mb-0 small">Planification et suivi des opérations navires</p>
                </div>
                <div>
                    <a href="{{ route('navires.horaires.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Nouvelle Fiche
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Compact Filters Section -->
    <div class="card border-0 shadow-sm mb-2">
        <div class="card-body py-2 px-3">
            <div class="row g-2">
                <div class="col-md-2">
                    <label for="dateRange" class="form-label small fw-medium mb-1">Période</label>
                    <input type="date" 
                           class="form-control form-control-sm" 
                           id="dateRange"
                           value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-3">
                    <label for="vesselFilter" class="form-label small fw-medium mb-1">Navire</label>
                    <select class="form-select form-select-sm" id="vesselFilter">
                        <option value="">Tous les navires</option>
                        <option value="atlantic-explorer">Atlantic Explorer</option>
                        <option value="sahel-maritime">Sahel Maritime</option>
                        <option value="ocean-spirit">Ocean Spirit</option>
                        <option value="west-africa-cargo">West Africa Cargo</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="operationFilter" class="form-label small fw-medium mb-1">Type d'opération</label>
                    <select class="form-select form-select-sm" id="operationFilter">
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
                <div class="col-md-2">
                    <label class="form-label small fw-medium mb-1">Statut</label>
                    <select class="form-select form-select-sm" id="statusFilter">
                        <option value="">Tous les statuts</option>
                        <option value="planifie">Planifié</option>
                        <option value="en-cours">En cours</option>
                        <option value="termine">Terminé</option>
                        <option value="retard">En retard</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="clearFilters()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Compact Timeline Content with Accordions -->
    <div id="timelineContent">
        <div class="accordion" id="timelineAccordion">
            
            <!-- Day 1: Mardi 10 juin 2025 -->
            <div class="accordion-item border-0 shadow-sm mb-2" data-date="2025-06-10">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#day1" aria-expanded="false">
                        <div class="d-flex justify-content-between w-100 me-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar-date me-2 text-primary"></i>
                                <span class="fw-semibold">Mardi 10 juin 2025</span>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary px-2 py-1 rounded-pill small">5 événements</span>
                                <span class="badge bg-success px-2 py-1 rounded-pill small">3 navires</span>
                            </div>
                        </div>
                    </button>
                </h2>
                <div id="day1" class="accordion-collapse collapse" data-bs-parent="#timelineAccordion">
                    <div class="accordion-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr class="small">
                                        <th style="width: 80px;">Heure</th>
                                        <th style="width: 120px;">Navire</th>
                                        <th style="width: 100px;">Opération</th>
                                        <th>Description</th>
                                        <th style="width: 80px;">Statut</th>
                                        <th style="width: 60px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    <tr data-vessel="atlantic-explorer" data-operation="arrivee">
                                        <td>
                                            <span class="badge bg-success text-white px-2 py-1">06:00</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Atlantic Explorer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Arrivée du navire en provenance de Casablanca. Pilote embarqué à 05:45. Conditions météo: mer calme.
                                        </td>
                                        <td>
                                            <span class="badge bg-success px-2 py-1 rounded-pill">Terminé</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="atlantic-explorer" data-operation="douane">
                                        <td>
                                            <span class="badge bg-warning text-white px-2 py-1">08:30</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Atlantic Explorer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill">
                                                <i class="bi bi-clipboard-check me-1"></i>Douane
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Formalités douanières et contrôle sanitaire. Manifeste cargo vérifié - 2500T marchandises.
                                        </td>
                                        <td>
                                            <span class="badge bg-success px-2 py-1 rounded-pill">Terminé</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="atlantic-explorer" data-operation="dechargement">
                                        <td>
                                            <span class="badge bg-info text-white px-2 py-1">10:00</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Atlantic Explorer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                <i class="bi bi-box-arrow-down me-1"></i>Déchargement
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Début déchargement avec grues 1 & 2. Équipe de 12 dockers. Objectif: 300T avant 18h00.
                                        </td>
                                        <td>
                                            <span class="badge bg-primary px-2 py-1 rounded-pill">En cours</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="atlantic-explorer" data-operation="maintenance">
                                        <td>
                                            <span class="badge bg-secondary text-white px-2 py-1">14:30</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Atlantic Explorer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 rounded-pill">
                                                <i class="bi bi-tools me-1"></i>Maintenance
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Intervention technique sur grue 2. Temps d'arrêt estimé: 45 minutes.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                             
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="atlantic-explorer" data-operation="depart">
                                        <td>
                                            <span class="badge bg-danger text-white px-2 py-1">19:30</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Atlantic Explorer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">
                                                <i class="bi bi-arrow-up-circle me-1"></i>Départ
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Départ prévu après déchargement complet. Destination: Abidjan. Pilote embarqué à 19:15.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Day 2: Mercredi 11 juin 2025 -->
            <div class="accordion-item border-0 shadow-sm mb-2" data-date="2025-06-11">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#day2" aria-expanded="false">
                        <div class="d-flex justify-content-between w-100 me-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar-date me-2 text-primary"></i>
                                <span class="fw-semibold">Mercredi 11 juin 2025</span>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary px-2 py-1 rounded-pill small">4 événements</span>
                                <span class="badge bg-success px-2 py-1 rounded-pill small">2 navires</span>
                            </div>
                        </div>
                    </button>
                </h2>
                <div id="day2" class="accordion-collapse collapse" data-bs-parent="#timelineAccordion">
                    <div class="accordion-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr class="small">
                                        <th style="width: 80px;">Heure</th>
                                        <th style="width: 120px;">Navire</th>
                                        <th style="width: 100px;">Opération</th>
                                        <th>Description</th>
                                        <th style="width: 80px;">Statut</th>
                                        <th style="width: 60px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    <tr data-vessel="sahel-maritime" data-operation="arrivee">
                                        <td>
                                            <span class="badge bg-success text-white px-2 py-1">07:15</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Sahel Maritime</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Arrivée pétrolier Sahel Maritime. Cargaison: 4200T fuel oil. Mouillage terminal pétrolier.
                                        </td>
                                        <td>
                                            <span class="badge bg-success px-2 py-1 rounded-pill">Terminé</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="atlantic-explorer" data-operation="dechargement">
                                        <td>
                                            <span class="badge bg-info text-white px-2 py-1">08:00</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Atlantic Explorer</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                <i class="bi bi-box-arrow-down me-1"></i>Déchargement
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Reprise des opérations après maintenance. Grues 1, 2 et 3 opérationnelles. Objectif: 500T.
                                        </td>
                                        <td>
                                            <span class="badge bg-primary px-2 py-1 rounded-pill">En cours</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                               
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="sahel-maritime" data-operation="dechargement">
                                        <td>
                                            <span class="badge bg-warning text-white px-2 py-1">12:30</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Sahel Maritime</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 rounded-pill">
                                                <i class="bi bi-fuel-pump me-1"></i>Pompage
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Début des opérations de pompage du fuel oil. Débit: 200T/h. Durée estimée: 21 heures.
                                        </td>
                                        <td>
                                            <span class="badge bg-primary px-2 py-1 rounded-pill">En cours</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="sahel-maritime" data-operation="depart">
                                        <td>
                                            <span class="badge bg-danger text-white px-2 py-1">15:00</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Sahel Maritime</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 rounded-pill">
                                                <i class="bi bi-arrow-up-circle me-1"></i>Départ
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Appareillage vers Lomé après déchargement complet. Prochaine escale prévue dans 18h.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                              
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Day 3: Jeudi 12 juin 2025 -->
            <div class="accordion-item border-0 shadow-sm mb-2" data-date="2025-06-12">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#day3" aria-expanded="false">
                        <div class="d-flex justify-content-between w-100 me-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar-date me-2 text-primary"></i>
                                <span class="fw-semibold">Jeudi 12 juin 2025</span>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-primary px-2 py-1 rounded-pill small">6 événements</span>
                                <span class="badge bg-success px-2 py-1 rounded-pill small">3 navires</span>
                            </div>
                        </div>
                    </button>
                </h2>
                <div id="day3" class="accordion-collapse collapse" data-bs-parent="#timelineAccordion">
                    <div class="accordion-body p-2">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr class="small">
                                        <th style="width: 80px;">Heure</th>
                                        <th style="width: 120px;">Navire</th>
                                        <th style="width: 100px;">Opération</th>
                                        <th>Description</th>
                                        <th style="width: 80px;">Statut</th>
                                        <th style="width: 60px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    <tr data-vessel="ocean-spirit" data-operation="arrivee">
                                        <td>
                                            <span class="badge bg-success text-white px-2 py-1">06:45</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Ocean Spirit</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Arrivée porte-conteneurs Ocean Spirit. 120 EVP à décharger, 80 EVP à charger.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                               
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="ocean-spirit" data-operation="dechargement">
                                        <td>
                                            <span class="badge bg-info text-white px-2 py-1">09:30</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Ocean Spirit</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill">
                                                <i class="bi bi-box-arrow-down me-1"></i>Déchargement
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Début déchargement conteneurs avec portiques 1 et 2. Cadence: 25 mouvements/heure.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                              
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="west-africa-cargo" data-operation="arrivee">
                                        <td>
                                            <span class="badge bg-success text-white px-2 py-1">13:20</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">West Africa Cargo</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill">
                                                <i class="bi bi-arrow-down-circle me-1"></i>Arrivée
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Arrivée cargo mixte en provenance de Conakry. Marchandises générales et véhicules.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr data-vessel="ocean-spirit" data-operation="chargement">
                                        <td>
                                            <span class="badge bg-primary text-white px-2 py-1">16:30</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-ship me-1 text-primary"></i>
                                                <span class="fw-medium">Ocean Spirit</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 rounded-pill">
                                                <i class="bi bi-box-arrow-up me-1"></i>Chargement
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            Démarrage chargement conteneurs export: cacao, café, coton vers l'Europe.
                                        </td>
                                        <td>
                                            <span class="badge bg-warning px-2 py-1 rounded-pill">Planifié</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                               
                                                <button class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Quick Actions Floating Button -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <div class="btn-group-vertical" role="group">
        <button type="button" class="btn btn-primary btn-sm shadow" data-bs-toggle="tooltip" title="Nouvelle fiche horaire">
            <i class="bi bi-plus-circle"></i>
        </button>
        <button type="button" class="btn btn-info btn-sm shadow" data-bs-toggle="tooltip" title="Exporter PDF" onclick="exportToPDF()">
            <i class="bi bi-file-earmark-pdf"></i>
        </button>
        <button type="button" class="btn btn-success btn-sm shadow" data-bs-toggle="tooltip" title="Actualiser" onclick="refreshTimeline()">
            <i class="bi bi-arrow-clockwise"></i>
        </button>
    </div>
</div>

<script>
// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl, {
        placement: 'left'
    })
});

// Filter functions
function clearFilters() {
    document.getElementById('dateRange').value = '{{ date('Y-m-d') }}';
    document.getElementById('vesselFilter').value = '';
    document.getElementById('operationFilter').value = '';
    document.getElementById('statusFilter').value = '';
    filterTimeline();
}

function filterTimeline() {
    const dateValue = document.getElementById('dateRange').value;
    const vesselValue = document.getElementById('vesselFilter').value;
    const operationValue = document.getElementById('operationFilter').value;
    const statusValue = document.getElementById('statusFilter').value;
    
    const timelineItems = document.querySelectorAll('tbody tr');
    
    timelineItems.forEach(item => {
        let show = true;
        
        if (vesselValue && !item.dataset.vessel.includes(vesselValue)) {
            show = false;
        }
        
        if (operationValue && !item.dataset.operation.includes(operationValue)) {
            show = false;
        }
        
        if (show) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Hide empty accordion items
    document.querySelectorAll('.accordion-item').forEach(day => {
        const visibleRows = day.querySelectorAll('tbody tr:not([style*="display: none"])');
        if (visibleRows.length === 0) {
            day.style.display = 'none';
        } else {
            day.style.display = '';
        }
    });
}

// Real-time filtering
document.getElementById('vesselFilter').addEventListener('change', filterTimeline);
document.getElementById('operationFilter').addEventListener('change', filterTimeline);
document.getElementById('statusFilter').addEventListener('change', filterTimeline);
document.getElementById('dateRange').addEventListener('change', filterTimeline);

// Export to PDF function
function exportToPDF() {
    alert('Fonctionnalité d\'export PDF en cours de développement');
}

// Refresh timeline function
function refreshTimeline() {
    location.reload();
}

// Auto-refresh every 5 minutes
setInterval(refreshTimeline, 300000);
</script>

<style>
/* Compact spacing */
.container-fluid {
    max-width: 100%;
}

/* Accordion optimizations */
.accordion-button {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.accordion-button:not(.collapsed) {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

/* Table optimizations */
.table-sm td, .table-sm th {
    padding: 0.3rem;
    vertical-align: middle;
}

.table-hover tbody tr:hover td {
    background-color: #f8f9fa;
}

/* Badge optimizations */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
}

/* Button group optimizations */
.btn-group .btn {
    padding: 0.25rem 0.4rem;
    font-size: 0.75rem;
}

/* Compact form controls */
.form-control-sm, .form-select-sm {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
}

/* Floating button optimizations */
.btn-group-vertical .btn {
    margin-bottom: 0.25rem;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Responsive optimizations */
@media (max-width: 768px) {
    .container-fluid {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-group .btn {
        padding: 0.2rem 0.3rem;
        font-size: 0.7rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
    }
}

/* Animation for smooth filtering */
tbody tr {
    transition: opacity 0.3s ease;
}

tbody tr[style*="display: none"] {
    opacity: 0;
}

/* Status-based row highlighting */
tr:has(.badge:contains("En retard")) {
    background-color: #fff2f2 !important;
}

tr:has(.badge:contains("En cours")) {
    background-color: #f0f8ff !important;
}

tr:has(.badge:contains("Terminé")) {
    background-color: #f0fff0 !important;
}
</style>
@endsection
