<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('invoice.invoice_title') }} {{ $facture->numero_facture }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 14mm 10mm 18mm 10mm; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 0; background: #fff !important; font-size: 10.5px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .invoice-container { box-shadow: none; border-radius: 0; }
            .services-table th, .services-table td { font-size: 9.5px !important; padding: 6px 5px !important; }
            .services-table { table-layout: fixed; }
            .services-table th:nth-child(1){width:7%;}
            .services-table th:nth-child(2){width:9%;}
            .services-table th:nth-child(3){width:51%;}
            .services-table th:nth-child(4){width:16%;}
            .services-table th:nth-child(5){width:17%;}
            .empty-space { height: 60px; }
            .totals-table td { font-size: 10px; }
            .amount-words { page-break-inside: avoid; }
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-size: 11px;
            line-height: 1.4;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* Header avec logo et titre */
        .header-section {
            border-bottom: 2px solid #1e40af;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .header-top {
            background: transparent;
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo-company {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.1);
            padding: 10px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }

        .logo-image {
            height: 60px;
            width: auto;
            margin-right: 15px;
            border-radius: 6px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .company-title {
            font-weight: bold;
            font-size: 14px;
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
        .client-section {
            border-bottom: 1px solid #000;
            padding: 0;
        }

        .client-info-row {
            display: flex;
            background: #f0f8ff;
        }

        .client-left, .client-right {
            flex: 1;
            padding: 12px;
            border-right: 1px solid #000;
        }

        .client-right {
            border-right: none;
        }

        .field-row { margin-bottom: 6px; display: flex; }
        .field-label {
            font-weight: bold;
            width: 100px;
            display: inline-block;
            color: #34495e;
            font-size: 10px;
        }
        .field-row span:last-child { flex: 1; font-size: 10px; line-height: 1.4; }

        /* Table de commande */
        .order-table {
            border-bottom: 1px solid #000;
        }

        .order-header {
            background: #e6e6fa;
            border-bottom: 1px solid #000;
        }

        .order-row {
            display: flex;
            font-size: 10px;
        }

        .order-cell {
            padding: 6px;
            border-right: 1px solid #000;
            text-align: center;
            font-weight: bold;
        }

        .order-cell:last-child {
            border-right: none;
        }

        .date-cell { width: 15%; }
        .req-cell { width: 18%; }
        .exec-cell { width: 15%; }
        .ship-cell { width: 15%; }
        .terms-cell { width: 12%; }
        .currency-cell { width: 25%; }

        /* Table des services */
        .services-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1px solid #000;
            table-layout: fixed;
            word-wrap: break-word;
        }

        .services-table th {
            background: #e6e6fa;
            border: 1px solid #000;
            padding: 8px 6px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }

        .services-table td {
            border: 1px solid #000;
            padding: 7px 6px;
            font-size: 10.5px;
            line-height: 1.35;
        }

        .service-desc {
            text-align: left;
            padding-left: 10px;
        }

        .service-amount {
            text-align: right;
            padding-right: 10px;
        }

        /* Section totaux */
        .totals-section {
            border-bottom: 1px solid #000;
        }

        .empty-space {
            height: 100px;
            border-right: 1px solid #000;
            width: 65%;
            float: left;
        }

        .totals-table {
            float: right;
            width: 35%;
            border-collapse: collapse;
        }

        .totals-table td {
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
            width: 25%;
        }

        .total-percent {
            text-align: center;
            width: 25%;
        }

        .final-total-row {
            background: #ffff00;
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

        /* Notes et informations bancaires */
        .notes-section {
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

        .signature-text {
            margin-top: 15px;
            font-weight: bold;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }

        /* Badge TVA */
        .tva-badge {
            background: #20b2aa;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 10px;
            display: inline-block;
            margin-left: 10px;
        }

        /* Styles élégants pour les boutons */
        .btn-elegant {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(30, 64, 175, 0.2);
        }

        .btn-elegant:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(30, 64, 175, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-elegant.btn-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #9ca3af 100%);
            box-shadow: 0 4px 8px rgba(107, 114, 128, 0.2);
        }

        .btn-elegant.btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            box-shadow: 0 4px 8px rgba(245, 158, 11, 0.2);
        }

        .btn-elegant.btn-outline {
            background: transparent;
            border: 2px solid #1e40af;
            color: #1e40af;
            box-shadow: none;
        }

        .btn-elegant.btn-outline:hover {
            background: #1e40af;
            color: white;
        }
    </style>
</head>
<body>
    @php
    // Langue via query param (?lang=en|fr)
    $lang = request('lang', 'en');
    app()->setLocale($lang);
        // Récupérer le devis associé à la facture
        $devis = $facture->devis;

        // Calculs pour multiples services
        $sousTotal = 0;
        $totalRemise = 0;
        $ligne = 1;
        $lignes = [];
        $tvaPct = $facture->tva_taux ?? 18; // Utiliser le taux de TVA depuis la facture

        if ($devis && $devis->services && $devis->services->count() > 0) {
            foreach ($devis->services as $service) {
                $qte = (int)($service->pivot->quantite ?? 1);
                $pu = (float)($service->pivot->prix ?? ($service->prix_unitaire ?? 0));
                $remisePct = (float)($service->pivot->remise ?? 0);
                $totalHT = $qte * $pu;
                $montantRemise = $totalHT * ($remisePct / 100);
                $price = $totalHT - $montantRemise;

                $sousTotal += $totalHT;
                $totalRemise += $montantRemise;

                $lignes[] = [
                    'code' => $ligne++,
                    'designation' => $service->produit_service ?? $service->nom ?? 'Service',
                    'quantite' => $qte,
                    'pu' => $pu,
                    'price' => $price,
                ];
            }
        } else {
            // Fallback avec une seule ligne
            $totalHT = (float)($facture->montant_ht ?? 0);
            $sousTotal = $totalHT;
            $totalRemise = 0;
            $lignes[] = [
                'code' => 1,
                'designation' => $facture->description ?? 'Services divers',
                'quantite' => 1,
                'pu' => $totalHT,
                'price' => $totalHT,
            ];
        }

        $montantTVA = $facture->tva_montant ?? ($sousTotal - $totalRemise) * ($tvaPct / 100);
        $totalTTC = $facture->montant_ttc ?? ($sousTotal - $totalRemise + $montantTVA);

        // Fonction pour convertir les nombres en lettres (français)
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
            <a href="{{ route('factures.index') }}" class="btn-elegant btn-secondary">
                <i class="bi bi-arrow-left"></i>
                {{ __('invoice.back_to_invoices') }}
            </a>
            <div class="d-flex gap-2">
                <a href="?lang=en" class="btn-elegant btn-outline {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                <a href="?lang=fr" class="btn-elegant btn-outline {{ app()->getLocale() == 'fr' ? 'active' : '' }}">FR</a>
                <button onclick="window.print()" class="btn-elegant">
                    <i class="bi bi-printer"></i>
                    {{ __('invoice.print') }}
                </button>
                @if($facture->statut_facture === 'Brouillon')
                <a href="{{ route('factures.edit', $facture->id) }}" class="btn-elegant btn-warning">
                    <i class="bi bi-pencil"></i>
                    {{ __('invoice.edit_invoice') }}
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="invoice-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-top">
                <div class="logo-company">
                    <img src="{{ asset('images/logoMarineAgence.jpg') }}" alt="Marine Intelligency & Trade" class="logo-image" />
                    <div class="company-title">Marine<br>Intelligency<br>& Trade</div>
                </div>
                <div class="invoice-title-section">
                    <div style="font-size: 18px; font-weight: bold;">{{ __('invoice.invoice_title') }} <span class="tva-badge">{{ __('invoice.vat_badge', ['rate' => number_format($tvaPct, 0)]) }}</span></div>
                    <div class="invoice-number"><strong>{{ __('invoice.invoice_number') }}</strong> : {{ $facture->numero_facture }}</div>
                </div>
            </div>

            <div class="services-banner">
                {{ __('invoice.banner_line1') }}<br>
                {{ __('invoice.banner_line2') }}<br>
                {{ __('invoice.banner_line3') }}
            </div>

            <div class="contact-info">
                {{ __('invoice.contact_line1') }}<br>
                {{ __('invoice.contact_line2') }}
            </div>
        </div>

        <!-- Client and Invoice Information -->
        <div class="client-section">
            <div class="client-info-row">
                <div class="client-left">
                    <h6 style="color: #20b2aa; font-weight: bold; margin-bottom: 15px; font-size: 12px; border-bottom: 2px solid #20b2aa; padding-bottom: 5px;">
                        <i class="bi bi-person-circle"></i> {{ __('invoice.client_info') }}
                    </h6>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.type') }}:</span>
                        <span>{{ $devis ? ucfirst(optional($devis)->particulier_entreprise ?? ($lang==='fr'?'Particulier':'Individual')) : ($lang==='fr'?'Particulier':'Individual') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.name') }}:</span>
                        <span style="font-weight: 600; color: #2c3e50;">{{ optional($devis)->client ?? $facture->client ?? __('invoice.not_provided') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.email') }}:</span>
                        <span style="color: #3498db;">{{ optional($devis)->email ?? __('invoice.not_provided') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.phone') }}:</span>
                        <span>{{ optional($devis)->telephone ?? __('invoice.not_provided') }}</span>
                    </div>
                    @if($devis && isset($devis->particulier_entreprise) && $devis->particulier_entreprise === 'entreprise')
                        <div class="field-row">
                            <span class="field-label">{{ __('invoice.company_site') }}:</span>
                            <span>{{ optional($devis)->entreprise_site_url ?? __('invoice.not_provided') }}</span>
                        </div>
                        <div class="field-row">
                            <span class="field-label">{{ __('invoice.company_ref') }}:</span>
                            <span>{{ optional($devis)->entreprise_reference ?? __('invoice.not_provided') }}</span>
                        </div>
                        <div class="field-row">
                            <span class="field-label">{{ __('invoice.vat_number') }}:</span>
                            <span>{{ optional($devis)->entreprise_numero_tva ?? __('invoice.not_provided') }}</span>
                        </div>
                    @endif
                </div>
                <div class="client-right">
                    <h6 style="color: #20b2aa; font-weight: bold; margin-bottom: 15px; font-size: 12px; border-bottom: 2px solid #20b2aa; padding-bottom: 5px;">
                        <i class="bi bi-file-earmark-text"></i> {{ __('invoice.invoice_info') }}
                    </h6>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.invoice_number') }}:</span>
                        <span style="font-weight: 600; color: #e74c3c;">{{ $facture->numero_facture }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.created_at') }}:</span>
                        <span>{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.due_date') }}:</span>
                        <span>{{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}</span>
                    </div>
                    <div class="field-row">
                        <span class="field-label">{{ __('invoice.status') }}:</span>
                        <span style="background: #16a085; color: white; padding: 2px 8px; border-radius: 4px; font-size: 9px; font-weight: bold;">{{ $facture->statut_facture }}</span>
                    </div>
                    @if($facture->description)
                        <div class="field-row">
                            <span class="field-label">{{ __('invoice.description') }}:</span>
                            <span style="font-style: italic;">{{ $facture->description }}</span>
                        </div>
                    @endif
                    @if($facture->notes)
                        <div class="field-row">
                            <span class="field-label">{{ __('invoice.notes') }}:</span>
                            <span style="font-style: italic; color: #7f8c8d;">{{ $facture->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Information Table -->
        <div class="order-table">
            <div class="order-header">
                <div class="order-row">
                    <div class="order-cell date-cell">{{ __('invoice.po_date') }}</div>
                    <div class="order-cell req-cell">{{ __('invoice.requisitioner') }}</div>
                    <div class="order-cell exec-cell">{{ __('invoice.exec_date') }}</div>
                    <div class="order-cell ship-cell">{{ __('invoice.shipping_date') }}</div>
                    <div class="order-cell terms-cell">{{ __('invoice.terms') }}</div>
                    <div class="order-cell currency-cell">{{ __('invoice.currency_label') }}</div>
                </div>
            </div>
            <div class="order-row">
                <div class="order-cell date-cell">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</div>
                <div class="order-cell req-cell">{{ optional($devis)->client ?? $facture->client ?? '-' }}</div>
                <div class="order-cell exec-cell">-</div>
                <div class="order-cell ship-cell">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</div>
                <div class="order-cell terms-cell">{{ __('invoice.terms_value') }}</div>
                <div class="order-cell currency-cell">{{ __('invoice.currency_line', ['devise' => ($devis->devise ?? 'XOF')]) }}</div>
            </div>
        </div>

        <!-- Services Table -->
        <table class="services-table">
            <thead>
                <tr>
                    <th style="width: 8%;">{{ __('invoice.col_no') }}</th>
                    <th style="width: 8%;">{{ __('invoice.col_qty') }}</th>
                    <th style="width: 54%">{{ __('invoice.col_desc') }}</th>
                    <th style="width: 15%">{{ __('invoice.col_unit_price') }}</th>
                    <th style="width: 15%">{{ __('invoice.col_total') }}</th>
                </tr>
            </thead>
            <tbody>
                @if(count($lignes) > 0)
                    @foreach($lignes as $l)
                    <tr>
                        <td style="text-align: center;">{{ $l['code'] }}</td>
                        <td style="text-align: center;">{{ number_format($l['quantite'], 1, ',', ' ') }}</td>
                        <td class="service-desc">{{ $l['designation'] }}</td>
                        <td class="service-amount">{{ number_format($l['pu'], 2, ',', ' ') }} FCFA</td>
                        <td class="service-amount">{{ number_format($l['price'], 2, ',', ' ') }} FCFA</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" style="text-align: center;">{{ __('invoice.no_services') }}</td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="totals-section clearfix">
            <div class="empty-space"></div>
            <table class="totals-table">
                <tr>
                    <td class="total-label">{{ __('invoice.total_ht') }}</td>
                    <td class="total-value">{{ number_format($sousTotal, 2, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td class="total-label">{{ __('invoice.discount') }}</td>
                    <td class="total-value">{{ number_format($totalRemise, 2, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td class="total-label">{{ __('invoice.vat') }}</td>
                    <td class="total-percent">{{ number_format($tvaPct, 2, ',', ' ') }}%</td>
                    <td class="total-value">{{ number_format($montantTVA, 2, ',', ' ') }} FCFA</td>
                </tr>
                <tr class="final-total-row">
                    <td class="total-label">{{ __('invoice.total_ttc') }}</td>
                    <td class="total-value">{{ number_format($totalTTC, 2, ',', ' ') }} FCFA</td>
                </tr>
            </table>
        </div>

        <!-- Amount in Words -->
        <div class="amount-words">
            <strong>{{ __('invoice.total_amount_words') }}</strong> {{ strtoupper(nombreEnLettresFR((int)round($totalTTC))) }} ( {{ number_format($totalTTC, 0, ',', ' ') }} ) Francs CFA
        </div>

        <!-- Notes and Bank Information -->
        <div class="notes-section">
        <div><strong>{{ __('invoice.note_title') }}</strong></div>
        <div>{{ __('invoice.note_vat_applicable', ['rate' => number_format($tvaPct, 0)]) }}</div>
        <div>{{ __('invoice.payment_due_days', ['days' => \Carbon\Carbon::parse($facture->date_facture)->diffInDays(\Carbon\Carbon::parse($facture->date_echeance))]) }}</div>
            <br>
        <div>{{ __('invoice.note_line3') }}</div>
        <div class="bank-highlight">{{ __('invoice.bank_highlight') }}</div>
            <div class="bank-details">
                <div class="bank-left">
            <div><strong>{{ __('invoice.bank_name') }}</strong> BSIC TOGO</div>
            <div><strong>{{ __('invoice.bank_code') }}</strong> TG133</div>
            <div><strong>{{ __('invoice.swift_code') }}</strong> QRBTGTG</div>
            <div><strong>{{ __('invoice.branch_code') }}</strong> 01001</div>
            <div><strong>{{ __('invoice.account_num') }}</strong> 78574400501 &nbsp;&nbsp;&nbsp; <strong>{{ __('invoice.rib') }}</strong> 60</div>
            <div><strong>{{ __('invoice.iban') }}</strong> TG53TG1160100707857440050192</div>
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
            {{ __('invoice.print_invoice') }}
        </button>
    </div>
</body>
</html>
