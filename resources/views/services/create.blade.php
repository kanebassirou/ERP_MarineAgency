<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Services - MarineAgencie</title>

    <!-- Bootstrap CSS et JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

<x-sidebar />
<div class="main-content" style="margin-left: 250px;">
    <x-header />

    <div class="content-area p-4" style="margin-top: 80px; min-height: calc(100vh - 80px);">

        <!-- Messages -->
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
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Titre et bouton créer -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold">Gestion des Services</h1>
                <p class="text-muted">Liste des produits et services</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createServiceModal">
                <i class="bi bi-plus-circle me-2"></i>Créer un Service
            </button>
        </div>

        <!-- Contenu principal (liste des services, tableau, etc.) -->
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>Liste des services</h5>
            </div>
            <div class="card-body">
                <!-- Ici vous pouvez ajouter votre tableau de services existants -->
                <p class="text-muted">Contenu de la liste des services...</p>
            </div>
        </div>

    </div>
</div>

<!-- Modal de création de service -->
<div class="modal fade" id="createServiceModal" tabindex="-1" aria-labelledby="createServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createServiceModalLabel">
                    <i class="bi bi-plus-circle me-2"></i>Créer un nouveau service
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('services.store') }}" method="POST" id="createServiceForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="produit_service" class="form-label">Produit / Services *</label>
                            <input type="text" class="form-control @error('produit_service') is-invalid @enderror" 
                                   id="produit_service" name="produit_service" 
                                   value="{{ old('produit_service') }}" required>
                            @error('produit_service')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="quantite" class="form-label">Quantité *</label>
                            <input type="number" class="form-control @error('quantite') is-invalid @enderror" 
                                   id="quantite" name="quantite" min="1" 
                                   value="{{ old('quantite', 1) }}" required>
                            @error('quantite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="prix_unitaire" class="form-label">Prix unitaire *</label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('prix_unitaire') is-invalid @enderror" 
                                       id="prix_unitaire" name="prix_unitaire" min="0" step="0.01" 
                                       value="{{ old('prix_unitaire') }}" required>
                                <span class="input-group-text">FCFA</span>
                            </div>
                            @error('prix_unitaire')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tva" class="form-label">TVA(%) *</label>
                            <select class="form-select @error('tva') is-invalid @enderror" id="tva" name="tva">
                                <option value="0" {{ old('tva', 0) == 0 ? 'selected' : '' }}>0%</option>
                                <option value="10" {{ old('tva') == 10 ? 'selected' : '' }}>10%</option>
                                <option value="18" {{ old('tva') == 18 ? 'selected' : '' }}>18%</option>
                            </select>
                            @error('tva')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="remise" class="form-label">Remise(%)</label>
                            <input type="number" class="form-control @error('remise') is-invalid @enderror" 
                                   id="remise" name="remise" min="0" max="100" step="0.01" 
                                   value="{{ old('remise', 0) }}">
                            @error('remise')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="montant" class="form-label">Montant TTC *</label>
                            <div class="input-group">
                                <input type="number" class="form-control bg-light" id="montant" name="montant" 
                                       value="" readonly>
                                <span class="input-group-text">FCFA</span>
                            </div>
                            <small class="text-muted">Calculé automatiquement</small>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Description détaillée du produit ou service...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Récapitulatif -->
                    <div class="row">
                        <div class="col-12">
                            <div class="bg-light p-3 rounded">
                                <h6 class="text-muted mb-2">
                                    <i class="bi bi-calculator me-1"></i>Récapitulatif
                                </h6>
                                <div class="row text-sm">
                                    <div class="col-md-3 col-6 mb-2">
                                        <small><strong>Total HT:</strong><br><span class="text-primary fs-6" id="totalHT">0.00</span> FCFA</small>
                                    </div>
                                    <div class="col-md-3 col-6 mb-2">
                                        <small><strong>Remise:</strong><br><span class="text-warning fs-6" id="totalRemise">0.00</span> FCFA</small>
                                    </div>
                                    <div class="col-md-3 col-6 mb-2">
                                        <small><strong>TVA:</strong><br><span class="text-info fs-6" id="totalTVA">0.00</span> FCFA</small>
                                    </div>
                                    <div class="col-md-3 col-6 mb-2">
                                        <small><strong>Total TTC:</strong><br><span class="text-success fs-6 fw-bold" id="totalTTC">0.00</span> FCFA</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i>Annuler
                </button>
                <button type="submit" form="createServiceForm" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Créer le service
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const qteInput = document.getElementById('quantite');
    const prixInput = document.getElementById('prix_unitaire');
    const tvaInput = document.getElementById('tva');
    const remiseInput = document.getElementById('remise');
    const montantInput = document.getElementById('montant');

    // Éléments pour le récapitulatif
    const totalHTSpan = document.getElementById('totalHT');
    const totalRemiseSpan = document.getElementById('totalRemise');
    const totalTVASpan = document.getElementById('totalTVA');
    const totalTTCSpan = document.getElementById('totalTTC');

    // Calcul automatique avec récapitulatif détaillé
    function calculMontant() {
        const qte = parseFloat(qteInput.value) || 0;
        const prix = parseFloat(prixInput.value) || 0;
        const tva = parseFloat(tvaInput.value) || 0;
        const remise = parseFloat(remiseInput.value) || 0;

        const totalHT = qte * prix;
        const montantRemise = totalHT * (remise / 100);
        const baseTVA = totalHT - montantRemise;
        const montantTVA = baseTVA * (tva / 100);
        const totalTTC = baseTVA + montantTVA;

        // Mise à jour des champs
        montantInput.value = totalTTC.toFixed(2);

        // Mise à jour du récapitulatif avec formatage
        totalHTSpan.textContent = new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(totalHT);
        
        totalRemiseSpan.textContent = new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(montantRemise);
        
        totalTVASpan.textContent = new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(montantTVA);
        
        totalTTCSpan.textContent = new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(totalTTC);
    }

    // Écouter les changements
    [qteInput, prixInput, tvaInput, remiseInput].forEach(el => {
        if (el) {
            el.addEventListener('input', calculMontant);
        }
    });
    
    // Calculer une première fois au chargement
    calculMontant();

    // Réinitialiser le formulaire quand le modal se ferme
    const modal = document.getElementById('createServiceModal');
    modal.addEventListener('hidden.bs.modal', function() {
        document.getElementById('createServiceForm').reset();
        calculMontant();
    });

    // Validation avant soumission
    document.getElementById('createServiceForm').addEventListener('submit', function(e) {
        const produit = document.getElementById('produit_service').value.trim();
        const quantite = parseFloat(qteInput.value);
        const prix = parseFloat(prixInput.value);

        if (!produit || quantite <= 0 || prix < 0) {
            e.preventDefault();
            // Remplacer l'alert par une notification Bootstrap plus élégante
            showNotification('Veuillez remplir tous les champs obligatoires avec des valeurs valides.', 'danger');
            return false;
        }
    });

    // Fonction pour afficher des notifications
    function showNotification(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.top = '20px';
        alertDiv.style.right = '20px';
        alertDiv.style.zIndex = '9999';
        alertDiv.style.minWidth = '300px';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        
        // Supprimer automatiquement après 5 secondes
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.parentNode.removeChild(alertDiv);
            }
        }, 5000);
    }
});
</script>

</body>
</html>