# Module de Facturation - Documentation

## Vue d'ensemble

Le module de facturation permet de créer automatiquement des factures depuis les devis avec une gestion intelligente de la TVA. Il prend en charge trois types de factures :

- **Factures Pro Forma** : Pour les devis en cours de négociation
- **Factures avec TVA** : Pour les clients soumis à la TVA
- **Factures sans TVA** : Pour les clients exonérés de TVA

## Fonctionnalités Principales

### 1. Création Automatique de Factures

#### Depuis un Devis Accepté
- Le système détecte automatiquement si le devis inclut la TVA
- Crée une facture du type approprié (avec/sans TVA)
- Génère un numéro de facture unique selon le type :
  - `PF####` pour les factures Pro Forma
  - `FTV####` pour les factures avec TVA
  - `FST####` pour les factures sans TVA

#### Boutons d'Action dans les Devis
Dans la vue détail d'un devis accepté, vous trouverez :
- **Créer Facture** : Crée automatiquement la facture appropriée
- **Facture Pro Forma** : Crée une facture pro forma

### 2. Gestion des Statuts

Les factures suivent un cycle de vie avec les statuts suivants :
- **Brouillon** : Facture en cours de préparation (modifiable)
- **Envoyée** : Facture envoyée au client
- **Payée** : Facture réglée
- **En retard** : Facture en retard de paiement
- **Annulée** : Facture annulée

### 3. Types de Factures

#### Facture Pro Forma
- Utilisée pour les devis en cours de négociation
- Ne constitue pas une demande de paiement officielle
- Échéance fixée à 15 jours par défaut

#### Facture avec TVA
- Pour les clients soumis à la TVA
- Calcul automatique des montants HT, TVA et TTC
- Échéance fixée à 30 jours par défaut

#### Facture sans TVA
- Pour les clients exonérés de TVA
- Montant HT = Montant TTC
- Échéance fixée à 30 jours par défaut

## Utilisation

### Créer une Facture depuis un Devis

1. **Accéder au devis** : Aller dans le module "Vente" et sélectionner un devis accepté
2. **Choisir le type de facture** : Cliquer sur "Créer Facture" et sélectionner :
   - **Facture avec/sans TVA** : Selon la configuration du devis
   - **Facture Pro Forma** : Pour une facture de présentation
3. **Validation automatique** : Le système crée la facture avec toutes les informations du devis

### Génération PDF et Impression

#### Fonctionnalités PDF
- **Vue professionnelle** : Format standard avec en-tête société
- **Informations complètes** : Client, dates, détails produits/services
- **Calculs automatiques** : HT, TVA, TTC avec totaux mis en évidence
- **Statut visible** : Badge coloré selon l'état de la facture
- **Impression optimisée** : CSS adapté pour format A4

#### Utilisation
1. **Depuis la liste** : Cliquer sur l'icône PDF à côté de chaque facture
2. **Depuis le détail** : Menu Actions → "Télécharger PDF"
3. **Impression directe** : Bouton "Imprimer" dans la vue PDF
4. **Nouvelle fenêtre** : S'ouvre automatiquement pour faciliter l'usage

#### Format de la Facture PDF
- **En-tête** : Logo et informations société (Marine Intelligence)
- **Numéro et type** : Facture numérotée avec badge de type
- **Dates** : Émission, échéance, référence devis
- **Client** : Informations complètes de facturation
- **Détails** : Tableau des services/produits
- **Totaux** : Sous-total HT, TVA, Total TTC
- **Conditions** : Modalités de paiement et mentions légales

### Gérer les Factures

### Gestion et Édition des Factures

#### Édition des Factures
- **Accès** : Bouton "Modifier" dans la vue facture ou liste des factures
- **Restriction** : Seules les factures en statut "Brouillon" peuvent être modifiées
- **Interface** : Formulaire complet avec validation et calcul automatique

#### Champs Modifiables
- **Informations client** : Nom du client
- **Type de facture** : Pro Forma, Avec TVA, Sans TVA, Standard
- **Dates** : Date de facture et date d'échéance
- **Montants** : Montant HT, taux de TVA (calcul TTC automatique)
- **Contenu** : Description des services/produits
- **Notes** : Notes internes

#### Fonctionnalités Automatiques
- **Calcul TTC** : Mise à jour automatique selon HT + TVA
- **Ajustement TVA** : Taux adapté selon le type de facture
- **Validation** : Contrôles de cohérence des données
- **Aperçu PDF** : Bouton pour prévisualiser avant sauvegarde

#### Navigation
- **Liste des factures** : `/factures` - Vue d'ensemble avec statistiques
- **Détail facture** : `/factures/{id}` - Informations complètes
- **Factures par type** : `/factures/type/{type}` - Filtrage par type

