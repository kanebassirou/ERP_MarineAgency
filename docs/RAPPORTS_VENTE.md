# Fonctionnalité Rapports de Vente

## Vue d'ensemble

La fonctionnalité de rapports de vente a été implémentée dans le module de vente pour fournir une analyse complète des performances commerciales.

## Fonctionnalités disponibles

### 1. Statistiques Générales
- **Nombre total de devis** créés sur la période
- **Nombre de devis validés** 
- **Chiffre d'affaires** réalisé (factures payées)
- **Taux de conversion** devis → facture

### 2. Graphiques d'analyse
- **Évolution des ventes** par mois sur l'année en cours
- **Performance des devis** par statut (graphique en camembert)

### 3. Tableaux de données
- **Top 10 des clients** par chiffre d'affaires
- **Répartition par service** avec montants et nombres de ventes

### 4. Filtres disponibles
- **Période** : Mois, Trimestre, Année
- **Année** : Sélection de l'année d'analyse
- **Mois** : Sélection du mois spécifique (si période mensuelle)

## Accès aux rapports

1. Aller dans le **Module de Vente**
2. Cliquer sur l'onglet **"Rapports"**
3. Utiliser les filtres pour ajuster la période d'analyse
4. Cliquer sur **"Filtrer"** pour mettre à jour les données

## Fonctionnalités techniques

### Contrôleur
- `RapportVenteController` : Gère la logique des rapports
- Méthodes principales :
  - `index()` : Génère les données de rapport
  - `exportJson()` : Export des données en JSON

### Routes
- `/rapports-vente/json` : API pour récupérer les données en JSON

### Modèles utilisés
- `Devis` : Données des devis
- `Facture` : Données de facturation
- `FactureAvoir` : Données des avoirs
- `Service` : Services vendus

### JavaScript
- Utilise **Chart.js** pour les graphiques
- Mise à jour dynamique via AJAX
- Export des données

## Structure des données

### Statistiques générales
```php
[
    'totalDevis' => int,
    'devisValides' => int, 
    'chiffreAffaires' => float,
    'tauxConversion' => float
]
```

### Évolution des ventes
```php
[
    [
        'mois' => int,
        'nom_mois' => string,
        'montant' => float
    ]
]
```

### Top clients
```php
[
    [
        'client' => string,
        'nombre_devis' => int,
        'total' => float
    ]
]
```

## Personnalisations possibles

### Ajouter de nouveaux KPI
1. Modifier `RapportVenteController::getStatistiquesGenerales()`
2. Ajouter les champs dans la vue
3. Mettre à jour le JavaScript

### Nouveaux graphiques
1. Ajouter la logique dans le contrôleur
2. Créer le canvas dans la vue
3. Initialiser avec Chart.js

### Nouveaux filtres
1. Ajouter les filtres dans la vue
2. Modifier la méthode `getDatesPeriode()`
3. Traiter dans l'event listener JavaScript

## Dépendances

- **Laravel** : Framework principal
- **Chart.js** : Graphiques
- **Bootstrap** : Interface utilisateur
- **Carbon** : Manipulation des dates

## Performance

- Les requêtes sont optimisées avec des agrégations SQL
- Cache possible à ajouter pour les gros volumes
- Pagination recommandée pour les tableaux volumineux

## Maintenance

### Vérifications régulières
1. Performance des requêtes de rapport
2. Cohérence des données
3. Tests avec différentes périodes

### Évolutions futures
- Export PDF/Excel
- Rapports programmés
- Comparaisons inter-périodes
- Alertes automatiques

## Dépannage

### Erreur "Aucune donnée"
- Vérifier qu'il y a des devis/factures sur la période
- Contrôler les filtres de date
- Vérifier les relations entre modèles

### Graphiques ne s'affichent pas
- Vérifier que Chart.js est chargé
- Contrôler la console pour erreurs JavaScript
- Valider la structure des données JSON

### Performance lente
- Ajouter des index sur les tables
- Optimiser les requêtes
- Implémenter du cache

## Contact Support

Pour toute question ou amélioration, contacter l'équipe de développement.
