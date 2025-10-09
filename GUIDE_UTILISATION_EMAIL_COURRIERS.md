# 📧 GUIDE D'UTILISATION - ENVOI D'EMAILS POUR COURRIERS

**Date** : 9 Octobre 2025  
**Version** : 1.0  

---

## 🎯 VUE D'ENSEMBLE

Le système de gestion des courriers normaux permet maintenant d'envoyer automatiquement les courriers par email au destinataire, avec le PDF et les pièces jointes.

---

## 📝 COMMENT UTILISER

### **Étape 1 : Créer un Nouveau Courrier**

1. **Accéder à** : Administration → Courriers normaux
2. **Cliquer sur** : "Nouveau Courrier" (bouton vert)
3. **Sélectionner** : Le type de courrier (Lettre de Protestation, Lettre Officielle, etc.)

---

### **Étape 2 : Remplir le Formulaire**

#### **Informations obligatoires** (marquées avec *)
- Date de la lettre
- De (expéditeur)
- Au nom de (représentation)
- Titre du destinataire (Captain, Master, etc.)
- Nom du destinataire
- Lieu et date
- Objet
- Salutation
- Corps du message
- Signé par
- Titre du signataire

#### **Informations optionnelles**
- **Navire** : Nom du navire si applicable
- **📧 Email du destinataire** : **NOUVEAU CHAMP**
- **Au nom de** (signature)
- **Pièces jointes**

---

### **Étape 3 : Saisir l'Email du Destinataire** 

#### **Nouveau champ disponible** : "Email du destinataire"

```
┌─────────────────────────────────────────────────┐
│ 📧 Email du destinataire (optionnel)            │
│ ┌─────────────────────────────────────────────┐ │
│ │ exemple@domaine.com                         │ │
│ └─────────────────────────────────────────────┘ │
│ ℹ️ Si vous fournissez une adresse email, le     │
│    courrier sera automatiquement envoyé au      │
│    destinataire lors de la validation.          │
└─────────────────────────────────────────────────┘
```

#### **Caractéristiques**
- ✅ **Optionnel** : Vous pouvez le laisser vide
- ✅ **Validation** : Format email vérifié
- ✅ **Automatique** : L'envoi se fait lors de la validation

---

### **Étape 4 : Choisir le Statut**

#### **Option 1 : Enregistrer comme brouillon**
- Statut : **Brouillon**
- **Résultat** : Courrier sauvegardé, pas d'email envoyé
- **Possibilité** : Modifier et envoyer plus tard

#### **Option 2 : Envoyer directement**
- Statut : **Envoyé**
- **Résultat** : Courrier sauvegardé ET email envoyé automatiquement
- **Conditions** : Email du destinataire renseigné

---

### **Étape 5 : Validation**

En cliquant sur "Enregistrer" :

#### **Si statut = Brouillon**
```
✅ Courrier sauvegardé
❌ Pas d'email envoyé
✅ Peut être modifié plus tard
```

#### **Si statut = Envoyé ET email fourni**
```
✅ Courrier sauvegardé
✅ PDF généré automatiquement
✅ Email envoyé au destinataire avec :
   - PDF du courrier
   - Toutes les pièces jointes
✅ Badge "Email envoyé" visible
✅ Log de confirmation
```

#### **Si statut = Envoyé SANS email**
```
✅ Courrier sauvegardé
✅ PDF généré automatiquement
❌ Pas d'email envoyé
✅ PDF téléchargeable manuellement
```

---

## 📧 CONTENU DE L'EMAIL ENVOYÉ

### **Sujet de l'email**
Le sujet de l'email correspond exactement à l'objet du courrier.

Exemple : `LETTER OF PROTEST`

### **Corps de l'email**
Template professionnel avec :
- En-tête Marine Intelligence & Trade
- Référence et date du courrier
- Informations complètes (De, À, Objet)
- Salutation
- Corps du message
- Signature complète
- Note sur les pièces jointes

### **Pièces jointes**
1. **PDF du courrier** : Généré automatiquement
   - Nom : `Courrier_CAE-LOP-015-25-MIT.pdf`
   - Format : PDF professionnel
   
2. **Fichiers joints** : Tous les documents que vous avez ajoutés
   - Photos
   - Documents
   - Rapports

---

## 🔄 MODIFIER UN COURRIER EXISTANT

### **Modifier un brouillon**
1. **Ouvrir** : Le courrier en mode édition
2. **Ajouter/Modifier** : L'email du destinataire
3. **Changer** : Le statut de "Brouillon" à "Envoyé"
4. **Enregistrer** : L'email sera envoyé automatiquement

### **Modifier un courrier envoyé**
- ⚠️ **Attention** : Modifier un courrier déjà envoyé n'envoie PAS un nouvel email
- Le statut reste "Envoyé"
- Pour renvoyer, il faut créer un nouveau courrier

---

## ✅ VÉRIFICATION DE L'ENVOI

### **Indicateurs visuels**

#### **Sur la page de détails du courrier**
```
📧 Email du destinataire : captain@vessel.com
   ✅ Email envoyé
```

#### **Badge de confirmation**
- **Vert** : "Email envoyé" (si statut = envoyé et email fourni)
- Visible uniquement si l'email a été envoyé

### **Logs système**
Les administrateurs peuvent vérifier les logs pour :
- Confirmer l'envoi
- Voir les erreurs éventuelles
- Tracer l'historique

