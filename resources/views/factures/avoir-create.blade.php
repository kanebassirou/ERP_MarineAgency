@extends('layouts.app')

@section('title', 'Créer un avoir')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt-cutoff me-2"></i>Créer un avoir pour la facture {{ $facture->numero_facture }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">Informations de la facture originale</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Numéro :</strong> {{ $facture->numero_facture }}</p>
                                    <p><strong>Client :</strong> {{ $facture->client }}</p>
                                    <p><strong>Date d'émission :</strong> {{ $facture->date_facture->format('d/m/Y') }}</p>
                                    <p><strong>Montant HT :</strong> {{ number_format($facture->montant_ht, 2, ',', ' ') }} €</p>
                                    <p><strong>TVA ({{ $facture->tva_taux }}%) :</strong> {{ number_format($facture->tva_montant, 2, ',', ' ') }} €</p>
                                    <p><strong>Montant TTC :</strong> {{ number_format($facture->montant_ttc, 2, ',', ' ') }} €</p>
                                    <p><strong>Statut :</strong> <span class="badge bg-{{ $facture->statut_facture === 'Payée' ? 'success' : 'warning' }}">{{ $facture->statut_facture }}</span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if($facture->avoirs && $facture->avoirs->count() > 0)
                            <div class="card border-warning mb-3">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0">Avoirs existants</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Numéro</th>
                                                    <th>Date</th>
                                                    <th>Montant</th>
                                                    <th>Motif</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($facture->avoirs as $avoir)
                                                <tr>
                                                    <td><a href="{{ route('factures.show', $avoir) }}">{{ $avoir->numero_facture }}</a></td>
                                                    <td>{{ $avoir->date_facture->format('d/m/Y') }}</td>
                                                    <td>{{ number_format(abs($avoir->montant_ttc), 2, ',', ' ') }} €</td>
                                                    <td>{{ $avoir->motif_avoir }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            <div class="alert alert-info">
                                <h6 class="alert-heading">Montant maximum disponible pour l'avoir</h6>
                                <p class="mb-0 fs-4 fw-bold">{{ isset($montantMaximum) ? number_format($montantMaximum, 2, ',', ' ') : number_format($facture->montant_ttc, 2, ',', ' ') }} €</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('factures.store-avoir', $facture) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="montant_avoir" class="form-label">Montant de l'avoir *</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0.01" max="{{ isset($montantMaximum) ? $montantMaximum : $facture->montant_ttc }}" 
                                            class="form-control @error('montant_avoir') is-invalid @enderror" 
                                            id="montant_avoir" name="montant_avoir" 
                                            value="{{ old('montant_avoir', isset($montantMaximum) ? $montantMaximum : $facture->montant_ttc) }}" required>
                                        <span class="input-group-text">€</span>
                                    </div>
                                    @error('montant_avoir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Le montant de l'avoir ne peut pas dépasser le montant restant de la facture.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="motif" class="form-label">Motif de l'avoir *</label>
                                    <select class="form-select @error('motif') is-invalid @enderror" id="motif" name="motif" required>
                                        <option value="" disabled {{ old('motif') ? '' : 'selected' }}>Sélectionnez un motif</option>
                                        <option value="erreur" {{ old('motif') == 'erreur' ? 'selected' : '' }}>Erreur de facturation</option>
                                        <option value="retour" {{ old('motif') == 'retour' ? 'selected' : '' }}>Retour de marchandise</option>
                                        <option value="annulation" {{ old('motif') == 'annulation' ? 'selected' : '' }}>Annulation de commande</option>
                                        <option value="remise" {{ old('motif') == 'remise' ? 'selected' : '' }}>Remise commerciale</option>
                                    </select>
                                    @error('motif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description complémentaire</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('factures.show', $facture) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Créer l'avoir
                            </button>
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
        // Validation du montant maximum
        const montantInput = document.getElementById('montant_avoir');
        const maxMontant = parseFloat(montantInput.getAttribute('max'));
        
        montantInput.addEventListener('change', function() {
            if (parseFloat(this.value) > maxMontant) {
                this.value = maxMontant;
                alert('Le montant de l\'avoir ne peut pas dépasser ' + maxMontant.toFixed(2) + ' €');
            }
        });
    });
</script>
@endpush