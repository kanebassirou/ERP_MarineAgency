@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            
            <!-- Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- En-tête avec boutons d'actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">
                        <i class="bi bi-eye me-2 text-primary"></i>Détails du Service
                    </h1>
                    <p class="text-muted">Informations complètes du service / produit</p>
                </div>
                <div>
                    <a href="{{ route('services-achat.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Retour à la liste
                    </a>
                    <a href="{{ route('services-achat.edit', $service) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('services-achat.destroy', $service) }}" 
                          method="POST" class="d-inline" 
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce service ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-info-circle me-2"></i>Informations du Service / Produit
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">PRODUIT / SERVICE</label>
                                    <h6 class="fw-bold">{{ $service->produit_service }}</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">QUANTITÉ</label>
                                    <h6 class="fw-bold">{{ $service->quantite }}</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">PRIX UNITAIRE</label>
                                    <h6 class="fw-bold text-info">{{ number_format($service->prix_unitaire, 2, ',', ' ') }} FCFA</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">TVA</label>
                                    <h6 class="fw-bold">{{ $service->tva }}%</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">REMISE</label>
                                    <h6 class="fw-bold">{{ $service->remise ?? 0 }}%</h6>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">MONTANT TTC</label>
                                    <h6 class="fw-bold text-success fs-5">{{ number_format($service->montant, 2, ',', ' ') }} FCFA</h6>
                                </div>
                            </div>
                            
                            @if($service->description)
                                <hr>
                                <div class="mb-3">
                                    <label class="form-label text-muted small">DESCRIPTION</label>
                                    <div class="bg-light p-3 rounded">
                                        <p class="mb-0">{{ $service->description }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Calculs détaillés -->
                    
                </div>

    
                <div class="col-md-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-calculator me-2"></i>Calculs Détaillés
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $montant_ht = $service->prix_unitaire * $service->quantite;
                                $montant_remise = $montant_ht * ($service->remise ?? 0) / 100;
                                $montant_apres_remise = $montant_ht - $montant_remise;
                                $montant_tva = $montant_apres_remise * $service->tva / 100;
                                $montant_ttc = $montant_apres_remise + $montant_tva;
                            @endphp
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="text-muted">Montant HT :</td>
                                            <td class="text-end fw-bold">{{ number_format($montant_ht, 2, ',', ' ') }} FCFA</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Remise ({{ $service->remise ?? 0 }}%) :</td>
                                            <td class="text-end text-warning fw-bold">- {{ number_format($montant_remise, 2, ',', ' ') }} FCFA</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Après remise :</td>
                                            <td class="text-end fw-bold">{{ number_format($montant_apres_remise, 2, ',', ' ') }} FCFA</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">TVA ({{ $service->tva }}%) :</td>
                                            <td class="text-end text-info fw-bold">+ {{ number_format($montant_tva, 2, ',', ' ') }} FCFA</td>
                                        </tr>
                                        <tr class="border-top">
                                            <td class="fw-bold">Total TTC :</td>
                                            <td class="text-end text-success fw-bold fs-5">{{ number_format($montant_ttc, 2, ',', ' ') }} FCFA</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection