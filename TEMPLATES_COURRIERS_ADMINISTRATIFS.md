# 📄 TEMPLATES DE COURRIERS ADMINISTRATIFS

**Date** : 9 Octobre 2025  
**Entreprise** : Marine Intelligence & Trade S.A.S.  

---

## 📋 LISTE DES TEMPLATES

1. **Lettre de Protestation** (Letter of Protest) - ✅ Déjà implémenté
2. **Demande d'Inspection** (Inspection Request)
3. **Rapport d'Incident** (Incident Report)
4. **Certificat de Conformité** (Certificate of Compliance)
5. **Notification de Non-Conformité** (Non-Compliance Notice)
6. **Demande de Devis** (Quotation Request)
7. **Bon de Commande** (Purchase Order)
8. **Avis de Retard** (Delay Notice)
9. **Convocation à Réunion** (Meeting Invitation)
10. **Attestation de Service** (Certificate of Service)

---

## 📝 TEMPLATE 1 : LETTRE DE PROTESTATION

**Type** : `letter_of_protest`  
**Usage** : Protester contre des manquements, retards, ou non-conformités

### **Structure**
```
From: Marine Intelligency & Trade S.A.S.
On behalf of Receivers: [Client]
Place and date: Lomé Port, [Date]
To: Master, M/V [Vessel Name]

Subject: LETTER OF PROTEST

Dear Captain,

We hereby formally protest regarding [describe issue].

The following observations were made:
- [Point 1]
- [Point 2]
- [Point 3]

We hold you responsible and reserve all our rights.

Best regards,
[Signature]
```

---

## 📝 TEMPLATE 2 : DEMANDE D'INSPECTION

**Type** : `inspection_request`  
**Usage** : Demander une inspection de cargo, navire, ou équipement

### **Contenu par défaut**
```php
[
    'subject' => 'REQUEST FOR CARGO INSPECTION',
    'salutation' => 'Dear Sir/Madam,',
    'body' => 'We hereby request your authorization to conduct a cargo inspection on board M/V [VESSEL_NAME].

The inspection will cover the following:
- Cargo condition assessment
- Quantity verification
- Documentation review
- Sampling if necessary

Details of the inspection:
- Proposed date: [DATE]
- Estimated duration: [DURATION]
- Inspector(s): [NAMES]

We kindly request your cooperation to facilitate this inspection.

Please confirm your availability and any specific requirements.

Thank you for your assistance.',
    
    'signed_by' => 'Capt. Tchaa PADASSE, Ph.D.',
    'signed_title' => 'Chief Inspector',
    'signed_on_behalf_of' => 'Marine Intelligence & Trade S.A.S.'
]
```

---

## 📝 TEMPLATE 3 : RAPPORT D'INCIDENT

**Type** : `incident_report`  
**Usage** : Rapporter un incident survenu lors d'opérations maritimes

### **Contenu par défaut**
```php
[
    'subject' => 'INCIDENT REPORT - [INCIDENT TYPE]',
    'salutation' => 'To Whom It May Concern,',
    'body' => 'We hereby report an incident that occurred on [DATE] at [TIME] during [OPERATION].

INCIDENT DETAILS:
- Vessel: M/V [VESSEL_NAME]
- Location: [LOCATION]
- Date/Time: [DATE/TIME]
- Type of incident: [TYPE]

DESCRIPTION:
[Detailed description of what happened]

IMMEDIATE ACTIONS TAKEN:
1. [Action 1]
2. [Action 2]
3. [Action 3]

CONSEQUENCES:
- Material damage: [YES/NO - Details]
- Personal injury: [YES/NO - Details]
- Cargo affected: [YES/NO - Details]

WITNESSES:
- [Name 1, Function]
- [Name 2, Function]

RECOMMENDATIONS:
[Recommendations to prevent future incidents]

This report is made in accordance with maritime regulations and safety protocols.

For any additional information, please contact us.',
    
    'signed_by' => 'Capt. Tchaa PADASSE, Ph.D.',
    'signed_title' => 'Safety Officer',
    'signed_on_behalf_of' => 'Marine Intelligence & Trade S.A.S.'
]
```

---

## 📝 TEMPLATE 4 : CERTIFICAT DE CONFORMITÉ

**Type** : `compliance_certificate`  
**Usage** : Certifier la conformité d'un service, cargo, ou opération

### **Contenu par défaut**
```php
[
    'subject' => 'CERTIFICATE OF COMPLIANCE',
    'salutation' => 'To Whom It May Concern,',
    'body' => 'CERTIFICATE OF COMPLIANCE

This is to certify that the following has been inspected and found to be in compliance with the applicable standards and regulations:

VESSEL INFORMATION:
- Vessel Name: M/V [VESSEL_NAME]
- IMO Number: [IMO]
- Flag: [FLAG]
- Classification: [CLASS]

INSPECTION DETAILS:
- Inspection Date: [DATE]
- Inspection Type: [TYPE]
- Inspector: [NAME]
- Certification Standard: [STANDARD]

SCOPE OF INSPECTION:
1. [Item 1]
2. [Item 2]
3. [Item 3]

FINDINGS:
All inspected items are found to be in compliance with the requirements of [STANDARD/REGULATION].

VALIDITY:
This certificate is valid until [DATE] or until further notice.

CERTIFICATE NUMBER: MIT/COC/[NUMBER]/[YEAR]

This certificate is issued in accordance with our recognition as a RECOGNISED SECURITY ORGANISM (RSO).',
    
    'signed_by' => 'Capt. Tchaa PADASSE, Ph.D.',
    'signed_title' => 'Chief Certifying Officer',
    'signed_on_behalf_of' => 'Marine Intelligence & Trade S.A.S.'
]
```

---

## 📝 TEMPLATE 5 : NOTIFICATION DE NON-CONFORMITÉ

**Type** : `non_compliance_notice`  
**Usage** : Notifier des non-conformités détectées

### **Contenu par défaut**
```php
[
    'subject' => 'NON-COMPLIANCE NOTICE',
    'salutation' => 'Dear Captain,',
    'body' => 'Following our inspection conducted on [DATE] aboard M/V [VESSEL_NAME], we hereby notify you of the following non-conformities:

NON-CONFORMITY #1:
- Category: [CATEGORY]
- Description: [DESCRIPTION]
- Regulation reference: [REFERENCE]
- Severity: [MAJOR/MINOR]

NON-CONFORMITY #2:
- Category: [CATEGORY]
- Description: [DESCRIPTION]
- Regulation reference: [REFERENCE]
- Severity: [MAJOR/MINOR]

REQUIRED CORRECTIVE ACTIONS:
1. [Action 1] - Deadline: [DATE]
2. [Action 2] - Deadline: [DATE]
3. [Action 3] - Deadline: [DATE]

CONSEQUENCES:
Failure to address these non-conformities within the specified timeframe may result in:
- Suspension of operations
- Detention of vessel
- Notification to relevant authorities
- Additional inspection costs

VERIFICATION:
A follow-up inspection will be conducted on [DATE] to verify that corrective actions have been implemented.

Please acknowledge receipt of this notice and confirm your action plan.',
    
    'signed_by' => 'Capt. Tchaa PADASSE, Ph.D.',
    'signed_title' => 'Lead Inspector',
    'signed_on_behalf_of' => 'Marine Intelligence & Trade S.A.S.'
]
```

---

## 📝 TEMPLATE 6 : DEMANDE DE DEVIS

**Type** : `quotation_request`  
**Usage** : Demander un devis pour des services

### **Contenu par défaut**
```php
[
    'subject' => 'REQUEST FOR QUOTATION',
    'salutation' => 'Dear Sir/Madam,',
    'body' => 'We are pleased to request a quotation for the following services:

PROJECT INFORMATION:
- Project Name: [PROJECT]
- Client: [CLIENT]
- Location: [LOCATION]
- Expected timeline: [TIMELINE]

SERVICES REQUIRED:
1. [Service 1] - Quantity: [QTY]
2. [Service 2] - Quantity: [QTY]
3. [Service 3] - Quantity: [QTY]

SPECIFICATIONS:
[Detailed specifications or requirements]

REQUIRED INFORMATION:
Please provide the following in your quotation:
- Unit prices and total cost
- Delivery/execution timeline
- Payment terms
- Validity period of the quotation
- Terms and conditions
- Any relevant certifications

SUBMISSION:
Please submit your quotation no later than [DATE] to:
Email: [EMAIL]
Reference: RFQ-MIT-[NUMBER]-[YEAR]

We reserve the right to accept or reject any quotation without obligation to provide reasons.

Thank you for your interest in working with us.',
    
    'signed_by' => 'Procurement Manager',
    'signed_title' => 'Marine Intelligence & Trade S.A.S.',
    'signed_on_behalf_of' => ''
]
```

