@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Modifier le Service</h1>
                    <p class="text-muted">Modifier les informations du service</p>
                </div>
                <div>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>
            </div>

            <!-- Formulaire d'édition -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du service</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('services.update', $service) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom du service *</label>
                                    <input type="text" 
                                           class="form-control @error('nom') is-invalid @enderror" 
                                           id="nom" 
                                           name="nom" 
                                           value="{{ old('nom', $service->nom) }}" 
                                           required>
                                    @error('nom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="categorie" class="form-label">Catégorie</label>
                                    <select class="form-select @error('categorie') is-invalid @enderror" 
                                            id="categorie" 
                                            name="categorie">
                                        <option value="general" {{ old('categorie', $service->categorie) == 'general' ? 'selected' : '' }}>Général</option>
                                        <option value="sachuill" {{ old('categorie', $service->categorie) == 'sachuill' ? 'selected' : '' }}>SACHuill</option>
                                        <option value="fourniture" {{ old('categorie', $service->categorie) == 'fourniture' ? 'selected' : '' }}>Fourniture</option>
                                        <option value="fourniture_ecole" {{ old('categorie', $service->categorie) == 'fourniture_ecole' ? 'selected' : '' }}>Fourniture d'école</option>
                                        <option value="nettoyage" {{ old('categorie', $service->categorie) == 'nettoyage' ? 'selected' : '' }}>Nettoyage</option>
                                        <option value="maintenance" {{ old('categorie', $service->categorie) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="autre" {{ old('categorie', $service->categorie) == 'autre' ? 'selected' : '' }}>Autre</option>
                                    </select>
                                    @error('categorie')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="prix_unitaire" class="form-label">Prix unitaire (FCFA) *</label>
                                    <input type="number" 
                                           class="form-control @error('prix_unitaire') is-invalid @enderror" 
                                           id="prix_unitaire" 
                                           name="prix_unitaire" 
                                           value="{{ old('prix_unitaire', $service->prix_unitaire) }}" 
                                           min="0" 
                                           step="0.01" 
                                           required>
                                    @error('prix_unitaire')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="taxe" class="form-label">Taxe (%) *</label>
                                    <select class="form-select @error('taxe') is-invalid @enderror" 
                                            id="taxe" 
                                            name="taxe" 
                                            required>
                                        <option value="0" {{ old('taxe', $service->taxe) == 0 ? 'selected' : '' }}>0%</option>
                                        <option value="10" {{ old('taxe', $service->taxe) == 10 ? 'selected' : '' }}>10%</option>
                                        <option value="18" {{ old('taxe', $service->taxe) == 18 ? 'selected' : '' }}>18%</option>
                                        <option value="20" {{ old('taxe', $service->taxe) == 20 ? 'selected' : '' }}>20%</option>
                                    </select>
                                    @error('taxe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="remise" class="form-label">Remise (%)</label>
                                    <input type="number" 
                                           class="form-control @error('remise') is-invalid @enderror" 
                                           id="remise" 
                                           name="remise" 
                                           value="{{ old('remise', $service->remise) }}" 
                                           min="0" 
                                           max="100" 
                                           step="0.01">
                                    @error('remise')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut</label>
                                    <select class="form-select @error('statut') is-invalid @enderror" 
                                            id="statut" 
                                            name="statut">
                                        <option value="actif" {{ old('statut', $service->statut) == 'actif' ? 'selected' : '' }}>Actif</option>
                                        <option value="inactif" {{ old('statut', $service->statut) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Description détaillée du service...">{{ old('description', $service->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Calculs en temps réel -->
                        <div class="card bg-light mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Calculs en temps réel</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label">Prix HT</label>
                                        <div class="form-control-plaintext" id="prixHT">0.00 FCFA</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Remise</label>
                                        <div class="form-control-plaintext" id="montantRemise">0.00 FCFA</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Base TVA</label>
                                        <div class="form-control-plaintext" id="baseTVA">0.00 FCFA</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Montant TVA</label>
                                        <div class="form-control-plaintext" id="montantTVA">0.00 FCFA</div>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Prix final TTC</label>
                                        <div class="form-control-plaintext fw-bold text-success" id="prixFinal">0.00 FCFA</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Économie réalisée</label>
                                        <div class="form-control-plaintext fw-bold text-info" id="economie">0.00 FCFA</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('services.index') }}" class="btn btn-secondary me-2">Annuler</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const prixUnitaire = document.getElementById('prix_unitaire');
    const taxe = document.getElementById('taxe');
    const remise = document.getElementById('remise');

    function calculerMontants() {
        const prix = parseFloat(prixUnitaire.value) || 0;
        const tauxTaxe = parseFloat(taxe.value) || 0;
        const tauxRemise = parseFloat(remise.value) || 0;

        // Calculs
        const montantHT = prix;
        const montantRemise = montantHT * (tauxRemise / 100);
        const baseTVA = montantHT - montantRemise;
        const montantTVA = baseTVA * (tauxTaxe / 100);
        const prixFinal = baseTVA + montantTVA;
        const economie = montantRemise;

        // Affichage des résultats
        document.getElementById('prixHT').textContent = montantHT.toFixed(2) + ' FCFA';
        document.getElementById('montantRemise').textContent = montantRemise.toFixed(2) + ' FCFA';
        document.getElementById('baseTVA').textContent = baseTVA.toFixed(2) + ' FCFA';
        document.getElementById('montantTVA').textContent = montantTVA.toFixed(2) + ' FCFA';
        document.getElementById('prixFinal').textContent = prixFinal.toFixed(2) + ' FCFA';
        document.getElementById('economie').textContent = economie.toFixed(2) + ' FCFA';
    }

    // Écouter les changements
    prixUnitaire.addEventListener('input', calculerMontants);
    taxe.addEventListener('change', calculerMontants);
    remise.addEventListener('input', calculerMontants);

    // Calcul initial
    calculerMontants();
});
</script>
@endsection
