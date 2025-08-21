# Configuration et Installation - Marine Intelligence Gestion

## Configuration de l'environnement

### 1. Vérification des prérequis

#### PHP
- ✅ Version PHP : 8.1+ (Actuel : 10.48.29)
- ✅ Extensions requises : BCMath, Ctype, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

#### Composer
- ✅ Composer installé et configuré
- ✅ Dépendances installées avec `composer install`

#### Node.js et npm
- ✅ Node.js installé
- ✅ npm installé
- ✅ Dépendances installées avec `npm install`

### 2. Configuration de la base de données

#### Fichier .env
```env
APP_NAME="Marine Intelligence Gestion"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=marine_intelligence
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

#### Création de la base de données
```sql
CREATE DATABASE marine_intelligence CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Installation et configuration

#### Étape 1 : Installation des dépendances
```bash
# Dépendances PHP
composer install

# Dépendances Node.js
npm install
```

#### Étape 2 : Configuration de l'environnement
```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Configurer la base de données dans .env
# Modifier les paramètres DB_* selon votre configuration
```

#### Étape 3 : Base de données
```bash
# Exécuter les migrations
php artisan migrate

# Créer les liens symboliques
php artisan storage:link
```

#### Étape 4 : Compilation des assets
```bash
# Développement
npm run dev

# Production
npm run build
```

### 4. Création d'un utilisateur de test

#### Option 1 : Via Tinker
```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin',
    'email' => 'admin@marineintelligence.com',
    'password' => Hash::make('password123'),
    'email_verified_at' => now(),
]);

exit
```

#### Option 2 : Via Seeder
```bash
php artisan make:seeder UserSeeder
```

```php
// database/seeders/UserSeeder.php
public function run()
{
    User::create([
        'name' => 'Admin',
        'email' => 'admin@marineintelligence.com',
        'password' => Hash::make('password123'),
        'email_verified_at' => now(),
    ]);
}
```

```bash
php artisan db:seed --class=UserSeeder
```

### 5. Vérification de l'installation

#### Test du serveur
```bash
php artisan serve
```

#### Vérification des routes
```bash
php artisan route:list
```

#### Vérification de la base de données
```bash
php artisan migrate:status
```

### 6. Configuration des composants

#### Vérification des composants
- ✅ `resources/views/components/sidebar.blade.php`
- ✅ `resources/views/components/header.blade.php`
- ✅ `resources/views/layouts/app.blade.php`

#### Vérification des vues
- ✅ `resources/views/achats.blade.php`
- ✅ `resources/views/dashboard.blade.php`
- ✅ `resources/views/gestion-stock.blade.php`

#### Vérification des contrôleurs
- ✅ `app/Http/Controllers/AchatController.php`
- ✅ `app/Http/Controllers/DevisController.php`
- ✅ `app/Http/Controllers/ProfileController.php`

### 7. Configuration de Vite

#### Fichier vite.config.js
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
```

#### Fichier package.json
```json
{
    "scripts": {
        "dev": "vite",
        "build": "vite build",
        "watch": "vite build --watch"
    }
}
```

### 8. Test de l'application

#### Accès à l'application
1. Ouvrir http://localhost:8000
2. Se connecter avec :
   - Email : admin@marineintelligence.com
   - Mot de passe : password123

#### Test de la navigation
1. Vérifier que le dashboard se charge
2. Cliquer sur "Achats" dans le sidebar
3. Vérifier que le sidebar et le header restent visibles
4. Tester les onglets et fonctionnalités

### 9. Résolution des problèmes

#### Problème : Assets non compilés
```bash
npm run dev
# ou
npm run build
```

#### Problème : Cache Laravel
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

#### Problème : Base de données
```bash
php artisan migrate:fresh
php artisan db:seed
```

#### Problème : Permissions
```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

### 10. Configuration de production

#### Optimisation
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

#### Variables d'environnement
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=marine_intelligence_prod
DB_USERNAME=user_prod
DB_PASSWORD=password_prod
```

### 11. Structure finale attendue

```
marineintelligencygestion/
├── app/
│   ├── Http/Controllers/
│   │   ├── AchatController.php
│   │   ├── DevisController.php
│   │   └── ProfileController.php
│   └── Models/
│       ├── Achat.php
│       ├── Devis.php
│       └── User.php
├── resources/
│   ├── views/
│   │   ├── components/
│   │   │   ├── sidebar.blade.php
│   │   │   └── header.blade.php
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   └── achats.blade.php
│   ├── css/
│   │   └── app.css
│   └── js/
│       └── app.js
├── routes/
│   └── web.php
├── .env
├── composer.json
├── package.json
└── vite.config.js
```

### 12. Validation finale

#### Checklist de validation
- [ ] ✅ Serveur Laravel fonctionne
- [ ] ✅ Base de données connectée
- [ ] ✅ Migrations exécutées
- [ ] ✅ Assets compilés
- [ ] ✅ Utilisateur de test créé
- [ ] ✅ Page de connexion accessible
- [ ] ✅ Dashboard accessible après connexion
- [ ] ✅ Page achats accessible avec sidebar/header
- [ ] ✅ Navigation fonctionnelle
- [ ] ✅ Styles appliqués correctement

#### Résultat attendu
L'application doit être entièrement fonctionnelle avec :
- Authentification utilisateur
- Navigation via sidebar
- Header avec informations utilisateur
- Page achats avec tous les composants visibles
- Design responsive et moderne
- Fonctionnalités complètes (onglets, tableau, modal)

### 13. Support et maintenance

#### Logs
- Laravel : `storage/logs/laravel.log`
- Vite : Console du navigateur
- Base de données : Logs MySQL/PostgreSQL

#### Commandes de maintenance
```bash
# Vérifier l'état de l'application
php artisan about

# Vérifier les routes
php artisan route:list

# Vérifier la configuration
php artisan config:show

# Vérifier les migrations
php artisan migrate:status

# Vérifier les composants
php artisan view:clear
```

#### Mise à jour
```bash
# Mettre à jour les dépendances PHP
composer update

# Mettre à jour les dépendances Node.js
npm update

# Recompiler les assets
npm run build
```


