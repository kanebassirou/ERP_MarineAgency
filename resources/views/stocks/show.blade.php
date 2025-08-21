<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du produit - {{ $stock->nom_produit }}</title>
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
            <div class="container-fluid">
                <!-- En-tête -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold">Détails du produit</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('stocks.index') }}">Gestion des stocks</a></li>
                                <li class="breadcrumb-item active">{{ $stock->nom_produit }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('stocks.edit', $stock) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="{{ route('stocks.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Informations du produit -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Informations générales</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Code produit :</strong>
                                        <p><code>{{ $stock->code }}</code></p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Nom du produit :</strong>
                                        <p>{{ $stock->nom_produit }}</p>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Catégorie :</strong>
                                        <p>{{ $stock->categorie }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Unité :</strong>
                                        <p>{{ $stock->unite }}</p>
                                    </div>
                                </div>

                                @if($stock->description)
                                <div class="row">
                                    <div class="col-12">
                                        <strong>Description :</strong>
                                        <p>{{ $stock->description }}</p>
                                    </div>
                                </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Fournisseur :</strong>
                                        <p>{{ $stock->fournisseur ?? 'Non renseigné' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Emplacement :</strong>
                                        <p>{{ $stock->emplacement ?? 'Non renseigné' }}</p>
                                    </div>
                                </div>

                                @if($stock->date_expiration)
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Date d'expiration :</strong>
                                        <p>{{ $stock->date_expiration->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Statut et quantités -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="mb-0">Stock et statut</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    @if($stock->statut_stock == 'rupture')
                                        <span class="badge bg-danger fs-6">Rupture de stock</span>
                                    @elseif($stock->statut_stock == 'stock_faible')
                                        <span class="badge bg-warning fs-6">Stock faible</span>
                                    @else
                                        <span class="badge bg-success fs-6">Stock normal</span>
                                    @endif
                                </div>

                                <div class="row text-center">
                                    <div class="col-12 mb-2">
                                        <h4 class="text-primary">{{ $stock->quantite_actuelle }}</h4>
                                        <small class="text-muted">Quantité actuelle ({{ $stock->unite }})</small>
                                    </div>
                                </div>

                                <hr>

                                <div class="row">
                                    <div class="col-6 text-center">
                                        <strong>{{ $stock->quantite_min }}</strong>
                                        <br><small class="text-muted">Min</small>
                                    </div>
                                    <div class="col-6 text-center">
                                        <strong>{{ $stock->quantite_max ?? 'Non défini' }}</strong>
                                        <br><small class="text-muted">Max</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Prix et valorisation -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Valorisation</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <strong>Prix unitaire :</strong>
                                        <p class="text-success fs-5">{{ number_format($stock->prix_unitaire, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>

                                @if($stock->prix_achat)
                                <div class="row">
                                    <div class="col-12 mb-2">
                                        <strong>Prix d'achat :</strong>
                                        <p>{{ number_format($stock->prix_achat, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>
                                @endif

                                <hr>

                                <div class="row">
                                    <div class="col-12">
                                        <strong>Valeur totale du stock :</strong>
                                        <p class="text-primary fs-4">{{ number_format($stock->valeur_totale, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Actions rapides</h5>
                            </div>
                            <div class="card-body">
                                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#mouvementModal">
                                    <i class="fas fa-exchange-alt"></i> Mouvement de stock
                                </button>
                                <a href="{{ route('stocks.edit', $stock) }}" class="btn btn-warning me-2">
                                    <i class="fas fa-edit"></i> Modifier le produit
                                </a>
                                <form method="POST" action="{{ route('stocks.destroy', $stock) }}"
                                      style="display: inline;"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Mouvement -->
                <div class="modal fade" id="mouvementModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Mouvement de stock - {{ $stock->nom_produit }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('stocks.update-quantite', $stock) }}">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Type de mouvement</label>
                                        <select name="type" class="form-select" required>
                                            <option value="">Sélectionner...</option>
                                            <option value="entree">Entrée (ajout de stock)</option>
                                            <option value="sortie">Sortie (retrait de stock)</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Quantité</label>
                                        <input type="number" name="quantite" class="form-control" min="1" required>
                                        <small class="text-muted">Stock actuel: {{ $stock->quantite_actuelle }} {{ $stock->unite }}</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Motif</label>
                                        <input type="text" name="motif" class="form-control" required
                                               placeholder="Ex: Livraison, Vente, Casse...">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-primary">Valider le mouvement</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
