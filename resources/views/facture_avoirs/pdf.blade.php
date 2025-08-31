<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avoir {{ $avoir->numero_avoir }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 10px; }
            .container { max-width: 100% !important; margin: 0; }
        }
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            font-size: 11px;
            color: #333;
        }
        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            border: 1px solid #000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        /* Header */
        .header-section {
            border-bottom: 1px solid #000;
        }
        .header-top {
            background: #c00;
            color: white;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo-company {
            display: flex;
            align-items: center;
        }
        .logo-anchor {
            width: 50px;
            height: 50px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text y="50" x="50" text-anchor="middle" dy="0.35em" fill="%23fff" font-size="30">⚓</text></svg>');
            background-size: contain;
            margin-right: 10px;
        }
        .company-title {
            font-weight: bold;
            font-size: 14px;
            line-height: 1.2;
        }
        .invoice-title-section {
            text-align: right;
            color: white;
        }
        .invoice-number {
            font-size: 12px;
            font-weight: bold;
        }
        .services-banner {
            background: #c00;
            color: white;
            text-align: center;
            padding: 8px;
            font-weight: bold;
            font-size: 12px;
            letter-spacing: 1px;
        }
        .contact-info {
            background: #ff9999;
            padding: 8px 15px;
            font-size: 10px;
            color: black;
        }
        /* Client et Avoir */
        .client-section {
            border-bottom: 1px solid #000;
            padding: 0;
        }
        .client-info-row {
            display: flex;
            background: #fff0f0;
        }
        .client-left, .client-right {
            flex: 1;
            padding: 12px;
            border-right: 1px solid #000;
        }
        .client-right {
            border-right: none;
        }
        .field-row {
            margin-bottom: 6px;
            display: flex;
        }
        .field-label {
            font-weight: bold;
            width: 100px;
            display: inline-block;
        }
        /* Table Facture Associée */
        .facture-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            border-bottom: 1px solid #000;
        }
        .facture-table th {
            background: #ffe6e6;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }
        .facture-table td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 11px;
            text-align: center;
        }
        /* Motif */
        .motif-section {
            padding: 15px;
            background: #fff0f0;
            border-bottom: 1px solid #000;
            font-size: 11px;
        }
        /* Montant */
        .amount-section {
            border-bottom: 1px solid #000;
            padding: 15px;
        }
        .amount-table {
            float: right;
            width: 35%;
            border-collapse: collapse;
        }
        .amount-table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }
        .total-label {
            background: #f0f0f0;
            font-weight: bold;
            text-align: center;
            width: 50%;
        }
        .total-value {
            text-align: right;
            width: 50%;
        }
        .final-total-row {
            background: #ffff00;
            font-weight: bold;
        }
        .negative-amount {
            color: #c00;
            font-weight: bold;
        }
        /* Montant en lettres */
        .amount-words {
            background: #ffff00;
            padding: 10px 15px;
            font-weight: bold;
            text-align: left;
            border-bottom: 1px solid #000;
        }
        /* Footer */
        .footer-section {
            padding: 15px;
        }
        .bank-highlight {
            background: #ffff00;
            padding: 6px;
            margin: 10px 0;
            font-weight: bold;
        }
        .bank-details {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        .bank-left {
            flex: 1;
            font-size: 10px;
        }
        .bank-right {
            width: 200px;
            text-align: center;
        }
        .signature-stamps {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        .stamp {
            width: 80px;
            height: 80px;
            border: 2px solid #c00;
            border-radius: 50%;
            margin: 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            text-align: center;
            color: #c00;
            font-weight: bold;
        }
        .signature-text {
            margin-top: 15px;
            font-weight: bold;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
@php
    // Fonction pour convertir les nombres en lettres (français)
    if (!function_exists('nombreEnLettresFR')) {
        function _fr_chunk_to_words(int $n): string {
            $units = [0 => 'zéro', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize'];
            if ($n < 17) return $units[$n];
            $tens = [2 => 'vingt', 3 => 'trente', 4 => 'quarante', 5 => 'cinquante', 6 => 'soixante', 8 => 'quatre-vingt'];
            if ($n < 20) return 'dix-' . $units[$n - 10];
            if ($n < 70) {
                $d = intdiv($n, 10);
                $r = $n % 10;
                $word = $tens[$d] ?? '';
                if ($r === 1 && ($d >= 2 && $d <= 5)) return $word . '-et-un';
                return $word . ($r ? '-' . $units[$r] : '');
            }
            if ($n < 80) {
                $r = $n - 60;
                return 'soixante-' . ($r === 11 ? 'et-onze' : _fr_chunk_to_words($r));
            }
            if ($n < 100) {
                $r = $n - 80;
                $base = 'quatre-vingt';
                if ($r === 0) return $base . 's';
                return $base . '-' . _fr_chunk_to_words($r);
            }
            if ($n < 200) return 'cent' . ($n % 100 ? ' ' . _fr_chunk_to_words($n % 100) : '');
            if ($n < 1000) {
                $c = intdiv($n, 100);
                $r = $n % 100;
                return _fr_chunk_to_words($c) . ' cent' . ($c > 1 && $r === 0 ? 's' : '') . ($r ? ' ' . _fr_chunk_to_words($r) : '');
            }
            return (string)$n;
        }
        function nombreEnLettresFR(int $n): string {
            if ($n === 0) return 'zéro';
            $parts = [];
            $scales = [1000000000 => 'milliard', 1000000 => 'million', 1000 => 'mille'];
            foreach ($scales as $value => $name) {
                if ($n >= $value) {
                    $q = intdiv($n, $value);
                    $n = $n % $value;
                    $label = $name . ($q > 1 && $value >= 1000000 ? 's' : '');
                    if ($value === 1000 && $q === 1) $parts[] = 'mille';
                    else $parts[] = _fr_chunk_to_words($q) . ' ' . $label;
                }
            }
            if ($n > 0) $parts[] = _fr_chunk_to_words($n);
            return implode(' ', $parts);
        }
    }
@endphp

<div class="row mb-4 no-print">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <a href="{{ route('facture_avoirs.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour aux avoirs</a>
        <div>
            <button onclick="window.print()" class="btn btn-primary me-2"><i class="bi bi-printer"></i> Imprimer</button>
            <a href="{{ route('facture_avoirs.edit', $avoir->id) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Modifier l'avoir</a>
        </div>
    </div>
</div>

<div class="invoice-container">
    <!-- Header Section -->
    <div class="header-section">
        <div class="header-top">
            <div class="logo-company">
                <div class="logo-anchor"></div>
                <div class="company-title">Marine<br>Intelligency<br>& Trade</div>
            </div>
            <div class="invoice-title-section">
                <div style="font-size: 18px; font-weight: bold;">AVOIR</div>
                <div class="invoice-number"><strong>N° Avoir</strong> : {{ $avoir->numero_avoir }}</div>
            </div>
        </div>
        <div class="services-banner">
            EXPERTISE - CONTROL - INSPECTION<br>
            - Recognized Security Organism -<br>
            Marine Policy & Governance Consultancy
        </div>
        <div class="contact-info">
            Port Area – facing Port the Office of Lomé Office<br>
            Lomé, 09 Po Box: 9081 Phone: (228) 9056-0797 / 9087 – 8797 email: infos@marine-intelligency.com; www.marine-intelligency.com
        </div>
    </div>

    <!-- Informations Client et Avoir -->
    <div class="client-section">
        <div class="client-info-row">
            <div class="client-left">
                <h6 class="fw-bold text-primary mb-3 m-4"><i class="bi bi-person me-2"></i>Informations Client</h6>
                <div class="field-row m-4"><span class="field-label">Nom:</span> {{ $avoir->facture && $avoir->facture->client ? $avoir->facture->client : 'Non renseigné' }}</div>
                <div class="field-row m-4"><span class="field-label">Email:</span> {{ $avoir->facture && $avoir->facture->email ? $avoir->facture->email : 'Non renseigné' }}</div>
                <div class="field-row m-4"><span class="field-label">Téléphone:</span> {{ $avoir->facture && $avoir->facture->telephone ? $avoir->facture->telephone : 'Non renseigné' }}</div>
            </div>
            <div class="client-right">
                <h6 class="fw-bold text-primary mb-3 m-4"><i class="bi bi-file-text me-2"></i>Informations Avoir</h6>
                <div class="field-row m-4"><span class="field-label">N° Avoir:</span> {{ $avoir->numero_avoir }}</div>
                <div class="field-row m-4"><span class="field-label">Date:</span> {{ date('d/m/Y', strtotime($avoir->date_avoir)) }}</div>
                <div class="field-row m-4"><span class="field-label">Créé par:</span> {{ $avoir->user->name ?? 'Non renseigné' }}</div>
            </div>
        </div>
    </div>

    <!-- Facture Associée -->
    @if($avoir->facture)
    <div class="facture-table">
        <table class="facture-table">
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

    <!-- Motif de l'avoir -->
    <div class="motif-section">
        <div><strong>Motif de l'avoir:</strong></div>
        <div>{{ $avoir->motif }}</div>
    </div>

    <!-- Montant de l'avoir -->
    <div class="amount-section clearfix">
        <div class="empty-space" style="height: 50px; border-right: 1px solid #000; width: 65%; float: left;"></div>
        <table class="amount-table">
            <tr class="final-total-row">
                <td class="total-label">Montant de l'avoir</td>
                <td class="total-value negative-amount">-{{ number_format($avoir->montant, 2, ',', ' ') }} FCFA</td>
            </tr>
        </table>
    </div>

    <!-- Montant en lettres -->
    <div class="amount-words">
        <strong>Montant de l'avoir:</strong> {{ strtoupper(nombreEnLettresFR((int)round($avoir->montant))) }} ( {{ number_format($avoir->montant, 0, ',', ' ') }} ) Francs CFA
    </div>

    <!-- Footer avec informations bancaires -->
    <div class="footer-section">
        <div><strong>Nota:</strong></div>
        <div>Cet avoir annule partiellement ou totalement la facture référencée ci-dessus.</div>
        {{-- <div>3.- NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102</div>
        <div class="bank-highlight">VEUILLEZ PAYER PAR VIREMENT BANCAIRE SUR LE COMPTE:</div>
        <div class="bank-details"> --}}
            <div class="bank-left">
                {{-- <div><strong>BANK NAME:</strong> BSIC TOGO</div>
                <div><strong>CODE BANK:</strong> TG133</div>
                <div><strong>SWIFT code:</strong> QRBTGTG</div>
                <div><strong>Code Guichet:</strong> 01001</div>
                <div><strong>Bank Account Num:</strong> 78574400501 &nbsp;&nbsp;&nbsp; <strong>RIB:</strong> 60</div>
                <div><strong>Code IBAN:</strong> TG53TG1160100707857440050192</div> --}}
            </div>
            <div class="bank-right">
                <div class="signature-stamps">
                    {{-- <div class="stamp">Marine<br>Intelligency<br>& Trade<br>Sarl<br>Satisfy<br>Dignify<br>Prosper</div>
                    <div class="stamp">Marine<br>Intelligency<br>& Trade<br>Sarl<br>Satisfy<br>Dignify<br>Prosper</div> --}}
                </div>
                <div class="signature-text">
                    {{-- <strong>Dr. Cdt Tchaa PADASSE</strong><br> --}}
                    <small>Date, Signature et Cachet</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" style="background: #c00; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
        Imprimer l'Avoir
    </button>
</div>
</body>
</html>
