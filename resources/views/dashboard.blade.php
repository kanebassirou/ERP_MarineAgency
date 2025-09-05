<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarineAgencie - Dashboard</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <!-- Sidebar -->
    <x-sidebar />

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <!-- Fixed Top Header -->
        <x-header />

        <!-- Scrollable Content Area -->
        <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">
            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Ventes du jour</small>
                            <h4 class="mb-1">{{ number_format($stats['ventes']['jour'] ?? 0, 0, ',', ' ') }} FCFA</h4>
                            @php $evol = $stats['ventes']['evol_mois_pct'] ?? null; @endphp
                            @if(!is_null($evol))
                                <small class="{{ $evol >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $evol >= 0 ? '+' : '' }}{{ $evol }}% vs mois dernier
                                </small>
                            @else
                                <small class="text-muted">Pas de comparaison</small>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Devis (ce mois)</small>
                            <h4 class="mb-1">{{ $stats['devis']['mois'] ?? 0 }}</h4>
                            <small class="text-muted">Total: {{ $stats['devis']['total'] ?? 0 }} | Validés: {{ $stats['devis']['valides'] ?? 0 }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Services</small>
                            <h4 class="mb-1">{{ $stats['services']['total'] ?? 0 }}</h4>
                            <small class="text-muted">Références actives</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <small class="text-muted">Factures en attente</small>
                            <h4 class="mb-1">{{ $stats['factures']['en_attente'] ?? 0 }}</h4>
                            <small class="{{ ($stats['factures']['en_retard'] ?? 0) > 0 ? 'text-danger' : 'text-muted' }}">
                                En retard: {{ $stats['factures']['en_retard'] ?? 0 }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <div class="mb-4">
                <h6 class="mb-3">
                    <i class="bi bi-exclamation-triangle text-warning me-2"></i> Alertes système
                </h6>
                <div class="alert alert-danger d-flex justify-content-between align-items-center">
                    <span>5 produits en rupture de stock</span>
                    <span class="badge bg-danger">Urgent</span>
                </div>
                <div class="alert alert-warning d-flex justify-content-between align-items-center">
                    <span>12 produits expirent dans 2 mois</span>
                    <span class="badge bg-warning text-dark">Moyen</span>
                </div>
                <div class="alert alert-danger d-flex justify-content-between align-items-center">
                    <span>8 factures impayées depuis 30 jours</span>
                    <span class="badge bg-danger">Urgent</span>
                </div>
            </div>

            <!-- Actions Rapides -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-cart fs-1 me-3 text-primary"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Nouvelle vente</h6>
                                    <small class="text-muted">Créer un devis ou une facture</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-box fs-1 me-3 text-success"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Gestion stock</h6>
                                    <small class="text-muted">Entrées, sorties et inventaire</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-ticket-perforated fs-1 me-3 text-warning"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Billetterie</h6>
                                    <small class="text-muted">Comptage des recettes journalières</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activités Récentes -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent">
                    <h6 class="mb-0 fw-bold">Activités récentes</h6>
                </div>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center" style="background-color: #e9f9ee">
                        <div>
                            <i class="bi bi-graph-up text-success me-2"></i> Vente de 15,000 FCFA - Boutique Centre-ville
                        </div>
                        <small class="text-muted">Il y a 5 min</small>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center" style="background-color: #eef4ff">
                        <div>
                            <i class="bi bi-box text-primary me-2"></i> Réception stock - Magasin principal (50 articles)
                        </div>
                        <small class="text-muted">Il y a 1h</small>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center" style="background-color: #fff6e9">
                        <div>
                            <i class="bi bi-exclamation-triangle text-warning me-2"></i> Alerte stock faible - Produit XYZ (5 unités restantes)
                        </div>
                        <small class="text-muted">Il y a 2h</small>
                    </div>
                </div>
            </div>

            <!-- Contenu supplémentaire pour démontrer le scroll -->
            <div class="mt-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0 fw-bold">Données supplémentaires</h6>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Cette section démontre que le contenu peut scroller. Ajoutez plus de contenu ici pour voir le comportement de scroll.</p>
                        
                        <!-- Répéter quelques cartes pour créer du contenu -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title">Section 1</h6>
                                        <p class="card-text text-muted">Contenu supplémentaire pour démontrer le scroll.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title">Section 2</h6>
                                        <p class="card-text text-muted">Contenu supplémentaire pour démontrer le scroll.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title">Section 3</h6>
                                        <p class="card-text text-muted">Contenu supplémentaire pour démontrer le scroll.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-body">
                                        <h6 class="card-title">Section 4</h6>
                                        <p class="card-text text-muted">Contenu supplémentaire pour démontrer le scroll.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
