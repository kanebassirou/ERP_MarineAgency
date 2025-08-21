@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit"></i> Modifier le Bon de Commande {{ $bonDeCommande->numero }}
                    </h5>
                    <div>
                        <a href="{{ route('bons-de-commande.show', $bonDeCommande) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                        <a href="{{ route('bons-de-commande.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('bons-de-commande.update', $bonDeCommande) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fournisseur" class="form-label">Fournisseur <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('fournisseur') is-invalid @enderror"
                                           id="fournisseur" name="fournisseur" value="{{ old('fournisseur', $bonDeCommande->fournisseur) }}" required>
                                    @error('fournisseur')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="montant_total" class="form-label">Montant total (FCFA) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('montant_total') is-invalid @enderror"
                                           id="montant_total" name="montant_total" value="{{ old('montant_total', $bonDeCommande->montant_total) }}"
                                           min="0" step="0.01" required>
                                    @error('montant_total')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="date_commande" class="form-label">Date de commande <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date_commande') is-invalid @enderror"
                                           id="date_commande" name="date_commande" value="{{ old('date_commande', $bonDeCommande->date_commande->format('Y-m-d')) }}" required>
                                    @error('date_commande')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="date_livraison_prevue" class="form-label">Date de livraison prévue</label>
                                    <input type="date" class="form-control @error('date_livraison_prevue') is-invalid @enderror"
                                           id="date_livraison_prevue" name="date_livraison_prevue"
                                           value="{{ old('date_livraison_prevue', $bonDeCommande->date_livraison_prevue?->format('Y-m-d')) }}">
                                    @error('date_livraison_prevue')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                                    <select class="form-select @error('statut') is-invalid @enderror" id="statut" name="statut" required>
                                        <option value="en_attente" {{ old('statut', $bonDeCommande->statut) == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="valide" {{ old('statut', $bonDeCommande->statut) == 'valide' ? 'selected' : '' }}>Validé</option>
                                        <option value="expedie" {{ old('statut', $bonDeCommande->statut) == 'expedie' ? 'selected' : '' }}>Expédié</option>
                                        <option value="livre" {{ old('statut', $bonDeCommande->statut) == 'livre' ? 'selected' : '' }}>Livré</option>
                                        <option value="annule" {{ old('statut', $bonDeCommande->statut) == 'annule' ? 'selected' : '' }}>Annulé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4"
                                      placeholder="Décrivez les produits ou services commandés...">{{ old('description', $bonDeCommande->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes internes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3"
                                      placeholder="Notes internes, conditions particulières...">{{ old('notes', $bonDeCommande->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('bons-de-commande.show', $bonDeCommande) }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Sauvegarder les modifications
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