---

## 📝 TEMPLATE 7 : BON DE COMMANDE

**Type** : `purchase_order`  
**Usage** : Formaliser une commande de services ou matériel

### **Contenu par défaut**
```php
[
    'subject' => 'PURCHASE ORDER N° MIT-PO-[NUMBER]-[YEAR]',
    'salutation' => 'Dear Supplier,',
    'body' => 'Please accept this as our official Purchase Order for the following:

PURCHASE ORDER DETAILS:
PO Number: MIT-PO-[NUMBER]-[YEAR]
Date: [DATE]
Supplier Reference: [REF]

DELIVERY ADDRESS:
Marine Intelligence & Trade S.A.S.
[ADDRESS]
[CITY, COUNTRY]

ITEMS ORDERED:
1. [Description] - Qty: [QTY] - Unit Price: [PRICE] - Total: [TOTAL]
2. [Description] - Qty: [QTY] - Unit Price: [PRICE] - Total: [TOTAL]
3. [Description] - Qty: [QTY] - Unit Price: [PRICE] - Total: [TOTAL]

SUBTOTAL: [AMOUNT]
TAX (VAT): [AMOUNT]
TOTAL: [AMOUNT]

DELIVERY TERMS:
- Required delivery date: [DATE]
- Delivery method: [METHOD]
- Incoterms: [TERMS]

PAYMENT TERMS:
[Payment terms details]

SPECIAL INSTRUCTIONS:
[Any special requirements or instructions]

Please acknowledge receipt of this purchase order and confirm the delivery schedule.

All items must comply with the specifications agreed upon in quotation [REF].',
    
    'signed_by' => 'Procurement Manager',
    'signed_title' => 'Marine Intelligence & Trade S.A.S.',
    'signed_on_behalf_of' => ''
]
```

---

## 📝 TEMPLATE 8 : AVIS DE RETARD

**Type** : `delay_notice`  
**Usage** : Notifier un retard dans les opérations ou livraisons

### **Contenu par défaut**
```php
[
    'subject' => 'DELAY NOTICE - M/V [VESSEL_NAME]',
    'salutation' => 'Dear Sir/Madam,',
    'body' => 'We hereby notify you of a delay in the following operation:

OPERATION DETAILS:
- Vessel: M/V [VESSEL_NAME]
- Original Schedule: [ORIGINAL_DATE]
- Revised Schedule: [NEW_DATE]
- Delay: [DURATION]

REASON FOR DELAY:
[Detailed explanation of the cause of delay]

IMPACT:
This delay affects:
- [Impact 1]
- [Impact 2]
- [Impact 3]

ACTIONS TAKEN:
To minimize the impact, we have taken the following measures:
1. [Action 1]
2. [Action 2]
3. [Action 3]

REVISED TIMELINE:
- [Milestone 1]: [NEW_DATE]
- [Milestone 2]: [NEW_DATE]
- [Completion]: [NEW_DATE]

ADDITIONAL COSTS:
Any additional costs resulting from this delay will be communicated separately in accordance with our contract terms.

We apologize for any inconvenience caused and assure you of our commitment to completing the operation as soon as possible.

Please contact us if you have any questions or require additional information.',
    
    'signed_by' => 'Operations Manager',
    'signed_title' => 'Marine Intelligence & Trade S.A.S.',
    'signed_on_behalf_of' => ''
]
```

---

## 📝 TEMPLATE 9 : CONVOCATION À RÉUNION

**Type** : `meeting_invitation`  
**Usage** : Convoquer à une réunion professionnelle

