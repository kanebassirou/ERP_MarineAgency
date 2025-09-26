<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarineAgency - Gestion Intelligente</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <style>
        .auth-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .form-section {
            /* background: white; */
            border-radius: 20px;
            /* box-shadow: 0 10px 30px rgba(0,0,0,0.1); */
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

        .form-control:focus {
            border-color: #20c997;
            
        }

        .btn-login {
            background: linear-gradient(135deg, #205D6D 0%, #205D6D 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(32, 201, 151, 0.4);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 70%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: #205D6D;
        }

        .form-check-input:checked {
            background-color: #205D6D;
            border-color: #205D6D;
        }

        .form-check-input:focus {
            border-color: #205D6D;
            box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.25);
        }
        
        /* Styles pour le pied de page */
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 20px 0;
            text-align: center;
            font-size: 14px;
        }

        .footer a {
            color: #20c997;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #17a2b8;
            text-decoration: underline;
        }

        .main-content {
            min-height: calc(100vh - 60px);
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

                        <!-- Formulaire -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" placeholder="Email"
                                       value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
        </div>

                            <!-- Mot de passe -->
                            <div class="mb-3 position-relative">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" placeholder="Mot de passe" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="bi bi-eye" id="password-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
        </div>

                            <!-- Se souvenir de moi et Mot de passe oublié -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">
                                            Se souvenir de moi
            </label>
        </div>
                                </div>
                                <div class="col-md-6 text-end">
            @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: #205D6D;">
                                            Mot de passe oublié ?
                </a>
            @endif
                                </div>
                            </div>

                            <!-- Bouton de connexion -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-login btn-lg text-white">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Se connecter
                                </button>
                            </div>

                            <!-- Séparateur -->
                            <div class="text-center mb-3">
                                <span class="text-muted">ou</span>
                            </div>

                            <!-- Connexion avec Google -->
                            <div class="d-grid mb-4">
                                <button type="button" class="btn btn-outline-secondary btn-lg">
                                    <i class="bi bi-google me-2"></i>
                                    Continuer avec Google
                                </button>
                            </div>
                        </form>

                        <!-- Lien d'inscription -->
{{--                        <div class="text-center">--}}
{{--                            <p class="mb-0">--}}
{{--                                Vous n'avez pas de compte? --}}
{{--                                <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #205D6D;">--}}
{{--                                    Créez-en un maintenant--}}
{{--                                </a>--}}
{{--                            </p>--}}
{{--                        </div>--}}
                    </div>
                </div>

                <!-- Section Promotionnelle -->
                <div class="col-lg-6 promo-section d-flex align-items-center justify-content-center p-5 position-relative">
                    <!-- Icônes flottantes -->
                    <i class="bi bi-graph-up floating-icon"></i>
                    <i class="bi bi-gear floating-icon"></i>
                    <i class="bi bi-person-check floating-icon"></i>
                    <i class="bi bi-file-earmark-text floating-icon"></i>
                    <i class="bi bi-coin floating-icon"></i>
                    <i class="bi bi-shield-check floating-icon"></i>

                    <!-- Contenu promotionnel -->
                    <div class="text-center text-white position-relative" style="z-index: 2;">
                        <h1 class="display-4  mb-4"> Marine Intelligency & Trade</h1>
                        <p class="lead mb-0">
                            Reconnectez-vous et reprenez le contrôle de vos finances.
                            Notre plateforme vous accompagne dans tous vos projets comptables.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <p class="mb-0">
                Tous droits réservés © 
                <a href="https://ingenieur-gbadamassi.com" target="_blank">ING GBAA</a>
            </p>
        </div>
    </footer>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');

            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('bi-eye');
                eye.classList.add('bi-eye-slash');
            } else {
                field.type = 'password';
                eye.classList.remove('bi-eye-slash');
                eye.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
