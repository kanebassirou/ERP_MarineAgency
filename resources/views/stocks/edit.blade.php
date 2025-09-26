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

                                    <!-- Identité du produit -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="code_article" class="form-label">Code article / référence interne</label>
                                            <input type="text" class="form-control" id="code_article" name="code_article" value="{{ old('code_article', $stock->code_article) }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="nom_produit" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('nom_produit') is-invalid @enderror" id="nom_produit" name="nom_produit" value="{{ old('nom_produit', $stock->nom_produit) }}" required>
                                            @error('nom_produit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="categorie" class="form-label">Catégorie <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('categorie') is-invalid @enderror" id="categorie" name="categorie" value="{{ old('categorie', $stock->categorie) }}" list="categories" required>
                                            <datalist id="categories">
                                                <option value="Électronique"><option value="Alimentaire"><option value="Textile"><option value="Outillage"><option value="Fournitures">
                                            </datalist>
                                            @error('categorie')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="code_douanier" class="form-label">Code douanier (SH, HS code)</label>
                                            <input type="text" class="form-control" id="code_douanier" name="code_douanier" value="{{ old('code_douanier', $stock->code_douanier) }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="numero_bl" class="form-label">Numéro BL</label>
                                            <input type="text" class="form-control" id="numero_bl" name="numero_bl" value="{{ old('numero_bl', $stock->numero_bl) }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="numero_manifeste" class="form-label">Manifeste (Numéro Manifeste)</label>
                                            <input type="text" class="form-control" id="numero_manifeste" name="numero_manifeste" value="{{ old('numero_manifeste', $stock->numero_manifeste) }}">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description détaillée</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $stock->description) }}</textarea>
                                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <!-- Quantités & unité -->
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="unite" class="form-label">Unité <span class="text-danger">*</span></label>
                                            <select class="form-select @error('unite') is-invalid @enderror" id="unite" name="unite" required>
                                                <option value="">Sélectionner une unité</option>
                                                <option value="pièce" {{ old('unite', $stock->unite) == 'pièce' ? 'selected' : '' }}>Pièce</option>
                                                <option value="kg" {{ old('unite', $stock->unite) == 'kg' ? 'selected' : '' }}>Kilogramme</option>
                                                <option value="litre" {{ old('unite', $stock->unite) == 'litre' ? 'selected' : '' }}>Litre</option>
                                                <option value="mètre" {{ old('unite', $stock->unite) == 'mètre' ? 'selected' : '' }}>Mètre</option>
                                                <option value="boîte" {{ old('unite', $stock->unite) == 'boîte' ? 'selected' : '' }}>Boîte</option>
                                                <option value="carton" {{ old('unite', $stock->unite) == 'carton' ? 'selected' : '' }}>Carton</option>
                                            </select>
                                            @error('unite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="quantite_attendue" class="form-label">Quantité attendue</label>
                                            <input type="number" class="form-control" id="quantite_attendue" name="quantite_attendue" value="{{ old('quantite_attendue', $stock->quantite_attendue) }}" min="0">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="quantite_recue" class="form-label">Quantité reçue</label>
                                            <input type="number" class="form-control" id="quantite_recue" name="quantite_recue" value="{{ old('quantite_recue', $stock->quantite_recue) }}" min="0">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="quantite_actuelle" class="form-label">Quantité actuelle <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('quantite_actuelle') is-invalid @enderror" id="quantite_actuelle" name="quantite_actuelle" value="{{ old('quantite_actuelle', $stock->quantite_actuelle) }}" min="0" required>
                                            @error('quantite_actuelle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="volume_m3" class="form-label">Volume (m³)</label>
                                            <input type="number" step="0.001" min="0" class="form-control" id="volume_m3" name="volume_m3" value="{{ old('volume_m3', $stock->volume_m3) }}">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="poids_brut" class="form-label">Poids brut</label>
                                            <input type="number" step="0.001" min="0" class="form-control" id="poids_brut" name="poids_brut" value="{{ old('poids_brut', $stock->poids_brut) }}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="poids_net" class="form-label">Poids net</label>
                                            <input type="number" step="0.001" min="0" class="form-control" id="poids_net" name="poids_net" value="{{ old('poids_net', $stock->poids_net) }}">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="numero_lot" class="form-label">Numéro de lot / batch</label>
                                            <input type="text" class="form-control" id="numero_lot" name="numero_lot" value="{{ old('numero_lot', $stock->numero_lot) }}">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="numero_serie" class="form-label">Numéro de série</label>
                                            <input type="text" class="form-control" id="numero_serie" name="numero_serie" value="{{ old('numero_serie', $stock->numero_serie) }}">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="date_fabrication" class="form-label">Date de fabrication</label>
                                            <input type="date" class="form-control" id="date_fabrication" name="date_fabrication" value="{{ old('date_fabrication', $stock->date_fabrication ? $stock->date_fabrication->format('Y-m-d') : '') }}" max="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="date_expiration" class="form-label">Date d'expiration</label>
                                            <input type="date" class="form-control @error('date_expiration') is-invalid @enderror" id="date_expiration" name="date_expiration" value="{{ old('date_expiration', $stock->date_expiration ? $stock->date_expiration->format('Y-m-d') : '') }}" min="{{ date('Y-m-d') }}">
                                            <small class="text-muted">Optionnel - pour les produits périssables</small>
                                            @error('date_expiration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <!-- Seuils -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="quantite_min" class="form-label">Quantité minimale <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('quantite_min') is-invalid @enderror" id="quantite_min" name="quantite_min" value="{{ old('quantite_min', $stock->quantite_min) }}" min="0" required>
                                            <small class="text-muted">Seuil d'alerte pour le stock faible</small>
                                            @error('quantite_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="quantite_max" class="form-label">Quantité maximale</label>
                                            <input type="number" class="form-control @error('quantite_max') is-invalid @enderror" id="quantite_max" name="quantite_max" value="{{ old('quantite_max', $stock->quantite_max) }}" min="0">
                                            <small class="text-muted">Optionnel</small>
                                            @error('quantite_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <!-- Prix & Valeur totale -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="prix_unitaire" class="form-label">Prix de vente unitaire (FCFA) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('prix_unitaire') is-invalid @enderror" id="prix_unitaire" name="prix_unitaire" value="{{ old('prix_unitaire', $stock->prix_unitaire) }}" step="0.01" min="0" required>
                                            @error('prix_unitaire')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="prix_achat" class="form-label">Prix d'achat unitaire (FCFA)</label>
                                            <input type="number" class="form-control @error('prix_achat') is-invalid @enderror" id="prix_achat" name="prix_achat" value="{{ old('prix_achat', $stock->prix_achat) }}" step="0.01" min="0">
                                            <small class="text-muted">Optionnel - pour calculer la marge</small>
                                            @error('prix_achat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="valeur_totale_achat" class="form-label">Valeur totale (par ligne)</label>
                                            <input type="number" step="0.01" min="0" class="form-control" id="valeur_totale_achat" name="valeur_totale_achat" value="{{ old('valeur_totale_achat', $stock->valeur_totale_achat) }}" readonly>
                                            <small class="text-muted">Calculée: quantité actuelle × prix d'achat</small>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="monnaie" class="form-label">Monnaie utilisée</label>
                                            <select class="form-select" id="monnaie" name="monnaie">
                                                @php $cur = old('monnaie', $stock->monnaie ?? 'FCFA'); @endphp
                                                <option value="FCFA" {{ $cur=='FCFA'?'selected':'' }}>FCFA</option>
                                                <option value="EUR" {{ $cur=='EUR'?'selected':'' }}>EUR</option>
                                                <option value="USD" {{ $cur=='USD'?'selected':'' }}>USD</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="origine_produit" class="form-label">Origine du produit</label>
                                            <input type="text" class="form-control" id="origine_produit" name="origine_produit" value="{{ old('origine_produit', $stock->origine_produit) }}">
                                        </div>
                                    </div>

                                    <!-- Informations complémentaires -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="fournisseur" class="form-label">Fournisseur</label>
                                            <input type="text" class="form-control @error('fournisseur') is-invalid @enderror" id="fournisseur" name="fournisseur" value="{{ old('fournisseur', $stock->fournisseur) }}">
                                            @error('fournisseur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="emplacement" class="form-label">Emplacement</label>
                                            <input type="text" class="form-control @error('emplacement') is-invalid @enderror" id="emplacement" name="emplacement" value="{{ old('emplacement', $stock->emplacement) }}" placeholder="Ex: Entrepôt A, Rayon B...">
                                            @error('emplacement')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="observations" class="form-label">Observations</label>
                                        <textarea class="form-control" id="observations" name="observations" rows="2" placeholder="Ex: colis endommagé, différence de quantité, etc.">{{ old('observations', $stock->observations) }}</textarea>
                                    </div>

                                    <!-- Statut -->
                                    <div class="mb-3">
                                        <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                                        <select class="form-select @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                            <option value="actif" {{ old('statut', $stock->statut) == 'actif' ? 'selected' : '' }}>Actif</option>
                                            <option value="inactif" {{ old('statut', $stock->statut) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                            <option value="rupture" {{ old('statut', $stock->statut) == 'rupture' ? 'selected' : '' }}>Rupture</option>
                                        </select>
                                        @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('stocks.show', $stock) }}" class="btn btn-secondary">Annuler</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Mettre à jour
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const qActuelle = document.getElementById('quantite_actuelle');
                                    const prixAchat = document.getElementById('prix_achat');
                                    const valeurTotale = document.getElementById('valeur_totale_achat');

                                    function toNumber(v) {
                                        const n = parseFloat(v);
                                        return isNaN(n) ? 0 : n;
                                    }

                                    function recalc() {
                                        const qa = toNumber(qActuelle.value);
                                        const pa = toNumber(prixAchat.value);
                                        const total = pa * qa;
                                        valeurTotale.value = total > 0 ? total.toFixed(2) : '';
                                    }

                                    if (qActuelle) qActuelle.addEventListener('input', recalc);
                                    if (prixAchat) prixAchat.addEventListener('input', recalc);
                                    recalc();
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