### **Contenu par défaut**
```php
[
    'subject' => 'MEETING INVITATION - [MEETING_TOPIC]',
    'salutation' => 'Dear Colleagues,',
    'body' => 'You are cordially invited to attend the following meeting:

MEETING DETAILS:
- Subject: [MEETING_TOPIC]
- Date: [DATE]
- Time: [TIME] (Local time)
- Duration: [DURATION]
- Location: [LOCATION/PLATFORM]

AGENDA:
1. [Agenda item 1]
2. [Agenda item 2]
3. [Agenda item 3]
4. [Agenda item 4]
5. Q&A session
6. Next steps and action items

ATTENDEES:
- [Name 1, Title]
- [Name 2, Title]
- [Name 3, Title]

PREPARATION:
Please review the following documents before the meeting:
- [Document 1]
- [Document 2]

CONNECTION DETAILS (if virtual):
Platform: [ZOOM/TEAMS/etc]
Meeting ID: [ID]
Password: [PASSWORD]
Link: [LINK]

RSVP:
Please confirm your attendance by [DATE] to [EMAIL]

If you have any items to add to the agenda, please send them no later than [DATE].

Looking forward to your participation.',
    
    'signed_by' => 'Project Manager',
    'signed_title' => 'Marine Intelligence & Trade S.A.S.',
    'signed_on_behalf_of' => ''
]
```

---

## 📝 TEMPLATE 10 : ATTESTATION DE SERVICE

**Type** : `service_certificate`  
**Usage** : Attester de la réalisation d'un service

### **Contenu par défaut**
```php
[
    'subject' => 'CERTIFICATE OF SERVICE',
    'salutation' => 'To Whom It May Concern,',
    'body' => 'CERTIFICATE OF SERVICE

This is to certify that Marine Intelligence & Trade S.A.S. has successfully completed the following service:

CLIENT INFORMATION:
- Client Name: [CLIENT_NAME]
- Contract Reference: [CONTRACT_REF]
- Service Period: From [START_DATE] to [END_DATE]

SERVICES PROVIDED:
1. [Service 1]
   - Description: [DETAILS]
   - Completion Date: [DATE]
   
2. [Service 2]
   - Description: [DETAILS]
   - Completion Date: [DATE]

3. [Service 3]
   - Description: [DETAILS]
   - Completion Date: [DATE]

PERFORMANCE:
All services were performed in accordance with:
- Contract terms and conditions
- Applicable industry standards
- Safety and quality requirements
- Regulatory compliance

RESULTS:
- Deliverables: [LIST]
- Quality standards met: [YES/NO]
- Client satisfaction: [RATING]

PERSONNEL INVOLVED:
- Project Manager: [NAME]
- Lead Inspector: [NAME]
- Technical Team: [NAMES]

This certificate is issued at the request of [CLIENT_NAME] for their official records.

Certificate Number: MIT/COS/[NUMBER]/[YEAR]
Issue Date: [DATE]',
    
    'signed_by' => 'Capt. Tchaa PADASSE, Ph.D.',
    'signed_title' => 'General Manager',
    'signed_on_behalf_of' => 'Marine Intelligence & Trade S.A.S.'
]
```

---

## 💡 TEMPLATES SUPPLÉMENTAIRES

### **11. Demande de Documentation**
- Type: `document_request`
- Usage: Demander des documents officiels

### **12. Accusé de Réception**
- Type: `acknowledgment`
- Usage: Confirmer réception de documents/marchandises

### **13. Lettre de Recommandation**
- Type: `recommendation_letter`
- Usage: Recommander un employé/partenaire

### **14. Notification de Changement**
- Type: `change_notification`
- Usage: Notifier un changement contractuel

### **15. Demande d'Information**
- Type: `information_request`
- Usage: Demander des informations techniques

---

## 🎯 UTILISATION DES TEMPLATES

### **Dans le système**
Chaque template peut être sélectionné lors de la création d'un courrier :
1. Cliquer sur "Nouveau Courrier"
2. Choisir le type de template
3. Le formulaire se remplit automatiquement avec le contenu par défaut
4. Modifier selon les besoins spécifiques
5. Prévisualiser
6. Enregistrer et envoyer

---

**📄 Ces templates couvrent la majorité des besoins administratifs d'une entreprise maritime !**

*Document créé le 9 Octobre 2025*
