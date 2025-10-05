<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { margin-bottom: 10px; }
        .title { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px 6px; }
        th { background: #f2f2f2; }
        .text-end { text-align: right; }
        .muted { color: #666; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        @if($start && $end)
            <div class="title">Journal des transferts — Période du {{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}</div>
        @else
            <div class="title">Journal des transferts — {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</div>
        @endif
        <div class="muted">Généré le {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Catégorie</th>
                <th>Type</th>
                <th class="text-end">Montant</th>
                <th class="text-end">Commission</th>
                <th>Numéro</th>
                <th class="text-end">Solde</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transferts as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->date->format('d/m/Y') }}</td>
                    <td>{{ strtoupper($item->categorie) }}</td>
                    <td style="text-transform: capitalize;">{{ $item->type }}</td>
                    <td class="text-end">{{ number_format($item->montant, 0, ',', ' ') }}</td>
                    <td class="text-end">{{ number_format($item->commission, 0, ',', ' ') }}</td>
                    <td>{{ $item->numero }}</td>
                    <td class="text-end">{{ $item->solde !== null ? number_format($item->solde, 0, ',', ' ') : '-' }}</td>
                    <td>{{ $item->notes }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total Montant</th>
                <th class="text-end">{{ number_format($totalMontant, 0, ',', ' ') }}</th>
                <th class="text-end">{{ number_format($totalCommission, 0, ',', ' ') }}</th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
    </table>

    <br/>
    <table>
        <thead>
            <tr>
                <th>Type</th>
                <th class="text-end">Total Montant</th>
                <th class="text-end">Total Commissions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Envoies</td>
                <td class="text-end">{{ number_format($stats['envoie']->total_montant ?? 0, 0, ',', ' ') }}</td>
                <td class="text-end">{{ number_format($stats['envoie']->total_commission ?? 0, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Retraits</td>
                <td class="text-end">{{ number_format($stats['retrait']->total_montant ?? 0, 0, ',', ' ') }}</td>
                <td class="text-end">{{ number_format($stats['retrait']->total_commission ?? 0, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Apports</td>
                <td class="text-end">{{ number_format($stats['apport']->total_montant ?? 0, 0, ',', ' ') }}</td>
                <td class="text-end">{{ number_format($stats['apport']->total_commission ?? 0, 0, ',', ' ') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
