# 🔍 COMMENT VOIR LES NOUVEAUX TEMPLATES

**Problème** : Les nouveaux templates ne s'affichent pas dans le menu  
**Cause** : Cache du navigateur ou cache Laravel  
**Solution** : Suivre ces étapes

---

## ✅ ÉTAPE 1 : NETTOYER LE CACHE LARAVEL

J'ai déjà exécuté ces commandes, mais pour être sûr :

```bash
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

**Status** : ✅ Fait

---

## ✅ ÉTAPE 2 : NETTOYER LE CACHE DU NAVIGATEUR

### **Option 1 : Rechargement forcé**
- **Windows/Linux** : `Ctrl + Shift + R` ou `Ctrl + F5`
- **Mac** : `Cmd + Shift + R`

### **Option 2 : Vider le cache**
1. Appuyez sur `F12` pour ouvrir les outils de développement
2. Clic droit sur le bouton de rafraîchissement
3. Sélectionnez "Vider le cache et actualiser de manière forcée"

### **Option 3 : Mode navigation privée**
1. Ouvrez une fenêtre de navigation privée
2. Accédez à votre application
3. Les templates devraient apparaître

---

## 📍 OÙ VOIR LES TEMPLATES

### **Chemin**
```
Administration → Courriers normaux → Nouveau Courrier [▼]
```

### **Ce que vous devriez voir**

Quand vous cliquez sur le bouton "Nouveau Courrier" (vert), un menu dropdown devrait apparaître avec :

```
┌────────────────────────────────────────┐
│  🛡️ COURRIERS MARITIMES                │
│  ────────────────────────────────────  │
│  🚨 Lettre de Protestation             │
│  🔍 Demande d'Inspection                │
│  📋 Rapport d'Incident                  │
│                                        │
│  ────────────────────────────────────  │
│  ✅ CERTIFICATS & CONFORMITÉ            │
│  ────────────────────────────────────  │
│  ✓ Certificat de Conformité            │
│  ✗ Avis de Non-Conformité               │
│  🏆 Attestation de Service              │
│                                        │
│  ────────────────────────────────────  │
│  🛒 ACHATS & COMMANDES                  │
│  ────────────────────────────────────  │
│  💰 Demande de Devis                    │
│  📝 Bon de Commande                     │
│                                        │
│  ────────────────────────────────────  │
│  📅 COMMUNICATIONS                      │
│  ────────────────────────────────────  │
│  ⏰ Avis de Retard                      │
│  👥 Convocation à Réunion               │
│  ✉️ Lettre Officielle                   │
│                                        │
│  ────────────────────────────────────  │
│  ✏️ Courrier Personnalisé               │
└────────────────────────────────────────┘
```

---

## 🧪 TEST RAPIDE

### **Tester un template**
1. Allez sur : `http://votre-domaine/courriers-normaux`
2. Cliquez sur "Nouveau Courrier" (bouton vert)
3. Cliquez sur la petite flèche à droite du bouton
4. Le menu devrait s'ouvrir avec tous les templates

### **Tester directement avec URL**
Essayez d'accéder directement à un template avec cette URL :

```
http://votre-domaine/courriers-normaux/create?template=inspection_request
```

Cela devrait ouvrir le formulaire avec le template "Demande d'Inspection" pré-rempli.

---

## 🔍 VÉRIFICATION DES FICHIERS

### **Vérifier que le code est bien présent**

#### **1. Fichier : index.blade.php**
Chemin : `resources/views/courriers-normaux/index.blade.php`

Recherchez à partir de la ligne 23, vous devriez voir :
```html
<ul class="dropdown-menu" id="dropdown-courrier" style="max-height: 400px; overflow-y: auto;">
    <li><h6 class="dropdown-header"><i class="bi bi-shield-exclamation me-2"></i>Courriers Maritimes</h6></li>
    <li><a class="dropdown-item" href="{{ route('courriers-normaux.create', ['template' => 'letter_of_protest']) }}">
        <i class="bi bi-exclamation-triangle me-2"></i>Lettre de Protestation
    </a></li>
    <!-- ... autres templates ... -->
</ul>
```

#### **2. Fichier : CourrierNormalController.php**
Chemin : `app/Http/Controllers/CourrierNormalController.php`

