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
                                        <td><strong>Montant:</strong></td>
                                        <td><span class="fw-bold">{{ number_format($devis->montant, 0, ',', ' ') }} {{ $devis->devise }}</span></td>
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
                                </table>
                            </div>
                        </div>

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
