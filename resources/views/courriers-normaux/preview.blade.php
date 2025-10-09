<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prévisualisation - {{ $courriersNormaux->reference_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            background-color: #f8f9fa;
        }
        .letter-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 40px;
        }
        .letter-header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .letter-footer {
            border-top: 2px solid #0d6efd;
            padding-top: 20px;
            margin-top: 30px;
        }
        .company-logo {
            width: 80px;
            height: 80px;
            background: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        .letter-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
            color: #0d6efd;
        }
        .reference-number {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .letter-body {
            margin: 30px 0;
            text-align: justify;
        }
        .signature-section {
            margin-top: 40px;
        }
        .acknowledgment-section {
            margin-top: 40px;
            padding: 20px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .footer-info {
            font-size: 12px;
            color: #6c757d;
            text-align: center;
            margin-top: 30px;
        }
        .stamp-placeholder {
            width: 120px;
            height: 120px;
            border: 2px dashed #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: #0d6efd;
            font-size: 12px;
            text-align: center;
        }
        @media print {
            body { background: white; }
            .letter-container { box-shadow: none; margin: 0; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <!-- Barre d'outils -->
    <div class="no-print">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <span class="navbar-brand">
                    <i class="bi bi-eye me-2"></i>
                    Prévisualisation - {{ $courriersNormaux->reference_number }}
                </span>
                <div class="navbar-nav ms-auto">
                    <a href="{{ route('courriers-normaux.index') }}" class="nav-link">
                        <i class="bi bi-arrow-left me-1"></i>Retour
                    </a>
                    <a href="{{ route('courriers-normaux.pdf', $courriersNormaux) }}" class="nav-link">
                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                    </a>
                    <button onclick="window.print()" class="btn btn-light btn-sm ms-2">
                        <i class="bi bi-printer me-1"></i>Imprimer
                    </button>
                </div>
            </div>
        </nav>
    </div>

    <div class="container-fluid py-4">
        <div class="letter-container">
            <!-- En-tête de l'entreprise -->
            <div class="letter-header">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <div class="company-logo">MIT</div>
                    </div>
                    <div class="col-md-8">
                        <h3 class="mb-1" style="color: #0d6efd;">Marine Intelligency Trade</h3>
                        <p class="mb-1" style="color: #0d6efd; font-size: 12px;">
                            RECOGNISED SECURITY ORGANISM (RSO)<br>
                            EXPERTISE - CONTROL - INSPECTION - TEST & CALIBRATION - MARINE PROJECT LOGISTIC SUPPORT
                        </p>
                    </div>
                    <div class="col-md-2 text-end">
                        <small style="color: #6c757d;">
                            Zone portuaire, Port Franc, Face à la Direction Général du Port<br>
                            09 BP 9081<br>
                            Tel (226) 22577777 / 90878797<br>
                            Email: information@marine-intelligency.com<br>
                            Site web: www.marine-intelligency.com
                        </small>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <small style="color: #0d6efd;"><strong>Jenunate - Satisfy - Progress</strong></small>
                </div>
            </div>

            <!-- Titre de la lettre -->
            <div class="letter-title">
                LETTER OF PROTEST
            </div>

            <!-- Numéro de référence -->
            <div class="reference-number">
                Réf. n° {{ $courriersNormaux->reference_number }}
            </div>

            <!-- Informations du courrier -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <strong>From:</strong> {{ $courriersNormaux->from }}<br>
                    <strong>On behalf of Receivers:</strong> {{ $courriersNormaux->on_behalf_of_receivers }}<br>
                    <strong>Place and date:</strong> {{ $courriersNormaux->place }}, {{ $courriersNormaux->letter_date->format('d F Y') }}
                </div>
                <div class="col-md-6">
                    <strong>To:</strong> {{ $courriersNormaux->to_title }}, {{ $courriersNormaux->to_name }}<br>
                    @if($courriersNormaux->to_vessel)
                        <strong>Vessel:</strong> {{ $courriersNormaux->to_vessel }}<br>
                    @endif
                    <strong>Owners / Operators</strong>
                </div>
            </div>

            <!-- Objet -->
            <div class="mb-4">
                <strong>Subject:</strong> {{ $courriersNormaux->subject }}
            </div>

            <!-- Salutation -->
            <div class="mb-3">
                {{ $courriersNormaux->salutation }}
            </div>

            <!-- Corps de la lettre -->
            <div class="letter-body">
                {!! nl2br(e($courriersNormaux->body)) !!}
            </div>

            <!-- Signature -->
            <div class="signature-section">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>{{ $courriersNormaux->signed_by }}</strong><br>
                            {{ $courriersNormaux->signed_title }}<br>
                            @if($courriersNormaux->signed_on_behalf_of)
                                On behalf of {{ $courriersNormaux->signed_on_behalf_of }}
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
                <h6 class="mb-3"><strong>Acknowledge by Master</strong></h6>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Master, {{ $courriersNormaux->to_vessel ?: 'M/V [VESSEL_NAME]' }}</strong><br>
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
                        <table class="table table-sm table-borderless">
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
                        <div class="d-flex justify-content-end gap-3">
                            <div class="text-center">
                                <div style="width: 60px; height: 60px; border: 2px solid #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #0d6efd;">
                                    UNAPP<br>Associate<br>Member
                                </div>
                            </div>
                            <div class="text-center">
                                <div style="width: 60px; height: 60px; border: 2px solid #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #0d6efd;">
                                    MASA<br>Associate<br>Member
                                </div>
                            </div>
                            <div class="text-center">
                                <div style="width: 80px; height: 40px; border: 2px solid #0d6efd; display: flex; align-items: center; justify-content: center; font-size: 8px; color: #0d6efd;">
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
                    @if($courriersNormaux->status == 'draft')
                        <span class="badge bg-warning">Brouillon</span>
                    @elseif($courriersNormaux->status == 'sent')
                        <span class="badge bg-success">Envoyé</span>
                    @endif
                    | <strong>Type:</strong>
                    @switch($courriersNormaux->template_type)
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
                    <strong>Créé le:</strong> {{ $courriersNormaux->created_at->format('d/m/Y H:i') }} |
                    <strong>Modifié le:</strong> {{ $courriersNormaux->updated_at->format('d/m/Y H:i') }}
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
