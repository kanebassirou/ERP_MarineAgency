<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Ventes</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            line-height: 1.5;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            background-color: #f0f0f0;
            padding: 5px 10px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .stats-card {
            display: inline-block;
            width: 45%;
            margin-right: 5%;
            margin-bottom: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .stats-card:nth-child(even) {
            margin-right: 0;
        }
        .stats-card h3 {
            margin: 0 0 5px 0;
            font-size: 14px;
            color: #666;
        }
        .stats-card p {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Rapport de Ventes</h1>
            <p>{{ $periodeLabel }}</p>
            <p>Généré le: {{ $dateGeneration }}</p>
        </div>

        <div class="section">
            <div class="section-title">STATISTIQUES GÉNÉRALES</div>
            
            <div class="stats-card">
                <h3>Nombre total de devis</h3>
                <p>{{ $data['stats']['totalDevis'] }}</p>
            </div>
            
            <div class="stats-card">
                <h3>Devis validés</h3>
                <p>{{ $data['stats']['devisValides'] }}</p>
            </div>
            
            <div class="stats-card">
                <h3>Chiffre d'affaires</h3>
                <p>{{ number_format($data['stats']['chiffreAffaires'], 0, ',', ' ') }} FCFA</p>
            </div>
            
            <div class="stats-card">
                <h3>Taux de conversion</h3>
                <p>{{ $data['stats']['tauxConversion'] }}%</p>
            </div>
            
            <div class="stats-card">
                <h3>Montant total des devis</h3>
                <p>{{ number_format($data['stats']['devisMontantTotal'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
            
            <div class="stats-card">
                <h3>Nombre d'avoirs</h3>
                <p>{{ $data['stats']['totalAvoirs'] ?? 0 }}</p>
            </div>
            
            <div class="stats-card">
                <h3>Montant des avoirs</h3>
                <p>{{ number_format($data['stats']['totalAvoirsMontant'] ?? 0, 0, ',', ' ') }} FCFA</p>
            </div>
            
            <div class="stats-card">
                <h3>Services (Catalogue/Vendus)</h3>
                <p>{{ $data['stats']['servicesCatalogue'] ?? 0 }} / {{ $data['stats']['servicesVendus'] ?? 0 }}</p>
            </div>
        </div>

        <div class="section">
            <div class="section-title">ÉVOLUTION DES VENTES</div>
            <table>
                <thead>
                    <tr>
                        <th>Mois</th>
                        <th>Montant (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['evolutionVentes'] as $item)
                    <tr>
                        <td>{{ $item['nom_mois'] }}</td>
                        <td>{{ number_format($item['montant'], 0, ',', ' ') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section">
            <div class="section-title">TOP 10 CLIENTS</div>
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Nombre de Devis</th>
                        <th>Montant Total (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($data['topClients']) && count($data['topClients']) > 0)
                        @foreach($data['topClients'] as $client)
                        <tr>
                            <td>{{ $client->client }}</td>
                            <td>{{ $client->nombre_devis }}</td>
                            <td>{{ number_format($client->total, 0, ',', ' ') }}</td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" style="text-align: center;">Aucune donnée disponible</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="section">
            <div class="section-title">RÉPARTITION PAR SERVICE</div>
            <table>
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Nombre de Ventes</th>
                        <th>Montant Total (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($data['repartitionServices']) && count($data['repartitionServices']) > 0)
                        @foreach($data['repartitionServices'] as $service)
                        <tr>
                            <td>{{ $service->nom }}</td>
                            <td>{{ $service->nombre }}</td>
                            <td>{{ number_format($service->total, 0, ',', ' ') }}</td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" style="text-align: center;">Aucune donnée disponible</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="footer">
            <p>Marine Intelligence Gestion - {{ $dateGeneration }}</p>
        </div>
    </div>
</body>
</html>
