<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notification->titre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .note-details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-brouillon { background: #6c757d; color: white; }
        .status-soumise { background: #ffc107; color: #000; }
        .status-validee { background: #28a745; color: white; }
        .status-refusee { background: #dc3545; color: white; }
        .status-remboursee { background: #007bff; color: white; }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 10px 0;
        }
        .btn:hover {
            background: #0056b3;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
            font-size: 14px;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🧾 ERP System</h1>
        <h2>{{ $notification->titre }}</h2>
    </div>

    <div class="content">
        <p>Bonjour <strong>{{ $utilisateur->name }}</strong>,</p>
        
        <p>{{ $notification->message }}</p>

        <div class="note-details">
            <h3>📋 Détails de la note de frais</h3>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <div>
                    <strong>Numéro :</strong> {{ $noteFrais->numero }}<br>
                    <strong>Date :</strong> {{ $noteFrais->date->format('d/m/Y') }}<br>
                    <strong>Employé :</strong> {{ $noteFrais->employe->nom_complet }}
                </div>
                <div>
                    <span class="status-badge status-{{ $noteFrais->statut }}">
                        {{ ucfirst($noteFrais->statut) }}
                    </span>
                </div>
            </div>

            @if($noteFrais->objet)
                <p><strong>Objet :</strong> {{ $noteFrais->objet }}</p>
            @endif

            <div style="background: #e9ecef; padding: 15px; border-radius: 5px; text-align: center;">
                <p style="margin: 0; color: #495057;">Montant total</p>
                <div class="amount">{{ number_format($noteFrais->montant_total_ttc, 2, ',', ' ') }} €</div>
                @if($noteFrais->montant_total_tva > 0)
                    <small style="color: #6c757d;">
                        dont {{ number_format($noteFrais->montant_total_tva, 2, ',', ' ') }} € de TVA
                    </small>
                @endif
            </div>

            @if($noteFrais->depenses->count() > 0)
                <h4>📝 Dépenses incluses :</h4>
                <ul>
                    @foreach($noteFrais->depenses as $depense)
                        <li>
                            <strong>{{ $depense->typeDepense->nom }}</strong> - 
                            {{ number_format($depense->montant_ttc, 2, ',', ' ') }} €
                            <br><small style="color: #6c757d;">{{ $depense->description }}</small>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($noteFrais->statut === 'refusee' && $noteFrais->motif_refus)
                <div style="background: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; margin-top: 15px;">
                    <strong style="color: #721c24;">❌ Motif de refus :</strong><br>
                    <span style="color: #721c24;">{{ $noteFrais->motif_refus }}</span>
                </div>
            @endif

            @if($noteFrais->commentaire_validation)
                <div style="background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin-top: 15px;">
                    <strong style="color: #155724;">💬 Commentaire du validateur :</strong><br>
                    <span style="color: #155724;">{{ $noteFrais->commentaire_validation }}</span>
                </div>
            @endif
        </div>

        <div style="text-align: center;">
            <a href="{{ $urlNoteFrais }}" class="btn">
                👁️ Voir la note de frais complète
            </a>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #d1ecf1; border-radius: 5px;">
            <h4 style="color: #0c5460;">ℹ️ Prochaines étapes</h4>
            @switch($noteFrais->statut)
                @case('brouillon')
                    <p style="color: #0c5460; margin: 0;">La note est en cours de rédaction. Elle doit être soumise pour validation.</p>
                    @break
                @case('soumise')
                    <p style="color: #0c5460; margin: 0;">La note est en attente de validation par un manager.</p>
                    @break
                @case('validee')
                    <p style="color: #0c5460; margin: 0;">La note est validée et en attente de remboursement.</p>
                    @break
                @case('refusee')
                    <p style="color: #0c5460; margin: 0;">La note a été refusée. Vous pouvez la modifier et la resoumettre.</p>
                    @break
                @case('remboursee')
                    <p style="color: #0c5460; margin: 0;">Le remboursement a été effectué. Processus terminé.</p>
                    @break
            @endswitch
        </div>
    </div>

    <div class="footer">
        <p>📧 Cet email a été envoyé automatiquement par le système ERP.<br>
        Merci de ne pas répondre à cet email.</p>
        
        <p>🕒 Envoyé le {{ now()->format('d/m/Y à H:i') }}</p>
        
        <hr style="border: none; border-top: 1px solid #dee2e6; margin: 20px 0;">
        
        <p><strong>ERP System</strong> - Gestion des Notes de Frais<br>
        <small>Système de gestion intégré pour votre entreprise</small></p>
    </div>
</body>
</html>