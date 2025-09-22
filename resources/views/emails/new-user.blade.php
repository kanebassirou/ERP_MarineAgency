<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Email de Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f8fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #052c65;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }
        .content {
            padding: 25px;
            color: #333333;
            line-height: 1.6;
        }
        .content h2 {
            color: #052c65;
            font-size: 20px;
        }
        .content p {
            margin-bottom: 15px;
        }
        .highlight {
            background-color: #ff6600;
            color: #fff;
            padding: 6px 12px;
            border-radius: 4px;
            display: inline-block;
            font-weight: bold;
        }
        .footer {
            background-color: #f0f2f5;
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #666666;
        }
        .footer a {
            color: #ff6600;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>Bonjour cher collaborateur</h1>
    </div>

    <!-- Content -->
    <div class="content">
        <h2>Bonjour {{ $data['name'] }} {{ $data['prenom'] }},</h2>
        <p>Pour avoir accès à l'application, voici vos informations de connexion</p>
        <p><strong>Email :</strong> <span class="">{{ $data['email'] }}</span></p>
        <p><strong>Mot de passe : </strong> {{ $data['password'] }}</p>
        <p><strong>Lien de connexion : </strong> <a href="{{ route('login') }}"> Cliquez ici</a></p>
        <p>Veuiller modifier vos information une fois connecter sur l'application</p>
        <br>
        <p>Cordialement,<br><strong>L’équipe Support</strong></p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; {{ date('Y') }}  - Tous droits réservés.</p>
    </div>
</div>
</body>
</html>
