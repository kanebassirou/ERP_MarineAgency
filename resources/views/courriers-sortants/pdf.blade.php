<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $courriersSortant->reference_number }}</title>
    <style>
        @page {
            margin: 1.5cm 2cm;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 9pt;
            line-height: 1.4;
            color: #000;
            max-width: 700px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* === HEADER SECTION === */
        .header-container {
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
        }

        .logo-left {
            flex: 0 0 auto;
        }

        .logo-left img {
            max-height: 60px;
            width: auto;
        }

        .company-box {
            flex: 0 0 auto;
            text-align: right;
        }

        .info-bubble {
            margin-top: 0.5rem;
            display: inline-block;
            border-right: 2px solid #000;
            border-left: 2px solid #000;
            border-radius: 20px;
            padding: 6px 18px;
            text-align: center;
            font-size: 8pt;
            line-height: 1.3;
            color: #070435;
        }

        .info-bubble strong {
            font-weight: bold;
        }

        .info-bubble .tagline {
            font-style: italic;
            margin-top: 2px;
            font-size: 6.5pt;
        }

        /* RSO Section */
        .rso-text {
            text-align: center;
            font-size: 8.5pt;
            color: #070435;
            font-weight: bold;
            line-height: 1.2;
            margin: 6px 0;
        }

        /* === MAIN TITLE === */
        .main-title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            color: #070435;
            margin: 12px 0 6px;
        }

        .reference-number {
            text-align: center;
            font-size: 9pt;
            margin-bottom: 12px;
            font-weight: bold;
            color: #146078;
        }

        /* === FROM SECTION === */
        .from-block {
            margin-bottom: 8px;
            font-size: 9pt;
        }

        .from-block .from-name {
            font-weight: bold;
        }

        .from-block .behalf-line {
            margin-top: 1px;
        }

        .from-block .behalf-company {
            font-weight: bold;
        }

        /* === PLACE DATE === */
        .place-date {
            margin-bottom: 12px;
            font-size: 9pt;
        }

        .place-date strong {
            font-weight: bold;
            color: #146078;
        }

        /* === TO SECTION === */
        .to-block {
            margin: 12px 0 12px auto;
            max-width: 300px;
            text-align: left;
            font-size: 9pt;
        }

        .to-block .to-vessel {
            font-weight: bold;
        }

        /* === SUBJECT === */
        .subject-line {
            margin: 12px 0;
            font-size: 9pt;
        }

        .subject-line .subject-label {
            font-weight: bold;
        }

        .subject-line .subject-content {
            font-style: italic;
            text-decoration: underline;
        }

        /* === SALUTATION === */
        .salutation {
            margin: 10px 0 8px;
            font-size: 9pt;
            background-color: #d3d3d3;
            padding: 4px 8px;
            display: inline-block;
        }

        .salutation strong {
            font-weight: bold;
        }

        /* === BODY === */
        .letter-body {
            text-align: justify;
            font-size: 8.5pt;
            line-height: 1.4;
            margin: 10px 0;
        }

        .letter-body p {
            margin-bottom: 8px;
        }

        .letter-body ul {
            margin: 8px 0 8px 25px;
        }

        .letter-body li {
            margin-bottom: 5px;
        }

        /* === CLOSING === */
        .closing-text {
            font-size: 8.5pt;
            margin-top: 10px;
        }

        .closing-text p {
            margin-bottom: 8px;
        }

        /* === SIGNATURE === */
        .signature-block {
            margin-top: 20px;
            font-size: 9pt;
        }

        .signature-block .name {
            font-weight: bold;
        }

        .signature-block .title {
            margin-top: 2px;
        }

        .signature-block .behalf {
            margin-top: 2px;
            font-style: italic;
        }

        /* === ACKNOWLEDGMENT === */
        .acknowledgment-section {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #000;
            font-size: 8.5pt;
        }

        .acknowledgment-section .ack-title {
            font-weight: bold;
            margin-bottom: 6px;
        }

        .acknowledgment-section .ack-field {
            margin: 6px 0;
        }

        /* === FOOTER === */
        .footer-section {
            margin-top: 20px;
            padding-top: 8px;
            border-top: 2px solid #000;
        }

        .footer-tagline {
            text-align: center;
            font-style: italic;
            font-size: 7pt;
            margin-bottom: 6px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 6.5pt;
            margin-bottom: 8px;
        }

        .footer-table td {
            border: 1px dotted #666;
            padding: 3px;
            text-align: center;
        }

        .footer-table .header-cell {
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .footer-logo-item img {
            max-height: 60px;
            width: 100%;
        }

        /* Content spacing */
        .main-content {
            margin-bottom: 20px;
        }

        /* Utilities */
        .bold {
            font-weight: bold;
        }
        .clickable-link {
        cursor: pointer;
        color: #146078;;
       text-decoration: none;
        }

      .clickable-link:hover {
       color: #0056b3;
      }

    </style>
</head>
<body>
    <div class="main-content">
        <!-- HEADER -->
        <div class="header-container">
            <div class="top-section">
                <div class="logo-left">
                    <img src="{{ public_path('images/logoMarineAgence-removebg-preview.png') }}" alt="Marine Intelligence & Trade">
                </div>
                <div class="company-box">
                    <div class="info-bubble">
                        <strong>Zone portuaire, Port Franc,</strong><br>
                        <strong>Face a la Direction Général du Port</strong><br>
                        <strong>09 BP 9081, Tel: (228) 22277777 / 90878797</strong><br>
                        <strong>Email:</strong> infos@marine-intelligency.com<br>
                        <strong>Site web:</strong>
                        <a href="https://www.marine-intelligency.com" target="_blank" rel="noopener noreferrer" class="clickable-link">www.marine-intelligency.com</a><br>
                        <div class="tagline">Innovate - Satisfy - Progress</div>
                    </div>
                </div>
            </div>
            
            <div class="rso-text">
                RECOGNISED SECURITY ORGANISM (RSO)<br>
                EXPERTISE - CONTROL - INSPECTION-<br>
                TEST & CALIBRATION – MARINE PROJECT LOGISTIC SUPPORT
            </div>
        </div>
        
        <!-- TITLE -->
        <div class="main-title">LETTER OF PROTEST</div>
        <div class="reference-number">Réf. n° {{ $courriersSortant->reference_number }}</div>
        
        <!-- FROM -->
        <div class="from-block">
            <div>From:</div>
            <div class="from-name">{{ $courriersSortant->from }}</div>
            <div class="behalf-line">On behalf of Receivers: <span class="behalf-company">{{ $courriersSortant->on_behalf_of_receivers }}</span></div>
        </div>
        
        <!-- PLACE AND DATE -->
        <div class="place-date">
            <strong>Place and date:</strong> {{ $courriersSortant->place }}, {{ $courriersSortant->letter_date->format('d F Y') }}
        </div>
        
        <!-- TO -->
        <div class="to-block">
            <div><strong>To:</strong></div>
            @if($courriersSortant->to_vessel)
                <div>{{ $courriersSortant->to_title }}, <span class="to-vessel">{{ $courriersSortant->to_vessel }}</span></div>
            @else
                <div>{{ $courriersSortant->to_title }}, <span class="to-vessel">{{ $courriersSortant->to_name }}</span></div>
            @endif
            <div>{{ $courriersSortant->to_name }}</div>
        </div>
        
        <!-- SUBJECT -->
        <div class="subject-line">
            <span class="subject-label">Subject:</span> <span class="subject-content">{{ $courriersSortant->subject }}</span>
        </div>
        
        <!-- SALUTATION -->
        <div class="salutation">
            <strong>{{ $courriersSortant->salutation }},</strong>
        </div>
        
        <!-- BODY -->
        <div class="letter-body">
            {!! nl2br(e($courriersSortant->body)) !!}
        </div>
        
        <!-- CLOSING -->
        <div class="closing-text">
            <p>Kindly acknowledge receipt of this Letter of Protest by countersigning and returning one copy to us.</p>
            <p>Yours faithfully,</p>
        </div>
        
        <!-- SIGNATURE -->
        <div class="signature-block">
            <div class="name">{{ $courriersSortant->signed_by }}</div>
            <div class="title">{{ $courriersSortant->signed_title }}</div>
            @if($courriersSortant->signed_on_behalf_of)
                <div class="behalf">On behalf of {{ $courriersSortant->signed_on_behalf_of }}</div>
            @endif
        </div>
        
        <!-- ACKNOWLEDGMENT -->
        <div class="acknowledgment-section">
            <div class="ack-title">Acknowledge by {{ $courriersSortant->to_title }}</div>
            <div>{{ $courriersSortant->to_title }}, {{ $courriersSortant->to_vessel ?? $courriersSortant->to_name }}</div>
            <div class="ack-field">Name: _____________________</div>
            <div class="ack-field">Date / Time: _____________________</div>
            <div class="ack-field">Signature / Stamp: _____</div>
        </div>
    </div>
    
    <!-- FOOTER -->
    <div class="footer-section">
        <div class="footer-tagline">
            Marine Intelligency & Trade, l'intelligence maritime au service du portuaire
        </div>
        
        <table class="footer-table">
            <tr>
                <td class="header-cell">Référence</td>
                <td class="header-cell">Edited by / Release Date</td>
                <td class="header-cell">Duration of archives</td>
                <td class="header-cell">Revision Date</td>
            </tr>
            <tr>
                <td>CAI / MIT /22</td>
                <td>General Manager / 02/02/2022</td>
                <td>Illimité</td>
                <td>-</td>
            </tr>
        </table>
        
        <div class="footer-logos">
            <div class="footer-logo-item">
                <img src="{{ public_path('images/logIm.jpeg') }}" alt="FIEM">
            </div>
        </div>
    </div>
</body>
</html>