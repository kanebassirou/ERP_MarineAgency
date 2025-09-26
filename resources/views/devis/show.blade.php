<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Devis - {{ $devis->numero }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-eye me-2"></i>
                            Détails du Devis {{ $devis->numero }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Informations Client -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-person me-2"></i>Informations Client
                                </h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Type:</strong></td>
                                        <td>{{ ucfirst($devis->particulier_entreprise ?? 'particulier') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nom:</strong></td>
                                        <td>{{ $devis->client }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $devis->email ?? 'Non renseigné' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Téléphone:</strong></td>
                                        <td>{{ $devis->telephone ?? 'Non renseigné' }}</td>
                                    </tr>
                                    @if(isset($devis->particulier_entreprise) && $devis->particulier_entreprise === 'entreprise')
                                        <tr>
                                            <td><strong>Site entreprise:</strong></td>
                                            <td>{{ $devis->entreprise_site_url ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Référence entreprise:</strong></td>
                                            <td>{{ $devis->entreprise_reference ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Numéro TVA:</strong></td>
                                            <td>{{ $devis->entreprise_numero_tva ?? 'Non renseigné' }}</td>
                                        </tr>
                                    @elseif(isset($devis->particulier_entreprise) && $devis->particulier_entreprise === 'navire')
                                        <tr>
                                            <td><strong>Nom du navire:</strong></td>
                                            <td>{{ $devis->navire_nom ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Numéro IMO:</strong></td>
                                            <td>{{ $devis->navire_imo ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Commandant:</strong></td>
                                            <td>{{ $devis->navire_commandant ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email (navire):</strong></td>
                                            <td>{{ $devis->navire_email ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Contact navire:</strong></td>
                                            <td>{{ $devis->navire_contact ?? 'Non renseigné' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Agence (S/C):</strong></td>
                                            <td>{{ $devis->navire_agence_sc ?? 'Non renseigné' }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>

                            <!-- Informations Devis -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-primary mb-3">
                                    <i class="bi bi-file-text me-2"></i>Informations Devis
                                </h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>N° Devis:</strong></td>
                                        <td>{{ $devis->numero }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Date de validité:</strong></td>
                                        <td>{{ date('d/m/Y', strtotime($devis->date)) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Montant (HT):</strong></td>
                                        <td><span class="fw-bold">{{ number_format($devis->montant, 2, ',', ' ') }} {{ $devis->devise }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>TVA (taux):</strong></td>
                                        <td>{{ isset($devis->tva_taux) ? number_format($devis->tva_taux, 2) . '%' : '0%' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Montant TVA:</strong></td>
                                        <td>{{ isset($devis->tva_montant) ? number_format($devis->tva_montant, 2, ',', ' ') . ' ' . $devis->devise : '0 ' . $devis->devise }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Montant (TTC):</strong></td>
                                        <td><span class="fw-bold">{{ isset($devis->montant_ttc) ? number_format($devis->montant_ttc, 2, ',', ' ') : number_format($devis->montant + ($devis->tva_montant ?? 0), 2, ',', ' ') }} {{ $devis->devise }}</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Statut:</strong></td>
                                        <td>
                                            @if($devis->statut === 'En attente')
                                                <span class="badge bg-warning text-dark">{{ $devis->statut }}</span>
                                            @elseif($devis->statut === 'Validé')
                                                <span class="badge bg-success">{{ $devis->statut }}</span>
                                            @elseif($devis->statut === 'Refusé')
                                                <span class="badge bg-danger">{{ $devis->statut }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $devis->statut ?? 'En attente' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Créé le:</strong></td>
                                        <td>{{ $devis->created_at->format('d/m/Y à H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Modifié le:</strong></td>
                                        <td>{{ $devis->updated_at->format('d/m/Y à H:i') }}</td>
                                    </tr>
                                    @if($devis->description)
                                        <tr>
                                            <td><strong>Description:</strong></td>
                                            <td>{{ $devis->description }}</td>
                                        </tr>
                                    @endif
                                    @if($devis->notes)
                                        <tr>
                                            <td><strong>Notes:</strong></td>
                                            <td>{{ $devis->notes }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>

                        <!-- Services associés -->
                        <hr>
                        <h5>Services / Produits</h5>
                        @if($devis->services && $devis->services->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Service</th>
                                            <th class="text-end">Qté</th>
                                            <th class="text-end">Prix unitaire</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $sum = 0; @endphp
                                        @foreach($devis->services as $s)
                                            @php
                                                $q = $s->pivot->quantite ?? 1;
                                                $p = $s->pivot->prix ?? ($s->prix_unitaire ?? 0);
                                                $line = $q * $p;
                                                $sum += $line;
                                            @endphp
                                            <tr>
                                                <td>{{ $s->produit_service ?? $s->nom ?? 'Service' }}</td>
                                                <td class="text-end">{{ $q }}</td>
                                                <td class="text-end">{{ number_format($p, 2, ',', ' ') }} {{ $devis->devise }}</td>
                                                <td class="text-end">{{ number_format($line, 2, ',', ' ') }} {{ $devis->devise }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Sous-total</th>
                                            <th class="text-end">{{ number_format($sum, 2, ',', ' ') }} {{ $devis->devise }}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-light">Aucun service lié à ce devis.</div>
                        @endif

                        <!-- Actions -->
                        <div class="text-center mt-4">
                            <a href="{{ route('vent-module') }}" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <a href="{{ route('devis.edit', $devis) }}" class="btn btn-warning me-2">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>

                            {{-- Nouveau: Boutons de facturation --}}
                            @if($devis->statut === 'accepte' && !$devis->facture_id)
                                <div class="btn-group me-2" role="group">
                                    <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="bi bi-receipt"></i> Créer Facture
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <form action="{{ route('factures.creer-depuis-devis', $devis) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="bi bi-receipt-cutoff"></i>
                                                    Facture {{ $devis->avecTva() ? 'avec TVA' : 'sans TVA' }}
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('factures.creer-pro-forma', $devis) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="bi bi-file-earmark-text"></i> Facture Pro Forma
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endif

                            @if($devis->facture_id)
                                <a href="{{ route('factures.show', $devis->facture_id) }}" class="btn btn-info me-2">
                                    <i class="bi bi-receipt"></i> Voir Facture
                                </a>
                            @endif

                            <form action="{{ route('devis.destroy', $devis) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
