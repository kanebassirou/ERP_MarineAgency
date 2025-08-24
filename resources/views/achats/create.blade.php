@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Nouvel Achat</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('achats.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fournisseur_id" class="form-label">Fournisseur *</label>
                                    <select class="form-select @error('fournisseur_id') is-invalid @enderror" 
                                            id="fournisseur_id" name="fournisseur_id" required>
                                        <option value="">Sélectionner un fournisseur</option>
                                        @foreach($fournisseurs as $fournisseur)
                                            <option value="{{ $fournisseur->id }}" 
                                                    {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                                {{ $fournisseur->nom }} - {{ $fournisseur->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('fournisseur_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut *</label>
                                    <select class="form-select @error('statut') is-invalid @enderror" 
                                            id="statut" name="statut" required>
                                        <option value="En attente" {{ old('statut', 'En attente') == 'En attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="Validé" {{ old('statut') == 'Validé' ? 'selected' : '' }}>Validé</option>
                                        <option value="Annulé" {{ old('statut') == 'Annulé' ? 'selected' : '' }}>Annulé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_validite" class="form-label">Date de validité *</label>
                                    <input type="date" class="form-control @error('date_validite') is-invalid @enderror" 
                                           id="date_validite" name="date_validite" 
                                           value="{{ old('date_validite', date('Y-m-d', strtotime('+30 days'))) }}" required>
                                    @error('date_validite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="numero" class="form-label">N° Achat</label>
                                    <input type="text" class="form-control" id="numero" value="Généré automatiquement" readonly>
                                    <small class="text-muted">Le numéro sera généré automatiquement lors de l'enregistrement</small>
                                </div>
                            </div>
                        </div>

                        <!-- Section Services/Produits -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Services/Produits *</h5>
                                        <small class="text-muted">Tous les services sont maintenant disponibles pour tous les fournisseurs</small>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="add_service">
                                                <i class="bi bi-plus"></i> Ajouter un service
                                            </button>
                                        </div>
                                        
                                        <div id="services_container">
                                            <!-- Les services seront ajoutés ici dynamiquement -->
                                        </div>
                                        
                                        @error('services_achat_ids')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('achats.module') }}" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Retour
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Enregistrer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const fournisseurSelect = document.getElementById("fournisseur_id");
    const servicesContainer = document.getElementById("services_container");
    const addServiceBtn = document.getElementById("add_service");
    
    let serviceIndex = 0;
    
    // Services disponibles depuis PHP - MAINTENANT TOUS LES SERVICES SONT DISPONIBLES
    const servicesAchat = @json($servicesAchat);
    
    function createServiceRow(index = null) {
        if (index === null) index = serviceIndex++;
        
        // MODIFICATION: Plus de filtrage par fournisseur, tous les services sont disponibles
        const availableServices = servicesAchat;
        
        if (availableServices.length === 0) {
            alert('Aucun service disponible. Veuillez d\'abord créer des services.');
            return;
        }
        
        const serviceRow = document.createElement('div');
        serviceRow.className = 'row mb-3 service-row border rounded p-3';
        serviceRow.dataset.index = index;
        
        let servicesOptions = '<option value="">Sélectionner un service</option>';
        availableServices.forEach(service => {
            const prixFormate = new Intl.NumberFormat('fr-FR').format(service.prix_unitaire);
            servicesOptions += `<option value="${service.id}" 
                                data-prix="${service.prix_unitaire}" 
                                data-quantite="${service.quantite}"
                                data-tva="${service.tva}">
                                ${service.produit_service} 
                                (${prixFormate} FCFA - Qté: ${service.quantite})
                              </option>`;
        });
        
        serviceRow.innerHTML = `
            <div class="col-md-5">
                <label class="form-label">Service/Produit</label>
                <select class="form-select service-select" name="services_achat_ids[]" required>
                    ${servicesOptions}
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantité</label>
                <input type="text" class="form-control quantity-display" readonly>
            </div>
            <div class="col-md-2">
                <label class="form-label">Prix unitaire</label>
                <input type="text" class="form-control price-display" readonly>
            </div>
            <div class="col-md-2">
                <label class="form-label">Total HT</label>
                <input type="text" class="form-control total-display" readonly>
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-outline-danger btn-sm remove-service d-block">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        
        servicesContainer.appendChild(serviceRow);
        
        // Event listeners pour cette ligne
        const serviceSelect = serviceRow.querySelector('.service-select');
        const quantityDisplay = serviceRow.querySelector('.quantity-display');
        const priceDisplay = serviceRow.querySelector('.price-display');
        const totalDisplay = serviceRow.querySelector('.total-display');
        const removeBtn = serviceRow.querySelector('.remove-service');
        
        serviceSelect.addEventListener('change', function() {
            const selectedOption = this.selectedOptions[0];
            if (selectedOption && selectedOption.dataset.prix) {
                const prix = parseFloat(selectedOption.dataset.prix);
                const quantite = parseInt(selectedOption.dataset.quantite);
                const total = prix * quantite;
                
                quantityDisplay.value = quantite;
                priceDisplay.value = new Intl.NumberFormat('fr-FR').format(prix) + ' FCFA';
                totalDisplay.value = new Intl.NumberFormat('fr-FR').format(total) + ' FCFA';
            } else {
                quantityDisplay.value = '';
                priceDisplay.value = '';
                totalDisplay.value = '';
            }
        });
        
        removeBtn.addEventListener('click', function() {
            serviceRow.remove();
        });
    }
    
    // Event listeners
    addServiceBtn.addEventListener('click', function() {
        if (!fournisseurSelect.value) {
            alert('Veuillez d\'abord sélectionner un fournisseur.');
            return;
        }
        createServiceRow();
    });
    
    // MODIFICATION: Plus besoin de filtrer par fournisseur, mais on peut toujours ajouter une ligne si un fournisseur est sélectionné
    fournisseurSelect.addEventListener("change", function() {
        // Plus de filtrage nécessaire, tous les services sont disponibles
        if (this.value && servicesContainer.children.length === 0) {
            createServiceRow();
        }
    });
    
    // Ajouter une première ligne de service si un fournisseur est sélectionné
    if (fournisseurSelect.value) {
        createServiceRow();
    }
});
</script>
@endsection