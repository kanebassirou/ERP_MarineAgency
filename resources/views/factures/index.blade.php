@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Statistiques -->
            @if(isset($stats))
            <div class="row mb-4">
                <div class="col-md-12">
                    <h5 class="mb-3">
                        <i class="bi bi-bar-chart me-2"></i>Tableau de Bord Facturation
                    </h5>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['total'] }}</h4>
                                    <small>Total Factures</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['brouillons'] }}</h4>
                                    <small>Brouillons</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['envoyees'] }}</h4>
                                    <small>Envoyées</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['payees'] }}</h4>
                                    <small>Payées</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['en_retard'] }}</h4>
                                    <small>En retard</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['pro_forma'] }}</h4>
                                    <small>Pro Forma</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Filtres par type -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="btn-group" role="group">
                        <a href="{{ route('factures.index') }}" class="btn btn-outline-primary {{ !request()->has('type') ? 'active' : '' }}">
                            <i class="bi bi-list"></i> Toutes
                        </a>
                        <a href="{{ route('factures.par-type', 'pro_forma') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-file-earmark"></i> Pro Forma
                        </a>
                        <a href="{{ route('factures.par-type', 'avec_tva') }}" class="btn btn-outline-success">
                            <i class="bi bi-receipt"></i> Avec TVA
                        </a>
                        <a href="{{ route('factures.par-type', 'sans_tva') }}" class="btn btn-outline-info">
                            <i class="bi bi-receipt-cutoff"></i> Sans TVA
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Liste des Factures
                    </h4>
                    <div class="btn-group">
                        <a href="{{ route('factures.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Nouvelle Facture
                        </a>
                        <a href="{{ route('vent-module') }}" class="btn btn-success">
                            <i class="bi bi-receipt"></i> Depuis Devis
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>N° Facture</th>
                                    <th>Type</th>
                                    <th>Client</th>
                                    <th>Source</th>
                                    <th>Montant HT</th>
                                    <th>TVA</th>
                                    <th>Montant TTC</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($factures as $facture)
                                    <tr>
                                        <td>
                                            <strong>{{ $facture->numero_facture }}</strong>
                                        </td>
                                        <td>
                                            @if($facture->type)
                                                @if($facture->type === 'Pro Forma')
                                                    <span class="badge bg-warning">{{ $facture->type }}</span>
                                                @elseif($facture->type === 'Avec TVA')
                                                    <span class="badge bg-success">{{ $facture->type }}</span>
                                                @elseif($facture->type === 'Sans TVA')
                                                    <span class="badge bg-info">{{ $facture->type }}</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ $facture->type }}</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">Standard</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $facture->client ?? $facture->fournisseur->nom ?? 'N/A' }}
                                        </td>
                                        <td>
                                            @if($facture->devis)
                                                <a href="{{ route('devis.show', $facture->devis) }}" class="text-decoration-none">
                                                    <i class="bi bi-file-text"></i> {{ $facture->devis->numero }}
                                                </a>
                                            @elseif($facture->achat)
                                                <i class="bi bi-cart"></i> {{ $facture->achat->numero_demande }}
                                            @else
                                                <span class="text-muted">Manuel</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($facture->montant_ht, 0, ',', ' ') }} FCFA</td>
                                        <td>{{ $facture->tva_taux ?? $facture->tva ?? 0 }}%</td>
                                        <td>{{ number_format($facture->montant_ttc, 0, ',', ' ') }} FCFA</td>
                                        <td>
                                            {{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : 'N/A' }}
                                        </td>
                                        <td>
                                            @php
                                                $statut = $facture->statut_facture ?? $facture->statut_paiement ?? 'Non défini';
                                            @endphp
                                            @if($statut === 'Payée' || $statut === 'Payé')
                                                <span class="badge bg-success">{{ $statut }}</span>
                                            @elseif($statut === 'Envoyée')
                                                <span class="badge bg-info">{{ $statut }}</span>
                                            @elseif($statut === 'En retard')
                                                <span class="badge bg-danger">{{ $statut }}</span>
                                            @elseif($statut === 'Brouillon')
                                                <span class="badge bg-warning">{{ $statut }}</span>
                                            @elseif($statut === 'Annulée')
                                                <span class="badge bg-secondary">{{ $statut }}</span>
                                            @else
                                                <span class="badge bg-warning">{{ $statut }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('factures.show', $facture) }}" class="btn btn-sm btn-outline-primary" title="Voir">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('factures.edit', $facture) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="{{ route('factures.telecharger', $facture) }}" class="btn btn-sm btn-outline-info" title="Télécharger">
                                                    <i class="bi bi-download"></i>
                                                </a>

                                                <!-- Boutons d'action rapide selon le statut et le type -->
                                                @php
                                                    $statut = $facture->statut_facture ?? $facture->statut_paiement ?? 'Brouillon';
                                                    $isProForma = ($facture->type === 'Pro Forma' || $facture->type === 'pro_forma');
                                                @endphp

                                                @if($isProForma)
                                                    @if($statut === 'Brouillon')
                                                        <button type="button" class="btn btn-sm btn-success"
                                                                onclick="changerStatutRapide({{ $facture->id }}, 'Envoyée')"
                                                                title="Marquer comme envoyée">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                    @endif

                                                    @if($statut === 'Envoyée')
                                                        <button type="button" class="btn btn-sm btn-warning"
                                                                onclick="changerStatutRapide({{ $facture->id }}, 'Brouillon')"
                                                                title="Remettre en brouillon pour modification">
                                                            <i class="bi bi-arrow-counterclockwise"></i>
                                                        </button>
                                                    @endif
                                                @else
                                                    @if(in_array($statut, ['Brouillon', 'Prête']))
                                                        <button type="button" class="btn btn-sm btn-success"
                                                                onclick="changerStatutRapide({{ $facture->id }}, 'Envoyée')"
                                                                title="Marquer comme envoyée">
                                                            <i class="bi bi-send"></i>
                                                        </button>
                                                    @endif

                                                    @if($statut === 'Envoyée')
                                                        <button type="button" class="btn btn-sm btn-primary"
                                                                onclick="changerStatutRapide({{ $facture->id }}, 'Payée')"
                                                                title="Marquer comme payée">
                                                            <i class="bi bi-check-circle"></i>
                                                        </button>
                                                    @endif
                                                @endif

                                                <!-- Bouton de suppression pour toutes les factures -->
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="confirmerSuppression({{ $facture->id }}, '{{ $facture->numero_facture }}')"
                                                        title="Supprimer cette facture">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">Aucune facture trouvée</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center">
                        {{ $factures->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour les actions rapides sur les factures -->
<script>
// Fonction pour changer rapidement le statut d'une facture
function changerStatutRapide(factureId, nouveauStatut) {
    if (confirm(`Êtes-vous sûr de vouloir marquer cette facture comme "${nouveauStatut}" ?`)) {
        // Créer un formulaire dynamique pour soumettre la requête
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/factures/${factureId}/changer-statut`;

        // Token CSRF
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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

        // Soumettre le formulaire
        document.body.appendChild(form);
        form.submit();
    }
}

// Fonction pour confirmer la suppression d'une facture
function confirmerSuppression(factureId, numeroFacture) {
    if (confirm(`⚠️ ATTENTION ⚠️\n\nÊtes-vous sûr de vouloir supprimer définitivement la facture "${numeroFacture}" ?\n\nCette action est irréversible !`)) {
        // Créer un formulaire pour la suppression
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/factures/${factureId}`;

        // Token CSRF
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        form.appendChild(csrfInput);

        // Méthode DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);

        // Soumettre le formulaire
        document.body.appendChild(form);
        form.submit();
    }
}

// Animation pour les boutons d'action rapide
document.addEventListener('DOMContentLoaded', function() {
    // Ajouter des tooltips améliorés
    const actionButtons = document.querySelectorAll('.btn-group .btn');
    actionButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.2s ease';
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>

@endsection
