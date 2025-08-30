<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avoir - {{ $avoir->numero_avoir }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            font-size: 14px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            max-width: 200px;
            height: auto;
        }
        .document-title {
            font-size: 24px;
            font-weight: bold;
            color: #c00;
            margin: 20px 0;
            text-align: center;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section h3 {
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-box {
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        .info-box h4 {
            margin-top: 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .amount-section {
            margin-top: 30px;
            text-align: right;
        }
        .amount-table {
            width: 350px;
            margin-left: auto;
        }
        .amount-table td {
            padding: 5px 10px;
        }
        .amount-table .total {
            font-weight: bold;
            font-size: 16px;
            color: #c00;
        }
        .footer {
            margin-top: 50px;
            font-size: 12px;
            text-align: center;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .negative-amount {
            color: #c00;
        }
        .motif-section {
            margin: 30px 0;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
            border-left: 4px solid #c00;
        }
    </style>
</head>
<body>
    <div class="header">
        <!-- Logo de l'entreprise -->
        <img src="{{ asset('images/logo.png') }}" alt="Logo de l'entreprise">
        <h1>Marine Intelligence</h1>
        <p>123 Rue de la Marine, 75000 Paris<br>Tél: +33 1 23 45 67 89<br>Email: contact@marineintelligence.com</p>
    </div>

    <div class="document-title">
        AVOIR N° {{ $avoir->numero_avoir }}
    </div>

    <div class="info-grid">
        <div class="info-box">
            <h4>Informations de l'avoir</h4>
            <p>
                <strong>Numéro:</strong> {{ $avoir->numero_avoir }}<br>
                <strong>Date:</strong> {{ date('d/m/Y', strtotime($avoir->date_avoir)) }}<br>
                <strong>Créé par:</strong> {{ $avoir->user->name }}
            </p>
        </div>

        <div class="info-box">
            <h4>Client</h4>
            <p>
                @if($avoir->facture && $avoir->facture->client)
                <strong>{{ $avoir->facture->client->nom }}</strong><br>
                {{ $avoir->facture->client->adresse }}<br>
                {{ $avoir->facture->client->telephone }}<br>
                {{ $avoir->facture->client->email }}
                @else
                Information client non disponible
                @endif
            </p>
        </div>
    </div>

    @if($avoir->facture)
    <div class="info-section">
        <h3>Facture associée</h3>
        <table>
            <thead>
                <tr>
                    <th>Numéro de facture</th>
                    <th>Date</th>
                    <th>Montant initial</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $avoir->facture->numero_facture }}</td>
                    <td>{{ date('d/m/Y', strtotime($avoir->facture->date_facture)) }}</td>
                    <td>{{ number_format($avoir->facture->montant_ttc, 2, ',', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>
    </div>
    @endif

    <div class="motif-section">
        <h3>Motif de l'avoir</h3>
        <p>{{ $avoir->motif }}</p>
    </div>

    <div class="amount-section">
        <table class="amount-table">
            <tr>
                <td><strong>Montant de l'avoir:</strong></td>
                <td class="negative-amount">-{{ number_format($avoir->montant, 2, ',', ' ') }} FCFA</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Cet avoir annule partiellement ou totalement la facture référencée ci-dessus.</p>
        <p>Marine Intelligence - SIRET: 123 456 789 00010 - TVA: FR12 123 456 789</p>
    </div>
</body>
</html>