Recherchez la méthode `getTemplateDefaults`, vous devriez voir vers la ligne 322 :
```php
case 'inspection_request':
    return array_merge($commonDefaults, [
        'on_behalf_of_receivers' => '',
        'salutation' => 'Dear Sir/Madam,',
        'subject' => 'REQUEST FOR CARGO INSPECTION',
        // ...
    ]);
```

---

## 🚨 SI ÇA NE FONCTIONNE TOUJOURS PAS

### **Option 1 : Redémarrer le serveur**

Si vous utilisez `php artisan serve` :
1. Arrêtez le serveur (`Ctrl + C`)
2. Redémarrez : `php artisan serve`
3. Rafraîchissez la page dans le navigateur

### **Option 2 : Vérifier JavaScript**

Ouvrez la console du navigateur (`F12` → Console) et vérifiez s'il y a des erreurs.

Si vous voyez une erreur liée à Bootstrap ou jQuery, cela pourrait empêcher le dropdown de s'ouvrir.

### **Option 3 : Tester le bouton**

1. Ouvrez la page : `http://votre-domaine/courriers-normaux`
2. Ouvrez les outils de développement (`F12`)
3. Allez dans l'onglet "Console"
4. Tapez : 
   ```javascript
   console.log(document.getElementById('dropdown-courrier'));
   ```
5. Appuyez sur Entrée
6. Si ça affiche `null`, le menu n'est pas chargé
7. Si ça affiche un élément HTML, le menu est là mais peut-être caché

---

## 📞 DÉPANNAGE DÉTAILLÉ

### **Le bouton existe mais le menu ne s'ouvre pas**

**Cause possible** : Bootstrap JavaScript non chargé

**Solution** :
1. Vérifiez que Bootstrap JS est chargé dans votre layout
2. Ouvrez `resources/views/layouts/app.blade.php`
3. Vérifiez qu'il y a cette ligne :
   ```html
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   ```

### **Le menu s'ouvre mais il n'y a que 3 options**

**Cause** : Cache du navigateur très persistant

**Solution** :
1. Fermez complètement le navigateur
2. Rouvrez-le
3. Allez directement sur la page (sans historique)
4. Ou utilisez un autre navigateur

### **Le menu s'ouvre et affiche tous les templates** ✅

**Parfait !** Maintenant testez :
1. Cliquez sur "Demande d'Inspection"
2. Le formulaire devrait se pré-remplir avec :
   - Sujet : "REQUEST FOR CARGO INSPECTION"
   - Salutation : "Dear Sir/Madam,"
   - Corps : Texte pré-rempli avec la structure de la demande

---

## 🎯 COMMANDES DE NETTOYAGE COMPLÈTES

Pour être absolument sûr, exécutez toutes ces commandes :

```bash
# Nettoyer tous les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Si vous avez opcache
php artisan optimize:clear
```

Puis dans le navigateur :
1. `Ctrl + Shift + Delete` pour ouvrir les options de suppression
2. Sélectionnez "Images et fichiers en cache"
3. Cliquez sur "Effacer les données"
4. Rafraîchissez la page

---

## ✅ CONFIRMATION QUE ÇA FONCTIONNE

Vous saurez que ça fonctionne quand :

1. ✅ Le menu dropdown contient **11 options** au lieu de 3
2. ✅ Les options sont organisées en **4 catégories** avec des en-têtes
3. ✅ Chaque option a une **icône différente**
4. ✅ En cliquant sur une option, le formulaire se **pré-remplit**

---

## 📧 SI VOUS AVEZ ENCORE DES PROBLÈMES

Faites ceci pour que je puisse vous aider :

1. Ouvrez `http://votre-domaine/courriers-normaux`
2. Faites `F12` → Console
3. Tapez et exécutez :
   ```javascript
   console.log(document.getElementById('dropdown-courrier').innerHTML);
   ```
4. Copiez le résultat et envoyez-le moi

Cela me permettra de voir exactement ce qui est affiché dans votre menu.

---

**🎉 Normalement, après un bon nettoyage du cache et un rafraîchissement forcé, vous devriez voir tous les nouveaux templates !**

*Guide créé le 9 Octobre 2025*