---

## 🎯 CAS D'USAGE

### **Cas 1 : Envoi immédiat**
```
Situation : Protestation urgente à envoyer
Actions :
1. Créer le courrier
2. Saisir l'email du capitaine
3. Sélectionner "Envoyé"
4. Enregistrer
Résultat : Email reçu immédiatement
```

### **Cas 2 : Préparation puis envoi**
```
Situation : Courrier à valider avant envoi
Actions :
1. Créer le courrier en "Brouillon"
2. Relire et corriger si nécessaire
3. Éditer et ajouter l'email
4. Changer en "Envoyé"
5. Enregistrer
Résultat : Email envoyé après validation
```

### **Cas 3 : Archivage sans email**
```
Situation : Courrier pour les archives uniquement
Actions :
1. Créer le courrier
2. Ne pas saisir d'email
3. Sélectionner "Envoyé"
4. Enregistrer
Résultat : PDF généré, téléchargeable, pas d'email
```

### **Cas 4 : Destinataire multiple**
```
Situation : Envoyer à plusieurs personnes
Actions :
1. Créer le courrier avec un email principal
2. Télécharger le PDF après création
3. Envoyer manuellement aux autres destinataires
Alternative : Créer plusieurs courriers
```

---

## ⚠️ POINTS IMPORTANTS

### **Configuration email**
- ✅ **Configuré** : La configuration mail est déjà en place
- ✅ **Expéditeur** : ayidanielajavon@gmail.com
- ✅ **Nom** : marineintelligencygestion

### **Format email**
- ✅ **Validation** : Seuls les emails valides sont acceptés
- ❌ **Invalide** : `test`, `captain`, `vessel.com`
- ✅ **Valide** : `captain@vessel.com`, `test@example.com`

### **Taille des pièces jointes**
- ✅ **Limite par fichier** : 10 MB
- ✅ **Formats acceptés** : PDF, DOC, DOCX, JPG, JPEG, PNG
- ⚠️ **Attention** : Les emails avec de nombreuses pièces jointes volumineuses peuvent prendre du temps

### **Gestion des erreurs**
- ✅ **Robuste** : Si l'email échoue, le courrier est quand même sauvegardé
- ✅ **Logs** : Les erreurs sont enregistrées pour investigation
- ✅ **Alternative** : Vous pouvez toujours télécharger et envoyer le PDF manuellement

---

## 🔍 DÉPANNAGE

### **L'email n'est pas arrivé**

#### **Vérifications**
1. ✅ **Email correct** : Vérifier l'adresse saisie
2. ✅ **Statut** : Vérifier que le statut est "Envoyé"
3. ✅ **Badge** : Vérifier la présence du badge "Email envoyé"
4. ✅ **Spam** : Demander au destinataire de vérifier ses spams
5. ✅ **Logs** : Consulter les logs système

#### **Solutions**
- Télécharger le PDF et l'envoyer manuellement
- Recréer le courrier si nécessaire
- Contacter l'administrateur système

### **Erreur "Email invalide"**

#### **Cause**
Format d'email incorrect

#### **Solutions**
- Vérifier l'orthographe
- S'assurer du format : `nom@domaine.extension`
- Exemple valide : `captain@vessel.com`

---

## 📊 AVANTAGES DU SYSTÈME

### **Gain de temps**
- ✅ **Automatique** : Plus besoin d'envoyer manuellement
- ✅ **PDF inclus** : Généré automatiquement
- ✅ **Pièces jointes** : Toutes incluses d'office

### **Traçabilité**
- ✅ **Badge visible** : Confirmation visuelle
- ✅ **Logs détaillés** : Historique complet
- ✅ **Archivage** : PDF sauvegardé automatiquement

### **Professionnalisme**
- ✅ **Template élégant** : Email professionnel
- ✅ **Informations complètes** : Tout dans un seul email
- ✅ **Pièces jointes** : Organisation parfaite

### **Flexibilité**
- ✅ **Optionnel** : Email pas obligatoire
- ✅ **Brouillon** : Possibilité de préparer à l'avance
- ✅ **Modification** : Édition possible avant envoi

---

## 🎓 CONSEILS D'UTILISATION

### **Bonne pratique 1 : Vérifier avant d'envoyer**
```
✅ Créer en brouillon
✅ Relire attentivement
✅ Vérifier l'email du destinataire
✅ Changer en "Envoyé"
```

### **Bonne pratique 2 : Email de test**
```
Pour tester le système :
1. Créer un courrier de test
2. Utiliser votre propre email
3. Vérifier la réception
4. Valider le template et les pièces jointes
```

### **Bonne pratique 3 : Archivage**
```
✅ Tous les courriers sont archivés
✅ PDF disponible pour téléchargement
✅ Possibilité de renvoyer manuellement si besoin
```

---

## 📞 SUPPORT

### **En cas de problème**
1. Vérifier ce guide
2. Consulter les logs système
3. Contacter l'administrateur
4. Alternative : Envoi manuel du PDF

### **Retour d'expérience**
Vos retours sont importants pour améliorer le système !

---

**🎉 BONNE UTILISATION DU SYSTÈME D'ENVOI D'EMAILS !**

*Guide créé le 9 Octobre 2025*  
*Version 1.0*
