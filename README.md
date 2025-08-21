# Marine Intelligence Gestion - Système ERP

## Description
Système de gestion d'entreprise (ERP) développé avec Laravel pour la gestion des achats, stocks, ventes et autres modules métier.

## Problème résolu : Duplication d'interface dans les modules

### Cause du problème identifiée
Le fichier `resources/views/layouts/app.blade.php` contenait des marqueurs de conflit Git et du contenu dupliqué causant l'affichage en double des éléments d'interface.

### Solution implémentée
1. **Nettoyage du layout principal** - Suppression des marqueurs de conflit et contenu dupliqué
2. **Vérification des composants** - Validation de la structure sidebar et header
3. **Optimisation du layout** - Structure simplifiée avec `@yield('content')` uniquement
4. **Documentation de résolution** - Guide pour éviter les conflits futurs

✅ **Statut** : Résolu - L'interface s'affiche maintenant correctement sans duplication.

## Module de Facturation - Nouvelles Fonctionnalités ✨

### Fonctionnalités ajoutées
- **🧾 Création automatique de factures** depuis les devis acceptés
- **⚡ Génération automatique Pro Forma** dès la création d'un devis ✨ *Nouveau*
- **📊 Gestion intelligente de la TVA** (avec/sans TVA selon le devis)
- **📋 Types de factures** : Pro Forma, Avec TVA, Sans TVA
- **🔄 Gestion des statuts** : Brouillon, Envoyée, Payée, En retard, Annulée
- **📈 Statistiques avancées** par type et statut de facture
- **🔗 Liaison devis-facture** bidirectionnelle
- **📑 Onglet dédié Pro Forma** dans le module de vente

### Workflow automatisé ⚡
1. **Création devis** → **Facture Pro Forma générée automatiquement**
2. **Numérotation PF####** → Factures Pro Forma avec séquence dédiée
3. **Affichage intégré** → Onglet "Factures Pro Forma" dans le module vente
4. **Devis accepté** → Option de créer facture définitive (TVA/Sans TVA)

### Avantages du nouveau système
- ✅ **Aucune action manuelle** pour les factures Pro Forma
- ✅ **Traçabilité complète** devis ↔ facture
- ✅ **Présentation client immédiate** avec PDF professionnel
- ✅ **Gestion centralisée** depuis le module de vente

### Workflow de facturation
1. **Devis accepté** → Boutons de facturation disponibles
2. **Création automatique** → Type déterminé selon la TVA du devis
3. **Numérotation intelligente** → PF#### (Pro Forma), FTV#### (Avec TVA), FST#### (Sans TVA)
4. **Gestion du cycle de vie** → Statuts et actions contextuelles

### Modèles mis à jour
- **Devis** : Champs TVA, liaison facture, méthodes de validation
- **Facture** : Types, statuts, relations, méthodes de création automatique

📖 **Documentation complète** : `docs/modules/FACTURATION.md` et `docs/modules/WORKFLOW_PRO_FORMA.md`

### ✅ Fonctionnalités Opérationnelles

#### **Module de Facturation Complet**
- 🏠 **Accès direct** : Sidebar → "Facturation"
- 📋 **Liste complète** : Toutes les factures avec statistiques
- 🎯 **Filtrage par type** : Pro Forma, Avec TVA, Sans TVA
- 📊 **Tableau de bord** : Statistiques par statut et type

#### **Création et Gestion Automatisée**
- ⚡ **Auto-génération Pro Forma** : Dès la création d'un devis
- 🔄 **Workflow intégré** : Module vente ↔ Module facturation
- 🏷️ **Numérotation intelligente** : PF####, FTV####, FST####
- 📎 **Liaison bidirectionnelle** : Devis ↔ Facture

#### **Interface Utilisateur Avancée**
- ✏️ **Édition complète** : Formulaire avec validation et calculs automatiques
- 📄 **Génération PDF** : Format professionnel prêt pour impression
- 🔄 **Gestion des statuts** : Brouillon → Envoyée → Payée
- 📧 **Actions contextuelles** : Email, PDF, modification selon statut

#### **Sécurité et Validation**
- 🔒 **Édition contrôlée** : Seules les factures "Brouillon" modifiables
- ✅ **Validation robuste** : Contrôles de cohérence des données  
- 💾 **Transactions sécurisées** : Rollback automatique en cas d'erreur
- 🔍 **Traçabilité complète** : Historique des modifications


## Structure de l'application
=======
- **📊 Tableau de Bord** - Vue d'ensemble des métriques et performances
- **📦 Gestion des Stocks** - Suivi des inventaires et mouvements de stock ✨ *Nouveau*
- **🛒 Module de Vente** - Gestion des ventes et transactions
- **📋 Achats** - Gestion des commandes et fournisseurs
- **🎫 Billetterie** - Système de comptage et clôture de caisse
- **👥 Employés** - Gestion du personnel
- **💰 Notes de Frais** - Suivi des dépenses
- **📦 Gestion Produits** - Catalogue et gestion des produits
- **🏪 Boutiques/Magasins** - Gestion multi-points de vente
- **⚙️ Paramètres** - Configuration du système
- **📄 Facturation** - Génération de factures
- **💳 Créanciers** - Gestion des créances


### Layouts
- `resources/views/layouts/app.blade.php` - Layout principal avec sidebar et header
- `resources/views/layouts/guest.blade.php` - Layout pour les pages d'authentification

