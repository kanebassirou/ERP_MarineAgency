@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>
                        Facture {{ $facture->numero_facture }}
                        @if($facture->type)
                            <span class="badge bg-info ms-2">{{ $facture->type }}</span>
                        @endif
                    </h4>

                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-gear"></i> Actions
                        </button>
                        <ul class="dropdown-menu">
                            @if($facture->statut_facture === 'Brouillon')
                                <li>
                                    <a href="{{ route('factures.edit', $facture) }}" class="dropdown-item">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#statutModal">
                                    <i class="bi bi-arrow-repeat"></i> Changer statut
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#emailModal">
                                    <i class="bi bi-envelope"></i> Envoyer par email
                                </button>
                            </li>
                            <li>
                                <a href="{{ route('factures.telecharger', $facture) }}" class="dropdown-item" target="_blank">
                                    <i class="bi bi-download"></i> Télécharger PDF
                                </a>
                            </li>
                            @if(!$facture->isAvoir() && in_array($facture->statut_facture, ['Payee', 'Partiellement Payee']))
                            <li>
                                <a href="{{ route('factures.creer-avoir', $facture) }}" class="dropdown-item">
                                    <i class="bi bi-cash-coin"></i> Créer un avoir
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Informations Facture -->
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-info-circle me-2"></i>Informations Facture
                            </h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Numéro:</strong></td>
                                    <td>{{ $facture->numero_facture }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Type:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $facture->type === 'Pro Forma' ? 'warning' : ($facture->type === 'Avec TVA' ? 'success' : 'secondary') }}">
                                            {{ $facture->type ?? 'Standard' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td>{{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : 'Non définie' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Échéance:</strong></td>
                                    <td>{{ $facture->date_echeance ? \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') : 'Non définie' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $facture->statut_facture === 'Payee' ? 'success' : ($facture->statut_facture === 'Envoyee' ? 'info' : 'warning') }}">
                                            {{ $facture->statut_facture ?? $facture->statut_paiement ?? 'Non défini' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Informations Client -->
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-person me-2"></i>Informations Client
                            </h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Client:</strong></td>
                                    <td>{{ $facture->client ?? ($facture->devis ? $facture->devis->client : 'Non renseigné') }}</td>
                                </tr>
                                @if($facture->devis)
                                <tr>
                                    <td><strong>Devis associé:</strong></td>
                                    <td>
                                        <a href="{{ route('devis.show', $facture->devis) }}" class="text-decoration-none">
                                            {{ $facture->devis->numero }}
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Montants et Paiements -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-calculator me-2"></i>Détail des Montants et Paiements
                            </h6>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Montant HT</h6>
                                            <h4 class="text-primary">{{ number_format($facture->montant_ht, 2, ',', ' ') }} FCFA</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">TVA ({{ $facture->tva_taux ?? $facture->tva ?? 0 }}%)</h6>
                                            <h4 class="text-warning">{{ number_format($facture->tva_montant ?? ($facture->montant_ht * ($facture->tva ?? 0) / 100), 2, ',', ' ') }} FCFA</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Pourboires</h6>
                                            <h4 class="text-success">{{ number_format($facture->pourboires()->sum('montant'), 2, ',', ' ') }} FCFA</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Montant TTC</h6>
                                            <h4 class="text-success">{{ number_format($facture->montant_ttc, 2, ',', ' ') }} FCFA</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Montant Payé</h6>
                                            <h4 class="text-info">{{ number_format($facture->montant_paye ?? 0, 2, ',', ' ') }} FCFA</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Solde Restant</h6>
                                            <h4 class="text-{{ ($facture->solde_restant ?? $facture->montant_ttc) > 0 ? 'danger' : 'success' }}">
                                                {{ number_format($facture->solde_restant ?? $facture->montant_ttc, 2, ',', ' ') }} FCFA
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6 class="card-title">Actions</h6>
                                            @if(($facture->solde_restant ?? $facture->montant_ttc) > 0 && !in_array($facture->statut_facture, ['Payee', 'Annulee']))
                                                <button type="button" class="btn btn-sm btn-success mb-1" data-bs-toggle="modal" data-bs-target="#paiementModal">
                                                    <i class="bi bi-cash"></i> Paiement
                                                </button>
                                                <br>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-success mb-1" data-bs-toggle="modal" data-bs-target="#pourboireModal">
                                                <i class="bi bi-cash-stack"></i> Ajouter pourboire
                                            </button>
                                            <br>
                                            <button type="button" class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#statutModal">
                                                <i class="bi bi-arrow-repeat"></i> Changer statut
                                            </button>
                                            <br>
                                            <a href="{{ route('factures.historique', $facture) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-clock-history"></i> Historique
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Workflow de statuts -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-arrow-repeat me-2"></i>Workflow des statuts
                            </h6>
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="fw-bold">Statut actuel :</span>
                                            <span class="badge bg-{{ $facture->statut_facture == 'Payee' ? 'success' : ($facture->statut_facture == 'En retard' ? 'danger' : ($facture->statut_facture == 'Partiellement Payee' ? 'warning' : 'info')) }} fs-6">
                                                {{ $facture->statut_facture ?? 'Brouillon' }}
                                            </span>
                                            @if($facture->due_date && $facture->due_date->isPast() && !in_array($facture->statut_facture, ['Payee', 'Annulee']))
                                                <small class="text-danger ms-2">
                                                    <i class="bi bi-exclamation-triangle"></i> Échéance dépassée ({{ $facture->due_date->format('d/m/Y') }})
                                                </small>
                                            @endif
                                        </div>
                                        <div>
                                            @if(!empty($facture->getStatutsPossibles()))
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                                        <i class="bi bi-arrow-right"></i> Actions rapides
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        @foreach($facture->getStatutsPossibles() as $statut)
                                                            <li>
                                                                <button type="button" class="dropdown-item" onclick="changerStatutRapide('{{ $statut }}')">
                                                                    <i class="bi bi-circle-fill text-{{ $statut == 'Payee' ? 'success' : ($statut == 'En retard' ? 'danger' : 'info') }}"></i>
                                                                    Marquer comme {{ $statut }}
                                                                </button>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @else
                                                <!-- Boutons de fallback si aucune transition détectée -->
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="changerStatutRapide('Envoyee')">
                                                        <i class="bi bi-send"></i> Envoyer
                                                    </button>
                                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="changerStatutRapide('Payee')">
                                                        <i class="bi bi-check-circle"></i> Marquer Payee
                                                    </button>
                                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="changerStatutRapide('En retard')">
                                                        <i class="bi bi-clock"></i> En retard
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="changerStatutRapide('Annulee')">
                                                        <i class="bi bi-x-circle"></i> Annuler
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description et Notes -->
                    @if($facture->description || $facture->notes)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            @if($facture->description)
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-file-text me-2"></i>Description
                            </h6>
                            <div class="alert alert-light">
                                {{ $facture->description }}
                            </div>
                            @endif

                            @if($facture->notes)
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-sticky me-2"></i>Notes
                            </h6>
                            <div class="alert alert-info">
                                {{ $facture->notes }}
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Pourboires liés -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6 class="fw-bold text-primary mb-3">
                                <i class="bi bi-cash-stack me-2"></i>Pourboires de cette facture
                            </h6>
                            <div class="card">
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Intitulé</th>
                                                <th>Bénéficiaire</th>
                                                <th>Type</th>
                                                <th>Valeur</th>
                                                <th>Montant</th>
                                                <th>Catégorie</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($facture->pourboires as $p)
                                                <tr>
                                                    <td>{{ $p->id }}</td>
                                                    <td>{{ $p->intitule }}</td>
                                                    <td>{{ $p->personne }}</td>
                                                    <td>{{ $p->type }}</td>
                                                    <td>{{ $p->valeur }}</td>
                                                    <td>{{ number_format($p->montant,2,',',' ') }} {{ $p->devise }}</td>
                                                    <td>{{ $p->categorie }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">Aucun pourboire</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons de navigation -->
                    <div class="text-center mt-4">
                        <a href="{{ route('factures.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Retour à la liste
                        </a>
                        @if($facture->devis)
                            <a href="{{ route('devis.show', $facture->devis) }}" class="btn btn-info">
                                <i class="bi bi-file-text"></i> Voir le devis
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour enregistrer un paiement -->
<div class="modal fade" id="paiementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Enregistrer un paiement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('factures.enregistrer-paiement', $facture) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="montant" class="form-label">Montant du paiement</label>
                        <div class="input-group">
                            <input type="number" name="montant" id="montant" class="form-control"
                                   min="0.01" step="0.01" max="{{ $facture->solde_restant ?? $facture->montant_ttc }}"
                                   value="{{ $facture->solde_restant ?? $facture->montant_ttc }}" required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                        <small class="form-text text-muted">
                            Solde restant : {{ number_format($facture->solde_restant ?? $facture->montant_ttc, 2, ',', ' ') }} FCFA
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="methode_paiement" class="form-label">Méthode de paiement</label>
                        <select name="methode_paiement" id="methode_paiement" class="form-select" required>
                            <option value="Virement">Virement bancaire</option>
                            <option value="Chèque">Chèque</option>
                            <option value="Espèces">Espèces</option>
                            <option value="Carte bancaire">Carte bancaire</option>
                            <option value="Prélèvement">Prélèvement automatique</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="commentaire_paiement" class="form-label">Commentaire (optionnel)</label>
                        <textarea name="commentaire" id="commentaire_paiement" class="form-control" rows="3"
                                  placeholder="Numéro de transaction, référence, etc."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Enregistrer le paiement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal pour ajouter un pourboire lié à la facture -->
<div class="modal fade" id="pourboireModal" tabindex="-1" aria-labelledby="pourboireModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('pourboires.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="facture_id" value="{{ $facture->id }}">
            <div class="modal-header">
                <h5 class="modal-title" id="pourboireModalLabel">Nouveau pourboire</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Intitulé</label>
                    <input name="intitule" class="form-control" placeholder="Ex: Service rapide">
                </div>
                <div class="mb-2">
                    <label class="form-label">Bénéficiaire</label>
                    <input name="personne" class="form-control" placeholder="Nom de la personne">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label">Type</label>
                        <select id="pbType" name="type" class="form-select">
                            <option value="fixed">Montant fixe</option>
                            <option value="percent">Pourcentage (%)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Valeur</label>
                        <input id="pbValeur" name="valeur" type="number" step="0.01" min="0" class="form-control" placeholder="5000 ou 10">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label">Catégorie</label>
                        <input name="categorie" class="form-control" placeholder="Service, Livraison...">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Devise</label>
                        <input name="devise" class="form-control" value="FCFA">
                    </div>
                </div>
                <div class="mt-2">
                    <small class="text-muted" id="pbPreview">Aperçu: facture {{ number_format($facture->montant_ttc ?? $facture->montant ?? 0,2,',',' ') }} — pourboire 0 — total inchangé</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
    </div>

<!-- Modal pour changer le statut -->
<div class="modal fade" id="statutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Changer le statut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('factures.changer-statut', $facture) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="statut" class="form-label">Nouveau statut</label>
                        <select name="statut" id="statut" class="form-select" required>
                            @if(!empty($facture->getStatutsPossibles()))
                                @foreach($facture->getStatutsPossibles() as $statut)
                                    <option value="{{ $statut }}">{{ $statut }}</option>
                                @endforeach
                            @else
                                <!-- Mode fallback : afficher tous les statuts sauf le statut actuel -->
                                @foreach(['Brouillon','Envoyee','Payee','Partiellement Payee','En retard','Annulee'] as $statut)
                                    @if($statut !== ($facture->statut_facture ?? 'Brouillon'))
                                        <option value="{{ $statut }}">{{ $statut }}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                        <small class="form-text text-muted">
                            Statut actuel : {{ $facture->statut_facture ?? 'Brouillon' }}
                            @if(empty($facture->getStatutsPossibles()))
                                <br><span class="text-warning">⚠️ Mode libre : toutes les transitions sont autorisées</span>
                            @endif
                        </small>
                    </div>
                    <div class="mb-3">
                        <label for="commentaire_statut" class="form-label">Commentaire (optionnel)</label>
                        <textarea name="commentaire" id="commentaire_statut" class="form-control" rows="3"
                                  placeholder="Raison du changement de statut..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        Changer le statut
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal pour envoyer par email -->
<div class="modal fade" id="emailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Envoyer par email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('factures.envoyer-email', $facture) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse email</label>
                        <input type="email" name="email" id="email" class="form-control"
                               value="{{ $facture->devis->email ?? '' }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Fonction pour changer rapidement le statut
function changerStatutRapide(nouveauStatut) {
    if (confirm(`Êtes-vous sûr de vouloir marquer cette facture comme "${nouveauStatut}" ?`)) {
        // Créer un formulaire dynamique
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("factures.changer-statut", $facture) }}';

        // Token CSRF
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);

        // Méthode PATCH
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);

        // Nouveau statut
        const statutInput = document.createElement('input');
        statutInput.type = 'hidden';
        statutInput.name = 'statut';
        statutInput.value = nouveauStatut;
        form.appendChild(statutInput);

        // Commentaire automatique
        const commentaireInput = document.createElement('input');
        commentaireInput.type = 'hidden';
        commentaireInput.name = 'commentaire';
        commentaireInput.value = `Changement rapide vers "${nouveauStatut}" depuis l'interface`;
        form.appendChild(commentaireInput);

        // Soumettre le formulaire
        document.body.appendChild(form);
        form.submit();
    }
}

// Validation du formulaire de paiement
document.addEventListener('DOMContentLoaded', function() {
    const montantInput = document.getElementById('montant');
    const soldeRestant = {{ $facture->solde_restant ?? $facture->montant_ttc }};

    if (montantInput) {
        montantInput.addEventListener('input', function() {
            const montant = parseFloat(this.value);
            if (montant > soldeRestant) {
                this.setCustomValidity('Le montant ne peut pas dépasser le solde restant');
            } else if (montant <= 0) {
                this.setCustomValidity('Le montant doit être positif');
            } else {
                this.setCustomValidity('');
            }
        });
    }
});

// Aperçu du pourboire dans le modal
document.addEventListener('DOMContentLoaded', function() {
    const base = parseFloat(@json($facture->montant_ttc ?? $facture->montant ?? 0));
    const typeEl = document.getElementById('pbType');
    const valEl = document.getElementById('pbValeur');
    const prev = document.getElementById('pbPreview');
    if (!typeEl || !valEl || !prev) return;
    function update() {
        const t = typeEl.value; const v = parseFloat(valEl.value)||0;
        const tip = t==='percent' ? base*(v/100) : v;
        const total = base + tip;
        prev.textContent = `Aperçu: facture ${base.toFixed(2)} — pourboire ${tip.toFixed(2)} — total ${total.toFixed(2)}`;
    }
    typeEl.addEventListener('change', update);
    valEl.addEventListener('input', update);
});
</script>
@endsection
