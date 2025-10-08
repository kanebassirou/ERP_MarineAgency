<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $facture->numero_facture }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        @page {
            size: A4 portrait;
            margin: 15mm 12mm 18mm 12mm; /* marges harmonisées pour éviter rognage */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: #1a202c;
            background: #ffffff;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Professional Header */
        .invoice-header {
            background: #ffffff;
            border-bottom: 3px solid #2563eb;
            padding: 2rem 0;
            margin-bottom: 2.5rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            max-width: 100%;
            gap: 1.5rem;
        }

        .company-section {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            flex: 1;
        }

        .company-logo {
            width: 100px;
            height: 100px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            padding: 5px;
        }

        .company-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 4px;
        }

        .company-logo-placeholder {
            color: #94a3b8;
            font-size: 0.75rem;
            text-align: center;
            line-height: 1.2;
            padding: 0.5rem;
        }

        .company-info h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.3rem;
            letter-spacing: -0.025em;
        }

        .company-tagline {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .company-details {
            font-size: 0.8rem;
            line-height: 1.6;
            color: #475569;
        }

        .company-details div {
            margin-bottom: 0.2rem;
        }

        .invoice-meta {
            text-align: right;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            min-width: 300px;
        }

        .invoice-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .invoice-number {
            font-size: 1rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 1rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
        }

        .status-brouillon { background: #fef3c7; color: #92400e; border: 1px solid #f59e0b; }
        .status-envoyee { background: #dbeafe; color: #1d4ed8; border: 1px solid #3b82f6; }
        .status-payee { background: #dcfce7; color: #166534; border: 1px solid #22c55e; }
        .status-retard { background: #fecaca; color: #991b1b; border: 1px solid #ef4444; }
        .status-annulee { background: #f3f4f6; color: #374151; border: 1px solid #6b7280; }

        .dates-info {
            font-size: 0.8rem;
            line-height: 1.8;
            color: #475569;
        }

        .dates-info strong {
            color: #1a202c;
        }

        /* Professional Client Cards */
        .billing-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .info-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .card-icon {
            width: 24px;
            height: 24px;
            background: #2563eb;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .card-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .client-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 0.8rem;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .info-label {
            font-weight: 500;
            color: #6b7280;
            min-width: 80px;
        }

        .info-value {
            color: #374151;
            font-weight: 400;
        }

        /* Professional Table */
        .items-section {
            margin-bottom: 2.5rem;
        }

        .items-container {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* stabilité largeurs pour impression */
            word-wrap: break-word;
        }

        .items-table thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        .items-table th {
            padding: 0.7rem 0.6rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.75rem;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .items-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .items-table tbody tr:last-child {
            border-bottom: none;
        }

        .items-table td {
            padding: 0.65rem 0.6rem;
            vertical-align: top;
            font-size: 0.78rem;
            line-height: 1.35;
        }

        .item-ref {
            background: #f1f5f9;
            color: #475569;
            padding: 0.3rem 0.6rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid #e2e8f0;
        }

        .item-description {
            font-weight: 500;
            color: #1a202c;
            margin-bottom: 0.3rem;
            line-height: 1.4;
        }

        .item-details {
            font-size: 0.8rem;
            color: #64748b;
            font-style: italic;
        }

        .amount {
            font-weight: 600;
            color: #1a202c;
        }

        /* Professional Totals */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 2.5rem;
        }

        .totals-container {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0;
            min-width: 360px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            page-break-inside: avoid;
        }

        .totals-header {
            background: #f8fafc;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }

        .totals-body {
            padding: 1.5rem;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .totals-row:last-child {
            border-bottom: none;
            border-top: 2px solid #e2e8f0;
            margin-top: 0.5rem;
            padding-top: 1rem;
            font-weight: 600;
            font-size: 1.05rem;
        }

        .totals-label {
            font-weight: 500;
            color: #475569;
        }

        .totals-row:last-child .totals-label {
            color: #1a202c;
            font-weight: 700;
        }

        .totals-amount {
            font-weight: 600;
            color: #1a202c;
        }

        .totals-row:last-child .totals-amount {
            color: #2563eb;
            font-weight: 700;
        }

        /* Professional Footer */
        .footer-section {
            margin-top: 3rem;
        }

        .notes-container {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2563eb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .section-icon {
            width: 20px;
            height: 20px;
            background: #2563eb;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .payment-terms {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .terms-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .terms-item {
            font-size: 0.85rem;
            line-height: 1.6;
        }

        .terms-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.3rem;
        }

        .terms-value {
            color: #64748b;
        }

        .legal-footer {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            margin-top: 2rem;
        }

        .legal-notice {
            font-size: 0.75rem;
            color: #6b7280;
            line-height: 1.5;
        }

        .company-signature {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            font-weight: 600;
            color: #374151;
            font-size: 0.8rem;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid #f1f5f9;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.8rem;
            border: 2px solid transparent;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: #ffffff;
            color: #374151;
            border-color: #d1d5db;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }

        /* Utilities */
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-medium { font-weight: 500; }
        .font-semibold { font-weight: 600; }
        .font-bold { font-weight: 700; }

        /* Print Styles */
        @media print {
            body {
                margin: 0;
                font-size: 11px;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
            .invoice-header { border-bottom: 2px solid #2563eb; padding: 1.2rem 0 1.4rem 0; }
            .company-logo { width: 85px; height: 85px; }
            .company-info h1 { font-size: 1.45rem; }
            .invoice-meta { padding: 1rem 1.1rem; min-width: 280px; }
            .billing-section { grid-template-columns: 1fr 1fr; gap: 1.2rem; }
            .info-card { padding: 1rem 1.1rem; page-break-inside: avoid; }
            .items-section { margin-bottom: 1.4rem; }
            .items-table th, .items-table td { font-size: 0.72rem; }
            .items-table th:nth-child(1) { width: 7%; }
            .items-table th:nth-child(2) { width: 47%; }
            .items-table th:nth-child(3) { width: 9%; }
            .items-table th:nth-child(4) { width: 18%; }
            .items-table th:nth-child(5) { width: 19%; }
            /* Ajuster pour que la somme + padding n'excède pas 100% */
            .totals-section { margin-bottom: 1.2rem; }
            .totals-container { min-width: 340px; }
            .totals-row { padding: 0.55rem 0; }
            .totals-row:last-child { font-size: 0.95rem; }
            .notes-container, .payment-terms, .legal-footer { page-break-inside: avoid; }
            .action-buttons { display: none !important; }
            /* Neutraliser certains effets pouvant causer des décalages */
            .items-container, .info-card, .totals-container, .notes-container, .payment-terms, .legal-footer { box-shadow: none !important; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 2rem;
            }

            .company-section {
                flex-direction: column;
                text-align: center;
            }

            .invoice-meta {
                text-align: left;
                min-width: auto;
            }

            .billing-section {
                grid-template-columns: 1fr;
            }

            .items-table {
                font-size: 0.75rem;
            }

            .totals-container {
                min-width: auto;
                width: 100%;
            }

            .terms-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- En-tête professionnel -->
    <header class="invoice-header">
        <div class="header-content">
            <div class="company-section">
                <div class="company-logo">
                    <img src="{{ asset('images/logoMarineAgence.jpg') }}" alt="Marine Intelligence & Trade Logo">
                </div>

                <div class="company-info">
                    <h1>MARINE INTELLIGENCE</h1>
                    <div class="company-tagline">Excellence Maritime • Expertise • Inspection</div>
                    <div class="company-details">
                        <div><strong>Adresse:</strong> Port Area - face Direction Général du Port</div>
                        <div><strong>BP:</strong> 9081, Lomé, TOGO</div>
                        <div><strong>Téléphone:</strong> (228) 22277777 / 90878797</div>
                        <div><strong>Email:</strong> infos@marine-intelligency.com</div>
                        <div><strong>Site web:</strong> www.marine-intelligency.com</div>
                        <div><strong>NIF:</strong> 1001722163</div>
                    </div>
                </div>
            </div>

            <div class="invoice-meta">
                <div class="invoice-title">Facture</div>
                <div class="invoice-number">N° {{ $facture->numero_facture }}</div>

                @if($facture->type || $facture->statut_facture || $facture->statut_paiement)
                    <div class="status-badge status-{{ strtolower(str_replace([' ', 'é', 'è'], ['', 'e', 'e'], $facture->statut_facture ?? $facture->statut_paiement ?? 'brouillon')) }}">
                        {{ $facture->type ?? $facture->statut_facture ?? $facture->statut_paiement ?? 'Brouillon' }}
                    </div>
                @endif

                <div class="dates-info">
                    <div><strong>Date d'émission:</strong><br>{{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : date('d/m/Y') }}</div>
                    <div style="margin-top: 0.8rem;"><strong>Date d'échéance:</strong><br>{{ $facture->date_echeance ? \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') : 'À définir' }}</div>
                    @if($facture->devis)
                        <div style="margin-top: 0.8rem;"><strong>Devis réf:</strong> {{ $facture->devis->numero }}</div>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- Informations de facturation -->
    <section class="billing-section">
        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">📋</div>
                <div class="card-title">Informations Client</div>
            </div>
            <div class="client-name">{{ $facture->client ?? ($facture->devis ? $facture->devis->client : 'Client non renseigné') }}</div>

            @if($facture->devis && $facture->devis->email)
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $facture->devis->email }}</span>
                </div>
            @endif

            @if($facture->devis && $facture->devis->telephone)
                <div class="info-row">
                    <span class="info-label">Téléphone:</span>
                    <span class="info-value">{{ $facture->devis->telephone }}</span>
                </div>
            @endif

            @if($facture->adresse_client)
                <div class="info-row">
                    <span class="info-label">Adresse:</span>
                    <span class="info-value">{{ $facture->adresse_client }}</span>
                </div>
            @endif
        </div>

        <div class="info-card">
            <div class="card-header">
                <div class="card-icon">💳</div>
                <div class="card-title">Modalités de Paiement</div>
            </div>

            <div class="info-row">
                <span class="info-label">Mode:</span>
                <span class="info-value">Virement bancaire</span>
            </div>

            <div class="info-row">
                <span class="info-label">Délai:</span>
                <span class="info-value">{{ $facture->type === 'Pro Forma' ? '15 jours' : '30 jours' }} nets</span>
            </div>

            <div class="info-row">
                <span class="info-label">Banque:</span>
                <span class="info-value">BSIC</span>
            </div>

            <div class="info-row">
                <span class="info-label">N° Compte:</span>
                <span class="info-value">00100061307</span>
            </div>

            <div class="info-row">
                <span class="info-label">IBAN:</span>
                <span class="info-value">TG13TG1330100100010006130760</span>
            </div>

            <div class="info-row">
                <span class="info-label">SWIFT:</span>
                <span class="info-value">BSAHTGTG</span>
            </div>
        </div>
    </section>

    <!-- Prestations facturées -->
    <section class="items-section">
        <div class="items-container">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width:7%;">Réf.</th>
                        <th style="width:48%;">Description des services</th>
                        <th style="width:9%;" class="text-center">Qté</th>
                        <th style="width:18%;" class="text-right">Prix unitaire HT</th>
                        <th style="width:18%;" class="text-right">Total HT</th>
                    </tr>
                </thead>
                <tbody>
                    @if($facture->devis && $facture->devis->description)
                        <tr>
                            <td class="text-center">
                                <span class="item-ref">001</span>
                            </td>
                            <td>
                                <div class="item-description">{{ $facture->devis->description ?? 'Services Maritime Intelligence' }}</div>
                                @if($facture->description && $facture->description !== $facture->devis->description)
                                    <div class="item-details">{{ $facture->description }}</div>
                                @endif
                            </td>
                            <td class="text-center font-semibold">1</td>
                            <td class="text-right amount">{{ number_format($facture->montant_ht, 0, ',', ' ') }} XOF</td>
                            <td class="text-right amount font-bold">{{ number_format($facture->montant_ht, 0, ',', ' ') }} XOF</td>
                        </tr>
                    @else
                        <tr>
                            <td class="text-center">
                                <span class="item-ref">001</span>
                            </td>
                            <td>
                                <div class="item-description">{{ $facture->description ?? 'Prestations de services maritimes' }}</div>
                            </td>
                            <td class="text-center font-semibold">1</td>
                            <td class="text-right amount">{{ number_format($facture->montant_ht, 0, ',', ' ') }} XOF</td>
                            <td class="text-right amount font-bold">{{ number_format($facture->montant_ht, 0, ',', ' ') }} XOF</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>

    <!-- Récapitulatif des montants -->
    <section class="totals-section">
        <div class="totals-container">
            <div class="totals-header">Récapitulatif des montants</div>
            <div class="totals-body">
                <div class="totals-row">
                    <span class="totals-label">Sous-total HT</span>
                    <span class="totals-amount">{{ number_format($facture->montant_ht, 0, ',', ' ') }} XOF</span>
                </div>

                @php
                    $tva_taux = $facture->tva_taux ?? $facture->tva ?? 18;
                    $tva_montant = $facture->tva_montant ?? ($facture->montant_ht * $tva_taux / 100);
                @endphp

                <div class="totals-row">
                    <span class="totals-label">TVA ({{ number_format($tva_taux, 0) }}%)</span>
                    <span class="totals-amount">{{ number_format($tva_montant, 0, ',', ' ') }} XOF</span>
                </div>

                <div class="totals-row">
                    <span class="totals-label">MONTANT TOTAL TTC</span>
                    <span class="totals-amount">{{ number_format($facture->montant_ttc ?? ($facture->montant_ht + $tva_montant), 0, ',', ' ') }} XOF</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Informations complémentaires -->
    <footer class="footer-section">
        @if($facture->notes)
            <div class="notes-container">
                <div class="section-title">
                    <div class="section-icon">📝</div>
                    Notes et observations
                </div>
                <p>{{ $facture->notes }}</p>
            </div>
        @endif

        <div class="payment-terms">
            <div class="section-title">
                <div class="section-icon">⚖️</div>
                Conditions générales de paiement
            </div>

            <div class="terms-grid">
                <div class="terms-item">
                    <div class="terms-label">Modalités</div>
                    <div class="terms-value">
                        @if($facture->type === 'Pro Forma')
                            Facture Pro Forma fournie à titre informatif. Valable 15 jours à compter de la date d'émission.
                        @else
                            Paiement par virement bancaire dans les {{ $facture->delai_paiement ?? '30' }} jours suivant la facturation.
                        @endif
                    </div>
                </div>

                <div class="terms-item">
                    <div class="terms-label">Pénalités de retard</div>
                    <div class="terms-value">
                        @if($facture->type !== 'Pro Forma')
                            Taux légal majoré + 40€ de frais de recouvrement en cas de retard.
                        @else
                            Non applicable pour une facture Pro Forma.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="legal-footer">
            <div class="legal-notice">
                <div><strong>MARINE INTELLIGENCE</strong> - Société de Services Maritime</div>
                <div>Expertise Marine • Inspection • Contrôle • Organisme de Sécurité Reconnu</div>
                <div>NIF: 1001722163 | www.marine-intelligency.com</div>
                @if($tva_taux > 0)
                    <div>TVA applicable selon la législation togolaise en vigueur</div>
                @else
                    <div>TVA non applicable selon l'art. 293 B du CGI</div>
                @endif
            </div>

            <div class="company-signature">
                Date et signature avec cachet de l'entreprise
            </div>
        </div>
    </footer>

    <!-- Actions -->
    <div class="action-buttons no-print">
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ Imprimer
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            ✖️ Fermer
        </button>
    </div>
</body>
</html>
