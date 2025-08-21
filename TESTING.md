# Guide de Test - Page Achats

## Test de la page Achats

### 1. Vérification de l'affichage du Sidebar et Header

#### Problème initial
- ❌ Le sidebar et le header ne s'affichaient pas sur la page achats
- ❌ La page avait sa propre structure HTML complète
- ❌ Pas d'intégration avec le layout principal

#### Solution implémentée
- ✅ Création du layout principal `layouts/app.blade.php`
- ✅ Modification de la vue achats pour étendre le layout
- ✅ Intégration des composants sidebar et header
- ✅ Styles CSS personnalisés
- ✅ JavaScript pour les interactions

### 2. Étapes de test

#### Étape 1 : Vérifier que le serveur fonctionne
```bash
php artisan serve
```
- Ouvrir http://localhost:8000 dans le navigateur
- Vérifier que la page se charge sans erreur

#### Étape 2 : Vérifier l'authentification
- Aller sur http://localhost:8000/login
- Se connecter avec un utilisateur existant
- Vérifier que la redirection vers le dashboard fonctionne

#### Étape 3 : Tester la navigation
- Cliquer sur "Achats" dans le sidebar
- Vérifier que l'URL change vers http://localhost:8000/achats
- Vérifier que le sidebar reste visible
- Vérifier que le header reste visible

#### Étape 4 : Vérifier l'affichage des composants
- ✅ Sidebar visible à gauche avec navigation
- ✅ Header visible en haut avec informations utilisateur
- ✅ Contenu principal centré avec marge à gauche
- ✅ Onglets fonctionnels (Demandes de prix, Facturation, Fournisseurs)
- ✅ Tableau des achats avec données d'exemple
- ✅ Bouton "Nouvelle demande de prix" fonctionnel

#### Étape 5 : Tester la responsivité
- Redimensionner la fenêtre du navigateur
- Vérifier que le sidebar s'adapte sur mobile
- Vérifier que le bouton de toggle fonctionne sur mobile

### 3. Points de vérification

#### Layout et structure
- [ ] La page étend `layouts.app`
- [ ] Les composants `<x-sidebar />` et `<x-header />` sont présents
- [ ] La section `@section('content')` contient le contenu
- [ ] Le titre de la page est défini avec `@section('title')`

#### Composants
- [ ] Sidebar avec navigation complète
- [ ] Header avec informations utilisateur
- [ ] Navigation active sur "Achats"
- [ ] Bouton de déconnexion fonctionnel

#### Styles et CSS
- [ ] Les assets sont compilés (`npm run dev`)
- [ ] Les styles personnalisés sont appliqués
- [ ] Le design est cohérent avec le reste de l'application
- [ ] Les animations et transitions fonctionnent

#### Fonctionnalités
- [ ] Onglets fonctionnels
- [ ] Tableau des achats avec données
- [ ] Modal de création d'achat
- [ ] Formulaire de création fonctionnel
- [ ] Validation des formulaires

### 4. Résolution des problèmes courants

#### Problème : Sidebar/Header toujours invisible
**Solution :**
1. Vérifier que la vue étend `layouts.app`
2. Vérifier que les composants sont bien inclus
3. Vérifier que les assets sont compilés
4. Vérifier la console du navigateur pour les erreurs

#### Problème : Styles non appliqués
**Solution :**
1. Exécuter `npm run dev`
2. Vérifier que Vite est configuré
3. Vérifier que `@vite` est présent dans le layout
4. Vider le cache : `php artisan view:clear`

#### Problème : Erreurs de routes
**Solution :**
1. Vérifier que les routes sont définies dans `web.php`
2. Vérifier que le contrôleur existe
3. Vérifier que les middlewares sont corrects
4. Vider le cache des routes : `php artisan route:clear`

### 5. Test de performance

#### Temps de chargement
- Page initiale : < 2 secondes
- Navigation entre onglets : < 500ms
- Ouverture du modal : < 300ms

#### Responsivité
- Desktop (1200px+) : Sidebar fixe, contenu avec marge
- Tablet (768px-1199px) : Sidebar adaptatif
- Mobile (< 768px) : Sidebar rétractable avec overlay

### 6. Validation finale

#### Checklist de validation
- [ ] ✅ Sidebar visible et fonctionnel
- [ ] ✅ Header visible avec informations utilisateur
- [ ] ✅ Navigation active sur la page courante
- [ ] ✅ Contenu principal bien positionné
- [ ] ✅ Onglets fonctionnels
- [ ] ✅ Tableau des achats avec données
- [ ] ✅ Modal de création fonctionnel
- [ ] ✅ Formulaire de création valide
- [ ] ✅ Responsive sur tous les écrans
- [ ] ✅ Animations et transitions fluides

#### Résultat attendu
La page achats doit maintenant afficher correctement le sidebar et le header, avec une navigation fluide et un design cohérent avec le reste de l'application.

### 7. Commandes utiles pour le test

```bash
# Démarrer le serveur
php artisan serve

# Compiler les assets
npm run dev

# Vider le cache
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Vérifier les routes
php artisan route:list

# Vérifier la configuration
php artisan config:show
```

### 8. Support et dépannage

Si des problèmes persistent :
1. Vérifier les logs Laravel : `storage/logs/laravel.log`
2. Vérifier la console du navigateur
3. Vérifier que tous les fichiers sont bien créés
4. Vérifier que les dépendances sont installées
5. Consulter le fichier README.md pour plus d'informations


