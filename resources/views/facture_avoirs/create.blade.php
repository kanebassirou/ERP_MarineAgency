@extends('layouts.app')

@section('title', 'Créer un avoir')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Créer un nouvel avoir
                    </h4>
                    <a href="{{ route('facture_avoirs.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Retour à la liste
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('facture_avoirs.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Facture associée -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facture_id" class="form-label">
                                        <i class="fas fa-file-invoice mr-1"></i>
                                        Facture associée *
                                    </label>
                                    <select name="facture_id" id="facture_id" class="form-control @error('facture_id') is-invalid @enderror" required>
                                        <option value="">Sélectionnez une facture</option>
                                        @foreach($factures as $facture)
                                            <option value="{{ $facture->id }}"
                                                    {{ old('facture_id') == $facture->id ? 'selected' : '' }}>
                                                {{ $facture->numero_facture }} - {{ $facture->client ?? 'Client inconnu' }}
                                                ({{ number_format($facture->montant_ttc ?? 0, 2, ',', ' ') }} FCFA)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('facture_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Sélectionnez la facture pour laquelle vous souhaitez créer un avoir
                                    </small>
                                </div>
                            </div>

                            <!-- Date de l'avoir -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_avoir" class="form-label">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        Date de l'avoir *
                                    </label>
                                    <input type="date" name="date_avoir" id="date_avoir"
                                           class="form-control @error('date_avoir') is-invalid @enderror"
                                           value="{{ old('date_avoir', date('Y-m-d')) }}"
                                           required>
                                    @error('date_avoir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Montant -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="montant" class="form-label">
                                        <i class="fas fa-money-bill-wave mr-1"></i>
                                        Montant de l'avoir *
                                    </label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0.01" name="montant" id="montant"
                                               class="form-control @error('montant') is-invalid @enderror"
                                               value="{{ old('montant') }}"
                                               placeholder="0.00" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">FCFA</span>
                                        </div>
                                    </div>
                                    @error('montant')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Montant négatif qui sera déduit de la facture
                                    </small>
                                </div>
                            </div>

                            <!-- Motif -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="motif" class="form-label">
                                        <i class="fas fa-comment-alt mr-1"></i>
                                        Motif de l'avoir
                                    </label>
                                    <select name="motif" id="motif" class="form-control @error('motif') is-invalid @enderror">
                                        <option value="">Sélectionnez un motif</option>
                                        <option value="erreur_facturation" {{ old('motif') == 'erreur_facturation' ? 'selected' : '' }}>
                                            Erreur de facturation
                                        </option>
                                        <option value="retour_marchandise" {{ old('motif') == 'retour_marchandise' ? 'selected' : '' }}>
                                            Retour de marchandise
                                        </option>
                                        <option value="annulation_commande" {{ old('motif') == 'annulation_commande' ? 'selected' : '' }}>
                                            Annulation de commande
                                        </option>
                                        <option value="remise_commerciale" {{ old('motif') == 'remise_commerciale' ? 'selected' : '' }}>
                                            Remise commerciale
                                        </option>
                                        <option value="autre" {{ old('motif') == 'autre' ? 'selected' : '' }}>
                                            Autre
                                        </option>
                                    </select>
                                    @error('motif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Informations sur l'impact -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle mr-2"></i>Informations importantes</h6>
                            <ul class="mb-0">
                                <li>L'avoir sera créé avec un numéro unique automatique</li>
                                <li>Le montant sera déduit du solde de la facture associée</li>
                                <li>Cette action est irréversible une fois l'avoir créé</li>
                                <li>Assurez-vous que le montant est correct avant de sauvegarder</li>
                            </ul>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('facture_avoirs.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save mr-1"></i> Créer l'avoir
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation du formulaire sans jQuery
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            var montantEl = document.getElementById('montant');
            var montant = montantEl ? parseFloat(montantEl.value) : NaN;
            if (isNaN(montant) || montant <= 0) {
                e.preventDefault();
                alert("Le montant de l'avoir doit être supérieur à 0.");
                return false;
            }
        });
    }

    // Mise à jour automatique du motif si "autre" est sélectionné
    var motif = document.getElementById('motif');
    if (motif) {
        motif.addEventListener('change', function() {
            if (this.value === 'autre') {
                var desc = document.getElementById('description');
                if (desc) desc.focus();
            }
        });
    }
});
</script>
@endsection
