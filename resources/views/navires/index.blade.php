@extends('layouts.app')

@section('title', 'Gestion des Navires et Opérations Portuaires')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 text-dark fw-bold">
                            <i class="bi bi-ship me-2 text-primary"></i>
                            Gestion des Navires et Opérations Portuaires
                        </h1>
                        <p class="text-muted mb-0">Gérez efficacement vos navires et opérations portuaires</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Module Cards Grid -->
        <div class="row g-4">
            <!-- Fiche Navire Card -->
            <div class="col-12 col-lg-6">
                <div class="card h-100 border-0 shadow-sm module-card">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="text-center mb-3">
                            <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 64px; height: 64px;">
                                <i class="bi bi-tsunami fs-2 text-primary"></i>
                            </div>
                        </div>
                        <h5 class="card-title text-center fw-bold mb-3">Fiche Navire</h5>
                        <p class="card-text text-muted text-center mb-4 flex-grow-1">
                            Gérer les informations détaillées des navires : nom, type, commandant, caractéristiques
                            techniques et documentation.
                        </p>
                        <div class="text-center">
                            <a href="{{ route('navires.fiches.index') }}"
                                class="btn btn-primary btn-lg px-4 stretched-link">
                                <i class="bi bi-arrow-right me-2"></i>Accéder
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fiche Horaire Card -->
            <div class="col-12 col-lg-6">
                <div class="card h-100 border-0 shadow-sm module-card">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="text-center mb-3">
                            <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 64px; height: 64px;">
                                <i class="bi bi-clock-history fs-2 text-success"></i>
                            </div>
                        </div>
                        <h5 class="card-title text-center fw-bold mb-3">Fiche Horaire</h5>
                        <p class="card-text text-muted text-center mb-4 flex-grow-1">
                            Suivre la chronologie des navires : heures d'arrivée, formalités douanières, départ et
                            planification.
                        </p>
                        <div class="text-center">
                            <a href="{{ route('navires.horaires.index') }}"
                                class="btn btn-success btn-lg px-4 stretched-link">
                                <i class="bi bi-arrow-right me-2"></i>Accéder
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Observations Card -->
            <div class="col-12 col-lg-6">
                <div class="card h-100 border-0 shadow-sm module-card">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="text-center mb-3">
                            <div class="icon-wrapper bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 64px; height: 64px;">
                                <i class="bi bi-journal-text fs-2 text-warning"></i>
                            </div>
                        </div>
                        <h5 class="card-title text-center fw-bold mb-3">Observations Et Remarques Opérationnelles</h5>
                        <p class="card-text text-muted text-center mb-4 flex-grow-1">
                            Enregistrer et consulter les observations importantes concernant les navires et leurs
                            opérations.
                        </p>
                        <div class="text-center">
                            <a href="{{ route('navires.observations.index') }}"
                                class="btn btn-warning btn-lg px-4 stretched-link">
                                <i class="bi bi-arrow-right me-2"></i>Accéder
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opérations Card -->
            <div class="col-12 col-lg-6">
                <div class="card h-100 border-0 shadow-sm module-card">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="text-center mb-3">
                            <div class="icon-wrapper bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 64px; height: 64px;">
                                <i class="bi bi-tools fs-2 text-info"></i>
                            </div>
                        </div>
                        <h5 class="card-title text-center fw-bold mb-3">État Journalier</h5>
                        <p class="card-text text-muted text-center mb-4 flex-grow-1">
                            Gestion des rapports de statut journalier de cargaison, maintenance et opérations diverses.
                        </p>
                        <div class="text-center">
                            <a href="{{ route('navires.daily-status.index') }}"
                                class="btn btn-info btn-lg px-4 stretched-link">
                                <i class="bi bi-arrow-right me-2"></i>Accéder
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h6 class="fw-bold text-dark mb-0">Aperçu Rapide</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 col-md-3">
                                <div class="border-end">
                                    <h4 class="fw-bold text-primary mb-1">{{ $stats['navires_actifs'] ?? 0 }}</h4>
                                    <small class="text-muted">Navires Actifs</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border-end">
                                    <h4 class="fw-bold text-success mb-1">{{ $stats['arrivees_aujourdhui'] ?? 0 }}</h4>
                                    <small class="text-muted">Arrivées Aujourd'hui</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border-end">
                                    <h4 class="fw-bold text-warning mb-1">{{ $stats['operations_en_cours'] ?? 0 }}</h4>
                                    <small class="text-muted">En Cours</small>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <h4 class="fw-bold text-info mb-1">{{ $stats['rapports_aujourdhui'] ?? 0 }}</h4>
                                <small class="text-muted">État Journalier</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .module-card {
            transition: all 0.3s ease;
            border-radius: 12px !important;
        }

        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .icon-wrapper {
            transition: all 0.3s ease;
        }

        .module-card:hover .icon-wrapper {
            transform: scale(1.1);
        }

        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .card {
            border-radius: 12px;
        }

        .border-end {
            border-right: 1px solid #dee2e6;
        }

        @media (max-width: 767.98px) {
            .border-end {
                border-right: none;
                border-bottom: 1px solid #dee2e6;
                padding-bottom: 1rem;
                margin-bottom: 1rem;
            }

            .border-end:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }
        }
    </style>
@endsection
