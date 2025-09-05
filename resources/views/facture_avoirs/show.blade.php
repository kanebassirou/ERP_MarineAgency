@extends('layouts.app')

@section('title', 'Détails de l\'avoir - ' . $avoir->numero_avoir)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-file-invoice-dollar mr-2"></i>
                        Avoir {{ $avoir->numero_avoir }}
                    </h4>
                    <div class="btn-group" role="group">
                        <a href="{{ route('facture_avoirs.edit', $avoir) }}" class="btn btn-light btn-sm">
                            <i class="fas fa-edit mr-1"></i> Modifier
                        </a>
                        <a href="{{ route('facture_avoirs.generate-pdf', $avoir) }}" class="btn btn-secondary btn-sm" target="_blank">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </a>
                        <a href="{{ route('facture_avoirs.index') }}" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Retour
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Informations générales -->
                        <div class="col-md-6">
                            <div class="card border-info mb-4">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Informations générales
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <p><strong>Numéro d'avoir:</strong></p>
                                            <span class="badge badge-info badge-lg">{{ $avoir->numero_avoir }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <p><strong>Date de création:</strong></p>
                                            <p>{{ date('d/m/Y', strtotime($avoir->date_avoir)) }}</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <p><strong>Montant:</strong></p>
                                            <p class="text-danger font-weight-bold h5">
                                                -{{ number_format($avoir->montant, 2, ',', ' ') }} FCFA
                                            </p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p><strong>Créé par:</strong></p>
                                            <p>{{ $avoir->user->name ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Facture associée -->
                        <div class="col-md-6">
                            <div class="card border-success mb-4">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-file-invoice mr-2"></i>
                                        Facture associée
                                    </h6>
                                </div>
                                <div class="card-body">
                                    @if($avoir->facture)
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <p><strong>Numéro de facture:</strong></p>
                                                <a href="{{ route('factures.show', $avoir->facture) }}" class="text-primary">
                                                    {{ $avoir->facture->numero_facture }}
                                                </a>
                                            </div>
                                            <div class="col-sm-6">
                                                <p><strong>Date de facture:</strong></p>
                                                <p>{{ date('d/m/Y', strtotime($avoir->facture->date_facture)) }}</p>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-sm-6">
                                                <p><strong>Client:</strong></p>
                                                <p>{{ $avoir->facture->client ?? 'N/A' }}</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <p><strong>Montant facture:</strong></p>
                                                <p>{{ number_format($avoir->facture->montant_ttc ?? 0, 2, ',', ' ') }} FCFA</p>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-muted">Aucune facture associée trouvée.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Motif et description -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0">
                                        <i class="fas fa-comment-alt mr-2"></i>
                                        Motif et description
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Motif:</strong></p>
                                            <p>{{ $avoir->motif ?? 'Non spécifié' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Description complémentaire:</strong></p>
                                            <p>{{ $avoir->description ?? 'Aucune description' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Impact sur la facture -->
                    @if($avoir->facture)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-chart-line mr-2"></i>
                                        Impact sur la facture
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-4">
                                            <div class="border rounded p-3">
                                                <h5 class="text-success">{{ number_format($avoir->facture->montant_ttc ?? 0, 2, ',', ' ') }} FCFA</h5>
                                                <small class="text-muted">Montant original</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border rounded p-3">
                                                <h5 class="text-danger">-{{ number_format($avoir->montant, 2, ',', ' ') }} FCFA</h5>
                                                <small class="text-muted">Montant de l'avoir</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border rounded p-3">
                                                <h5 class="text-primary">
                                                    {{ number_format(($avoir->facture->montant_ttc ?? 0) - $avoir->montant, 2, ',', ' ') }} FCFA
                                                </h5>
                                                <small class="text-muted">Nouveau solde</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .badge-lg {
        font-size: 1.1rem;
        padding: 0.5rem 0.75rem;
    }
</style>
@endsection
