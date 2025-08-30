@extends('layouts.app')

@section('title', 'Modifier l\'avoir - ' . $avoir->numero_avoir)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-warning text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-edit mr-2"></i>
                        Modifier l'avoir {{ $avoir->numero_avoir }}
                    </h4>
                    <a href="{{ route('facture_avoirs.show', $avoir) }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Retour
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route('facture_avoirs.update', $avoir) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                                    {{ $avoir->facture_id == $facture->id ? 'selected' : '' }}>
                                                {{ $facture->numero_facture }} - {{ $facture->client ?? 'Client inconnu' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('facture_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                           value="{{ old('date_avoir', date('Y-m-d', strtotime($avoir->date_avoir))) }}"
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
                                               value="{{ old('montant', $avoir->montant) }}"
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
                                        <option value="erreur_facturation" {{ $avoir->motif == 'erreur_facturation' ? 'selected' : '' }}>
                                            Erreur de facturation
                                        </option>
                                        <option value="retour_marchandise" {{ $avoir->motif == 'retour_marchandise' ? 'selected' : '' }}>
                                            Retour de marchandise
                                        </option>
                                        <option value="annulation_commande" {{ $avoir->motif == 'annulation_commande' ? 'selected' : '' }}>
                                            Annulation de commande
                                        </option>
                                        <option value="remise_commerciale" {{ $avoir->motif == 'remise_commerciale' ? 'selected' : '' }}>
                                            Remise commerciale
                                        </option>
                                        <option value="autre" {{ $avoir->motif == 'autre' ? 'selected' : '' }}>
                                            Autre
                                        </option>
                                    </select>
                                    @error('motif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Description complémentaire -->
                        <div class="form-group">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left mr-1"></i>
                                Description complémentaire
                            </label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="4" placeholder="Ajoutez une description détaillée de l'avoir...">{{ old('description', $avoir->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Informations sur l'impact -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle mr-2"></i>Informations importantes</h6>
                            <ul class="mb-0">
                                <li>La modification de l'avoir peut affecter le solde de la facture associée</li>
                                <li>Le numéro d'avoir ne peut pas être modifié</li>
                                <li>Assurez-vous que le montant est correct avant de sauvegarder</li>
                            </ul>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="form-group d-flex justify-content-between">
                            <a href="{{ route('facture_avoirs.show', $avoir) }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save mr-1"></i> Mettre à jour l'avoir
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
$(document).ready(function() {
    // Validation du formulaire
    $('form').on('submit', function(e) {
        var montant = parseFloat($('#montant').val());
        if (montant <= 0) {
            e.preventDefault();
            alert('Le montant de l\'avoir doit être supérieur à 0.');
            return false;
        }
    });

    // Mise à jour automatique du motif si "autre" est sélectionné
    $('#motif').on('change', function() {
        if ($(this).val() === 'autre') {
            $('#description').focus();
        }
    });
});
</script>
@endsection
