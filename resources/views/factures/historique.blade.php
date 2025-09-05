@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Historique de la facture {{ $facture->numero_facture }}</h4>
                    <a href="{{ route('factures.show', $facture) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la facture
                    </a>
                </div>

                <div class="card-body">
                    <!-- Informations de la facture -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><strong>Client :</strong> {{ $facture->client }}</h6>
                            <p><strong>Montant TTC :</strong> {{ number_format($facture->montant_ttc, 2) }} FCFA</p>
                            <p><strong>Montant payé :</strong> {{ number_format($facture->montant_paye, 2) }} FCFA</p>
                            <p><strong>Solde restant :</strong> {{ number_format($facture->solde_restant, 2) }} FCFA</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Statut actuel :</strong>
                                <span class="badge badge-{{ $facture->statut_facture == 'Payée' ? 'success' : ($facture->statut_facture == 'En retard' ? 'danger' : 'info') }}">
                                    {{ $facture->statut_facture }}
                                </span>
                            </p>
                            <p><strong>Date d'échéance :</strong> {{ $facture->due_date ? $facture->due_date->format('d/m/Y') : 'Non définie' }}</p>
                        </div>
                    </div>

                    <!-- Historique des changements -->
                    <h5>Historique des changements</h5>
                    @if($historique->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Statut précédent</th>
                                        <th>Nouveau statut</th>
                                        <th>Utilisateur</th>
                                        <th>Paiement</th>
                                        <th>Commentaire</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($historique as $entry)
                                        <tr>
                                            <td>{{ $entry->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($entry->statut_precedent)
                                                    <span class="badge badge-secondary">{{ $entry->statut_precedent }}</span>
                                                @else
                                                    <em class="text-muted">Création</em>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $entry->statut_nouveau == 'Payée' ? 'success' : ($entry->statut_nouveau == 'En retard' ? 'danger' : 'info') }}">
                                                    {{ $entry->statut_nouveau }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($entry->user)
                                                    {{ $entry->user->name }}
                                                @else
                                                    <em class="text-muted">Système</em>
                                                @endif
                                            </td>
                                            <td>
                                                @if($entry->montant_paiement)
                                                    <strong>{{ number_format($entry->montant_paiement, 2) }} FCFA</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $entry->methode_paiement }}</small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($entry->commentaire)
                                                    {{ $entry->commentaire }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Aucun historique disponible pour cette facture.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
