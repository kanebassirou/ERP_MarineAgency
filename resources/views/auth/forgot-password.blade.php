<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Marine Intelligence & Trade</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <style>
         .auth-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .form-section {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .promo-section {
            background: linear-gradient(135deg, #205D6D 0%, #205D6D 100%);
            position: relative;
            overflow: hidden;
        }

        .promo-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        }

        .floating-icon {
            position: absolute;
            color: white;
            opacity: 0.8;
            font-size: 2rem;
        }

        .floating-icon:nth-child(1) { top: 15%; left: 15%; }
        .floating-icon:nth-child(2) { top: 25%; left: 25%; }
        .floating-icon:nth-child(3) { top: 60%; left: 10%; }
        .floating-icon:nth-child(4) { top: 70%; left: 20%; }
        .floating-icon:nth-child(5) { top: 40%; left: 80%; }
        .floating-icon:nth-child(6) { top: 80%; left: 80%; }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #20c997;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #e9ecef;
            padding: 6px 10px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
            font-size: 14px;
        }

        .btn-reset {
            background: linear-gradient(135deg, #205D6D 0%, #205D6D 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            /* box-shadow: 0 5px 15px rgba(32, 201, 151, 0.4); */
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="container-fluid h-100">
            <div class="row h-100">
                <!-- Section Formulaire -->
                <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                    <div class="form-section p-5 w-100" style="max-width: 500px;">
                        <!-- Logo et Titre -->
                     <div class="text-center mb-4">
                            <div class="logo ">
                                <img src="{{ asset('images/logoMarineAgence-removebg-preview.png') }}" alt="Marine Intelligence & Trade" class="me-2" style="height: 100px; width: auto;">

                            </div>
                            <h2 class="fw-bold text-dark mb-2">Connexion à votre compte</h2>
                            <p class="text-muted">Bienvenue ! Connectez-vous pour accéder à votre espace personnel</p>
                        </div>

                        <!-- Message de statut -->
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Formulaire -->
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" placeholder="Entrez votre adresse e-mail" 
                                       value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Bouton de réinitialisation -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-reset btn-lg text-white">
                                    <i class="bi bi-envelope me-2"></i>
                                    Envoyer le lien de réinitialisation
                                </button>
                            </div>
                        </form>

                        <!-- Liens de navigation -->
                        <div class="text-center">
                            <p class="mb-0">
                                <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #205D6D;">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Retour à la connexion
                                </a>
                            </p>
                        </div>
                    </div>
        </div>

                <!-- Section Promotionnelle -->
                <div class="col-lg-6 promo-section d-flex align-items-center justify-content-center p-5 position-relative">
                    <!-- Icônes flottantes -->
                    <i class="bi bi-shield-lock floating-icon"></i>
                    <i class="bi bi-envelope-check floating-icon"></i>
                    <i class="bi bi-key floating-icon"></i>
                    <i class="bi bi-person-check floating-icon"></i>
                    <i class="bi bi-shield-check floating-icon"></i>
                    <i class="bi bi-lock floating-icon"></i>

                    <!-- Contenu promotionnel -->
                    <div class="text-center text-white position-relative" style="z-index: 2;">
                        <h1 class="display-4 fw-bold mb-4">Sécurité garantie</h1>
                        <p class="lead mb-0">
                            Votre sécurité est notre priorité. Nous utilisons des protocoles de sécurité avancés 
                            pour protéger vos informations personnelles.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
