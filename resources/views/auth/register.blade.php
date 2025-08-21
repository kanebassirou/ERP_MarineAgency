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
            /* background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); */
        }
        
        .form-section {
            background: white;
            border-radius: 20px;
            /* box-shadow: 0 10px 30px rgba(0,0,0,0.1); */
        }
        
        .promo-section {
            /* background: linear-gradient(135deg, #20c997 0%, #198754 100%); */
            background : #205D6D;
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
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 8px 12px;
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
            box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #205D6D 0%, #205D6D 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-register:hover {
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
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="container-fluid h-100">
            <div class="row h-100">
                <!-- Section Formulaire -->
                <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                    <div class="form-section w-100" style="max-width: 600px;">
                        <!-- Logo et Titre -->
                        <div class=" ">
                            <div class="logo text-center ">
                                <img src="{{ asset('build/assets/logo.png') }}" alt="Marine Intelligence & Trade" class="me-2" style="height: 100px; width: auto;">
                                <!-- Marine Intelligence & Trade -->
                            </div>
                            <h2 class="fw-bold text-dark mb-2">Créer un nouveau compte</h2>
                            <p class="text-muted">Ce n'est pas difficile, il suffit de saisir quelques données et c'est fait tout de suite!</p>
                        </div>

                        <!-- Message d'erreur -->
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Erreur !</strong> Veuillez corriger les erreurs suivantes :
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Formulaire -->
    <form method="POST" action="{{ route('register') }}">
        @csrf

                            <!-- Prénom et Nom -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                           id="prenom" name="prenom" placeholder="Prénom" 
                                           value="{{ old('prenom') }}" required>
                                    @error('prenom')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" placeholder="Nom" 
                                           value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
        </div>

                            <!-- Téléphone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" placeholder="Téléphone" 
                                       value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
        </div>

                            <!-- Adresse -->
                            <div class="mb-3">
                                <label for="address" class="form-label">Adresse</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                       id="address" name="address" placeholder="Adresse" 
                                       value="{{ old('address') }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" placeholder="Email" 
                                       value="{{ old('email') }}" required>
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

                            <!-- Confirmation mot de passe -->
                            <div class="mb-4 position-relative">
                                <label for="password_confirmation" class="form-label">Confirmation de mot de passe</label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" 
                                       placeholder="Confirmer votre mot de passe" required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="bi bi-eye" id="password_confirmation-eye"></i>
                                </button>
                            </div>

                            <!-- Conditions -->
                            <div class="mb-4">
                                <p class="text-muted small">
                                    En vous inscrivant, vous acceptez les 
                                    <a href="#" class="text-decoration-none">conditions d'utilisation</a> 
                                    et la 
                                    <a href="#" class="text-decoration-none">politique de confidentialité</a> 
                                    de l'entreprise
                                    </p>
        </div>

                            <!-- Bouton d'inscription -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-register btn-lg text-white">
                                    <i class="bi bi-person-plus me-2"></i>
                                    S'enregistrer
                                </button>
                            </div>
                        </form>

                        <!-- Lien de connexion -->
                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Avez-vous un compte? 
                                <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #205D6D;">
                                    connectez-vous ?
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Section Promotionnelle -->
                <div class="col-lg-6 promo-section d-flex align-items-center justify-content-center p-5 position-relative">
                    <!-- Icônes flottantes -->
                    <i class="bi bi-graph-up floating-icon"></i>
                    <i class="bi bi-gear floating-icon"></i>
                    <i class="bi bi-person-plus floating-icon"></i>
                    <i class="bi bi-file-earmark-text floating-icon"></i>
                    <i class="bi bi-coin floating-icon"></i>
                    <i class="bi bi-shield-check floating-icon"></i>

                    <!-- Contenu promotionnel -->
                    <div class="text-center text-white position-relative" style="z-index: 2;">
                        <h1 class="display-4  mb-4">Marine Intelligence & Trade</h1>
                        <p class="lead mb-0">
                            Allez, inscrivez-vous et plongez dans le monde passionnant de la technologie financière. 
                            Conçue pour répondre à vos besoins comptables les plus complexes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
