@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <!-- Messages d'erreur -->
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

            <!-- Titre et boutons -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">Modifier Service / Produit Achat</h1>
                    <p class="text-muted">Mettre à jour les informations du service ou produit</p>
                </div>
                <a href="{{ route('services-achat.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>

            <!-- Formulaire -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Modifier Service / Produit
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('services-achat.update', $serviceAchat) }}" method="POST" id="editServiceForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fournisseur_id" class="form-label">Fournisseur *</label>
                                <select class="form-select @error('fournisseur_id') is-invalid @enderror" 
                                        id="fournisseur_id" name="fournisseur_id" required>
                                    <option value="">Sélectionner un fournisseur</option>
                                    @foreach($fournisseurs as $fournisseur)
                                        <option value="{{ $fournisseur->id }}" 
                                                {{ (old('fournisseur_id', $serviceAchat->fournisseur_id) == $fournisseur->id) ? 'selected' : '' }}>
                                            {{ $fournisseur->nom }} - {{ $fournisseur->telephone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('fournisseur_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="produit_service" class="form-label">Produit / Service *</label>
                                <input type="text" class="form-control @error('produit_service') is-invalid @enderror" 
                                       id="produit_service" name="produit_service" 
                                       value="{{ old('produit_service', $serviceAchat->produit_service) }}" required>
                                @error('produit_service')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="quantite" class="form-label">Quantité *</label>
                                <input type="number" class="form-control @error('quantite') is-invalid @enderror" 
                                       id="quantite" name="quantite" min="1" 
                                       value="{{ old('quantite', $serviceAchat->quantite) }}" required>
                                @error('quantite')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="prix_unitaire" class="form-label">Prix unitaire *</label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('prix_unitaire') is-invalid @enderror" 
                                           id="prix_unitaire" name="prix_unitaire" min="0" step="0.01" 
                                           value="{{ old('prix_unitaire', $serviceAchat->prix_unitaire) }}" required>
                                    <span class="input-group-text">FCFA</span>
                                </div>
                                @error('prix_unitaire')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tva" class="form-label">TVA(%) *</label>
                                <select class="form-select @error('tva') is-invalid @enderror" id="tva" name="tva">
                                    <option value="0" {{ old('tva', $serviceAchat->tva) == 0 ? 'selected' : '' }}>0%</option>
                                    <option value="10" {{ old('tva', $serviceAchat->tva) == 10 ? 'selected' : '' }}>10%</option>
                                    <option value="18" {{ old('tva', $serviceAchat->tva) == 18 ? 'selected' : '' }}>18%</option>
                                </select>
                                @error('tva')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="remise" class="form-label">Remise(%)</label>
                                <input type="number" class="form-control @error('remise') is-invalid @enderror" 
                                       id="remise" name="remise" min="0" max="100" step="0.01" 
                                       value="{{ old('remise', $serviceAchat->remise ?? 0) }}">
                                @error('remise')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" 
                                          placeholder="Description détaillée du produit ou service...">{{ old('description', $serviceAchat->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Récapitulatif -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="bg-light p-3 rounded border">
                                    <h6 class="text-muted mb-3">
                                        <i class="bi bi-calculator me-1"></i>Récapitulatif des calculs
                                    </h6>
                                    <div class="row text-sm">
                                        <div class="col-md-3 col-6 mb-2">
                                            <div class="card border-primary">
                                                <div class="card-body text-center p-2">
                                                    <small class="text-muted">Total HT</small><br>
                                                    <span class="text-primary fs-6 fw-bold" id="totalHT">0,00</span>
                                                    <small class="text-muted"> FCFA</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-6 mb-2">
                                            <div class="card border-warning">
                                                <div class="card-body text-center p-2">
                                                    <small class="text-muted">Remise</small><br>
                                                    <span class="text-warning fs-6 fw-bold" id="totalRemise">0,00</span>
                                                    <small class="text-muted"> FCFA</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-6 mb-2">
                                            <div class="card border-info">
                                                <div class="card-body text-center p-2">
                                                    <small class="text-muted">TVA</small><br>
                                                    <span class="text-info fs-6 fw-bold" id="totalTVA">0,00</span>
                                                    <small class="text-muted"> FCFA</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-6 mb-2">
                                            <div class="card border-success bg-success bg-opacity-10">
                                                <div class="card-body text-center p-2">
                                                    <small class="text-muted">Total TTC</small><br>
                                                    <span class="text-success fs-5 fw-bold" id="totalTTC">0,00</span>
                                                    <small class="text-muted"> FCFA</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-12 text-end">
                                <a href="{{ route('services-achat.index') }}" class="btn btn-secondary me-2">
                                    <i class="bi bi-x-lg"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-check-lg"></i> Mettre à jour
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const qteInput = document.getElementById('quantite');
    const prixInput = document.getElementById('prix_unitaire');
    const tvaInput = document.getElementById('tva');
    const remiseInput = document.getElementById('remise');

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

        // Mise à jour du récapitulatif avec formatage français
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

    // Validation avant soumission
    document.getElementById('editServiceForm').addEventListener('submit', function(e) {
        const fournisseur = document.getElementById('fournisseur_id').value;
        const produit = document.getElementById('produit_service').value.trim();
        const quantite = parseFloat(qteInput.value);
        const prix = parseFloat(prixInput.value);

        if (!fournisseur || !produit || quantite <= 0 || prix < 0) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs obligatoires avec des valeurs valides.');
            return false;
        }
    });
});
</script>
@endpush