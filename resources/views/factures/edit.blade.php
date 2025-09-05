@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Modifier la Facture {{ $facture->numero_facture }}
                    </h4>
                    <span class="badge bg-info">{{ $facture->type ?? 'Standard' }}</span>
                </div>

                <div class="card-body">
                    @if($facture->statut_facture !== 'Brouillon')
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Attention : Cette facture n'est plus en brouillon. Seules les factures en brouillon peuvent être modifiées librement.
                        </div>
                    @endif

                    <form action="{{ route('factures.update', $facture) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Informations générales -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-info-circle me-2"></i>Informations générales
                                </h6>

                                <div class="mb-3">
                                    <label for="client" class="form-label">Client *</label>
                                    <input type="text" class="form-control @error('client') is-invalid @enderror"
                                           id="client" name="client"
                                           value="{{ old('client', $facture->client) }}" required>
                                    @error('client')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="type" class="form-label">Type de facture *</label>
                                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                        <option value="Pro Forma" {{ old('type', $facture->type) === 'Pro Forma' ? 'selected' : '' }}>Pro Forma</option>
                                        <option value="Avec TVA" {{ old('type', $facture->type) === 'Avec TVA' ? 'selected' : '' }}>Avec TVA</option>
                                        <option value="Sans TVA" {{ old('type', $facture->type) === 'Sans TVA' ? 'selected' : '' }}>Sans TVA</option>
                                        <option value="Standard" {{ old('type', $facture->type) === 'Standard' ? 'selected' : '' }}>Standard</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @if($facture->devis)
                                    <div class="mb-3">
                                        <label class="form-label">Devis associé</label>
                                        <div class="form-control-plaintext">
                                            <a href="{{ route('devis.show', $facture->devis) }}" class="text-decoration-none">
                                                <i class="bi bi-file-text"></i> {{ $facture->devis->numero }}
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Dates -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-calendar me-2"></i>Dates
                                </h6>

                                <div class="mb-3">
                                    <label for="date_facture" class="form-label">Date facture *</label>
                                    <input type="date" class="form-control @error('date_facture') is-invalid @enderror"
                                           id="date_facture" name="date_facture"
                                           value="{{ old('date_facture', $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('Y-m-d') : date('Y-m-d')) }}" required>
                                    @error('date_facture')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="date_echeance" class="form-label">Date d'échéance *</label>
                                    <input type="date" class="form-control @error('date_echeance') is-invalid @enderror"
                                           id="date_echeance" name="date_echeance"
                                           value="{{ old('date_echeance', $facture->date_echeance ? \Carbon\Carbon::parse($facture->date_echeance)->format('Y-m-d') : '') }}" required>
                                    @error('date_echeance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Montants -->
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-calculator me-2"></i>Montants
                                </h6>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="montant_ht" class="form-label">Montant HT *</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" class="form-control @error('montant_ht') is-invalid @enderror"
                                               id="montant_ht" name="montant_ht"
                                               value="{{ old('montant_ht', $facture->montant_ht) }}" required>
                                        <span class="input-group-text">CFA</span>
                                    </div>
                                    @error('montant_ht')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="tva_taux" class="form-label">TVA (%)</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" class="form-control @error('tva_taux') is-invalid @enderror"
                                               id="tva_taux" name="tva_taux"
                                               value="{{ old('tva_taux', $facture->tva_taux ?? $facture->tva ?? 0) }}" min="0" max="100">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('tva_taux')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Laisser à 0 pour les factures sans TVA</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="montant_ttc" class="form-label">Montant TTC</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" class="form-control"
                                               id="montant_ttc" name="montant_ttc"
                                               value="{{ old('montant_ttc', $facture->montant_ttc) }}" readonly>
                                        <span class="input-group-text">€</span>
                                    </div>
                                    <small class="form-text text-muted">Calculé automatiquement</small>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Description et Notes -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              id="description" name="description" rows="4" required>{{ old('description', $facture->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes internes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror"
                                              id="notes" name="notes" rows="4">{{ old('notes', $facture->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Notes internes non visibles sur la facture</small>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons -->
                        <div class="row">
                            <div class="col-md-12">
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="{{ route('factures.show', $facture) }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-left"></i> Annuler
                                        </a>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-lg"></i> Mettre à jour la facture
                                        </button>
                                        <a href="{{ route('factures.telecharger', $facture) }}" class="btn btn-outline-success" target="_blank">
                                            <i class="bi bi-file-pdf"></i> Aperçu PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script pour calculer automatiquement le TTC -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const montantHTInput = document.getElementById('montant_ht');
    const tvaTauxInput = document.getElementById('tva_taux');
    const montantTTCInput = document.getElementById('montant_ttc');

    function calculerTTC() {
        const montantHT = parseFloat(montantHTInput.value) || 0;
        const tvaTaux = parseFloat(tvaTauxInput.value) || 0;
        const montantTTC = montantHT * (1 + tvaTaux / 100);
        montantTTCInput.value = montantTTC.toFixed(2);
    }

    // Calculer lors du chargement
    calculerTTC();

    // Recalculer lors des modifications
    montantHTInput.addEventListener('input', calculerTTC);
    tvaTauxInput.addEventListener('input', calculerTTC);

    // Ajuster automatiquement le taux de TVA selon le type
    document.getElementById('type').addEventListener('change', function() {
        const type = this.value;
        if (type === 'Sans TVA' || type === 'Pro Forma') {
            tvaTauxInput.value = 0;
        } else if (type === 'Avec TVA') {
            tvaTauxInput.value = 20; // TVA standard française
        }
        calculerTTC();
    });
});
</script>
@endsection
