<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirection - Gestion des Stocks</title>
</head>
<body>
    <script>
        // Redirection automatique vers la nouvelle vue des stocks
        window.location.href = "{{ route('stocks.index') }}";
    </script>
    <p>Redirection en cours vers la gestion des stocks...</p>
</body>
</html>

