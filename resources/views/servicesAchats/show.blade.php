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
                <div class="col-md-8">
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

                <!-- Informations du fournisseur -->
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-building me-2"></i>Fournisseur
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($service->fournisseur)
                                <div class="text-center mb-3">
                                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 60px; height: 60px;">
                                        <i class="bi bi-building fs-3"></i>
                                    </div>
                                </div>
                                
                                <h6 class="fw-bold text-center mb-3">{{ $service->fournisseur->nom }}</h6>
                                
                                @if($service->fournisseur->telephone)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-telephone text-primary me-2"></i>
                                        <span>{{ $service->fournisseur->telephone }}</span>
                                    </div>
                                @endif
                                
                                @if($service->fournisseur->email)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-envelope text-primary me-2"></i>
                                        <span>{{ $service->fournisseur->email }}</span>
                                    </div>
                                @endif
                                
                                @if($service->fournisseur->adresse)
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        <span>{{ $service->fournisseur->adresse }}</span>
                                    </div>
                                @endif
                                
                                <hr>
                                <div class="text-center">
                                    <a href="#" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> Voir le fournisseur
                                    </a>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    <i class="bi bi-exclamation-triangle fs-1"></i>
                                    <p>Aucun fournisseur associé</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Informations système -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-clock-history me-2"></i>Informations Système
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <small class="text-muted">Créé le :</small><br>
                                <strong>{{ $service->created_at ? $service->created_at->format('d/m/Y à H:i') : 'N/A' }}</strong>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Modifié le :</small><br>
                                <strong>{{ $service->updated_at ? $service->updated_at->format('d/m/Y à H:i') : 'N/A' }}</strong>
                            </div>
                            @if($service->created_at != $service->updated_at)
                                <div class="mt-2">
                                    <span class="badge bg-warning">Modifié</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection