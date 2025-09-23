<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->type_formatte }} - {{ $document->numero_document }}</title>
    <style>
        @page {
            margin: 2cm;
            size: A4;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        
        .header {
            border-bottom: 3px solid #0066cc;
            padding-bottom: 20px;
            margin-bottom: 30px;
            position: relative;
        }
        
        .header::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 100px;
            height: 3px;
            background: #ffd700;
        }
        
        .company-info {
            display: table;
            width: 100%;
        }
        
        .company-logo {
            display: table-cell;
            width: 80px;
            vertical-align: top;
        }
        
        .logo-placeholder {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #0066cc, #004499);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .company-details {
            display: table-cell;
            vertical-align: top;
            padding-left: 20px;
        }
        
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
            margin: 0 0 5px 0;
        }
        
        .company-subtitle {
            font-size: 14px;
            color: #666;
            margin: 0 0 15px 0;
            font-style: italic;
        }
        
        .company-contact {
            font-size: 11px;
            color: #555;
            line-height: 1.4;
        }
        
        .document-info {
            display: table-cell;
            vertical-align: top;
            text-align: right;
            width: 200px;
        }
        
        .doc-number {
            background: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #0066cc;
            margin-bottom: 10px;
        }
        
        .doc-number strong {
            color: #0066cc;
            font-size: 14px;
        }
        
        .doc-date {
            font-size: 11px;
            color: #666;
        }
        
        .document-title {
            text-align: center;
            margin: 40px 0;
        }
        
        .title-main {
            font-size: 28px;
            font-weight: bold;
            color: #0066cc;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
        }
        
        .title-sub {
            font-size: 16px;
            color: #666;
            margin: 5px 0 0 0;
            font-style: italic;
        }
        
        .document-body {
            margin: 40px 0;
            text-align: justify;
            line-height: 1.8;
        }
        
        .beneficiary-info {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 5px solid #0066cc;
        }
        
        .beneficiary-title {
            font-size: 14px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 10px;
        }
        
        .beneficiary-details {
            display: table;
            width: 100%;
        }
        
        .beneficiary-col {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .info-item {
            margin-bottom: 8px;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .content-text {
            font-size: 13px;
            margin: 25px 0;
            padding: 0 10px;
        }
        
        .content-text p {
            margin-bottom: 15px;
        }
        
        .dates-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: center;
        }
        
        .dates-info strong {
            color: #856404;
        }
        
        .signature-section {
            margin-top: 50px;
            page-break-inside: avoid;
        }
        
        .signature-box {
            float: right;
            width: 300px;
            text-align: center;
            border-top: 2px solid #0066cc;
            padding-top: 15px;
        }
        
        .signature-location {
            font-size: 12px;
            color: #666;
            margin-bottom: 30px;
        }
        
        .signature-space {
            height: 60px;
            border-bottom: 1px solid #ccc;
            margin: 20px 0 10px 0;
            position: relative;
        }
        
        .signature-space::after {
            content: 'Signature et cachet';
            position: absolute;
            right: 0;
            bottom: -15px;
            font-size: 9px;
            color: #999;
            font-style: italic;
        }
        
        .signature-name {
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 5px;
        }
        
        .signature-title {
            font-size: 11px;
            color: #666;
            font-style: italic;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(90deg, #0066cc, #004499);
            color: white;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(0, 102, 204, 0.05);
            font-weight: bold;
            z-index: -1;
            pointer-events: none;
        }
        
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        
        /* Styles pour différents types de documents */
        .certificat .title-main {
            color: #28a745;
        }
        
        .certificat .header::after {
            background: #28a745;
        }
        
        .certificat .doc-number {
            border-left-color: #28a745;
        }
        
        .certificat .beneficiary-info {
            border-left-color: #28a745;
        }
        
        .certificat .signature-box {
            border-top-color: #28a745;
        }
        
        .certificat .signature-name {
            color: #28a745;
        }
        
        .certificat .watermark {
            color: rgba(40, 167, 69, 0.05);
        }
    </style>
</head>
<body class="{{ $document->type }}">
    <!-- Filigrane -->
    <div class="watermark">{{ strtoupper($document->type) }}</div>
    
    <!-- En-tête -->
    <div class="header">
        <div class="company-info">
            <div class="company-logo">
                <div class="logo-placeholder">MA</div>
            </div>
            <div class="company-details">
                <h1 class="company-name">{{ $entreprise['nom'] }}</h1>
                <p class="company-subtitle">Agence Maritime Professionnelle</p>
                <div class="company-contact">
                    <strong>Adresse :</strong> {{ $entreprise['adresse'] }}<br>
                    <strong>Téléphone :</strong> {{ $entreprise['telephone'] }}<br>
                    <strong>Email :</strong> {{ $entreprise['email'] }}
                </div>
            </div>
            <div class="document-info">
                <div class="doc-number">
                    <strong>N° {{ $document->numero_document }}</strong>
                </div>
                <div class="doc-date">
                    {{ $document->lieu }}, le {{ $dateEmission }}
                </div>
            </div>
        </div>
    </div>

    <!-- Titre du document -->
    <div class="document-title">
        <h2 class="title-main">{{ $document->type_formatte }}</h2>
        <p class="title-sub">{{ $document->objet }}</p>
    </div>

    <!-- Informations du bénéficiaire -->
    <div class="beneficiary-info">
        <div class="beneficiary-title">Informations du bénéficiaire</div>
        <div class="beneficiary-details">
            <div class="beneficiary-col">
                <div class="info-item">
                    <span class="info-label">Nom complet :</span>
                    <span class="info-value">{{ $document->nom_complet_beneficiaire }}</span>
                </div>
                @if($document->date_naissance_beneficiaire)
                <div class="info-item">
                    <span class="info-label">Date de naissance :</span>
                    <span class="info-value">{{ $document->date_naissance_beneficiaire->format('d/m/Y') }}</span>
                </div>
                @endif
            </div>
            <div class="beneficiary-col">
                @if($document->matricule_beneficiaire)
                <div class="info-item">
                    <span class="info-label">Matricule :</span>
                    <span class="info-value">{{ $document->matricule_beneficiaire }}</span>
                </div>
                @endif
                @if($document->poste_beneficiaire)
                <div class="info-item">
                    <span class="info-label">Poste :</span>
                    <span class="info-value">{{ $document->poste_beneficiaire }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Période (si applicable) -->
    @if($document->date_debut || $document->date_fin)
    <div class="dates-info">
        <strong>Période concernée :</strong>
        @if($document->date_debut && $document->date_fin)
            du {{ $document->date_debut->format('d/m/Y') }} au {{ $document->date_fin->format('d/m/Y') }}
        @elseif($document->date_debut)
            à partir du {{ $document->date_debut->format('d/m/Y') }}
        @elseif($document->date_fin)
            jusqu'au {{ $document->date_fin->format('d/m/Y') }}
        @endif
    </div>
    @endif

    <!-- Corps du document -->
    <div class="document-body">
        <div class="content-text">
            {!! nl2br(e($document->contenu)) !!}
        </div>
    </div>

    <!-- Section signature -->
    <div class="signature-section clearfix">
        <div class="signature-box">
            <div class="signature-location">
                Fait à {{ $document->lieu }}, le {{ $dateEmission }}
            </div>
            
            @if($document->responsable)
            <div class="signature-name">{{ $document->responsable }}</div>
            @endif
            
            @if($document->poste_responsable)
            <div class="signature-title">{{ $document->poste_responsable }}</div>
            @endif
            
            <div class="signature-space"></div>
        </div>
    </div>

    <!-- Pied de page -->
    <div class="footer">
        Document officiel généré le {{ now()->format('d/m/Y à H:i') }} - {{ $entreprise['nom'] }}
    </div>
</body>
</html>