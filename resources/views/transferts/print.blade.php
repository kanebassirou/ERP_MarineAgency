<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal des transferts - {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
        body { font-size: 12px; }
        .table-sm td, .table-sm th { padding: .25rem .5rem; }
    </style>
</head>
<body class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            @if(($start ?? null) && ($end ?? null))
                Journal des transferts du {{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}
            @else
                Journal des transferts du {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
            @endif
        </h4>
        <div class="no-print">
            <button class="btn btn-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
        </div>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light">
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
                    <td class="text-uppercase">{{ $item->categorie }}</td>
                    <td class="text-capitalize">{{ $item->type }}</td>
                    <td class="text-end">{{ number_format($item->montant, 0, ',', ' ') }} FCFA</td>
                    <td class="text-end">{{ number_format($item->commission, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $item->numero }}</td>
                    <td class="text-end">{{ $item->solde !== null ? number_format($item->solde, 0, ',', ' ') . ' FCFA' : '-' }}</td>
                    <td>{{ $item->notes }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total Montant</th>
                <th class="text-end">{{ number_format($totalMontant, 0, ',', ' ') }} FCFA</th>
                <th class="text-end">{{ number_format($totalCommission, 0, ',', ' ') }} FCFA</th>
                <th colspan="3"></th>
            </tr>
            <tr>
                <th colspan="8">Totaux par type</th>
            </tr>
            <tr>
                <td colspan="8">
                    <div class="row">
                        <div class="col">Envoies: <strong>{{ number_format($stats['envoie']->total_montant ?? 0, 0, ',', ' ') }} FCFA</strong></div>
                        <div class="col">Retraits: <strong>{{ number_format($stats['retrait']->total_montant ?? 0, 0, ',', ' ') }} FCFA</strong></div>
                        <div class="col">Apports: <strong>{{ number_format($stats['apport']->total_montant ?? 0, 0, ',', ' ') }} FCFA</strong></div>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
