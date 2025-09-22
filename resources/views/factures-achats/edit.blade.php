@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="fw-bold">Modifier la facture</h1>
                    <p class="text-muted">Facture N° {{ $factureAchat->achat->numero }}</p>
                </div>
                <div>
                    <a href="{{ route('factures-achats.show', $factureAchat) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la facture
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('factures-achats.update', $factureAchat) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Informations de base -->
                            <div class="col-md-6">
                                <div class="card border-light">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Informations générales</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="statut" class="form-label">Statut</label>
                                            <select class="form-select @error('statut') is-invalid @enderror" 
                                                    id="statut" name="statut" required>
                                                <option value="Validé" {{ $factureAchat->statut === 'Validé' ? 'selected' : '' }}>Validé</option>
                                                <option value="En cours" {{ $factureAchat->statut === 'En cours' ? 'selected' : '' }}>En cours</option>
                                                <option value="Payé" {{ $factureAchat->statut === 'Payé' ? 'selected' : '' }}>Payé</option>
                                            </select>
                                            @error('statut')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="notes" class="form-label">Notes additionnelles</label>
                                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                    id="notes" name="notes" rows="3" 
                                                    placeholder="Notes ou commentaires sur la facture">{{ old('notes', $factureAchat->notes) }}</textarea>
                                            @error('notes')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="conditions_paiement" class="form-label">Conditions de paiement</label>
                                            <input type="text" class="form-control @error('conditions_paiement') is-invalid @enderror" 
                                                   id="conditions_paiement" name="conditions_paiement" 
                                                   value="{{ old('conditions_paiement', $factureAchat->conditions_paiement) }}"
                                                   placeholder="Ex: Paiement à 30 jours">
                                            @error('conditions_paiement')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Informations bancaires -->
                            <div class="col-md-6">
                                <div class="card border-light">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Informations bancaires</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="banque_nom" class="form-label">Nom de la banque</label>
                                            <input type="text" class="form-control @error('banque_nom') is-invalid @enderror" 
                                                   id="banque_nom" name="banque_nom" 
                                                   value="{{ old('banque_nom', $factureAchat->banque_nom) }}"
                                                   placeholder="Ex: BSIC TOGO">
                                            @error('banque_nom')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label for="banque_code" class="form-label">Code banque</label>
                                                    <input type="text" class="form-control @error('banque_code') is-invalid @enderror" 
                                                           id="banque_code" name="banque_code" 
                                                           value="{{ old('banque_code', $factureAchat->banque_code) }}"
                                                           placeholder="Ex: TG133">
                                                    @error('banque_code')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label for="banque_swift" class="form-label">Code SWIFT</label>
                                                    <input type="text" class="form-control @error('banque_swift') is-invalid @enderror" 
                                                           id="banque_swift" name="banque_swift" 
                                                           value="{{ old('banque_swift', $factureAchat->banque_swift) }}"
                                                           placeholder="Ex: QRBTGTG">
                                                    @error('banque_swift')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="banque_guichet" class="form-label">Code guichet</label>
                                            <input type="text" class="form-control @error('banque_guichet') is-invalid @enderror" 
                                                   id="banque_guichet" name="banque_guichet" 
                                                   value="{{ old('banque_guichet', $factureAchat->banque_guichet) }}"
                                                   placeholder="Ex: 01001">
                                            @error('banque_guichet')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="banque_compte" class="form-label">Numéro de compte</label>
                                            <input type="text" class="form-control @error('banque_compte') is-invalid @enderror" 
                                                   id="banque_compte" name="banque_compte" 
                                                   value="{{ old('banque_compte', $factureAchat->banque_compte) }}"
                                                   placeholder="Ex: 78574400501">
                                            @error('banque_compte')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="banque_iban" class="form-label">Code IBAN</label>
                                            <input type="text" class="form-control @error('banque_iban') is-invalid @enderror" 
                                                   id="banque_iban" name="banque_iban" 
                                                   value="{{ old('banque_iban', $factureAchat->banque_iban) }}"
                                                   placeholder="Ex: TG53TG16010078574400500192">
                                            @error('banque_iban')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations en lecture seule -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card border-light">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Informations de la facture (lecture seule)</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <strong>N° Facture:</strong><br>
                                                <span class="text-primary">{{ $factureAchat->numero_facture }}</span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>N° Devis:</strong><br>
                                                <span class="badge bg-info">{{ $factureAchat->achat->numero }}</span>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>Client:</strong><br>
                                                {{ $factureAchat->client_nom }}
                                            </div>
                                            <div class="col-md-3">
                                                <strong>Montant TTC:</strong><br>
                                                <span class="text-success fw-bold">
                                                    {{ number_format($factureAchat->montant_ttc, 0, ',', ' ') }} {{ $factureAchat->devise }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('factures-achats.show', $factureAchat) }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Mettre à jour la facture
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