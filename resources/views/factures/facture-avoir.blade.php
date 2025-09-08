@extends('layouts.app')

@section('title', __('invoice.credit_note_title') . ' ' . $facture->numero_facture)

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0 text-gray-800">
                <i class="bi bi-receipt-cutoff me-2"></i>Facture d'avoir {{ $facture->numero_facture }}
            </h1>
            <div class="btn-group">
                <a href="{{ route('factures.index') }}" class="btn-elegant btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>{{ __('invoice.back_to_invoices') }}
                </a>
                <a href="{{ route('factures.telecharger', $facture) }}" class="btn-elegant">
                    <i class="bi bi-download me-1"></i>{{ __('invoice.download_pdf') }}
                </a>
                <a href="?lang=en" class="btn-elegant btn-outline {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                <a href="?lang=fr" class="btn-elegant btn-outline {{ app()->getLocale() == 'fr' ? 'active' : '' }}">FR</a>
                <button type="button" class="btn-elegant" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>{{ __('invoice.print') }}
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">{{ __('invoice.credit_note_details') }}</h6>
            <span class="badge bg-danger">AVOIR</span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-3 border-info">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">{{ __('invoice.credit_note_info') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.credit_note_number') }} :</div>
                                <div class="col-sm-8">{{ $facture->numero_facture }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.issued_date') }} :</div>
                                <div class="col-sm-8">{{ $facture->date_facture->format('d/m/Y') }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.status') }} :</div>
                                <div class="col-sm-8">
                                    <span class="badge bg-{{ $facture->statut_facture === 'Brouillon' ? 'secondary' : 'success' }}">
                                        {{ $facture->statut_facture }}
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.credit_note_reason') }} :</div>
                                <div class="col-sm-8">{{ ucfirst($facture->motif_avoir) }}</div>
                            </div>
                            @if($facture->description)
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.description') }} :</div>
                                <div class="col-sm-8">{{ $facture->description }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card mb-3 border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0">{{ __('invoice.original_invoice') }}</h6>
                        </div>
                        <div class="card-body">
                            @if($facture->factureOriginale)
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.invoice_number') }} :</div>
                                <div class="col-sm-8">
                                    <a href="{{ route('factures.show', $facture->factureOriginale) }}">
                                        {{ $facture->factureOriginale->numero_facture }}
                                    </a>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.issued_date') }} :</div>
                                <div class="col-sm-8">{{ $facture->factureOriginale->date_facture->format('d/m/Y') }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.total_ttc') }} :</div>
                                <div class="col-sm-8">{{ number_format($facture->factureOriginale->montant_ttc, 2, ',', ' ') }} €</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 fw-bold">{{ __('invoice.status') }} :</div>
                                <div class="col-sm-8">
                                    <span class="badge bg-{{ $facture->factureOriginale->statut_facture === 'Payée' ? 'success' : 'warning' }}">
                                        {{ $facture->factureOriginale->statut_facture }}
                                    </span>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>{{ __('invoice.original_invoice_unavailable') }}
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
                            <h6 class="mb-0">{{ __('invoice.credit_note_amounts') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 offset-md-2">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th class="bg-light text-end" style="width: 50%">{{ __('invoice.total_ht') }} :</th>
                                                    <td class="text-end fw-bold">{{ number_format(abs($facture->montant_ht), 2, ',', ' ') }} €</td>
                                                </tr>
                                                @if($facture->tva_taux > 0)
                                                <tr>
                                                    <th class="bg-light text-end">{{ __('invoice.vat') }} ({{ $facture->tva_taux }}%) :</th>
                                                    <td class="text-end">{{ number_format(abs($facture->tva_montant), 2, ',', ' ') }} €</td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th class="bg-light text-end">{{ __('invoice.total_ttc') }} :</th>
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
                            <h6 class="mb-0">{{ __('invoice.notes') }}</h6>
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
                        <i class="bi bi-info-circle me-2"></i>{{ __('invoice.credit_note_created_at', ['date' => $facture->created_at->format('d/m/Y à H:i')]) }}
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

    /* Styles élégants pour les boutons */
    .btn-elegant {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 6px rgba(30, 64, 175, 0.2);
        font-size: 13px;
    }

    .btn-elegant:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 10px rgba(30, 64, 175, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-elegant.btn-secondary {
        background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
        box-shadow: 0 3px 6px rgba(107, 114, 128, 0.2);
    }

    .btn-elegant.btn-outline {
        background: transparent;
        border: 2px solid #1e40af;
        color: #1e40af;
        box-shadow: none;
    }

    .btn-elegant.btn-outline:hover {
        background: #1e40af;
        color: white;
    }

    .btn-elegant.btn-outline.active {
        background: #1e40af;
        color: white;
    }
</style>
@endpush
