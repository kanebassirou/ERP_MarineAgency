@extends('layouts.app')

@section('title', 'Facture d\'avoir ' . $facture->numero_facture)

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-receipt-cutoff me-2"></i>Facture d'avoir {{ $facture->numero_facture }}
            </h1>
            <div class="btn-group">
                <a href="{{ route('factures.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                </a>
                <a href="{{ route('factures.telecharger', $facture) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-download me-1"></i>Télécharger PDF
                </a>
                <button type="button" class="btn btn-sm btn-success" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Imprimer
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Détails de l'avoir</h6>
            <span class="badge bg-danger">AVOIR</span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-3 border-info">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">Informations de l'avoir</h6>
                        </div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Numéro d'avoir :</div>
                                <div class="col-sm-8">{{ $facture->numero_facture }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Date d'émission :</div>
                                <div class="col-sm-8">{{ $facture->date_facture->format('d/m/Y') }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Statut :</div>
                                <div class="col-sm-8">
                                    <span class="badge bg-{{ $facture->statut_facture === 'Brouillon' ? 'secondary' : 'success' }}">
                                        {{ $facture->statut_facture }}
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Motif de l'avoir :</div>
                                <div class="col-sm-8">{{ ucfirst($facture->motif_avoir) }}</div>
                            </div>
                            @if($facture->description)
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Description :</div>
                                <div class="col-sm-8">{{ $facture->description }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-3 border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">Facture originale</h6>
                        </div>
                        <div class="card-body">
                            @if($facture->factureOriginale)
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Numéro de facture :</div>
                                <div class="col-sm-8">
                                    <a href="{{ route('factures.show', $facture->factureOriginale) }}">
                                        {{ $facture->factureOriginale->numero_facture }}
                                    </a>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Date d'émission :</div>
                                <div class="col-sm-8">{{ $facture->factureOriginale->date_facture->format('d/m/Y') }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Montant TTC :</div>
                                <div class="col-sm-8">{{ number_format($facture->factureOriginale->montant_ttc, 2, ',', ' ') }} €</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">Statut :</div>
                                <div class="col-sm-8">
                                    <span class="badge bg-{{ $facture->factureOriginale->statut_facture === 'Payée' ? 'success' : 'warning' }}">
                                        {{ $facture->factureOriginale->statut_facture }}
                                    </span>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>La facture originale n'est plus disponible.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h6 class="mb-0">Montants de l'avoir</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 offset-md-2">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th class="bg-light text-end" style="width: 50%">Montant HT :</th>
                                                    <td class="text-end fw-bold">{{ number_format(abs($facture->montant_ht), 2, ',', ' ') }} €</td>
                                                </tr>
                                                @if($facture->tva_taux > 0)
                                                <tr>
                                                    <th class="bg-light text-end">TVA ({{ $facture->tva_taux }}%) :</th>
                                                    <td class="text-end">{{ number_format(abs($facture->tva_montant), 2, ',', ' ') }} €</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th class="bg-light text-end">Montant TTC :</th>
                                                    <td class="text-end fw-bold fs-5 text-danger">{{ number_format(abs($facture->montant_ttc), 2, ',', ' ') }} €</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($facture->notes)
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Notes</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $facture->notes }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="row mt-4">
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>Cet avoir a été créé le {{ $facture->created_at->format('d/m/Y à H:i') }}.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .btn-group, .navbar, .sidebar, footer, .no-print {
            display: none !important;
        }
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        .card-header {
            background-color: #f8f9fc !important;
            color: #000 !important;
        }
        body {
            padding: 0 !important;
            margin: 0 !important;
        }
        .container-fluid {
            padding: 0 !important;
        }
    }
</style>
@endpush