@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Modifier l'Achat #{{ $achat->numero }}</h4>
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

                    <form action="{{ route('achats.update', $achat) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fournisseur_id" class="form-label">Fournisseur *</label>
                                    <select class="form-select @error('fournisseur_id') is-invalid @enderror" 
                                            id="fournisseur_id" name="fournisseur_id" required>
                                        <option value="">Sélectionner un fournisseur</option>
                                        @foreach($fournisseurs as $fournisseur)
                                            <option value="{{ $fournisseur->id }}" 
                                                    {{ old('fournisseur_id', $achat->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>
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
                                        <option value="En attente" {{ old('statut', $achat->statut) == 'En attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="Validé" {{ old('statut', $achat->statut) == 'Validé' ? 'selected' : '' }}>Validé</option>
                                        <option value="Annulé" {{ old('statut', $achat->statut) == 'Annulé' ? 'selected' : '' }}>Annulé</option>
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
                                           value="{{ old('date_validite', $achat->date_validite->format('Y-m-d')) }}" required>
                                    @error('date_validite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="numero" class="form-label">N° Achat</label>
                                    <input type="text" class="form-control" id="numero" value="{{ $achat->numero }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Section Services/Produits -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Services/Produits *</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="add_service">
                                                <i class="bi bi-plus"></i> Ajouter un service
                                            </button>
                                        </div>
                                        
                                        <div id="services_container">
                                            <!-- Les services existants seront chargés ici -->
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
                                        <i class="bi bi-check-circle"></i> Mettre à jour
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
    
    // Services disponibles depuis PHP
    const servicesAchat = @json($servicesAchat);
    
    // Services actuellement associés à l'achat
    const currentServices = @json($achat->servicesAchat->map(function($service) {
        return [
            'id' => $service->id,
            'quantite' => $service->pivot->quantite ?? $service->quantite
        ];
    }));
    
    function createServiceRow(index = null, selectedServiceId = null, selectedQuantite = null) {
        if (index === null) index = serviceIndex++;
        
        const selectedFournisseur = fournisseurSelect.value;
        const filteredServices = servicesAchat.filter(service => 
            !selectedFournisseur || service.fournisseur_id == selectedFournisseur
        );
        
        if (filteredServices.length === 0) {
            alert('Aucun service disponible pour ce fournisseur. Veuillez d\'abord sélectionner un fournisseur ou créer des services.');
            return;
        }
        
        const serviceRow = document.createElement('div');
        serviceRow.className = 'row mb-3 service-row border rounded p-3';
        serviceRow.dataset.index = index;
        
        let servicesOptions = '<option value="">Sélectionner un service</option>';
        filteredServices.forEach(service => {
            const prixFormate = new Intl.NumberFormat('fr-FR').format(service.prix_unitaire);
            const selected = selectedServiceId && selectedServiceId == service.id ? 'selected' : '';
            servicesOptions += `<option value="${service.id}" 
                                data-prix="${service.prix_unitaire}" 
                                data-quantite="${service.quantite}"
                                data-tva="${service.tva}" ${selected}>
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
        
        // Si on a des données à pré-remplir
        if (selectedServiceId) {
            updateServiceDisplay(serviceSelect, quantityDisplay, priceDisplay, totalDisplay, selectedQuantite);
        }
        
        serviceSelect.addEventListener('change', function() {
            updateServiceDisplay(this, quantityDisplay, priceDisplay, totalDisplay);
        });
        
        removeBtn.addEventListener('click', function() {
            serviceRow.remove();
        });
    }
    
    function updateServiceDisplay(serviceSelect, quantityDisplay, priceDisplay, totalDisplay, customQuantite = null) {
        const selectedOption = serviceSelect.selectedOptions[0];
        if (selectedOption && selectedOption.dataset.prix) {
            const prix = parseFloat(selectedOption.dataset.prix);
            const quantite = customQuantite || parseInt(selectedOption.dataset.quantite);
            const total = prix * quantite;
            
            quantityDisplay.value = quantite;
            priceDisplay.value = new Intl.NumberFormat('fr-FR').format(prix) + ' FCFA';
            totalDisplay.value = new Intl.NumberFormat('fr-FR').format(total) + ' FCFA';
        } else {
            quantityDisplay.value = '';
            priceDisplay.value = '';
            totalDisplay.value = '';
        }
    }
    
    function filterServicesInRows() {
        const selectedFournisseur = fournisseurSelect.value;
        const serviceSelects = document.querySelectorAll('.service-select');
        
        serviceSelects.forEach(select => {
            const options = select.querySelectorAll('option');
            options.forEach(option => {
                if (option.value === '') return;
                
                const service = servicesAchat.find(s => s.id == option.value);
                if (service) {
                    option.style.display = (!selectedFournisseur || service.fournisseur_id == selectedFournisseur) ? 'block' : 'none';
                }
            });
            
            // Reset selection if current selection is not valid anymore
            if (selectedFournisseur && select.value) {
                const currentService = servicesAchat.find(s => s.id == select.value);
                if (currentService && currentService.fournisseur_id != selectedFournisseur) {
                    select.value = '';
                    const row = select.closest('.service-row');
                    row.querySelector('.quantity-display').value = '';
                    row.querySelector('.price-display').value = '';
                    row.querySelector('.total-display').value = '';
                }
            }
        });
    }
    
    function loadExistingServices() {
        currentServices.forEach((serviceData, index) => {
            createServiceRow(index, serviceData.id, serviceData.quantite);
            serviceIndex++;
        });
        
        // Si aucun service existant, ajouter une ligne vide
        if (currentServices.length === 0 && fournisseurSelect.value) {
            createServiceRow();
        }
    }
    
    // Event listeners
    fournisseurSelect.addEventListener("change", function() {
        filterServicesInRows();
    });
    
    addServiceBtn.addEventListener('click', function() {
        if (!fournisseurSelect.value) {
            alert('Veuillez d\'abord sélectionner un fournisseur.');
            return;
        }
        createServiceRow();
    });
    
    // Charger les services existants au chargement de la page
    loadExistingServices();
});
</script>
@endsection