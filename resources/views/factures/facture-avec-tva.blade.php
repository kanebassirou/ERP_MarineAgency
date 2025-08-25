<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Avec TVA {{ $facture->numero_facture }}</title>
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
        .header-section {
            border-bottom: 1px solid #000;
        }
        
        .header-top {
            background: #3498db; /* Couleur différente pour distinguer des autres types */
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
            background: #3498db; /* Couleur différente pour distinguer des autres types */
            color: white;
            text-align: center;
            padding: 8px;
            font-weight: bold;
            font-size: 12px;
            letter-spacing: 1px;
        }
        
        .contact-info {
            background: #d6eaf8; /* Couleur différente pour distinguer des autres types */
            padding: 8px 15px;
            font-size: 10px;
            color: black;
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
        
        .field-row {
            margin-bottom: 6px;
            display: flex;
        }
        
        .field-label {
            font-weight: bold;
            width: 100px;
            display: inline-block;
        }
        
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
        }
        
        .services-table th {
            background: #e6e6fa;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }
        
        .services-table td {
            border: 1px solid #000;
            padding: 8px;
            font-size: 11px;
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
            background: #d6eaf8; /* Couleur différente pour distinguer des autres types */
            font-weight: bold;
        }
        
        /* Montant en lettres */
        .amount-words {
            background: #d6eaf8; /* Couleur différente pour distinguer des autres types */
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
            background: #d6eaf8; /* Couleur différente pour distinguer des autres types */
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
            border: 2px solid #3498db; /* Couleur différente pour distinguer des autres types */
            border-radius: 50%;
            margin: 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            text-align: center;
            color: #3498db; /* Couleur différente pour distinguer des autres types */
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
            background: #3498db;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 10px;
            display: inline-block;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    @php
        // Récupérer le service lié au devis
        $service = $facture->devis->service ?? null;
        $sousTotal = 0;
        $totalRemise = 0;
        $ligne = 1;
        
        if($service){
            $qte = (int)($service->quantite ?? 1);
            $pu = (float)($service->prix_unitaire ?? 0);
            $remisePct = (float)($service->remise ?? 0);
            $tvaPct = (float)($facture->tva_taux ?? 18); // Taux de TVA par défaut à 18%

            $totalHT = $qte * $pu;
            $montantRemise = $totalHT * ($remisePct/100);
            $price = $totalHT - $montantRemise;

            $sousTotal += $totalHT;
            $totalRemise += $montantRemise;

            $montantTVA = ($sousTotal - $totalRemise) * ($tvaPct/100);
            $totalTTC = $sousTotal - $totalRemise + $montantTVA;
        } else {
            // Si pas de service, utiliser les valeurs de la facture directement
            $tvaPct = (float)($facture->tva_taux ?? 18);
            $montantTVA = (float)($facture->tva_montant ?? 0);
            $totalTTC = (float)($facture->montant_ttc ?? 0);
            $montantRemise = 0;
            $totalHT = (float)($facture->montant_ht ?? 0);
            $price = $totalHT;
            $qte = 1;
            $pu = $totalHT;
        }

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
            <a href="{{ route('factures.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour aux factures</a>
            <div>
                <button onclick="window.print()" class="btn btn-primary me-2"><i class="bi bi-printer"></i> Imprimer</button>
                @if($facture->statut_facture === 'Brouillon')
                <a href="{{ route('factures.edit', $facture->id) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Modifier</a>
                @endif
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
                    <div style="font-size: 18px; font-weight: bold;">FACTURE <span class="tva-badge">TVA {{ $tvaPct }}%</span></div>
                    <div class="invoice-number"><strong>N° Facture</strong> : {{ $facture->numero_facture }}</div>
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
            <div class="row">
                <div class="col-6">
                    
                    <p class="m-4"><strong>Produit / Services:</strong> {{ $service ? $service->produit_service : ($facture->description ?? 'Service non défini') }}</p>
                    <p class="m-4"><strong>Nom: </strong> {{ $facture->client }}</p>
                    <p class="m-4"><strong>Email: </strong> {{ $facture->devis->email ?? 'Non renseigné' }}</p>
                    
                    <p class="m-4"><strong>URL du Site Web: </strong> {{ $facture->devis->entreprise_site_url ?? 'Non renseignée' }}</p>
                </div>
  
                <div class="col-6">
                     <p class="m-4"><strong>Statut:</strong> <span class="badge bg-success">{{ $facture->statut_facture }}</span></p>
                    <p class="m-4"><strong>Date de création: </strong> {{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</p>
                    <p class="m-4"><strong>Date d'échéance: </strong> {{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}</p>
                    <p class="m-4"><strong>Adresse:</strong> {{ $facture->devis->adress ?? 'Non renseignée' }}</p>
                </div>     
            </div>     

        <!-- Order Information Table -->
        <div class="order-table">
            <div class="order-header">
                <div class="order-row">
                    <div class="order-cell date-cell">DATE FACTURE</div>
                    <div class="order-cell req-cell">CLIENT</div>
                    <div class="order-cell exec-cell">DATE ÉCHÉANCE</div>
                    <div class="order-cell ship-cell">STATUT</div>
                    <div class="order-cell terms-cell">CONDITIONS</div>
                    <div class="order-cell currency-cell">Devise / Monnaie</div>
                </div>
            </div>
            <div class="order-row">
                <div class="order-cell date-cell">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</div>
                <div class="order-cell req-cell">{{ $facture->client }}</div>
                <div class="order-cell exec-cell">{{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}</div>
                <div class="order-cell ship-cell">{{ $facture->statut_facture }}</div>
                <div class="order-cell terms-cell">{{ $facture->conditions_paiement ?? 'Net 30' }}</div>
                <div class="order-cell currency-cell">Euros (1€) = 656,957 XoF = 0,975 USD</div>
            </div>
        </div>
        
        <!-- Services Table -->
        <table class="services-table">
            <thead>
                <tr>
                    <th style="width: 8%;">N°</th>
                    <th style="width: 8%;">QTÉ</th>
                    <th style="width: 54%;">DESCRIPTION</th>
                    <th style="width: 15%;">PRIX UNITAIRE<br>(FCFA)</th>
                    <th style="width: 15%;">TOTAL (FCFA)</th>
                </tr>
            </thead>
            <tbody>
                @if($service)
                <tr>
                    <td style="text-align: center;">{{ $ligne }}</td>
                    <td style="text-align: center;">{{ number_format($qte, 1, ',', ' ') }}</td>
                    <td class="service-desc">{{ $service->produit_service }}</td>
                    <td class="service-amount">{{ number_format($pu, 2, ',', ' ') }} FCFA</td>
                    <td class="service-amount">{{ number_format($price, 2, ',', ' ') }} FCFA</td>
                </tr>
                @else
                <tr>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: center;">1</td>
                    <td class="service-desc">{{ $facture->description ?? 'Services divers' }}</td>
                    <td class="service-amount">{{ number_format($totalHT, 2, ',', ' ') }} FCFA</td>
                    <td class="service-amount">{{ number_format($totalHT, 2, ',', ' ') }} FCFA</td>
                </tr>
                @endif
            </tbody>
        </table>
        
        <!-- Totals Section -->
        <div class="totals-section clearfix">
            <div class="empty-space"></div>
            <table class="totals-table">
                <tr>
                    <td class="total-label">Total HT</td>
                    <td class="total-value">{{ number_format($totalHT, 2, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td class="total-label">TVA</td>
                    <td class="total-percent">{{ $tvaPct }}%</td>
                    <td class="total-value">{{ number_format($montantTVA, 2, ',', ' ') }} FCFA</td>
                </tr>
                <tr class="final-total-row">
                    <td class="total-label">TOTAL TTC</td>
                    <td class="total-percent">HT + TVA</td>
                    <td class="total-value">{{ number_format($totalTTC, 2, ',', ' ') }} FCFA</td>
                </tr>
            </table>
        </div>
        
        <!-- Amount in Words -->
        <div class="amount-words">
            <strong>Montant Total:</strong> {{ strtoupper(nombreEnLettresFR((int)round($totalTTC))) }} ( {{ number_format($totalTTC, 0, ',', ' ') }} ) Francs CFA
        </div>
        
        <!-- Notes and Bank Information -->
        <div class="notes-section">
            <div><strong>Notes:</strong></div>
            <div>1.- TVA {{ $tvaPct }}% applicable selon la réglementation en vigueur</div>
            <div>2.- Paiement à effectuer dans les {{ \Carbon\Carbon::parse($facture->date_facture)->diffInDays(\Carbon\Carbon::parse($facture->date_echeance)) }} jours suivant la date de facturation</div>
            <br>
            <div>3.- NIF: 1001722163 RCCM : TG-LFW1-2020-B13-00102</div>
            
            <div class="bank-highlight">
                VEUILLEZ PAYER PAR VIREMENT BANCAIRE SUR LE COMPTE:
            </div>
            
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
                    <div class="signature-stamps">
                        <div class="stamp">Marine<br>Intelligency<br>& Trade<br>Sarl<br>Satisfy<br>Dignify<br>Prosper</div>
                        <div class="stamp">Marine<br>Intelligency<br>& Trade<br>Sarl<br>Satisfy<br>Dignify<br>Prosper</div>
                    </div>
                    <div class="signature-text">
                        <strong>Dr. Cdt Tchaa PADASSE</strong><br>
                        <small>Date, Signature et Cachet</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            Imprimer la Facture
        </button>
    </div>
</body>
</html>