<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier {{ $stock->nom_produit }} - Gestion des Stocks</title>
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
                        <h1 class="fw-bold">Modifier le produit</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('stocks.index') }}">Gestion des stocks</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('stocks.show', $stock) }}">{{ $stock->nom_produit }}</a></li>
                                <li class="breadcrumb-item active">Modifier</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('stocks.show', $stock) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Formulaire -->
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Modifier les informations du produit</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('stocks.update', $stock) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nom_produit" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                                            <input type="text"
                                                   class="form-control @error('nom_produit') is-invalid @enderror"
                                                   id="nom_produit"
                                                   name="nom_produit"
                                                   value="{{ old('nom_produit', $stock->nom_produit) }}"
                                                   required>
                                            @error('nom_produit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="categorie" class="form-label">Catégorie <span class="text-danger">*</span></label>
                                            <input type="text"
                                                   class="form-control @error('categorie') is-invalid @enderror"
                                                   id="categorie"
                                                   name="categorie"
                                                   value="{{ old('categorie', $stock->categorie) }}"
                                                   list="categories"
                                                   required>
                                            <datalist id="categories">
                                                <option value="Électronique">
                                                <option value="Alimentaire">
                                                <option value="Textile">
                                                <option value="Outillage">
                                                <option value="Fournitures">
                                            </datalist>
                                            @error('categorie')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                                  id="description"
                                                  name="description"
                                                  rows="3">{{ old('description', $stock->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="unite" class="form-label">Unité <span class="text-danger">*</span></label>
                                            <select class="form-select @error('unite') is-invalid @enderror"
                                                    id="unite"
                                                    name="unite"
                                                    required>
                                                <option value="">Sélectionner une unité</option>
                                                <option value="pièce" {{ old('unite', $stock->unite) == 'pièce' ? 'selected' : '' }}>Pièce</option>
                                                <option value="kg" {{ old('unite', $stock->unite) == 'kg' ? 'selected' : '' }}>Kilogramme</option>
                                                <option value="litre" {{ old('unite', $stock->unite) == 'litre' ? 'selected' : '' }}>Litre</option>
                                                <option value="mètre" {{ old('unite', $stock->unite) == 'mètre' ? 'selected' : '' }}>Mètre</option>
                                                <option value="boîte" {{ old('unite', $stock->unite) == 'boîte' ? 'selected' : '' }}>Boîte</option>
                                                <option value="carton" {{ old('unite', $stock->unite) == 'carton' ? 'selected' : '' }}>Carton</option>
                                            </select>
                                            @error('unite')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="quantite_actuelle" class="form-label">Quantité actuelle <span class="text-danger">*</span></label>
                                            <input type="number"
                                                   class="form-control @error('quantite_actuelle') is-invalid @enderror"
                                                   id="quantite_actuelle"
                                                   name="quantite_actuelle"
                                                   value="{{ old('quantite_actuelle', $stock->quantite_actuelle) }}"
                                                   min="0"
                                                   required>
                                            @error('quantite_actuelle')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="quantite_min" class="form-label">Quantité minimale <span class="text-danger">*</span></label>
                                            <input type="number"
                                                   class="form-control @error('quantite_min') is-invalid @enderror"
                                                   id="quantite_min"
                                                   name="quantite_min"
                                                   value="{{ old('quantite_min', $stock->quantite_min) }}"
                                                   min="0"
                                                   required>
                                            <small class="text-muted">Seuil d'alerte pour le stock faible</small>
                                            @error('quantite_min')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="quantite_max" class="form-label">Quantité maximale</label>
                                            <input type="number"
                                                   class="form-control @error('quantite_max') is-invalid @enderror"
                                                   id="quantite_max"
                                                   name="quantite_max"
                                                   value="{{ old('quantite_max', $stock->quantite_max) }}"
                                                   min="0">
                                            <small class="text-muted">Optionnel</small>
                                            @error('quantite_max')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="prix_unitaire" class="form-label">Prix de vente unitaire (FCFA) <span class="text-danger">*</span></label>
                                            <input type="number"
                                                   class="form-control @error('prix_unitaire') is-invalid @enderror"
                                                   id="prix_unitaire"
                                                   name="prix_unitaire"
                                                   value="{{ old('prix_unitaire', $stock->prix_unitaire) }}"
                                                   step="0.01"
                                                   min="0"
                                                   required>
                                            @error('prix_unitaire')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="prix_achat" class="form-label">Prix d'achat unitaire (FCFA)</label>
                                            <input type="number"
                                                   class="form-control @error('prix_achat') is-invalid @enderror"
                                                   id="prix_achat"
                                                   name="prix_achat"
                                                   value="{{ old('prix_achat', $stock->prix_achat) }}"
                                                   step="0.01"
                                                   min="0">
                                            <small class="text-muted">Optionnel - pour calculer la marge</small>
                                            @error('prix_achat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="fournisseur" class="form-label">Fournisseur</label>
                                            <input type="text"
                                                   class="form-control @error('fournisseur') is-invalid @enderror"
                                                   id="fournisseur"
                                                   name="fournisseur"
                                                   value="{{ old('fournisseur', $stock->fournisseur) }}">
                                            @error('fournisseur')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="emplacement" class="form-label">Emplacement</label>
                                            <input type="text"
                                                   class="form-control @error('emplacement') is-invalid @enderror"
                                                   id="emplacement"
                                                   name="emplacement"
                                                   value="{{ old('emplacement', $stock->emplacement) }}"
                                                   placeholder="Ex: Entrepôt A, Rayon B...">
                                            @error('emplacement')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="date_expiration" class="form-label">Date d'expiration</label>
                                            <input type="date"
                                                   class="form-control @error('date_expiration') is-invalid @enderror"
                                                   id="date_expiration"
                                                   name="date_expiration"
                                                   value="{{ old('date_expiration', $stock->date_expiration ? $stock->date_expiration->format('Y-m-d') : '') }}"
                                                   min="{{ date('Y-m-d') }}">
                                            <small class="text-muted">Optionnel - pour les produits périssables</small>
                                            @error('date_expiration')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                                            <select class="form-select @error('statut') is-invalid @enderror"
                                                    id="statut"
                                                    name="statut"
                                                    required>
                                                <option value="actif" {{ old('statut', $stock->statut) == 'actif' ? 'selected' : '' }}>Actif</option>
                                                <option value="inactif" {{ old('statut', $stock->statut) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                                <option value="rupture" {{ old('statut', $stock->statut) == 'rupture' ? 'selected' : '' }}>Rupture</option>
                                            </select>
                                            @error('statut')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('stocks.show', $stock) }}" class="btn btn-secondary">Annuler</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Mettre à jour
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
