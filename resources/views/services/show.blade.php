@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Détails du Service</h1>
                    <p class="text-muted">Informations complètes du service</p>
                </div>
                <div>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Informations du service -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Informations générales</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nom du service</label>
                                        <div class="form-control-plaintext">{{ $service->nom }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Catégorie</label>
                                        <div class="form-control-plaintext">
                                            <span class="badge bg-info">{{ ucfirst($service->categorie) }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Statut</label>
                                        <div class="form-control-plaintext">
                                            <span class="badge bg-{{ $service->statut === 'actif' ? 'success' : 'danger' }}">
                                                {{ ucfirst($service->statut) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Prix unitaire</label>
                                        <div class="form-control-plaintext fw-bold text-primary">
                                            {{ number_format($service->prix_unitaire, 2) }} FCFA
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Taxe</label>
                                        <div class="form-control-plaintext">{{ $service->taxe }}%</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Remise</label>
                                        <div class="form-control-plaintext">{{ $service->remise }}%</div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($service->description)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Description</label>
                                    <div class="form-control-plaintext">{{ $service->description }}</div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold">Date de création</label>
                                <div class="form-control-plaintext">{{ $service->created_at->format('d/m/Y H:i') }}</div>
                            </div>

                            @if($service->updated_at != $service->created_at)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Dernière modification</label>
                                    <div class="form-control-plaintext">{{ $service->updated_at->format('d/m/Y H:i') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Calculs et prix -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Calculs et prix</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Prix HT</label>
                                <div class="form-control-plaintext">{{ number_format($service->prix_unitaire, 2) }} FCFA</div>
                            </div>
                            
                            @if($service->remise > 0)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Montant de la remise</label>
                                    <div class="form-control-plaintext text-success">
                                        -{{ number_format($service->montant_remise, 2) }} FCFA
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Prix après remise</label>
                                    <div class="form-control-plaintext">{{ number_format($service->prix_avec_remise, 2) }} FCFA</div>
                                </div>
                            @endif

                            @if($service->taxe > 0)
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Montant de la TVA</label>
                                    <div class="form-control-plaintext text-info">
                                        +{{ number_format($service->montant_tva, 2) }} FCFA
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold">Prix final TTC</label>
                                <div class="form-control-plaintext fw-bold text-success fs-5">
                                    {{ number_format($service->prix_final, 2) }} FCFA
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions rapides -->
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Actions rapides</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="button" 
                                        class="btn btn-{{ $service->statut === 'actif' ? 'secondary' : 'success' }}"
                                        onclick="toggleStatus({{ $service->id }})">
                                    <i class="bi bi-{{ $service->statut === 'actif' ? 'pause' : 'play' }}"></i>
                                    {{ $service->statut === 'actif' ? 'Désactiver' : 'Activer' }}
                                </button>
                                
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i> Modifier
                                </a>
                                
                                <form action="{{ route('services.destroy', $service) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simulateur de quantité -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Simulateur de quantité</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="quantiteSimulateur" class="form-label">Quantité</label>
                            <input type="number" class="form-control" id="quantiteSimulateur" min="1" value="1">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Montant HT</label>
                            <div class="form-control-plaintext" id="simulateurMontantHT">0.00 FCFA</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Montant TVA</label>
                            <div class="form-control-plaintext" id="simulateurMontantTVA">0.00 FCFA</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Total TTC</label>
                            <div class="form-control-plaintext fw-bold text-success" id="simulateurTotal">0.00 FCFA</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(serviceId) {
    if (confirm('Voulez-vous changer le statut de ce service ?')) {
        fetch(`/services/${serviceId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour du statut');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la mise à jour du statut');
        });
    }
}

// Simulateur de quantité
document.addEventListener('DOMContentLoaded', function() {
    const quantiteInput = document.getElementById('quantiteSimulateur');
    const prixUnitaire = {{ $service->prix_unitaire }};
    const taxe = {{ $service->taxe }};
    const remise = {{ $service->remise }};

    function updateSimulateur() {
        const quantite = parseInt(quantiteInput.value) || 0;
        
        if (quantite > 0) {
            const montantHT = prixUnitaire * quantite;
            const montantRemise = montantHT * (remise / 100);
            const baseTVA = montantHT - montantRemise;
            const montantTVA = baseTVA * (taxe / 100);
            const total = baseTVA + montantTVA;

            document.getElementById('simulateurMontantHT').textContent = montantHT.toFixed(2) + ' FCFA';
            document.getElementById('simulateurMontantTVA').textContent = montantTVA.toFixed(2) + ' FCFA';
            document.getElementById('simulateurTotal').textContent = total.toFixed(2) + ' FCFA';
        } else {
            document.getElementById('simulateurMontantHT').textContent = '0.00 FCFA';
            document.getElementById('simulateurMontantTVA').textContent = '0.00 FCFA';
            document.getElementById('simulateurTotal').textContent = '0.00 FCFA';
        }
    }

    quantiteInput.addEventListener('input', updateSimulateur);
    updateSimulateur(); // Calcul initial
});
</script>
@endsection