### Composants
- `resources/views/components/sidebar.blade.php` - Navigation latérale
- `resources/views/components/header.blade.php` - En-tête fixe

### Vues principales
- `resources/views/achats.blade.php` - Module d'achats
- `resources/views/dashboard.blade.php` - Tableau de bord
- `resources/views/gestion-stock.blade.php` - Gestion des stocks

## Installation et configuration

### Prérequis
- PHP 8.1+
- Composer
- Node.js et npm
- Base de données MySQL/PostgreSQL

### Installation
```bash

# Cloner le projet
git clone [url-du-projet]
cd marineintelligencygestion
=======
# Tests unitaires
php artisan test

# Tests avec couverture
php artisan test --coverage
```

## � **Documentation**

### Structure de la documentation

```
docs/
├── modules/                    # Documentation par module
│   └── gestion-stocks.md      # Module Gestion des Stocks ✨
├── technical/                 # Documentation technique
│   └── stocks-technical.md    # Architecture et code ✨
├── user-guides/              # Guides utilisateurs
│   └── stocks-user-guide.md  # Guide utilisateur Stocks ✨
└── README.md                 # Index général
```

### Guides disponibles

- **📦 [Gestion des Stocks](docs/modules/gestion-stocks.md)** - Documentation complète du module
- **🔧 [Technical Guide](docs/technical/stocks-technical.md)** - Architecture et code
- **👤 [User Guide](docs/user-guides/stocks-user-guide.md)** - Guide utilisateur final

## �📊 Base de Données

### Tables principales

# Installer les dépendances PHP
composer install

# Installer les dépendances Node.js
npm install

# Copier le fichier d'environnement
cp .env.example .env

# Configurer la base de données dans .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=marine_intelligence
# DB_USERNAME=root
# DB_PASSWORD=

# Générer la clé d'application
php artisan key:generate

# Exécuter les migrations
php artisan migrate

# Créer les liens symboliques
php artisan storage:link

# Compiler les assets
npm run dev

# Démarrer le serveur
php artisan serve
```

## Utilisation

### Accès à l'application
1. Ouvrir `http://localhost:8000` dans le navigateur
2. Se connecter avec les identifiants créés
3. Naviguer via le sidebar vers les différents modules

### Modules disponibles
- **Dashboard** - Vue d'ensemble
- **Gestion Stock** - Gestion des stocks
- **Module Vente** - Gestion des ventes et devis
- **Achats** - Gestion des achats et fournisseurs
- **Billetterie** - Gestion des billets
- **Employés** - Gestion du personnel
- **Notes de frais** - Gestion des dépenses
- **Gestion Produits** - Catalogue des produits
- **Gestion Navires** - Gestion de la flotte
- **Paramètres** - Configuration du système
- **Facturation** - Gestion des factures
- **Créanciers** - Gestion des créances

## Fonctionnalités techniques

### Responsive Design
- Sidebar rétractable sur mobile
- Header adaptatif
- Navigation tactile

### Animations et transitions
- Fade-in des éléments
- Transitions fluides
- Effets de survol

### Gestion des formulaires
- Validation côté client et serveur
- États de chargement
- Notifications utilisateur

## Structure des fichiers

```
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php          # Layout principal
│   │   ├── guest.blade.php        # Layout authentification
│   │   └── navigation.blade.php   # Navigation par défaut
│   ├── components/
│   │   ├── sidebar.blade.php      # Composant sidebar
│   │   ├── header.blade.php       # Composant header
│   │   └── ...                    # Autres composants
│   ├── achats/
│   │   ├── index.blade.php        # Liste des achats
│   │   ├── create.blade.php       # Créer un achat
│   │   ├── edit.blade.php         # Modifier un achat
│   │   └── show.blade.php         # Afficher un achat
│   └── ...                        # Autres vues
├── css/
│   └── app.css                    # Styles personnalisés
└── js/
    └── app.js                     # JavaScript personnalisé
```

## Développement

### Compilation des assets
```bash
# Développement (avec rechargement automatique)
npm run dev

# Production
npm run build

# Surveillance des changements
npm run watch
```

### Ajout de nouvelles fonctionnalités
1. Créer le contrôleur : `php artisan make:controller NomController`
2. Créer le modèle : `php artisan make:model Nom`
3. Créer la migration : `php artisan make:migration create_noms_table`
4. Créer les vues dans `resources/views/noms/`
5. Ajouter les routes dans `routes/web.php`

## Dépannage

### Problèmes courants

#### Sidebar/Header non affichés
- Vérifier que la vue étend `layouts.app`
- Vérifier que les composants `<x-sidebar />` et `<x-header />` sont présents
- Vérifier que les assets sont compilés (`npm run dev`)

#### Styles non appliqués
- Vérifier que Vite est configuré correctement
- Vérifier que `@vite` est présent dans le layout
- Vérifier que les fichiers CSS/JS sont bien dans `resources/`

#### Erreurs de routes
- Vérifier que les routes sont définies dans `routes/web.php`
- Vérifier que les contrôleurs existent
- Vérifier que les middlewares sont corrects

### Logs et débogage
```bash
# Voir les logs Laravel
tail -f storage/logs/laravel.log

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Vérifier les routes
php artisan route:list
```

## Contribution
1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## Licence
Ce projet est sous licence [MIT](LICENSE).

## Support
Pour toute question ou problème, veuillez ouvrir une issue sur GitHub ou contacter l'équipe de développement.
