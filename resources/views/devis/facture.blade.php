<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $numeroFacture }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 20px; }
            .container { max-width: 100% !important; }
        }
        .facture-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header-section {
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .table-custom th {
            background: #0d6efd;
            color: white;
            border: none;
        }
        .total-section {
            background: #e9ecef;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .signature-section {
            margin-top: 40px;
        }
        .signature-line {
            border-top: 2px solid #333;
            width: 200px;
            margin-top: 50px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <!-- Boutons d'action (masqués à l'impression) -->
        <div class="row mb-4 no-print">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('vent-module') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour aux devis
                    </a>
                    <div>
                        <button onclick="window.print()" class="btn btn-primary me-2">
                            <i class="bi bi-printer"></i> Imprimer
                        </button>
                        <a href="{{ route('devis.edit', $devis->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Modifier le devis
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu de la facture -->
        <div class="facture-container">
            <!-- En-tête -->
            <div class="header-section">
                <div class="row">
                    <div class="col-6">
                        <h2 class="text-primary mb-2">
                            <i class="bi bi-building"></i> MARINE AGENCIE
                        </h2>
                        <p class="mb-1"><strong>Adresse:</strong> 123 Rue du Commerce, Dakar, Sénégal</p>
                        <p class="mb-1"><strong>Téléphone:</strong> +221 XX XXX XX XX</p>
                        <p class="mb-1"><strong>Email:</strong> contact@marineagencie.com</p>
                        <p class="mb-0"><strong>Site web:</strong> www.marineagencie.com</p>
                    </div>
                    <div class="col-6 text-end">
                        <h3 class="text-success mb-3">
                            <i class="bi bi-receipt"></i> FACTURE
                        </h3>
                        <div class="info-section">
                            <p class="mb-1"><strong>N° Facture:</strong> {{ $numeroFacture }}</p>
                            <p class="mb-1"><strong>Date de facturation:</strong> {{ $dateFacture }}</p>
                            <p class="mb-1"><strong>Devis N°:</strong> {{ $devis->numero }}</p>
                            <p class="mb-0"><strong>Date du devis:</strong> {{ \Carbon\Carbon::parse($devis->date)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations client et devis -->
            <div class="row mb-4">
                <div class="col-6">
                    <div class="info-section">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-person"></i> INFORMATIONS CLIENT
                        </h5>
                        <p class="mb-2"><strong>Nom:</strong> {{ $devis->client }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ $devis->email ?? 'Non renseigné' }}</p>
                        <p class="mb-0"><strong>Téléphone:</strong> {{ $devis->telephone ?? 'Non renseigné' }}</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="info-section">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-file-text"></i> INFORMATIONS DEVIS
                        </h5>
                        <p class="mb-2"><strong>Statut:</strong> 
                            <span class="badge bg-success">{{ $devis->statut }}</span>
                        </p>
                        <p class="mb-2"><strong>Date de création:</strong> {{ \Carbon\Carbon::parse($devis->created_at)->format('d/m/Y') }}</p>
                        <p class="mb-0"><strong>Date de validation:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Détails de la facture -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-custom">
                    <thead>
                        <tr>
                            <th width="60%">Description</th>
                            <th width="20%" class="text-center">Quantité</th>
                            <th width="20%" class="text-end">Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Montant du devis validé</strong><br>
                                <small class="text-muted">Devis N° {{ $devis->numero }} - {{ $devis->client }}</small>
                            </td>
                            <td class="text-center">1</td>
                            <td class="text-end">{{ number_format($devis->montant, 0, ',', ' ') }} {{ $devis->devise }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="total-section">
                <div class="row">
                    <div class="col-6">
                        <h6 class="text-primary mb-2">CONDITIONS DE PAIEMENT</h6>
                        <ul class="list-unstyled small">
                            <li><i class="bi bi-check-circle text-success"></i> Paiement à réception de facture</li>
                            <li><i class="bi bi-check-circle text-success"></i> Délai de paiement: 30 jours</li>
                            <li><i class="bi bi-exclamation-triangle text-warning"></i> Pénalités de 3% par mois en cas de retard</li>
                        </ul>
                    </div>
                    <div class="col-6 text-end">
                        <div class="border-top border-dark pt-3">
                            <h4 class="mb-2">
                                <strong>Total TTC: {{ number_format($devis->montant, 0, ',', ' ') }} {{ $devis->devise }}</strong>
                            </h4>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Signatures -->
            <div class="signature-section">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="signature-line mx-auto"></div>
                            <p class="mt-2 mb-0"><strong>Signature client</strong></p>
                            <small class="text-muted">Nom et cachet</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="signature-line mx-auto"></div>
                            <p class="mt-2 mb-0"><strong>Signature Marine Agencie</strong></p>
                            <small class="text-muted">Cachet et signature</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pied de page -->
            <div class="mt-5 pt-4 border-top">
                <div class="row">
                    <div class="col-12 text-center">
                        <p class="text-muted small mb-1">
                            <strong>MARINE AGENCIE</strong> - Votre partenaire de confiance
                        </p>
                        <p class="text-muted small mb-0">
                            Cette facture est générée automatiquement. Pour toute question, contactez-nous.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
