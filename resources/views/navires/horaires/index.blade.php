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
            <form method="GET" action="{{ route('navires.horaires.index') }}" id="filterForm">
                <div class="row g-2">
                    <div class="col-md-2">
                        <label for="dateRange" class="form-label small fw-medium mb-1">Période</label>
                        <input type="date"
                               class="form-control form-control-sm"
                               id="dateRange"
                               name="date_from"
                               value="{{ request('date_from', date('Y-m-d')) }}"
                               onchange="this.form.submit()">
                    </div>
                    <div class="col-md-3">
                        <label for="vesselFilter" class="form-label small fw-medium mb-1">Navire</label>
                        <select class="form-select form-select-sm" id="vesselFilter" name="navire_id" onchange="this.form.submit()">
                            <option value="">Tous les navires</option>
                            @foreach($navires as $navire)
                                <option value="{{ $navire->id }}"
                                        {{ request('navire_id') == $navire->id ? 'selected' : '' }}>
                                    {{ $navire->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="operationFilter" class="form-label small fw-medium mb-1">Type d'opération</label>
                        <select class="form-select form-select-sm" id="operationFilter" name="type" onchange="this.form.submit()">
                            <option value="">Toutes les opérations</option>
                            @foreach($operationTypes as $key => $type)
                                <option value="{{ $key }}"
                                        {{ request('type') == $key ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-medium mb-1">Statut</label>
                        <select class="form-select form-select-sm" id="statusFilter" name="status" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            @foreach($statuses as $key => $status)
                                <option value="{{ $key }}"
                                        {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('navires.horaires.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-arrow-clockwise me-1"></i>Reset
                        </a>
                    </div>
=======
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
>>>>>>> rh-paie
                </div>

                <!-- Show active filters -->
                @if(request()->hasAny(['date_from', 'navire_id', 'type', 'status']))
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <small class="text-muted">Filtres actifs:</small>
                                    @if(request('date_from'))
                                        <span class="badge bg-primary">Date: {{ \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') }}</span>
                                    @endif
                                    @if(request('navire_id'))
                                        @php $selectedNavire = $navires->firstWhere('id', request('navire_id')); @endphp
                                        @if($selectedNavire)
                                            <span class="badge bg-info">Navire: {{ $selectedNavire->nom }}</span>
                                        @endif
                                    @endif
                                    @if(request('type'))
                                        <span class="badge bg-success">Opération: {{ $operationTypes[request('type')] ?? request('type') }}</span>
                                    @endif
                                    @if(request('status'))
                                        <span class="badge bg-warning">Statut: {{ $statuses[request('status')] ?? request('status') }}</span>
                                    @endif
                                </div>
                                <small class="text-muted">
                                    {{ $horaires->total() }} résultat{{ $horaires->total() > 1 ? 's' : '' }} trouvé{{ $horaires->total() > 1 ? 's' : '' }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Compact Timeline Content with Accordions -->
    <div id="timelineContent">
        <div class="accordion" id="timelineAccordion">

            @forelse($groupedHoraires as $date => $dayHoraires)
                @php
                    $formattedDate = \Carbon\Carbon::parse($date)->locale('fr')->isoFormat('dddd D MMMM Y');
                    $dayId = 'day_' . \Carbon\Carbon::parse($date)->format('Ymd');
                    $eventCount = $dayHoraires->count();
                    $uniqueNavires = $dayHoraires->pluck('navire.nom')->unique()->count();
                @endphp

                <!-- Day: {{ $formattedDate }} -->
                <div class="accordion-item border-0 shadow-sm mb-2" data-date="{{ $date }}">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed py-2 px-3" type="button" onclick="toggleAccordion('{{ $dayId }}')">
                            <div class="d-flex justify-content-between w-100 me-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-calendar-date me-2 text-primary"></i>
                                    <span class="fw-semibold">{{ ucfirst($formattedDate) }}</span>
                                </div>
                                <div class="d-flex gap-2">
                                    <span class="badge bg-primary px-2 py-1 rounded-pill small">{{ $eventCount }} événement{{ $eventCount > 1 ? 's' : '' }}</span>
                                    <span class="badge bg-success px-2 py-1 rounded-pill small">{{ $uniqueNavires }} navire{{ $uniqueNavires > 1 ? 's' : '' }}</span>
                                </div>
                            </div>

                        </button>
                    </h2>
                    <div id="{{ $dayId }}" class="accordion-collapse collapse" style="display: none;">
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
                                        @foreach($dayHoraires as $horaire)
                                            @php
                                                $statusBadgeClass = match($horaire->status) {
                                                    'planned' => 'bg-warning',
                                                    'in_progress' => 'bg-primary',
                                                    'completed' => 'bg-success',
                                                    'cancelled' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };

                                                $operationBadgeClass = match($horaire->type) {
                                                    'arrivee' => 'bg-success bg-opacity-10 text-success',
                                                    'depart' => 'bg-danger bg-opacity-10 text-danger',
                                                    'chargement' => 'bg-primary bg-opacity-10 text-primary',
                                                    'dechargement' => 'bg-info bg-opacity-10 text-info',
                                                    'maintenance' => 'bg-secondary bg-opacity-10 text-secondary',
                                                    'douane' => 'bg-warning bg-opacity-10 text-warning',
                                                    'pilotage' => 'bg-dark bg-opacity-10 text-dark',
                                                    default => 'bg-light text-dark'
                                                };

                                                $operationIcon = match($horaire->type) {
                                                    'arrivee' => 'bi-arrow-down-circle',
                                                    'depart' => 'bi-arrow-up-circle',
                                                    'chargement' => 'bi-box-arrow-up',
                                                    'dechargement' => 'bi-box-arrow-down',
                                                    'maintenance' => 'bi-tools',
                                                    'douane' => 'bi-clipboard-check',
                                                    'pilotage' => 'bi-compass',
                                                    default => 'bi-circle'
                                                };
                                            @endphp
                                            <tr data-vessel="{{ strtolower(str_replace(' ', '-', $horaire->navire->nom)) }}" data-operation="{{ $horaire->type }}">
                                                <td>
                                                    <span class="badge bg-success text-white px-2 py-1">{{ \Carbon\Carbon::parse($horaire->time)->format('H:i') }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-ship me-1 text-primary"></i>
                                                        <span class="fw-medium">{{ $horaire->navire->nom }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge {{ $operationBadgeClass }} px-2 py-1 rounded-pill">
                                                        <i class="bi {{ $operationIcon }} me-1"></i>{{ $horaire->formatted_type }}
                                                    </span>
                                                </td>
                                                <td class="text-muted">
                                                    {{ $horaire->description }}
                                                    @if($horaire->location)
                                                        <br><small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $horaire->location }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge {{ $statusBadgeClass }} px-2 py-1 rounded-pill">{{ $horaire->formatted_status }}</span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('navires.horaires.edit', $horaire) }}" class="btn btn-outline-secondary btn-sm" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
=======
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

            @empty
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-muted"></i>
                    <h4 class="text-muted mt-3">Aucun horaire trouvé</h4>
                    <p class="text-muted">Il n'y a pas d'horaires pour les critères sélectionnés.</p>
                    <a href="{{ route('navires.horaires.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Créer le premier horaire
                    </a>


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
            @endforelse


        </div>
    </div>

    <!-- Pagination -->
    @if($horaires->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                {{ $horaires->appends(request()->query())->links('custom.pagination') }}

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
>>>>>>> rh-paie
            </div>
        </div>
    @endif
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

            // check if day matches date filter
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

        // check if any days are visible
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeTooltips();
});

function toggleAccordion(dayId) {
    const content = document.getElementById(dayId);
    const button = document.querySelector(`[onclick="toggleAccordion('${dayId}')"]`);

    if (content.style.display === 'none' || content.style.display === '') {
        // Open the accordion
        content.style.display = 'block';
        button.classList.remove('collapsed');
        button.setAttribute('aria-expanded', 'true');
    } else {
        // Close the accordion
        content.style.display = 'none';
        button.classList.add('collapsed');
        button.setAttribute('aria-expanded', 'false');
    }
}

function initializeTooltips() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

function refreshTimeline() {
    window.location.reload();
}

function exportToPDF() {
    // This function would implement PDF export
    // For now, show a placeholder message
    alert('Fonctionnalité d\'export PDF en développement');
}
</script>
@endsection
