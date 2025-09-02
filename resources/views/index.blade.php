<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarineAgency - Gestion Intelligente</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-water me-2"></i>
                MarineAgency
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="bi bi-house me-1"></i>Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-gear me-1"></i>Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-person-circle me-1"></i>Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h1 class="h3 mb-0">
                            <i class="bi bi-water me-2"></i>
                            Bienvenue sur MarineAgency
                        </h1>
                    </div>
                    <div class="card-body">
                        <p class="lead">Ici c'est le début du projet de gestion intelligente marine</p>
                        
                        <!-- Exemples d'icônes Bootstrap -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h5><i class="bi bi-house text-primary me-2"></i>Icône Maison</h5>
                                <p>Utilisation de l'icône maison avec la classe <code>bi bi-house</code></p>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="bi bi-person-circle text-success me-2"></i>Icône Profil</h5>
                                <p>Utilisation de l'icône profil avec la classe <code>bi bi-person-circle</code></p>
                            </div>
                        </div>

                        <!-- Boutons d'exemple -->
                        <div class="mt-4">
                            <h5>Exemples de boutons Bootstrap :</h5>
                            <button class="btn btn-primary me-2">
                                <i class="bi bi-check-circle me-1"></i>Bouton Primaire
                            </button>
                            <button class="btn btn-success me-2">
                                <i class="bi bi-plus-circle me-1"></i>Bouton Succès
                            </button>
                            <button class="btn btn-warning me-2">
                                <i class="bi bi-exclamation-triangle me-1"></i>Bouton Avertissement
                            </button>
                            <button class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>Bouton Danger
                            </button>
                        </div>

                        <!-- Alertes d'exemple -->
                        <div class="mt-4">
                            <h5>Exemples d'alertes :</h5>
                            <div class="alert alert-info" role="alert">
                                <i class="bi bi-info-circle me-2"></i>
                                Ceci est une alerte d'information avec Bootstrap Icons !
                            </div>
                            <div class="alert alert-success" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                Configuration réussie de Bootstrap et Bootstrap Icons !
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">
                <i class="bi bi-c-circle me-1"></i>
                2024 MarineAgency - Tous droits réservés
            </p>
        </div>
    </footer>
      @yield('scripts')
</body>
</html>
