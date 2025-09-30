<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stocks - MarineAgencie</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        .status-normal {
            background-color: var(--bs-success);
            color: var(--bs-white);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.875rem;
        }
        .status-low {
            background-color: var(--bs-warning);
            color: var(--bs-dark);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.875rem;
            white-space: nowrap;
        }
        .status-out {
            background-color: var(--bs-danger);
            color: var(--bs-white);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.875rem;
        }
        .status-expire {
            background-color: var(--bs-info);
            color: var(--bs-white);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        /* Styles pour onglets noirs */
        .nav-tabs-dark .nav-link {
            color: var(--bs-dark);
            background-color: transparent;
            border: 1px solid var(--bs-border-color);
            border-bottom: 1px solid var(--bs-dark);
            font-weight: 500;
        }

        .nav-tabs-dark .nav-link:hover {
            color: var(--bs-dark);
            background-color: var(--bs-light);
            border-color: var(--bs-border-color) var(--bs-border-color) var(--bs-dark);
        }

        .nav-tabs-dark .nav-link.active {
            color: var(--bs-dark);
            background-color: var(--bs-white);
            border-color: var(--bs-dark) var(--bs-dark) var(--bs-white);
            border-bottom: 1px solid var(--bs-white);
            font-weight: 600;
        }

        .nav-tabs-dark {
            border-bottom: 2px solid var(--bs-dark);
        }

        /* Styles pour éviter le clignotement des modals */
        .modal.fade {
            transition: opacity 0.15s linear;
        }

        .modal.fade .modal-dialog {
            transition: transform 0.15s ease-out;
            transform: translate(0, -50px);
        }

        .modal.show .modal-dialog {
            transform: none;
        }

        .modal-backdrop {
            transition: opacity 0.15s linear;
        }

        /* Styles spécifiques pour nos modals personnalisés */
        .custom-modal.fade {
            opacity: 0;
            transition: opacity 0.2s ease-in-out;
        }

        .custom-modal.show {
            opacity: 1;
        }

        .custom-modal .modal-dialog {
            transition: all 0.2s ease-in-out;
        }

        /* Éviter les transitions multiples */
        .btn-mouvement {
            transition: none !important;
        }

        /* Styles pour les icônes Lucide */
        .h-4 {
            height: 1rem;
            width: 1rem;
        }

        .w-4 {
            width: 1rem;
        }

        [data-lucide] {
            display: inline-block;
            vertical-align: middle;
        }

        /* Styles pour la liste déroulante des emplacements */
        .dropdown-menu {
            min-width: 200px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.15);
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dropdown-item:hover {
            background-color: var(--bs-light);
        }

        .dropdown-item.active {
            background-color: var(--bs-primary);
            color: var(--bs-white);
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
        }

        /* Espacement pour le groupe de boutons */
        .gap-3 {
            gap: 1rem !important;
        }
    </style>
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
            <div class="container-fluid">
                <!-- Messages d'alerte -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Titre et bouton -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Gestion des Stocks</h1>
                        <p class="text-muted">Gérez vos magasins, Stocks et mouvements</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <!-- Liste déroulante des emplacements -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="emplacementDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-map-marker-alt"></i> Magasin principal
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="emplacementDropdown">
                                <li><a class="dropdown-item active" href="#" data-emplacement="magasin-principal">
                                    <i class="fas fa-building"></i> Magasin principal
                                </a></li>
                                <li><a class="dropdown-item" href="#" data-emplacement="magasin">
                                    <i class="fas fa-store"></i> Magasin
                                </a></li>
                                <li><a class="dropdown-item" href="#" data-emplacement="annexe">
                                    <i class="fas fa-warehouse"></i> Annexe
                                </a></li>
                                <li><a class="dropdown-item" href="#" data-emplacement="magasin-casse">
                                    <i class="fas fa-tools"></i> Magasin Cassé
                                </a></li>
                            </ul>
                        </div>

                        <!-- Bouton Nouveau produit -->
                        <a href="{{ route('stocks.create') }}" class="btn btn-dark">
                            <i class="fas fa-plus"></i> Nouveau produit
                        </a>
                    </div>
                </div>

                <!-- Onglets -->
                <ul class="nav nav-tabs nav-tabs-dark mb-4">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#stock">
                            <i class="fas fa-boxes"></i> Stock actuel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#mouvements">
                            <i class="fas fa-exchange-alt"></i> Mouvements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#bons-commande">
                            <i class="fas fa-file-invoice"></i> Bons de commande
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#valorisation">
                            <i class="fas fa-chart-line"></i> Valorisation
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#vieillissement">
                            <i class="fas fa-clock"></i> Vieillissement
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#ship-chandler">
                            <i class="fas fa-ship"></i> Ship Chandler
                        </a>
                    </li> --}}
                </ul>

                <!-- Contenus des onglets -->
                <div class="tab-content">
                    <!-- Stock actuel -->
                    <div class="tab-pane fade show active" id="stock">
                        <!-- Filtres -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <form method="GET" action="{{ route('stocks.index') }}" class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Rechercher</label>
                                        <input type="text" name="search" class="form-control" placeholder="Nom, code..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Catégorie</label>
                                        <select name="categorie" class="form-select">
                                            <option value="">Toutes les catégories</option>
                                            @foreach($categories as $categorie)
                                                <option value="{{ $categorie }}" {{ request('categorie') == $categorie ? 'selected' : '' }}>
                                                    {{ $categorie }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Statut</label>
                                        <select name="statut" class="form-select">
                                            <option value="">Tous les statuts</option>
                                            <option value="normal" {{ request('statut') == 'normal' ? 'selected' : '' }}>Normal</option>
                                            <option value="stock_faible" {{ request('statut') == 'stock_faible' ? 'selected' : '' }}>Stock faible</option>
                                            <option value="rupture" {{ request('statut') == 'rupture' ? 'selected' : '' }}>Rupture</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-outline-primary me-2">
                                            <i class="fas fa-search"></i> Filtrer
                                        </button>
                                        <a href="{{ route('stocks.index') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-times"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Tableau des produits -->
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Code</th>
                                                <th>Produit</th>
                                                <th>Catégorie</th>
                                                <th>Quantité</th>
                                                <th>Prix unitaire</th>
                                                <th>Valeur totale</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($stocks as $stock)
                                                <tr>
                                                    <td><code>{{ $stock->code }}</code></td>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $stock->nom_produit }}</strong>
                                                            @if($stock->description)
                                                                <br><small class="text-muted">{{ Str::limit($stock->description, 50) }}</small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>{{ $stock->categorie }}</td>
                                                    <td>
                                                        <span class="fw-bold">{{ $stock->quantite_actuelle }}</span> {{ $stock->unite }}
                                                        <br><small class="text-muted">Min: {{ $stock->quantite_min }}</small>
                                                    </td>
                                                    <td>{{ number_format($stock->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                                                    <td>{{ number_format($stock->valeur_totale, 0, ',', ' ') }} FCFA</td>
                                                    <td>
                                                        @if($stock->statut_stock == 'rupture')
                                                            <span class="status-out">Rupture</span>
                                                        @elseif($stock->statut_stock == 'stock_faible')
                                                            <span class="status-low">Stock faible</span>
                                                        @else
                                                            <span class="status-normal">Normal</span>
                                                        @endif

                                                        @if($stock->bientot_expire)
                                                            <br><span class="status-expire">Bientôt expiré</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('stocks.show', $stock) }}" class="btn btn-sm btn-light" title="Voir">
                                                                <i data-lucide="eye" class="h-4 w-4"></i>
                                                            </a>
                                                            <a href="{{ route('stocks.edit', $stock) }}" class="btn btn-sm btn-light" title="Modifier">
                                                                <i data-lucide="edit" class="h-4 w-4"></i>
                                                            </a>
                                                            {{-- <a href="{{ route('stocks.historique', $stock) }}" class="btn btn-sm btn-light" title="Historique">
                                                                <i data-lucide="clock" class="h-4 w-4"></i>
                                                            </a> --}}
                                                            <button type="button" class="btn btn-sm btn-light btn-mouvement" title="Mouvement"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#mouvementModal"
                                                                    data-stock-id="{{ $stock->id }}"
                                                                    data-stock-name="{{ $stock->nom_produit }}"
                                                                    data-stock-quantite="{{ $stock->quantite_actuelle }}"
                                                                    data-stock-unite="{{ $stock->unite }}"
                                                                    data-stock-url="{{ route('stocks.update-quantite', $stock) }}">
                                                                <i data-lucide="repeat" class="h-4 w-4"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center py-5">
                                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">Aucun produit trouvé</p>
                                                        <a href="{{ route('stocks.create') }}" class="btn btn-primary">Ajouter le premier produit</a>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                @if($stocks->hasPages())
                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $stocks->appends(request()->query())->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Mouvements -->
                    <div class="tab-pane fade" id="mouvements">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Historique des mouvements</h5>
                                    <a href="{{ route('mouvements.index') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-list"></i> Voir tout l'historique
                                    </a>
                                </div>

                                <!-- Statistiques des mouvements -->
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <h4 class="text-success">{{ $statsMovements['entrees_aujourdhui'] ?? 0 }}</h4>
                                                <p class="mb-0">Entrées aujourd'hui</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-danger">
                                            <div class="card-body text-center">
                                                <h4 class="text-danger">{{ $statsMovements['sorties_aujourdhui'] ?? 0 }}</h4>
                                                <p class="mb-0">Sorties aujourd'hui</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-info">
                                            <div class="card-body text-center">
                                                <h4 class="text-info">{{ $statsMovements['total_aujourdhui'] ?? 0 }}</h4>
                                                <p class="mb-0">Total aujourd'hui</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Derniers mouvements -->
                                @if(isset($derniersMovements) && $derniersMovements->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Produit</th>
                                                    <th>Type</th>
                                                    <th>Quantité</th>
                                                    <th>Motif</th>
                                                    <th>Utilisateur</th>
                                                    <th>Actions</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($derniersMovements as $mouvement)
                                                    <tr>
                                                        <td>{{ $mouvement->created_at->format('d/m H:i') }}</td>
                                                        <td>{{ $mouvement->stock->nom_produit }}</td>
                                                        <td>
                                                            @if($mouvement->type == 'entree')
                                                                <span class="badge bg-success">Entrée</span>
                                                            @else
                                                                <span class="badge bg-danger">Sortie</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $mouvement->quantite }} {{ $mouvement->stock->unite }}</td>
                                                        <td>{{ Str::limit($mouvement->motif, 30) }}</td>
                                                        <td>
                                                            @if($mouvement->user)
                                                                {{ $mouvement->user->name }}
                                                                <br><small class="text-muted">{{ $mouvement->user->email }}</small>
                                                            @else
                                                                <em>Utilisateur supprimé</em>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group" style="white-space: nowrap;">
                                                                <a href="{{ route('mouvements.show', $mouvement) }}"
                                                                   class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                                                </a>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-exchange-alt fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Aucun mouvement enregistré</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Bons de commande -->
                    <div class="tab-pane fade" id="bons-commande">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Bons de commande</h5>
                                    <a href="{{ route('bons-de-commande.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Nouveau bon de commande
                                    </a>
                                </div>

                                <!-- Statistiques des bons de commande -->
                                <div class="row mb-4">
                                    <div class="col-md-3">
                                        <div class="card border-warning">
                                            <div class="card-body text-center">
                                                <h4 class="text-warning">{{ $statsBons['en_attente'] ?? 0 }}</h4>
                                                <p class="mb-0">En attente</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-info">
                                            <div class="card-body text-center">
                                                <h4 class="text-info">{{ $statsBons['valide'] ?? 0 }}</h4>
                                                <p class="mb-0">Validés</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-primary">
                                            <div class="card-body text-center">
                                                <h4 class="text-primary">{{ $statsBons['expedie'] ?? 0 }}</h4>
                                                <p class="mb-0">Expédiés</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <h4 class="text-success">{{ $statsBons['livre'] ?? 0 }}</h4>
                                                <p class="mb-0">Livrés</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Derniers bons de commande -->
                                @if(isset($derniersBons) && $derniersBons->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Numéro</th>
                                                    <th>Fournisseur</th>
                                                    <th>Date</th>
                                                    <th>Montant</th>
                                                    <th>Statut</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($derniersBons as $bon)
                                                    <tr>
                                                        <td><code>{{ $bon->numero }}</code></td>
                                                        <td>{{ $bon->fournisseur }}</td>
                                                        <td>{{ $bon->date_commande->format('d/m/Y') }}</td>
                                                        <td>{{ number_format($bon->montant_total, 0, ',', ' ') }} FCFA</td>
                                                        <td>
                                                            <span class="badge bg-{{ $bon->statut_color }}">{{ $bon->statut_label }}</span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('bons-de-commande.show', $bon) }}" class="btn btn-sm btn-outline-primary">
                                                                <i data-lucide="file-text" class="h-4 w-4"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-3">
                                        <a href="{{ route('bons-de-commande.index') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-list"></i> Voir tous les bons de commande
                                        </a>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-file-contract fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Aucun bon de commande créé</p>
                                        <a href="{{ route('bons-de-commande.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Créer le premier bon
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Valorisation -->
                    <div class="tab-pane fade" id="valorisation">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-1">Valorisation du stock</h5>
                                <p class="text-muted mb-4">Valeur totale des produits en stock</p>

                                <div class="row g-4">
                                    @if(isset($valorisationData))
                                        <!-- Magasin Principal -->
                                        @if(isset($valorisationData['magasin-principal']))
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-light">
                                                <div class="card-body">
                                                    <h6 class="card-title fw-bold text-muted mb-3">
                                                        <i class="fas fa-building"></i> {{ $valorisationData['magasin-principal']['nom'] }}
                                                    </h6>
                                                    <h3 class="fw-bold text-dark mb-2">{{ number_format($valorisationData['magasin-principal']['valeur'], 0, ',', ' ') }} FCFA</h3>
                                                    <p class="text-muted mb-0">{{ $valorisationData['magasin-principal']['articles'] }} articles</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Magasin Annexe -->
                                        @if(isset($valorisationData['annexe']))
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-light">
                                                <div class="card-body">
                                                    <h6 class="card-title fw-bold text-muted mb-3">
                                                        <i class="fas fa-warehouse"></i> Magasin {{ $valorisationData['annexe']['nom'] }}
                                                    </h6>
                                                    <h3 class="fw-bold text-dark mb-2">{{ number_format($valorisationData['annexe']['valeur'], 0, ',', ' ') }} FCFA</h3>
                                                    <p class="text-muted mb-0">{{ $valorisationData['annexe']['articles'] }} articles</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Total -->
                                        <div class="col-md-4">
                                            <div class="card border-0 bg-success text-white">
                                                <div class="card-body">
                                                    <h6 class="card-title fw-bold mb-3">
                                                        <i class="fas fa-chart-line"></i> Total
                                                    </h6>
                                                    <h3 class="fw-bold mb-2">{{ number_format($valorisationData['total']['valeur'], 0, ',', ' ') }} FCFA</h3>
                                                    <p class="mb-0 opacity-75">{{ $valorisationData['total']['articles'] }} articles</p>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Données par défaut si aucune donnée n'est disponible -->
                                        <div class="col-12">
                                            <div class="text-center py-4">
                                                <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">Aucune donnée de valorisation disponible</h5>
                                                <p class="text-muted">Ajoutez des produits avec des prix pour voir la valorisation</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if(isset($valorisationData) && count($valorisationData) > 3)
                                        <!-- Affichage des autres emplacements s'il y en a -->
                                        @foreach($valorisationData as $code => $data)
                                            @if(!in_array($code, ['magasin-principal', 'annexe', 'total']))
                                            <div class="col-md-6">
                                                <div class="card border-0 bg-light">
                                                    <div class="card-body">
                                                        <h6 class="card-title fw-bold text-muted mb-3">
                                                            <i class="fas fa-store"></i> {{ $data['nom'] }}
                                                        </h6>
                                                        <h4 class="fw-bold text-dark mb-2">{{ number_format($data['valeur'], 0, ',', ' ') }} FCFA</h4>
                                                        <p class="text-muted mb-0">{{ $data['articles'] }} articles</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vieillissement -->
                    <div class="tab-pane fade" id="vieillissement">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-1">Vieillissement du stock</h5>
                                <p class="text-muted mb-4">Analyse de l'âge des produits en stock</p>

                                <!-- Tableau détaillé des produits -->
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Produit</th>
                                                <th>Quantité</th>
                                                <th>Valeur</th>
                                                <th>Âge moyen</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($stocks as $stock)
                                                @php
                                                    $ageEnJours = $stock->created_at->diffInDays(now());
                                                    $ageEnMois = round($ageEnJours / 30, 1);

                                                    // Déterminer le statut basé sur l'âge
                                                    if ($stock->quantite_actuelle == 0) {
                                                        $statutAge = 'Rupture';
                                                        $badgeClass = 'bg-danger';
                                                    } elseif ($ageEnJours < 60) {
                                                        $statutAge = 'Récent';
                                                        $badgeClass = 'bg-success';
                                                    } elseif ($ageEnJours < 180) {
                                                        $statutAge = 'Moyen';
                                                        $badgeClass = 'bg-warning';
                                                    } else {
                                                        $statutAge = 'Ancien';
                                                        $badgeClass = 'bg-danger';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $stock->nom_produit }}</strong>
                                                            <br><small class="text-muted">{{ $stock->code }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold">{{ $stock->quantite_actuelle }}</span> {{ $stock->unite }}
                                                    </td>
                                                    <td>
                                                        @if($stock->quantite_actuelle > 0)
                                                            {{ number_format($stock->valeur_totale, 0, ',', ' ') }} FCFA
                                                        @else
                                                            <span class="text-muted">0 FCFA</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($stock->quantite_actuelle > 0)
                                                            @if($ageEnMois < 1)
                                                                {{ $ageEnJours }} jours
                                                            @else
                                                                {{ $ageEnMois }} mois
                                                            @endif
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $badgeClass }}">{{ $statutAge }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <i class="fas fa-clock fa-2x text-muted mb-2"></i>
                                                        <p class="text-muted">Aucun produit en stock</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Résumé des statuts -->
                                <div class="row mt-4">
                                    <div class="col-md-3">
                                        <div class="card border-success">
                                            <div class="card-body text-center">
                                                <h4 class="text-success">{{ $stocks->where('created_at', '>=', now()->subDays(60))->where('quantite_actuelle', '>', 0)->count() }}</h4>
                                                <p class="mb-0">Produits récents</p>
                                                <small class="text-muted">Moins de 2 mois</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-warning">
                                            <div class="card-body text-center">
                                                <h4 class="text-warning">{{ $stocks->whereBetween('created_at', [now()->subDays(180), now()->subDays(60)])->where('quantite_actuelle', '>', 0)->count() }}</h4>
                                                <p class="mb-0">Produits moyens</p>
                                                <small class="text-muted">2 à 6 mois</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-danger">
                                            <div class="card-body text-center">
                                                <h4 class="text-danger">{{ $stocks->where('created_at', '<', now()->subDays(180))->where('quantite_actuelle', '>', 0)->count() }}</h4>
                                                <p class="mb-0">Produits anciens</p>
                                                <small class="text-muted">Plus de 6 mois</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card border-secondary">
                                            <div class="card-body text-center">
                                                <h4 class="text-secondary">{{ $stocks->where('quantite_actuelle', 0)->count() }}</h4>
                                                <p class="mb-0">En rupture</p>
                                                <small class="text-muted">Stock épuisé</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info mt-4">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Analyse du vieillissement :</strong> Le vieillissement permet d'identifier les produits à rotation lente pour optimiser les achats futurs et éviter l'obsolescence.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ship Chandler -->
                    <div class="tab-pane fade" id="ship-chandler">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-pills mb-3">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#sc-entrees">
                                            <i class="fas fa-download"></i> Bons d’entrée
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#sc-sorties">
                                            <i class="fas fa-upload"></i> Bons de sortie
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="sc-entrees">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="mb-0">Bons d’entrée (provenance navire)</h5>
                                            <a href="{{ route('ship-chandler.create') }}" class="btn btn-sm btn-dark">
                                                <i class="fas fa-plus"></i> Nouveau bon
                                            </a>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Numéro</th>
                                                        <th>Date/Heure</th>
                                                        <th>Type</th>
                                                        <th>Navire</th>
                                                        <th>Manifeste</th>
                                                        <th>BL</th>
                                                        <th>Statut</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($shipEntries as $entry)
                                                        <tr>
                                                            <td><code>{{ $entry->numero_bon }}</code></td>
                                                            <td>{{ optional($entry->date_emission)->format('d/m/Y') }} {{ optional($entry->heure_emission)->format('H:i') }}</td>
                                                            <td>{{ ucfirst($entry->type_entree) }}</td>
                                                            <td>{{ $entry->navire_nom ?? '-' }}</td>
                                                            <td>{{ $entry->numero_manifeste_maritime ?? '-' }}</td>
                                                            <td>{{ $entry->numero_connaissement ?? '-' }}</td>
                                                            <td>
                                                                <span class="badge bg-{{ $entry->statut=='brouillon'?'secondary':($entry->statut=='valide'?'success':'dark') }}">{{ ucfirst($entry->statut) }}</span>
                                                            </td>
                                                            <td>
                                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('ship-chandler.show', $entry) }}" title="Voir">
                                                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                                                </a>
                                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('ship-chandler.edit', $entry) }}" title="Modifier">
                                                                    <i data-lucide="edit" class="h-4 w-4"></i>
                                                                </a>
                                                                <form method="POST" action="{{ route('ship-chandler.destroy', $entry) }}" class="d-inline" onsubmit="return confirm('Supprimer ce bon d\'entrée ?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center py-4 text-muted">Aucun bon d’entrée</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="card-footer">
                                            {{ $shipEntries->links() }}
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="sc-sorties">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="mb-0">Bons de sortie</h5>
                                            <a href="{{ route('bons-de-sortie.create') }}" class="btn btn-sm btn-dark">
                                                <i class="fas fa-plus"></i> Nouveau bon
                                            </a>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Numéro</th>
                                                        <th>Date/Heure</th>
                                                        <th>Type</th>
                                                        <th>Destination</th>
                                                        <th>Destinataire</th>
                                                        <th>Transporteur</th>
                                                        <th>Statut</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($bonsSortie as $bon)
                                                        <tr>
                                                            <td><code>{{ $bon->numero_bon }}</code></td>
                                                            <td>{{ optional($bon->date_emission)->format('d/m/Y') }} {{ optional($bon->heure_emission)->format('H:i') }}</td>
                                                            <td>{{ ucfirst($bon->type_sortie ?? '-') }}</td>
                                                            <td>{{ $bon->destination_finale ?? '-' }}</td>
                                                            <td>{{ $bon->destinataire_nom ?? '-' }}</td>
                                                            <td>{{ $bon->transporteur_externe ?? '-' }}</td>
                                                            <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_',' ', $bon->statut)) }}</span></td>
                                                            <td>
                                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('bons-de-sortie.show', $bon) }}" title="Voir">
                                                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                                                </a>
                                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('bons-de-sortie.edit', $bon) }}" title="Modifier">
                                                                    <i data-lucide="edit" class="h-4 w-4"></i>
                                                                </a>
                                                                <form method="POST" action="{{ route('bons-de-sortie.destroy', $bon) }}" class="d-inline" onsubmit="return confirm('Supprimer ce bon de sortie ?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center py-4 text-muted">Aucun bon de sortie</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="card-footer">
                                            {{ $bonsSortie->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bons de sortie -->
                    <div class="tab-pane fade" id="bons-sortie">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">Bons de sortie</h5>
                                    <a href="{{ route('bons-de-sortie.create') }}" class="btn btn-sm btn-dark">
                                        <i class="fas fa-plus"></i> Nouveau bon
                                    </a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Numéro</th>
                                                <th>Date/Heure</th>
                                                <th>Type</th>
                                                <th>Destination</th>
                                                <th>Destinataire</th>
                                                <th>Transporteur</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($bonsSortie as $bon)
                                                <tr>
                                                    <td><code>{{ $bon->numero_bon }}</code></td>
                                                    <td>{{ optional($bon->date_emission)->format('d/m/Y') }} {{ optional($bon->heure_emission)->format('H:i') }}</td>
                                                    <td>{{ ucfirst($bon->type_sortie ?? '-') }}</td>
                                                    <td>{{ $bon->destination_finale ?? '-' }}</td>
                                                    <td>{{ $bon->destinataire_nom ?? '-' }}</td>
                                                    <td>{{ $bon->transporteur_externe ?? '-' }}</td>
                                                    <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_',' ', $bon->statut)) }}</span></td>
                                                    <td>
                                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('bons-de-sortie.show', $bon) }}" title="Voir">
                                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                                        </a>
                                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('bons-de-sortie.edit', $bon) }}" title="Modifier">
                                                            <i data-lucide="edit" class="h-4 w-4"></i>
                                                        </a>
                                                        <form method="POST" action="{{ route('bons-de-sortie.destroy', $bon) }}" class="d-inline" onsubmit="return confirm('Supprimer ce bon de sortie ?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center py-4 text-muted">Aucun bon de sortie</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-footer">
                                    {{ $bonsSortie->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Mouvement unique -->
    <div class="modal fade" id="mouvementModal" tabindex="-1" aria-labelledby="mouvementModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mouvementModalLabel">Mouvement de stock - <span id="stock-name-display"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="mouvementForm" method="POST">
                    @csrf
                    <input type="hidden" name="stock_id" id="stock-id-input">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Type de mouvement <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="">Sélectionner...</option>
                                <option value="entree">Entrée (ajout de stock)</option>
                                <option value="sortie">Sortie (retrait de stock)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantité <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" class="form-control" min="1" required>
                            <small class="text-muted">Stock actuel: <span id="stock-quantite-display"></span> <span id="stock-unite-display"></span></small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Motif <span class="text-danger">*</span></label>
                            <input type="text" name="motif" class="form-control" required
                                   placeholder="Ex: Livraison, Vente, Casse...">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Valider le mouvement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mouvementModal = document.getElementById('mouvementModal');
            const mouvementForm = document.getElementById('mouvementForm');

            // Gestion de la sélection d'emplacement
            const emplacementDropdown = document.getElementById('emplacementDropdown');
            const emplacementItems = document.querySelectorAll('[data-emplacement]');

            emplacementItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Retirer la classe active de tous les éléments
                    emplacementItems.forEach(el => el.classList.remove('active'));

                    // Ajouter la classe active à l'élément cliqué
                    this.classList.add('active');

                    // Mettre à jour le texte du bouton
                    const icon = this.querySelector('i').className;
                    const text = this.textContent.trim();
                    emplacementDropdown.innerHTML = `<i class="${icon}"></i> ${text}`;

                    // Optionnel : filtrer les stocks par emplacement
                    const emplacement = this.getAttribute('data-emplacement');
                    console.log('Emplacement sélectionné:', emplacement);

                    // Ici vous pouvez ajouter une logique pour filtrer les stocks
                    // ou recharger la page avec un paramètre d'emplacement
                });
            });

            // Événement déclenché quand le modal s'ouvre
            if (mouvementModal) {
                mouvementModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget; // Bouton qui a déclenché le modal

                    // Extraire les données du bouton
                    const stockId = button.getAttribute('data-stock-id');
                    const stockName = button.getAttribute('data-stock-name');
                    const stockQuantite = button.getAttribute('data-stock-quantite');
                    const stockUnite = button.getAttribute('data-stock-unite');
                    const stockUrl = button.getAttribute('data-stock-url');

                    // Mettre à jour le contenu du modal
                    document.getElementById('stock-name-display').textContent = stockName;
                    document.getElementById('stock-quantite-display').textContent = stockQuantite;
                    document.getElementById('stock-unite-display').textContent = stockUnite;
                    document.getElementById('stock-id-input').value = stockId;
                    mouvementForm.action = stockUrl;

                    // Réinitialiser le formulaire
                    mouvementForm.reset();
                    document.getElementById('stock-id-input').value = stockId; // Remettre l'ID après reset

                    // Réinitialiser le bouton de soumission
                    const submitBtn = mouvementForm.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-save"></i> Valider le mouvement';
                    }
                });
            }

            // Gérer la soumission du formulaire
            if (mouvementForm) {
                mouvementForm.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
                    }
                });
            }
        });
    </script>

    <!-- Initialisation des icônes Lucide -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser les icônes Lucide
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
