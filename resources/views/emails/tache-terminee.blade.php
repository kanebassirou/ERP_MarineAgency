<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tâche Terminée</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .success { color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <!-- resources/views/emails/tache-terminee.blade.php -->
    <div class="container">
        <div class="header">
            <h2>Tâche Terminée</h2>
        </div>
        
        <div class="content">
            <p>Bonjour {{ $assigneur->name }},</p>
            
            <p>Nous vous informons qu'une tâche que vous avez assignée a été <span class="success">terminée</span>.</p>
            
            <h3>Détails de la tâche :</h3>
            <ul>
                <li><strong>Titre :</strong> {{ $tache->titre }}</li>
                @if($tache->description)
                <li><strong>Description :</strong> {{ $tache->description }}</li>
                @endif
                <li><strong>Assignée à :</strong> {{ $employe->prenom }} {{ $employe->nom }}</li>
                <li><strong>Date d'assignation :</strong> {{ $tache->date_assignation->format('d/m/Y H:i') }}</li>
                @if($tache->date_demarrage)
                <li><strong>Date de démarrage :</strong> {{ $tache->date_demarrage->format('d/m/Y H:i') }}</li>
                @endif
                <li><strong>Date de completion :</strong> {{ $tache->date_completion->format('d/m/Y H:i') }}</li>
            </ul>
            
            <p>La tâche a été terminée par {{ $employe->prenom }} {{ $employe->nom }}.</p>
            
            <p>Cordialement,<br>
            L'équipe de gestion</p>
        </div>
    </div>
</body>
</html>