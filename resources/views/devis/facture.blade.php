<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Proformat {{ $devis->numero }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 10px; }
            .container { max-width: 100% !important; margin: 0; }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
            font-size: 11px;
        }
        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            border: 1px solid #000;
        }
        /* Header avec logo et titre */
        .header-section { border-bottom: 1px solid #000; }
        .header-top {
            background: #20b2aa;
            color: white;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo-company { display: flex; align-items: center; }
    .logo-img { height: 55px; width: auto; margin-right: 10px; }
        .company-title { font-weight: bold; font-size: 14px; }
        .invoice-title-section { text-align: right; color: white; }
        .invoice-number { font-size: 12px; font-weight: bold; }
        .services-banner {
            background: #20b2aa;
            color: white;
            text-align: center;
            padding: 10px 12px;
            font-weight: bold;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .contact-info {
            background: #fff;
            padding: 10px 15px;
            font-size: 10px;
            color: #2c3e50;
            border: 1px solid #000;
            border-top: none;
        }
        /* Section client */
        .client-section { border-bottom: 1px solid #000; padding: 0; }
        .client-info-row { display: flex; background: #f0f8ff; }
        .client-left, .client-right { flex: 1; padding: 12px; border-right: 1px solid #000; }
        .client-right { border-right: none; }
    .field-row { margin-bottom: 6px; display: flex; }
    .field-label { font-weight: bold; width: 100px; display: inline-block; color: #34495e; font-size: 10px; }
    .field-row span:last-child { flex: 1; font-size: 10px; line-height: 1.4; }
        /* Table de commande */
        .order-table { border-bottom: 1px solid #000; }
        .order-header { background: #e6e6fa; border-bottom: 1px solid #000; }
        .order-row { display: flex; font-size: 10px; }
        .order-cell { padding: 6px; border-right: 1px solid #000; text-align: center; font-weight: bold; }
        .order-cell:last-child { border-right: none; }
        .date-cell { width: 15%; }
        .req-cell { width: 18%; }
        .exec-cell { width: 15%; }
        .ship-cell { width: 15%; }
        .terms-cell { width: 12%; }
        .currency-cell { width: 25%; }
        /* Table des services */
        .services-table { width: 100%; border-collapse: collapse; border-bottom: 1px solid #000; }
        .services-table th {
            background: #e6e6fa;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }
        .services-table td { border: 1px solid #000; padding: 8px; font-size: 11px; }
        .service-desc { text-align: left; padding-left: 10px; }
        .service-amount { text-align: right; padding-right: 10px; }
        /* Section totaux */
        .totals-section { border-bottom: 1px solid #000; }
        .empty-space { height: 100px; border-right: 1px solid #000; width: 65%; float: left; }
        .totals-table { float: right; width: 35%; border-collapse: collapse; }
        .totals-table td { border: 1px solid #000; padding: 6px; font-size: 11px; }
        .total-label { background: #f0f0f0; font-weight: bold; text-align: center; width: 50%; }
        .total-value { text-align: right; width: 25%; }
        .total-percent { text-align: center; width: 25%; }
        .final-total-row { background: #ffff00; font-weight: bold; }
        /* Montant en lettres */
        .amount-words { background: #ffff00; padding: 10px 15px; font-weight: bold; text-align: left; border-bottom: 1px solid #000; }
        /* Notes et informations bancaires */
        .notes-section { padding: 15px; }
        .bank-highlight { background: #ffff00; padding: 6px; margin: 10px 0; font-weight: bold; }
        .bank-details { display: flex; justify-content: space-between; margin-top: 15px; }
        .bank-left { flex: 1; font-size: 10px; }
        .bank-right { width: 200px; text-align: center; }
        .signature-stamps { display: flex; justify-content: center; margin: 20px 0; }
        .stamp {
            width: 80px;
            height: 80px;
            border: 2px solid #20b2aa;
            border-radius: 50%;
            margin: 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            text-align: center;
            color: #20b2aa;
            font-weight: bold;
        }
        .signature-text { margin-top: 15px; font-weight: bold; }
        .clearfix::after { content: ""; display: table; clear: both; }
    </style>
</head>
<body>
@php
    // Calculs pour multiples services
    $sousTotal = 0;
    $totalRemise = 0;
    $totalTVA = 0;
    $ligne = 1;
    $tvaPct = 0; // Taux TVA par défaut, ajustez si nécessaire (ex: depuis le modèle)
    if ($devis->services && $devis->services->count() > 0) {
        foreach ($devis->services as $service) {
            $qte = (int)($service->pivot->quantite ?? 1);
            $pu = (float)($service->pivot->prix ?? ($service->prix_unitaire ?? 0));
            $remisePct = (float)($service->pivot->remise ?? 0); // Assumer remise par service si disponible
            $totalHT = $qte * $pu;
            $montantRemise = $totalHT * ($remisePct / 100);
            $sousTotal += $totalHT;
            $totalRemise += $montantRemise;
        }
        $montantTVA = ($sousTotal - $totalRemise) * ($tvaPct / 100); // Utiliser tvaPct global ou par service
        $totalTTC = $sousTotal - $totalRemise + $montantTVA;
    } else {
        $montantTVA = $totalTTC = 0;
        $montantRemise = $sousTotal = 0;
    }

    // Fonction pour convertir les nombres en lettres (français) - inchangée
    if (!function_exists('nombreEnLettresFR')) {
        function _fr_chunk_to_words(int $n): string {
            $units=[0=>'zéro','un','deux','trois','quatre','cinq','six','sept','huit','neuf','dix','onze','douze','treize','quatorze','quinze','seize'];
            if($n<17) return $units[$n];
            $tens=[2=>'vingt',3=>'trente',4=>'quarante',5=>'cinquante',6=>'soixante',8=>'quatre-vingt'];
            if($n<20) return 'dix-'.$units[$n-10];
            if($n<70){ $d=intdiv($n,10); $r=$n%10; $word=$tens[$d]??''; if($r===1 && ($d>=2 && $d<=5)) return $word.'-et-un'; return $word.($r?'-'.$units[$r]:''); }
            if($n<80){ $r=$n-60; return 'soixante-'.($r===11?'et-onze':_fr_chunk_to_words($r)); }
            if($n<100){ $r=$n-80; $base='quatre-vingt'; if($r===0) return $base.'s'; return $base.'-'._fr_chunk_to_words($r); }
            if($n<200) return 'cent'.($n%100?' '._fr_chunk_to_words($n%100):'');
            if($n<1000){ $c=intdiv($n,100); $r=$n%100; return _fr_chunk_to_words($c).' cent'.($c>1&&$r===0?'s':'').($r?' '._fr_chunk_to_words($r):''); }
            return (string)$n;
        }
        function nombreEnLettresFR(int $n): string {
            if($n===0) return 'zéro';
            $parts=[];
            $scales=[1000000000=>'milliard',1000000=>'million',1000=>'mille'];
            foreach($scales as $value=>$name){ if($n>=$value){ $q=intdiv($n,$value); $n=$n%$value; $label=$name.($q>1&&$value>=1000000?'s':''); if($value===1000 && $q===1) $parts[]='mille'; else $parts[]=_fr_chunk_to_words($q).' '.$label; } }
            if($n>0) $parts[]=_fr_chunk_to_words($n);
            return implode(' ',$parts);
        }
    }
@endphp

<div class="row mb-4 no-print">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <a href="{{ route('vent-module') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour aux devis</a>
        <div>
            <button onclick="window.print()" class="btn btn-primary me-2"><i class="bi bi-printer"></i> Imprimer</button>
            <a href="{{ route('devis.edit', $devis->id) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Modifier le devis</a>
        </div>
    </div>
</div>

<div class="invoice-container">
    <!-- Header Section -->
    <div class="header-section">
        <div class="header-top">
            <div class="logo-company">
                <img src="{{ asset('images/logoMarineAgence.jpg') }}" alt="Marine Intelligency & Trade" class="logo-img">
                <div class="company-title">Marine<br>Intelligency<br>& Trade</div>
            </div>
            <div class="invoice-title-section">
                <div style="font-size: 18px; font-weight: bold; text-transform: uppercase;">Facture Standard</div>
                <div class="invoice-number" style="font-size: 14px;">
                    <strong>N° Devis</strong> :
                    <span style="color:#fff; background:#0d6efd; padding:1px 6px; border-radius:3px;">{{ $devis->numero }}</span>
                </div>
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

    <!-- Informations Client et Devis (grille professionnelle) -->
    <div class="client-section">
        <div class="client-info-row">
            <div class="client-left">
                <h6 style="color: #20b2aa; font-weight: bold; margin-bottom: 15px; font-size: 12px; border-bottom: 2px solid #20b2aa; padding-bottom: 5px;">
                    <i class="bi bi-person-circle"></i> Informations Client
                </h6>
                <div class="field-row">
                    <span class="field-label">Type:</span>
                    <span>{{ ucfirst($devis->particulier_entreprise ?? 'particulier') }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Nom:</span>
                    <span style="font-weight: 600; color: #2c3e50;">{{ $devis->client }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Email:</span>
                    <span style="color: #3498db;">{{ $devis->email ?? 'Non renseigné' }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Téléphone:</span>
                    <span>{{ $devis->telephone ?? 'Non renseigné' }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Adresse:</span>
                    <span>{{ $devis->adress ?? 'Non renseignée' }}</span>
                </div>
                @if(isset($devis->particulier_entreprise) && $devis->particulier_entreprise === 'entreprise')
                    <div class="field-row">
                        <span class="field-label">Site entreprise:</span>
                        <span>{{ $devis->entreprise_site_url ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Référence entreprise:</span>
                        <span>{{ $devis->entreprise_reference ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">Numéro TVA:</span>
                        <span>{{ $devis->entreprise_numero_tva ?? 'Non renseigné' }}</span>
                    </div>
                @endif
            </div>
            <div class="client-right">
                <h6 style="color: #20b2aa; font-weight: bold; margin-bottom: 15px; font-size: 12px; border-bottom: 2px solid #20b2aa; padding-bottom: 5px;">
                    <i class="bi bi-file-earmark-text"></i> Informations Devis
                </h6>
                <div class="field-row">
                    <span class="field-label">N° Devis:</span>
                    <span style="font-weight: 600; color: #e74c3c;">{{ $devis->numero }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Date de validité:</span>
                    <span>{{ date('d/m/Y', strtotime($devis->date)) }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Statut:</span>
                    <span style="background: #808e9b; color: white; padding: 2px 8px; border-radius: 4px; font-size: 9px; font-weight: bold;">{{ $devis->statut }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Date de création:</span>
                    <span>{{ \Carbon\Carbon::parse($devis->created_at)->format('d/m/Y') }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Date de validation:</span>
                    <span>{{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
                </div>
                <div class="field-row">
                    <span class="field-label">Devise:</span>
                    <span style="font-weight: 600;">{{ $devis->devise ?? 'FCFA' }}</span>
                </div>
                @if(!empty($devis->description))
                <div class="field-row">
                    <span class="field-label">Réf./Objet:</span>
                    <span style="font-style: italic;">{{ $devis->description }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Information Table -->
    <div class="order-table">
        <div class="order-header">
            <div class="order-row">
                <div class="order-cell date-cell">P.O. DATE</div>
                <div class="order-cell req-cell">REQUISITIONER</div>
                <div class="order-cell exec-cell">DATE EXC.</div>
                <div class="order-cell ship-cell">SHIPPING DATE</div>
                <div class="order-cell terms-cell">TERMS</div>
                <div class="order-cell currency-cell">Currency / Monnaie</div>
            </div>
        </div>
        <div class="order-row">
            <div class="order-cell date-cell">{{ \Carbon\Carbon::parse($devis->created_at)->format('d/m/Y') }}</div>
            <div class="order-cell req-cell">{{ $devis->client }}</div>
            <div class="order-cell exec-cell"></div>
            <div class="order-cell ship-cell">{{ \Carbon\Carbon::parse($devis->created_at)->format('d/m/Y') }}</div>
            <div class="order-cell terms-cell">-</div>
            <div class="order-cell currency-cell">Euros (1€) = 656,957 XoF = 0,975 USD</div>
        </div>
    </div>

    <!-- Services Table (adapté pour multiples services) -->
    <table class="services-table">
        <thead>
            <tr>
                <th style="width: 8%;">N°</th>
                <th style="width: 8%;">QTY</th>
                <th style="width: 54%;">DESCRIPTION</th>
                <th style="width: 15%;">UNIT PRICE<br>(FCFA)</th>
                <th style="width: 15%;">TOTAL (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            @if($devis->services && $devis->services->count() > 0)
                @foreach($devis->services as $service)
                    @php
                        $qte = (int)($service->pivot->quantite ?? 1);
                        $pu = (float)($service->pivot->prix ?? ($service->prix_unitaire ?? 0));
                        $remisePct = (float)($service->pivot->remise ?? 0);
                        $totalHT = $qte * $pu;
                        $montantRemise = $totalHT * ($remisePct / 100);
                        $price = $totalHT - $montantRemise;
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $ligne++ }}</td>
                        <td style="text-align: center;">{{ number_format($qte, 1, ',', ' ') }}</td>
                        <td class="service-desc">{{ $service->produit_service ?? $service->nom ?? 'Service' }}</td>
                        <td class="service-amount">{{ number_format($pu, 2, ',', ' ') }} FCFA</td>
                        <td class="service-amount">{{ number_format($price, 2, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" style="text-align: center;">Aucun service lié à ce devis.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- Totals Section -->
    <div class="totals-section clearfix">
        <div class="empty-space"></div>
        <table class="totals-table">
            <tr>
                <td class="total-label">Total</td>
                <td class="total-value">{{ number_format($sousTotal, 2, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td class="total-label">VAT</td>
                <td class="total-percent">{{ $tvaPct }}%</td>
                <td class="total-value">{{ number_format($montantTVA, 2, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td class="total-label">TF</td>
                <td class="total-percent">N/A</td>
                <td class="total-value">0,00</td>
            </tr>
            <tr class="final-total-row">
                <td class="total-label">TOTAL GENERAL TVAT</td>
                <td class="total-percent">HT + TVA</td>
                <td class="total-value">{{ number_format($totalTTC, 2, ',', ' ') }} FCFA</td>
            </tr>
        </table>
    </div>

    <!-- Amount in Words -->
    <div class="amount-words">
        <strong>Total Amount:</strong> {{ strtoupper(nombreEnLettresFR((int)round($totalTTC))) }} ( {{ number_format($totalTTC, 0, ',', ' ') }} ) Francs CFA
    </div>

    <!-- Notes and Bank Information -->
    <div class="notes-section">
        <div><strong>Nota:</strong></div>
        <div>1.- 70% = prefunding, 30% = balance after job completion</div>
        <div>2.- All other charges at shipowner care</div>
        <br>
        <div>3.- NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102</div>
        <div class="bank-highlight"> VEUILLEZ PAYER PAR VIREMENT BANCAIRE SUR LE COMPTE: </div>
        <div class="bank-details">
            <div class="bank-left">
                <div><strong>BANK NAME:</strong> BSIC TOGO</div>
                <div><strong>CODE BANK:</strong> TG133</div>
                <div><strong>SWIFT code:</strong> QRBTGTG</div>
                <div><strong>Code Guichet:</strong> 01001</div>
                <div><strong>Bank Account Num:</strong> 78574400501 &nbsp;&nbsp;&nbsp; <strong>RIB:</strong> 60</div>
                <div><strong>Code IBAN:</strong> TG53TG1160100707857440050192</div>
            </div>
            <div class="bank-right">
                <div style="height: 80px;"></div>
                    <small>Date, Signature et Cachet</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="no-print" style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" style="background: #20b2aa; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
        Imprimer la Facture
    </button>
</div>

</body>
</html>
