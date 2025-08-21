# Workflow de Création Automatique de Factures Pro Forma

## Vue d'ensemble

Le système génère maintenant automatiquement une **Facture Pro Forma** dès qu'un nouveau devis est créé. Cela permet d'avoir une facture de présentation immédiate pour le client.

## Nouveau Workflow

```
Création Devis
    ↓
[Génération automatique]
    ↓
Facture Pro Forma créée
    ↓
[Notification à l'utilisateur]
    ↓
Devis et Facture Pro Forma disponibles
```

## Fonctionnement

### 1. Création d'un Devis
Quand un utilisateur crée un nouveau devis dans le **Module de Vente** :
- Le devis est enregistré normalement
- Une facture Pro Forma est **automatiquement générée**
- Un lien bidirectionnel est créé entre devis et facture

### 2. Facture Pro Forma Générée
La facture Pro Forma créée contient :
- **Numéro** : PF#### (numérotation automatique)
- **Type** : "Pro Forma"
- **Client** : Repris du devis
- **Montant** : Identique au devis (HT = TTC pour Pro Forma)
- **Échéance** : 15 jours par défaut
- **Statut** : "Brouillon"
- **Notes** : Référence au devis d'origine

### 3. Affichage et Gestion
Les factures Pro Forma sont disponibles :
- **Module de Vente** → Onglet "Factures Pro Forma"
- **Module Facturation** → Filtrer par type "Pro Forma"
- **Vue Devis** → Lien vers la facture associée

## Interface Utilisateur

### Module de Vente - Nouvel Onglet
- **Onglet "Factures Pro Forma"** : Liste toutes les factures Pro Forma
- **Colonnes** : N° Facture, Devis associé, Client, Montant, Dates, Statut
- **Actions** : Voir, PDF, Modifier (si brouillon)
- **Lien direct** : Vers le module facturation complet

### Messages de Confirmation
Lors de la création d'un devis, l'utilisateur voit :
```
✅ Devis ajouté avec succès. Facture Pro Forma PF0001 créée automatiquement.
```

En cas d'erreur lors de la création de la facture :
```
⚠️ Devis ajouté avec succès, mais erreur lors de la création de la facture Pro Forma : [détail erreur]
```

## Avantages

### 1. **Automatisation**
- Plus besoin de créer manuellement les factures Pro Forma
- Processus fluide et sans oubli

### 2. **Traçabilité**
- Lien direct entre devis et facture Pro Forma
- Suivi complet du cycle commercial

### 3. **Présentation Client**
- Facture Pro Forma disponible immédiatement
- Format professionnel pour présentation client

### 4. **Gestion Centralisée**
- Toutes les factures Pro Forma dans un onglet dédié
- Accès facile depuis le module de vente

## Actions Possibles

### Sur les Factures Pro Forma
1. **Visualiser** : Voir les détails complets
2. **Télécharger PDF** : Version imprimable/envoyable
3. **Modifier** : Si encore en brouillon
4. **Changer statut** : Brouillon → Envoyée → etc.

### Évolution vers Facture Définitive
Quand le devis est accepté, l'utilisateur peut :
1. Garder la facture Pro Forma comme référence
2. Créer une facture définitive (avec ou sans TVA)
3. La facture Pro Forma reste liée au devis pour l'historique

## Configuration Technique

### Champs de la Facture Pro Forma
```php
[
    'devis_id' => $devis->id,
    'client' => $devis->client,
    'type' => 'Pro Forma',
    'date_facture' => now(),
    'date_echeance' => now()->addDays(15),
    'montant_ht' => $devis->montant,
    'tva' => 0,
    'montant_ttc' => $devis->montant,
    'statut_facture' => 'Brouillon',
    'description' => "Services selon devis {$devis->numero}",
    'notes' => "Facture Pro Forma générée automatiquement depuis le devis {$devis->numero}"
]
```

### Gestion des Erreurs
- Si la création de la facture échoue, le devis est quand même créé
- L'utilisateur est informé du problème
- Possibilité de créer manuellement la facture Pro Forma plus tard

Ce nouveau workflow améliore significativement l'efficacité du processus commercial en automatisant la génération des factures Pro Forma tout en maintenant la flexibilité pour les cas particuliers.
