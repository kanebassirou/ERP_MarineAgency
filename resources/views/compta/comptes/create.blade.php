@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0">
                    <i class="bi bi-plus-circle text-primary me-2"></i>
                    Nouveau Compte Comptable
                </h2>
                <a href="{{ route('comptes-comptables.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>

            <!-- Formulaire -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Informations du Compte
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('comptes-comptables.store') }}">
                        @csrf

                        <!-- Code du compte -->
                        <div class="mb-4">
                            <label for="code" class="form-label fw-semibold">
                                Code du Compte <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('code') is-invalid @enderror"
                                   id="code"
                                   name="code"
                                   value="{{ old('code') }}"
                                   placeholder="Ex: 411000, 606000, 512000..."
                                   required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Format : 6 chiffres recommandés (Ex: 411000 pour Clients)
                            </small>
                        </div>

                        <!-- Intitulé -->
                        <div class="mb-4">
                            <label for="intitule" class="form-label fw-semibold">
                                Intitulé du Compte <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control @error('intitule') is-invalid @enderror"
                                   id="intitule"
                                   name="intitule"
                                   value="{{ old('intitule') }}"
                                   placeholder="Ex: Clients, Fournisseurs, Banque..."
                                   required>
                            @error('intitule')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">
                                Description <span class="text-muted">(optionnel)</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description"
                                      name="description"
                                      rows="3"
                                      placeholder="Description détaillée du compte...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Guide des classes -->
                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="bi bi-lightbulb me-2"></i>Guide des Classes de Comptes
                            </h6>
                            <ul class="mb-0 small">
                                <li><strong>1xxxxx</strong> - Capitaux (capital, réserves, résultat)</li>
                                <li><strong>2xxxxx</strong> - Immobilisations (matériel, équipements)</li>
                                <li><strong>3xxxxx</strong> - Stocks (marchandises)</li>
                                <li><strong>4xxxxx</strong> - Tiers (clients 411, fournisseurs 401, personnel 421)</li>
                                <li><strong>5xxxxx</strong> - Trésorerie (banque 512, caisse 530)</li>
                                <li><strong>6xxxxx</strong> - Charges (achats 606, salaires 641, frais 625)</li>
                                <li><strong>7xxxxx</strong> - Produits (ventes 706, prestations 707)</li>
                            </ul>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('comptes-comptables.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Créer le Compte
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

