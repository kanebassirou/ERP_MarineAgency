<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tâche Assignée</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .btn { display: inline-block; background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .priority-haute { color: #ffc107; font-weight: bold; }
        .priority-urgente { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <!-- resources/views/emails/tache-assignee.blade.php -->
    <div class="container">
        <div class="header">
            <h2>Nouvelle Tâche Assignée</h2>
        </div>
        
        <div class="content">
            <p>Bonjour {{ $employe->prenom }} {{ $employe->nom }},</p>
            
            <p>Une nouvelle tâche vous a été assignée par <strong>{{ $assigneur->name }}</strong>.</p>
            
            <h3>Détails de la tâche :</h3>
            <ul>
                <li><strong>Titre :</strong> {{ $tache->titre }}</li>
                @if($tache->description)
                <li><strong>Description :</strong> {{ $tache->description }}</li>
                @endif
                <li><strong>Priorité :</strong> 
                    <span class="priority-{{ $tache->priorite }}">
                        {{ ucfirst($tache->priorite) }}
                    </span>
                </li>
                @if($tache->date_echeance)
                <li><strong>Date d'échéance :</strong> {{ $tache->date_echeance->format('d/m/Y') }}</li>
                @endif
                <li><strong>Date d'assignation :</strong> {{ $tache->date_assignation->format('d/m/Y H:i') }}</li>
            </ul>
            
            <p>Merci de prendre en charge cette tâche dans les meilleurs délais.</p>
            
            <p>Cordialement,<br>
            L'équipe de gestion</p>
        </div>
    </div>
</body>
</html>