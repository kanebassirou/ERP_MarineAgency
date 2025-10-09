@php
    $c = $courrier ?? $courriersNormaux;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $c->reference_number }} - {{ $c->subject }}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .letter-header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .letter-footer {
            border-top: 2px solid #0d6efd;
            padding-top: 15px;
            margin-top: 20px;
        }
        .company-logo {
            width: 60px;
            height: 60px;
            background: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
            float: left;
            margin-right: 15px;
        }
        .letter-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0;
            color: #0d6efd;
            text-transform: uppercase;
        }
        .reference-number {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .letter-body {
            margin: 20px 0;
            text-align: justify;
        }
        .signature-section {
            margin-top: 30px;
        }
        .acknowledgment-section {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 3px;
        }
        .footer-info {
            font-size: 10px;
            color: #6c757d;
            text-align: center;
            margin-top: 20px;
        }
        .stamp-placeholder {
            width: 80px;
            height: 80px;
            border: 2px dashed #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: #0d6efd;
            font-size: 10px;
            text-align: center;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .row {
            display: flex;
            margin-bottom: 10px;
        }
        .col-md-6 {
            width: 50%;
            padding-right: 10px;
        }
        .col-md-8 {
            width: 66.67%;
        }
        .col-md-4 {
            width: 33.33%;
        }
        .col-md-2 {
            width: 16.67%;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .mb-1 { margin-bottom: 5px; }
        .mb-2 { margin-bottom: 10px; }
        .mb-3 { margin-bottom: 15px; }
        .mb-4 { margin-bottom: 20px; }
        .mt-3 { margin-top: 15px; }
        .mt-4 { margin-top: 20px; }
        .py-2 { padding: 10px 0; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        th, td {
            padding: 5px;
            text-align: left;
        }
        .table-borderless th,
        .table-borderless td {
            border: none;
        }
        .badge {
            padding: 3px 6px;
            font-size: 10px;
            border-radius: 3px;
        }
        .bg-warning { background-color: #ffc107; color: #000; }
        .bg-success { background-color: #198754; color: #fff; }
    </style>
</head>
<body>
    <!-- En-tête de l'entreprise -->
    <div class="letter-header clearfix">
        <div class="company-logo">MIT</div>
        <div style="overflow: hidden;">
            <h3 style="margin: 0; color: #0d6efd; font-size: 16px;">Marine Intelligency Trade</h3>
            <p style="margin: 5px 0; color: #0d6efd; font-size: 10px;">
                RECOGNISED SECURITY ORGANISM (RSO)<br>
                EXPERTISE - CONTROL - INSPECTION - TEST & CALIBRATION - MARINE PROJECT LOGISTIC SUPPORT
            </p>
        </div>
        <div style="clear: both;"></div>
        <div class="text-center mt-3">
            <small style="color: #0d6efd; font-size: 10px;">
                <strong>Jenunate - Satisfy - Progress</strong>
            </small>
        </div>
    </div>

    <!-- Titre de la lettre -->
    <div class="letter-title">
        LETTER OF PROTEST
    </div>

    <!-- Numéro de référence -->
    <div class="reference-number">
        Réf. n° {{ $c->reference_number }}
    </div>

    <!-- Informations du courrier -->
    <div class="row mb-4">
        <div class="col-md-6">
            <strong>From:</strong> {{ $c->from }}<br>
            <strong>On behalf of Receivers:</strong> {{ $c->on_behalf_of_receivers }}<br>
            <strong>Place and date:</strong> {{ $c->place }}, {{ $c->letter_date->format('d F Y') }}
        </div>
        <div class="col-md-6">
            <strong>To:</strong> {{ $c->to_title }}, {{ $c->to_name }}<br>
            @if($c->to_vessel)
                <strong>Vessel:</strong> {{ $c->to_vessel }}<br>
            @endif
            <strong>Owners / Operators</strong>
        </div>
    </div>

    <!-- Objet -->
    <div class="mb-4">
        <strong>Subject:</strong> {{ $c->subject }}
    </div>

    <!-- Salutation -->
    <div class="mb-3">
        {{ $c->salutation }}
    </div>

    <!-- Corps de la lettre -->
    <div class="letter-body">
        {!! nl2br(e($c->body)) !!}
    </div>

    <!-- Signature -->
    <div class="signature-section">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>{{ $c->signed_by }}</strong><br>
                    {{ $c->signed_title }}<br>
                    @if($c->signed_on_behalf_of)
                        On behalf of {{ $c->signed_on_behalf_of }}
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="stamp-placeholder">
                    Signature / Stamp
                </div>
            </div>
        </div>
    </div>

    <!-- Section d'accusé de réception -->
    <div class="acknowledgment-section">
        <h6 style="margin-bottom: 15px;"><strong>Acknowledge by Master</strong></h6>
        <div class="row">
            <div class="col-md-6">
                <strong>Master, {{ $c->to_vessel ?: 'M/V [VESSEL_NAME]' }}</strong><br>
                <strong>Name:</strong> __________________<br>
                <strong>Date / Time:</strong> ___________<br>
                <strong>Signature / Stamp:</strong> _____
            </div>
            <div class="col-md-6">
                <div class="stamp-placeholder">
                    Master's Stamp
                </div>
            </div>
        </div>
    </div>

    <!-- Pied de page -->
    <div class="letter-footer">
        <div class="row">
            <div class="col-md-8">
                <table class="table-borderless">
                    <tr>
                        <td><strong>Reference</strong></td>
                        <td>CAI/MIT/22</td>
                        <td><strong>Edited by / Revision Date</strong></td>
                        <td>General Manager / 02/03/2022</td>
                    </tr>
                    <tr>
                        <td><strong>Duration of archives</strong></td>
                        <td>10 ans</td>
                        <td><strong>Revision Date</strong></td>
                        <td>02/03/2022</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-4 text-end">
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <div class="text-center">
                        <div style="width: 40px; height: 40px; border: 2px solid #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 8px; color: #0d6efd;">
                            UNAPP<br>Associate<br>Member
                        </div>
                    </div>
                    <div class="text-center">
                        <div style="width: 40px; height: 40px; border: 2px solid #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 8px; color: #0d6efd;">
                            MASA<br>Associate<br>Member
                        </div>
                    </div>
                    <div class="text-center">
                        <div style="width: 60px; height: 30px; border: 2px solid #0d6efd; display: flex; align-items: center; justify-content: center; font-size: 6px; color: #0d6efd;">
                            SHIPEXPERTS<br>Where Expertise<br>Matters
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations de statut -->
    <div class="footer-info">
        <p class="mb-1">
            <strong>Statut:</strong>
            @if($c->status == 'draft')
                <span class="badge bg-warning">Brouillon</span>
            @elseif($c->status == 'sent')
                <span class="badge bg-success">Envoyé</span>
            @endif
            | <strong>Type:</strong>
            @switch($c->template_type)
                @case('letter_of_protest')
                    Lettre de Protestation
                    @break
                @case('official_letter')
                    Lettre Officielle
                    @break
                @default
                    Personnalisé
            @endswitch
        </p>
        <p class="mb-0">
            <strong>Créé le:</strong> {{ $c->created_at->format('d/m/Y H:i') }} |
            <strong>Modifié le:</strong> {{ $c->updated_at->format('d/m/Y H:i') }}
        </p>
    </div>
</body>
</html>
