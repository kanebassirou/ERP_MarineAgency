# 📦 Module Gestion des Stocks - MarineIntelligence

## 🎯 **Vue d'ensemble**

Le module de gestion des stocks est une solution complète pour gérer l'inventaire, les mouvements et la valorisation des produits dans différents emplacements de l'entreprise.

## ✨ **Fonctionnalités principales**

### 🏪 **Gestion multi-emplacements**
- Magasin Principal
- Magasin Annexe  
- Magasin Cassé
- Sélecteur dynamique d'emplacement

### 📊 **Interface à onglets**
1. **Stock actuel** - Vue d'ensemble des produits
2. **Mouvements** - Historique des entrées/sorties
3. **Bons de commande** - Gestion des commandes fournisseurs
4. **Valorisation** - Calculs financiers par emplacement
5. **Vieillissement** - Analyse de l'âge des produits

## 🛠 **Technologies utilisées**

- **Backend** : Laravel 10, PHP 8.1+
- **Frontend** : Bootstrap 5, Blade Templates
- **Icons** : Lucide Icons, FontAwesome
- **Base de données** : MySQL
- **JavaScript** : Vanilla JS, Bootstrap JS

## 🚀 **Installation et configuration**

```bash
# Cloner la branche feature
git checkout feature/gestion-stock

# Installer les dépendances
composer install
npm install && npm run dev

# Configurer la base de données
php artisan migrate
php artisan db:seed --class=StockSeeder
php artisan db:seed --class=MouvementSeeder
php artisan db:seed --class=BonDeCommandeSeeder

# Démarrer le serveur
php artisan serve
```

## 📁 **Structure des fichiers**

```
app/
├── Http/Controllers/
│   ├── StockController.php
│   ├── MouvementController.php
│   └── BonDeCommandeController.php
├── Models/
│   ├── Stock.php
│   ├── Mouvement.php
│   └── BonDeCommande.php
resources/views/
├── stocks/
│   ├── index.blade.php (Interface principale)
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── mouvements/
│   ├── index.blade.php
│   └── show.blade.php
├── bons-de-commande/
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
└── layouts/
    └── app.blade.php
database/
├── migrations/
│   ├── create_stocks_table.php
│   ├── create_mouvements_table.php
│   └── create_bons_de_commande_table.php
└── seeders/
    ├── StockSeeder.php
    ├── MouvementSeeder.php
    └── BonDeCommandeSeeder.php
```

## 🎮 **Guide d'utilisation**

### Interface principale : `/stocks`

### Fonctionnalités par onglet

#### 📦 Stock actuel
- **Filtres** : Recherche, catégorie, statut
- **Actions** : Voir, Modifier, Mouvement
- **Pagination** automatique
- **Statuts** : Normal, Stock faible, Rupture

#### 🔄 Mouvements  
- **Types** : Entrée, Sortie
- **Statistiques** temps réel
- **Historique** complet avec filtres
- **Modal** de saisie rapide

#### 📋 Bons de commande
- **Statuts** : En attente, Validé, Expédié, Livré
- **Gestion** complète du cycle de vie
- **Statistiques** par statut

#### 💰 Valorisation
- **Calculs** par emplacement
- **Total** général
- **Données** dynamiques depuis la DB

#### 📅 Vieillissement
- **Analyse** de l'âge des produits
- **Statuts** : Récent, Moyen, Ancien, Rupture
- **Résumé** statistique

## 🔗 **API Routes**

```php
// Routes principales
Route::resource('stocks', StockController::class);
Route::resource('mouvements', MouvementController::class);
Route::resource('bons-de-commande', BonDeCommandeController::class, [
    'parameters' => ['bons-de-commande' => 'bonDeCommande']
]);

// Routes spéciales
Route::post('stocks/{stock}/update-quantite', [StockController::class, 'updateQuantite'])
     ->name('stocks.update-quantite');
Route::patch('bons-de-commande/{bonDeCommande}/statut', [BonDeCommandeController::class, 'updateStatut'])
     ->name('bons-de-commande.update-statut');
```

## 🗃️ **Base de données**

### Tables principales

#### `stocks`
```sql
id, code, nom_produit, description, categorie, quantite_actuelle, 
quantite_min, prix_unitaire, unite, emplacement, created_at, updated_at
```

#### `mouvements`
```sql
id, stock_id, user_id, type, quantite, motif, 
quantite_avant, quantite_apres, created_at, updated_at
```

#### `bons_de_commande`
```sql
id, numero, fournisseur, date_commande, statut, 
montant_total, created_at, updated_at
```

## 🎨 **Personnalisation des styles**

### Classes CSS principales
```css
.status-normal    /* Produit en stock normal */
.status-low       /* Stock faible */
.status-out       /* Rupture de stock */
.status-expire    /* Bientôt expiré */
.nav-tabs-dark    /* Onglets avec thème sombre */
```

## 📝 **Changelog**

### Version 1.0.0 (Août 2025)
- ✅ Interface complète multi-onglets
- ✅ Gestion CRUD des stocks
- ✅ Système de mouvements
- ✅ Valorisation dynamique
- ✅ Analyse de vieillissement
- ✅ Sélecteur d'emplacements
- ✅ Icônes Lucide
- ✅ Interface responsive

## 👥 **Équipe de développement**

- **Développeur** : Bassirou Kane
- **Branche** : `feature/gestion-stock`
- **Status** : ✅ Prêt pour review

## 🐛 **Bugs connus**

Aucun bug critique identifié.

## 🔮 **Améliorations futures**

- [ ] Export Excel/PDF
- [ ] Notifications automatiques
- [ ] Dashboard analytique
- [ ] API REST
- [ ] Import CSV
- [ ] Codes-barres

## 📞 **Support**

Pour toute question sur ce module, contactez l'équipe de développement ou créez une issue sur le repository.