#### Actions Disponibles
- **Modifier** : Uniquement pour les factures en brouillon
- **Changer statut** : Mise à jour du cycle de vie
- **Envoyer email** : Envoi simulé (à implémenter)
- **Génération PDF** : Vue facture formatée pour impression/PDF
  - **Accès direct** : Bouton "Télécharger PDF" dans les actions
  - **Ouverture nouvelle fenêtre** : Pour faciliter l'impression
  - **Format professionnel** : En-tête société, détails client, totaux
  - **Impression optimisée** : CSS adapté pour impression papier

### Statistiques et Reporting

Le tableau de bord des factures affiche :
- Nombre total de factures
- Répartition par statut (brouillons, envoyées, payées, en retard)
- Répartition par type (Pro Forma, avec TVA, sans TVA)

## Structure Technique

### Modèles

#### Devis
```php
// Nouveaux champs
$table->decimal('tva_taux', 5, 2)->nullable();
$table->decimal('tva_montant', 10, 2)->nullable();
$table->unsignedBigInteger('facture_id')->nullable();

// Nouvelles méthodes
public function avecTva(): bool
public function peutEtreFacture(): bool
public function facture(): BelongsTo
```

#### Facture
```php
// Nouveaux champs
$table->unsignedBigInteger('devis_id')->nullable();
$table->string('type')->default('Standard');
$table->string('client')->nullable();
$table->string('statut_facture')->default('Brouillon');
$table->decimal('tva_taux', 5, 2)->default(0);
$table->decimal('tva_montant', 10, 2)->default(0);

// Constantes
const TYPE_PRO_FORMA = 'Pro Forma';
const TYPE_AVEC_TVA = 'Avec TVA';
const TYPE_SANS_TVA = 'Sans TVA';

// Nouvelles méthodes
public static function creerDepuisDevis(Devis $devis): Facture
public static function creerProForma(Devis $devis): Facture
public function devis(): BelongsTo
```

### Contrôleur

#### FactureController
Nouvelles méthodes ajoutées :
- `creerDepuisDevis(Devis $devis)` : Création automatique
- `creerProForma(Devis $devis)` : Création pro forma
- `changerStatut(Request $request, Facture $facture)` : Gestion statuts
- `parType(string $type)` : Filtrage par type
- `envoyerEmail(Request $request, Facture $facture)` : Envoi email

### Routes

```php
// Nouvelles routes facturation
Route::post('/factures/creer-depuis-devis/{devis}', 'creerDepuisDevis');
Route::post('/factures/creer-pro-forma/{devis}', 'creerProForma');
Route::patch('/factures/{facture}/changer-statut', 'changerStatut');
Route::post('/factures/{facture}/envoyer-email', 'envoyerEmail');
Route::get('/factures/type/{type}', 'parType');
```

## Workflow de Facturation

```
Devis Créé
    ↓
Devis Accepté
    ↓
[Choix du type de facture]
    ↓
┌─────────────────┬─────────────────┬─────────────────┐
│   Pro Forma     │   Avec TVA      │   Sans TVA      │
│   (PF####)      │   (FTV####)     │   (FST####)     │
└─────────────────┴─────────────────┴─────────────────┘
    ↓
Facture Créée (Brouillon)
    ↓
[Modification possible]
    ↓
Facture Envoyée
    ↓
┌─────────────────┬─────────────────┐
│     Payée       │   En retard     │
└─────────────────┴─────────────────┘
```

## Prochaines Améliorations

1. **Génération PDF avancée** : Intégration dompdf pour téléchargement direct ✅ *Implémenté en version impression*
2. **Envoi Email** : Configuration SMTP et templates
3. **Relances automatiques** : System de rappels
4. **Numérotation avancée** : Réinitialisation annuelle
5. **Gestion devises** : Support multi-devises
6. **Rapports avancés** : Tableaux de bord détaillés
7. **Logo société** : Intégration logo dans les factures PDF
8. **Templates personnalisables** : Différents modèles de factures

## Tests et Validation

### Test de Création de Facture

1. Créer un devis avec TVA
2. Marquer le devis comme "accepté"
3. Aller dans la vue détail du devis
4. Cliquer sur "Créer Facture"
5. Vérifier la création et la redirection
6. Vérifier les montants et le type de facture

### Test de Gestion des Statuts

1. Accéder à une facture en brouillon
2. Utiliser le bouton "Changer statut"
3. Modifier le statut
4. Vérifier la mise à jour

Le module de facturation est maintenant opérationnel et prêt pour les tests en environnement de développement.
