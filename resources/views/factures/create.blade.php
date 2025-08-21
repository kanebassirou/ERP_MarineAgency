@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h4>Nouvelle Facture</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('factures.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="achat_id" class="form-label">Achat *</label>
                                    <input type="text" class="form-control" value="{{ $achat->numero_demande ?? $achat->numero }} - {{ $achat->nom_produit ?? $achat->fournisseur }} ({{ $achat->fournisseur->nom }})" readonly>
                                    <input type="hidden" name="achat_id" value="{{ $achat->id }}">
                                    <small class="form-text text-muted">Achat pré-sélectionné</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_facture" class="form-label">Date facture *</label>
                                    <input type="date" class="form-control @error('date_facture') is-invalid @enderror" id="date_facture" name="date_facture" value="{{ old('date_facture', date('Y-m-d')) }}" required>
                                    @error('date_facture')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="montant_ht" class="form-label">Montant HT *</label>
                                    <input type="number" step="0.01" class="form-control @error('montant_ht') is-invalid @enderror" id="montant_ht" name="montant_ht" value="{{ old('montant_ht', $achat->montant) }}" required>
                                    @error('montant_ht')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="tva" class="form-label">TVA (%) *</label>
                                    <input type="number" step="0.01" class="form-control @error('tva') is-invalid @enderror" id="tva" name="tva" value="{{ old('tva', 18) }}" min="0" max="100" required>
                                    @error('tva')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="montant_ttc" class="form-label">Montant TTC</label>
                                    <input type="number" step="0.01" class="form-control @error('montant_ttc') is-invalid @enderror" id="montant_ttc" name="montant_ttc" value="{{ old('montant_ttc') }}" readonly>
                                    @error('montant_ttc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_echeance" class="form-label">Date échéance *</label>
                                    <input type="date" class="form-control @error('date_echeance') is-invalid @enderror" id="date_echeance" name="date_echeance" value="{{ old('date_echeance', date('Y-m-d', strtotime('+30 days'))) }}" required>
                                    @error('date_echeance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="statut_paiement" class="form-label">Statut paiement *</label>
                                    <select class="form-select @error('statut_paiement') is-invalid @enderror" id="statut_paiement" name="statut_paiement" required>
                                        <option value="En attente" {{ old('statut_paiement') == 'En attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="Payé" {{ old('statut_paiement') == 'Payé' ? 'selected' : '' }}>Payé</option>
                                        <option value="En retard" {{ old('statut_paiement') == 'En retard' ? 'selected' : '' }}>En retard</option>
                                    </select>
                                    @error('statut_paiement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('factures.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const montantHT = document.getElementById('montant_ht');
    const tva = document.getElementById('tva');
    const montantTTC = document.getElementById('montant_ttc');

    function calculerTTC() {
        if (montantHT.value && tva.value) {
            const ht = parseFloat(montantHT.value);
            const tauxTVA = parseFloat(tva.value);
            const ttc = ht * (1 + tauxTVA / 100);
            montantTTC.value = ttc.toFixed(2);
        }
    }

    montantHT.addEventListener('input', calculerTTC);
    tva.addEventListener('input', calculerTTC);
});
</script>
@endsection
