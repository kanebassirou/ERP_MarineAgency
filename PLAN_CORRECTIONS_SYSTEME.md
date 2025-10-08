# Plan de Corrections du Système - Marine Intelligence Gestion

## Date : 8 Octobre 2025

---

## ✅ CORRECTIONS TERMINÉES

### 1. Notes de Frais - Scroll Figé
**Problème** : Page figée, impossible de scroller  
**Cause** : Structure HTML complète au lieu d'utiliser le layout app.blade.php  
**Solution** : Conversion en vue Blade standard avec @extends('layouts.app')  
**Status** : ✅ **CORRIGÉ**

---

## 🔄 CORRECTIONS EN COURS

### 2. Traçabilité Comptable Complète

#### 2.1 Notes de Frais
**Problème** : Aucune écriture comptable générée  
**Solution** : 
```php
// Ajouter dans AccountingService.php
public function enregistrerNoteDeFrais(NoteFrais $noteFrais): void
{
    $compteCharges = $this->getCompte('625000'); // Frais divers
    $compteFournisseur = $this->getCompte('401000'); 
    $compteTVA = $this->getCompte('445620'); // TVA déductible
    $compteBanque = $this->getCompte('512000'); // Si remboursé
    
    foreach ($noteFrais->depenses as $depense) {
        // Créer écriture pour chaque dépense
    }
}
```

**Appel** : Lors de la validation de la note (NoteFraisController::valider)

#### 2.2 Salaires
**Problème** : Paiements salaires non tracés  
**Solution** :
```php
public function enregistrerSalaire(Payroll $payroll): void
{
    $compteSalaires = $this->getCompte('641000'); // Salaires
    $compteCharges = $this->getCompte('645000'); // Charges sociales
    $compteDu = $this->getCompte('421000'); // Personnel - Rémunérations dues
    $compteBanque = $this->getCompte('512000');
}
```

#### 2.3 Avances sur Salaire
**Problème** : Avances non comptabilisées  
**Solution** :
```php
public function enregistrerAvanceSalaire(SalaryAdvance $advance): void
{
    $compteAvances = $this->getCompte('425000'); // Avances au personnel
    $compteBanque = $this->getCompte('512000');
}
```

#### 2.4 Factures (Compléter)
**Status** : Partiellement implémenté  
**À ajouter** : 
- Factures avec TVA
- Factures sans TVA
- Factures Proforma
- Avoirs

#### 2.5 Ventes
**Problème** : Ventes non tracées  
**Solution** : Déjà partiellement fait dans les factures, à compléter

---

### 3. Bilan Comptable

**Problème** : Données figées, salaires non pris en compte  
**Fichier** : `app/Http/Controllers/ComptabiliteController.php` méthode `bilan()`

**Solution** :
```php
public function bilan(Request $request)
{
    $exercice = $request->get('exercice', date('Y'));
    $dateDebut = "$exercice-01-01";
    $dateFin = "$exercice-12-31";

    // ACTIF
    $actif = [
        'immobilisations' => $this->getSoldeComptes('2', $dateDebut, $dateFin),
        'stocks' => $this->getSoldeComptes('3', $dateDebut, $dateFin),
        'creances' => $this->getSoldeComptes('4', $dateDebut, $dateFin, 'debit'),
        'tresorerie' => $this->getSoldeComptes('5', $dateDebut, $dateFin),
    ];

    // PASSIF
    $passif = [
        'capitaux_propres' => $this->getSoldeComptes('1', $dateDebut, $dateFin),
        'dettes' => $this->getSoldeComptes('4', $dateDebut, $dateFin, 'credit'),
        'resultat' => $this->calculateResultat($dateDebut, $dateFin), // IMPORTANT
    ];

    // Inclure les salaires dans le calcul du résultat
    return view('compta.bilan', compact('actif', 'passif', 'exercice'));
}

private function calculateResultat($dateDebut, $dateFin)
{
    // Produits (classe 7)
    $produits = DB::table('ecritures_comptables as e')
        ->join('comptes_comptables as c', 'e.compte_credit_id', '=', 'c.id')
        ->where('c.code', 'like', '7%')
        ->whereBetween('e.date_ecriture', [$dateDebut, $dateFin])
        ->sum('e.montant');

    // Charges (classe 6) - INCLURE SALAIRES
    $charges = DB::table('ecritures_comptables as e')
        ->join('comptes_comptables as c', 'e.compte_debit_id', '=', 'c.id')
        ->where('c.code', 'like', '6%')
        ->whereBetween('e.date_ecriture', [$dateDebut, $dateFin])
        ->sum('e.montant');

    return $produits - $charges;
}
```

---

### 4. Balance Compte Chèque

**Problème** : Ne fonctionne pas  
**Fichier** : `app/Http/Controllers/CheckController.php`

