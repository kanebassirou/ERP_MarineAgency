# Configuration Bootstrap et Bootstrap Icons

## 📋 Vue d'ensemble

Ce projet Laravel est configuré avec Bootstrap 5.3.7 et Bootstrap Icons 1.13.1 pour créer une interface utilisateur moderne et responsive.

## 🚀 Installation et Configuration

### Dépendances installées
- `bootstrap`: ^5.3.7
- `bootstrap-icons`: ^1.13.1
- `@popperjs/core`: ^2.11.8 (requis pour Bootstrap)
- `sass`: ^1.69.0 (pour la compilation SCSS)

### Structure des fichiers
```
resources/
├── css/
│   ├── app.css          # Configuration CSS de base
│   └── app.scss         # Configuration SCSS avancée
├── js/
│   └── app.js           # Import des dépendances
└── views/
    └── index.blade.php  # Vue principale avec exemples
```

## 🎨 Utilisation

### Classes Bootstrap disponibles
- **Grille**: `container`, `row`, `col-*`, `col-md-*`, `col-lg-*`
- **Composants**: `navbar`, `card`, `btn`, `alert`, `modal`
- **Utilitaires**: `mt-*`, `mb-*`, `p-*`, `text-*`, `bg-*`

### Icônes Bootstrap
Utilisez les icônes avec la classe `bi bi-[nom-icône]`:

```html
<!-- Exemples d'icônes -->
<i class="bi bi-house"></i>           <!-- Maison -->
<i class="bi bi-person-circle"></i>   <!-- Profil -->
<i class="bi bi-gear"></i>            <!-- Engrenage -->
<i class="bi bi-water"></i>           <!-- Eau -->
<i class="bi bi-check-circle"></i>    <!-- Validation -->
```

### Classes personnalisées
- `.text-gradient`: Texte avec dégradé
- `.icon-large`: Icône de grande taille (2rem)
- `.icon-medium`: Icône de taille moyenne (1.5rem)
- `.fade-in-up`: Animation d'apparition

## 🔧 Commandes utiles

### Développement
```bash
npm run dev          # Compilation en mode développement
npm run build        # Compilation pour production
```

### Installation des dépendances
```bash
npm install          # Installer toutes les dépendances
composer install     # Installer les dépendances PHP
```

## 📱 Responsive Design

Le projet utilise la grille responsive de Bootstrap :
- **xs**: < 576px
- **sm**: ≥ 576px
- **md**: ≥ 768px
- **lg**: ≥ 992px
- **xl**: ≥ 1200px
- **xxl**: ≥ 1400px

## 🎯 Exemples d'utilisation

### Navigation
```html
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-water me-2"></i>
            MarineAgency
        </a>
    </div>
</nav>
```

### Boutons
```html
<button class="btn btn-primary">
    <i class="bi bi-check-circle me-1"></i>
    Action
</button>
```

### Alertes
```html
<div class="alert alert-success" role="alert">
    <i class="bi bi-check-circle me-2"></i>
    Opération réussie !
</div>
```

## 🔄 Mise à jour

Pour mettre à jour Bootstrap ou Bootstrap Icons :
```bash
npm update bootstrap bootstrap-icons
```

## 📚 Ressources

- [Documentation Bootstrap 5](https://getbootstrap.com/docs/5.3/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [Laravel Vite](https://laravel.com/docs/vite)
