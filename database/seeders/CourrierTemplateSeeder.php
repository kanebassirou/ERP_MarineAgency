<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TemplateCategory;
use App\Models\CourrierTemplate;

class CourrierTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // Catégorie 1: Administratif
        $adminCategory = TemplateCategory::create([
            'nom' => 'Administratif',
            'description' => 'Templates pour les courriers administratifs et officiels',
            'icone' => 'bi-building',
            'couleur' => '#0d6efd',
            'ordre' => 1
        ]);

        CourrierTemplate::create([
            'category_id' => $adminCategory->id,
            'titre' => 'Demande de congé',
            'description' => 'Template pour demander un congé',
            'objet' => 'Demande de congé - {prenom} {nom}',
            'contenu' => "Madame, Monsieur,\n\nPar la présente, je souhaite solliciter un congé du {date_debut} au {date_fin}.\n\nMotif : {motif}\n\nJe reste à votre disposition pour toute information complémentaire.\n\nJe vous prie d'agréer, Madame, Monsieur, l'expression de mes salutations distinguées.",
            'variables' => ['prenom', 'nom', 'date_debut', 'date_fin', 'motif']
        ]);

        CourrierTemplate::create([
            'category_id' => $adminCategory->id,
            'titre' => 'Convocation à une réunion',
            'description' => 'Convoquer une personne à une réunion',
            'objet' => 'Convocation - Réunion du {date}',
            'contenu' => "Madame, Monsieur {nom},\n\nNous avons le plaisir de vous convier à une réunion qui se tiendra le {date} à {heure} dans la salle {lieu}.\n\nOrdre du jour :\n{ordre_du_jour}\n\nNous comptons sur votre présence.\n\nCordialement,",
            'variables' => ['nom', 'date', 'heure', 'lieu', 'ordre_du_jour']
        ]);

        // Catégorie 2: Ressources Humaines
        $rhCategory = TemplateCategory::create([
            'nom' => 'Ressources Humaines',
            'description' => 'Templates RH pour gestion du personnel',
            'icone' => 'bi-people',
            'couleur' => '#198754',
            'ordre' => 2
        ]);

        CourrierTemplate::create([
            'category_id' => $rhCategory->id,
            'titre' => 'Lettre d\'embauche',
            'description' => 'Confirmer l\'embauche d\'un candidat',
            'objet' => 'Confirmation d\'embauche - Poste de {poste}',
            'contenu' => "Madame, Monsieur {nom},\n\nNous avons le plaisir de vous confirmer votre embauche au sein de notre entreprise pour le poste de {poste}.\n\nDate de prise de fonction : {date_debut}\nSalaire : {salaire}\nType de contrat : {type_contrat}\n\nNous sommes ravis de vous accueillir dans notre équipe.\n\nCordialement,",
            'variables' => ['nom', 'poste', 'date_debut', 'salaire', 'type_contrat']
        ]);

        CourrierTemplate::create([
            'category_id' => $rhCategory->id,
            'titre' => 'Avertissement',
            'description' => 'Lettre d\'avertissement pour un employé',
            'objet' => 'Avertissement - {motif}',
            'contenu' => "Madame, Monsieur {nom},\n\nPar la présente, nous portons à votre connaissance un avertissement concernant : {motif}\n\nFaits constatés le {date} :\n{description_faits}\n\nNous vous demandons de prendre les mesures nécessaires pour corriger cette situation.\n\nCordialement,",
            'variables' => ['nom', 'motif', 'date', 'description_faits']
        ]);

        // Catégorie 3: Commercial
        $commercialCategory = TemplateCategory::create([
            'nom' => 'Commercial',
            'description' => 'Templates pour la correspondance commerciale',
            'icone' => 'bi-briefcase',
            'couleur' => '#fd7e14',
            'ordre' => 3
        ]);

        CourrierTemplate::create([
            'category_id' => $commercialCategory->id,
            'titre' => 'Devis',
            'description' => 'Envoi d\'un devis à un client',
            'objet' => 'Devis N°{numero} - {description}',
            'contenu' => "Madame, Monsieur {nom},\n\nSuite à votre demande, nous avons le plaisir de vous transmettre notre devis pour : {description}\n\nMontant total : {montant}\nValidité : {validite}\n\nNous restons à votre disposition pour toute question.\n\nCordialement,",
            'variables' => ['nom', 'numero', 'description', 'montant', 'validite']
        ]);

        CourrierTemplate::create([
            'category_id' => $commercialCategory->id,
            'titre' => 'Relance paiement',
            'description' => 'Relancer un client pour un paiement',
            'objet' => 'Relance - Facture N°{numero}',
            'contenu' => "Madame, Monsieur {nom},\n\nNous constatons que la facture N°{numero} d\'un montant de {montant}, émise le {date_emission}, n\'a pas encore été réglée.\n\nÉchéance : {date_echeance}\n\nNous vous remercions de bien vouloir régulariser cette situation dans les plus brefs délais.\n\nCordialement,",
            'variables' => ['nom', 'numero', 'montant', 'date_emission', 'date_echeance']
        ]);

        // Catégorie 4: Juridique
        $juridiqueCategory = TemplateCategory::create([
            'nom' => 'Juridique',
            'description' => 'Templates pour les documents juridiques',
            'icone' => 'bi-scales',
            'couleur' => '#6f42c1',
            'ordre' => 4
        ]);

        CourrierTemplate::create([
            'category_id' => $juridiqueCategory->id,
            'titre' => 'Mise en demeure',
            'description' => 'Lettre de mise en demeure',
            'objet' => 'Mise en demeure - {objet_litige}',
            'contenu' => "Madame, Monsieur {nom},\n\nPar la présente, nous vous mettons en demeure de : {demande}\n\nMotif : {motif}\n\nVous disposez d\'un délai de {delai} jours à compter de la réception de ce courrier pour vous conformer à cette demande.\n\nÀ défaut, nous nous réserverons le droit d\'engager toute action judiciaire.\n\nCordialement,",
            'variables' => ['nom', 'objet_litige', 'demande', 'motif', 'delai']
        ]);

        // Catégorie 5: Communication
        $comCategory = TemplateCategory::create([
            'nom' => 'Communication',
            'description' => 'Templates pour la communication générale',
            'icone' => 'bi-megaphone',
            'couleur' => '#dc3545',
            'ordre' => 5
        ]);

        CourrierTemplate::create([
            'category_id' => $comCategory->id,
            'titre' => 'Invitation événement',
            'description' => 'Inviter à un événement',
            'objet' => 'Invitation - {nom_evenement}',
            'contenu' => "Madame, Monsieur {nom},\n\nNous avons le plaisir de vous inviter à {nom_evenement} qui se tiendra le {date} à {lieu}.\n\nProgramme :\n{programme}\n\nMerci de confirmer votre présence avant le {date_limite}.\n\nNous espérons vous compter parmi nous.\n\nCordialement,",
            'variables' => ['nom', 'nom_evenement', 'date', 'lieu', 'programme', 'date_limite']
        ]);

        CourrierTemplate::create([
            'category_id' => $comCategory->id,
            'titre' => 'Remerciements',
            'description' => 'Lettre de remerciements',
            'objet' => 'Remerciements - {motif}',
            'contenu' => "Madame, Monsieur {nom},\n\nNous tenons à vous remercier chaleureusement pour {motif}.\n\nVotre contribution a été précieuse et nous apprécions grandement {appreciation}.\n\nNous espérons avoir l\'occasion de collaborer à nouveau avec vous.\n\nCordialement,",
            'variables' => ['nom', 'motif', 'appreciation']
        ]);
    }
}