**Solution** :
```php
public function balance()
{
    // Récupérer tous les chèques
    $cheques = Check::with(['beneficiaire'])->get();
    
    // Calculer solde
    $entrees = $cheques->where('type', 'entree')->sum('montant');
    $sorties = $cheques->where('type', 'sortie')->sum('montant');
    $solde = $entrees - $sorties;
    
    // Statistiques
    $stats = [
        'total_cheques' => $cheques->count(),
        'cheques_entrees' => $cheques->where('type', 'entree')->count(),
        'cheques_sorties' => $cheques->where('type', 'sortie')->count(),
        'total_entrees' => $entrees,
        'total_sorties' => $sorties,
        'solde' => $solde,
        'cheques_encaisses' => $cheques->where('statut', 'encaisse')->count(),
        'cheques_en_attente' => $cheques->where('statut', 'en_attente')->count(),
    ];
    
    return view('check.balance', compact('cheques', 'stats'));
}
```

---

### 5. Demande de Congés - Styles

**Problème** : Couleurs d'onglets incorrectes  
**Fichier** : `resources/views/rh-paie/index.blade.php` (ligne 91)

**Solution** : Les styles sont déjà corrects dans app.scss. Vérifier que Bootstrap fonctionne correctement.

---

### 6. Ergonomie Générale

#### 6.1 Navigation
- ✅ Menu hamburger mobile (déjà fait)
- ✅ Onglets responsive (déjà fait)
- ⏳ Ajouter breadcrumb sur toutes les pages
- ⏳ Améliorer les messages de succès/erreur

#### 6.2 Formulaires
- ⏳ Validation côté client (JavaScript)
- ⏳ Messages d'erreur plus clairs
- ⏳ Indicateurs de chargement

#### 6.3 Tableaux
- ⏳ Pagination plus visible
- ⏳ Filtres plus intuitifs
- ⏳ Export Excel/PDF sur toutes les pages

#### 6.4 Feedback Utilisateur
- ⏳ Toasts pour les notifications
- ⏳ Confirmations avant suppression
- ⏳ Indicateurs de progression

---

## 📋 ORDRE DE PRIORITÉ

### Urgent (À faire immédiatement)
1. ✅ Notes de frais - scroll (FAIT)
2. 🔄 Traçabilité comptable - Notes de frais
3. 🔄 Traçabilité comptable - Salaires
4. 🔄 Bilan - Intégrer salaires

### Important (Cette semaine)
5. Balance chèque
6. Traçabilité - Avances
7. Traçabilité - Factures complètes
8. Amélioration des messages d'erreur

### Peut attendre (Prochaine semaine)
9. Ergonomie - Breadcrumbs
10. Ergonomie - Toasts
11. Export Excel généralisé
12. Filtres avancés

---

## 🚀 IMPLÉMENTATION

### Étape 1 : AccountingService Complet
**Fichier** : `app/Services/AccountingService.php`

Ajouter les méthodes :
- `enregistrerNoteDeFrais()`
- `enregistrerSalaire()`
- `enregistrerAvanceSalaire()`
- `enregistrerRemboursement()`

### Étape 2 : Appeler le Service
Dans les contrôleurs respectifs, appeler le service lors des actions :
- `NoteFraisController::valider()` → appeler `AccountingService::enregistrerNoteDeFrais()`
- `PayrollController::store()` → appeler `AccountingService::enregistrerSalaire()`
- `SalaryAdvanceController::approve()` → appeler `AccountingService::enregistrerAvanceSalaire()`

### Étape 3 : Créer les Vues Manquantes
- `check/balance.blade.php`
- Améliorer `compta/bilan.blade.php`

### Étape 4 : Tests
- Tester chaque module
- Vérifier la balance
- Vérifier le bilan
- Vérifier le grand livre

---

## 📝 NOTES TECHNIQUES

### Comptes Comptables Utilisés

```
ACTIF
2xxxxx - Immobilisations
3xxxxx - Stocks
411000 - Clients
512000 - Banque
530000 - Caisse

PASSIF
1xxxxx - Capitaux propres
401000 - Fournisseurs
421000 - Personnel - Rémunérations dues
425000 - Avances au personnel

CHARGES (Classe 6)
606000 - Achats
625000 - Frais divers (notes de frais)
641000 - Salaires
645000 - Charges sociales

PRODUITS (Classe 7)
706000 - Ventes
707000 - Prestations de services

TVA
445620 - TVA déductible
445700 - TVA collectée
```

### Journaux Comptables

```
VTE - Ventes
ACH - Achats
BNK - Banque
CAI - Caisse
OD  - Opérations Diverses
```

---

## ✅ CHECKLIST FINALE

- [ ] Traçabilité Notes de frais
- [ ] Traçabilité Salaires
- [ ] Traçabilité Avances
- [ ] Traçabilité Factures (complet)
- [ ] Traçabilité Ventes
- [ ] Bilan avec salaires
- [ ] Balance chèque
- [ ] Styles demandes congés
- [ ] Messages d'erreur améliorés
- [ ] Breadcrumbs
- [ ] Toasts notifications
- [ ] Tests complets

---

**Responsable** : Développeur Principal  
**Date limite** : 15 Octobre 2025  
**Version** : 1.0

