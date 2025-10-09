<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $courrier->subject }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px solid #0d6efd;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0d6efd;
            margin: 0;
            font-size: 24px;
        }
        .reference {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #0d6efd;
            margin-bottom: 20px;
        }
        .reference strong {
            color: #0d6efd;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-label {
            font-weight: bold;
            color: #495057;
            display: inline-block;
            width: 150px;
        }
        .content {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .signature {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #198754;
            color: white;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <h1>📧 Courrier Officiel</h1>
            <p style="color: #6c757d; margin: 5px 0 0 0;">Marine Intelligence & Trade S.A.S.</p>
        </div>

        <!-- Référence -->
        <div class="reference">
            <strong>Référence:</strong> {{ $courrier->reference_number }}<br>
            <strong>Date:</strong> {{ \Carbon\Carbon::parse($courrier->letter_date)->format('d/m/Y') }}
        </div>

        <!-- Informations -->
        <div class="info-section">
            <p><span class="info-label">De:</span> {{ $courrier->from }}</p>
            @if($courrier->on_behalf_of_receivers)
                <p><span class="info-label">Au nom de:</span> {{ $courrier->on_behalf_of_receivers }}</p>
            @endif
            <p><span class="info-label">À:</span> {{ $courrier->to_name }}</p>
            @if($courrier->to_vessel)
                <p><span class="info-label">Navire:</span> {{ $courrier->to_vessel }}</p>
            @endif
            <p><span class="info-label">Titre:</span> {{ $courrier->to_title }}</p>
            <p><span class="info-label">Objet:</span> <strong>{{ $courrier->subject }}</strong></p>
        </div>

        <!-- Salutation -->
        @if($courrier->salutation)
        <p style="margin-top: 30px;"><strong>{{ $courrier->salutation }},</strong></p>
        @endif

        <!-- Corps du message -->
        <div class="content">
            {!! nl2br(e($courrier->body)) !!}
        </div>

        <!-- Signature -->
        <div class="signature">
            @if($courrier->signed_by)
                <p style="margin: 5px 0;"><strong>{{ $courrier->signed_by }}</strong></p>
            @endif
            @if($courrier->signed_title)
                <p style="margin: 5px 0; color: #6c757d;">{{ $courrier->signed_title }}</p>
            @endif
            @if($courrier->signed_on_behalf_of)
                <p style="margin: 5px 0; color: #6c757d;">{{ $courrier->signed_on_behalf_of }}</p>
            @endif
        </div>

        <!-- Note pièces jointes -->
        @if($courrier->attachments && count($courrier->attachments) > 0)
        <div style="margin-top: 30px; padding: 15px; background-color: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
            <strong>📎 Pièces jointes:</strong> Ce courrier contient {{ count($courrier->attachments) }} pièce(s) jointe(s).
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p><strong>Marine Intelligence & Trade S.A.S.</strong></p>
            <p>Ce courrier a été envoyé automatiquement depuis notre système de gestion des courriers.</p>
            <p>Pour toute question, veuillez nous contacter directement.</p>
        </div>
    </div>
</body>
</html>
