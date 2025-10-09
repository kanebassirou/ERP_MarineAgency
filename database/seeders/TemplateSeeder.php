<?php

namespace Database\Seeders;

use App\Models\TemplateCategory;
use App\Models\CourrierTemplate;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supprimer les données existantes en respectant les foreign keys
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        CourrierTemplate::truncate();
        TemplateCategory::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Catégories
        $categories = [
            [
                'nom' => 'Administratif',
                'description' => 'Documents administratifs et officiels',
                'icone' => 'bi-building',
                'couleur' => '#0d6efd',
                'ordre' => 1
            ],
            [
                'nom' => 'Ressources Humaines',
                'description' => 'Courriers liés à la gestion du personnel',
                'icone' => 'bi-people',
                'couleur' => '#6610f2',
                'ordre' => 2
            ],
            [
                'nom' => 'Commercial',
                'description' => 'Courriers commerciaux et propositions',
                'icone' => 'bi-cart',
                'couleur' => '#0dcaf0',
                'ordre' => 3
            ],
            [
                'nom' => 'Juridique',
                'description' => 'Documents juridiques et légaux',
                'icone' => 'bi-scales',
                'couleur' => '#dc3545',
                'ordre' => 4
            ],
            [
                'nom' => 'Réclamations',
                'description' => 'Gestion des réclamations et litiges',
                'icone' => 'bi-exclamation-triangle',
                'couleur' => '#fd7e14',
                'ordre' => 5
            ],
            [
                'nom' => 'Remerciements',
                'description' => 'Lettres de remerciement et félicitations',
                'icone' => 'bi-heart',
                'couleur' => '#d63384',
                'ordre' => 6
            ],
        ];

        foreach ($categories as $catData) {
            $category = TemplateCategory::create($catData);
            $this->createTemplatesForCategory($category);
        }

        $this->command->info('✅ ' . TemplateCategory::count() . ' catégories créées');
        $this->command->info('✅ ' . CourrierTemplate::count() . ' templates créés');
    }

    private function createTemplatesForCategory($category)
    {
        $templates = [];

        switch ($category->nom) {
            case 'Administratif':
                $templates = [
                    [
                        'nom' => 'Demande de document administratif',
                        'description' => 'Modèle pour demander un document officiel',
                        'objet' => 'Demande de {type_document}',
                        'contenu' => "Madame, Monsieur,\n\nPar la présente, je me permets de solliciter votre bienveillance pour l'obtention de {type_document}.\n\nNom complet : {nom_complet}\nDate de naissance : {date_naissance}\nMotif de la demande : {motif}\n\nJe vous prie de trouver ci-joint les pièces justificatives nécessaires.\n\nDans l'attente d'une réponse favorable, je vous prie d'agréer, Madame, Monsieur, l'expression de mes salutations distinguées.\n\n{signature}"
                    ],
                    [
                        'nom' => 'Convocation à une réunion',
                        'description' => 'Invitation formelle à une réunion',
                        'objet' => 'Convocation - Réunion du {date_reunion}',
                        'contenu' => "Madame, Monsieur {destinataire},\n\nNous avons l'honneur de vous convier à la réunion qui se tiendra le {date_reunion} à {heure_reunion} dans {lieu_reunion}.\n\nOrdre du jour :\n{ordre_jour}\n\nVotre présence est vivement souhaitée.\n\nCordialement,\n{signature}"
                    ]
                ];
                break;

            case 'Ressources Humaines':
                $templates = [
                    [
                        'nom' => 'Confirmation d\'embauche',
                        'description' => 'Lettre de confirmation de recrutement',
                        'objet' => 'Confirmation de votre embauche - Poste de {poste}',
                        'contenu' => "Madame, Monsieur {nom_candidat},\n\nNous avons le plaisir de vous confirmer votre embauche au sein de notre entreprise pour le poste de {poste}.\n\nDate de prise de fonction : {date_debut}\nSalaire mensuel brut : {salaire}\nType de contrat : {type_contrat}\n\nNous sommes ravis de vous compter parmi nos collaborateurs.\n\nCordialement,\n{signature}"
                    ],
                    [
                        'nom' => 'Demande de congé',
                        'description' => 'Modèle de demande de congé',
                        'objet' => 'Demande de congé du {date_debut} au {date_fin}',
                        'contenu' => "Madame, Monsieur,\n\nJe sollicite par la présente une autorisation d'absence pour congé du {date_debut} au {date_fin} inclus, soit {nombre_jours} jours ouvrables.\n\nMotif : {motif}\n\nJe reste à votre disposition pour toute information complémentaire.\n\nCordialement,\n{signature}"
                    ]
                ];
                break;

            case 'Commercial':
                $templates = [
                    [
                        'nom' => 'Proposition commerciale',
                        'description' => 'Devis et proposition de services',
                        'objet' => 'Proposition commerciale - {nom_projet}',
                        'contenu' => "Madame, Monsieur {nom_client},\n\nSuite à notre entretien du {date_entretien}, nous avons le plaisir de vous adresser notre proposition commerciale pour {nom_projet}.\n\nDescription : {description}\nDélai de réalisation : {delai}\nMontant HT : {montant_ht}\nMontant TTC : {montant_ttc}\n\nCette offre est valable jusqu'au {date_validite}.\n\nNous restons à votre entière disposition.\n\nCordialement,\n{signature}"
                    ],
                    [
                        'nom' => 'Relance facture impayée',
                        'description' => 'Rappel pour facture en retard',
                        'objet' => 'Relance facture n°{numero_facture}',
                        'contenu' => "Madame, Monsieur,\n\nNous constatons que la facture n°{numero_facture} d'un montant de {montant} TTC, émise le {date_facture} et échue le {date_echeance}, n'a pas été réglée à ce jour.\n\nNous vous prions de bien vouloir procéder au règlement dans les plus brefs délais.\n\nCordialement,\n{signature}"
                    ]
                ];
                break;

            case 'Juridique':
                $templates = [
                    [
                        'nom' => 'Mise en demeure',
                        'description' => 'Courrier de mise en demeure formelle',
                        'objet' => 'Mise en demeure - {motif}',
                        'contenu' => "Madame, Monsieur,\n\nPar la présente, nous vous mettons en demeure de {action_demandee}.\n\nMotif : {motif}\nDélai : {delai}\n\nPassé ce délai, nous nous verrons contraints d'engager les procédures judiciaires appropriées.\n\nVeuillez agréer, Madame, Monsieur, nos salutations distinguées.\n\n{signature}"
                    ]
                ];
                break;

            case 'Réclamations':
                $templates = [
                    [
                        'nom' => 'Réclamation produit/service',
                        'description' => 'Plainte concernant un produit ou service',
                        'objet' => 'Réclamation - {reference_commande}',
                        'contenu' => "Madame, Monsieur,\n\nJe me permets de vous contacter concernant {objet_reclamation}.\n\nRéférence de commande : {reference_commande}\nDate d'achat : {date_achat}\nNature du problème : {probleme}\n\nJe souhaite obtenir {solution_souhaitee}.\n\nDans l'attente de votre retour.\n\nCordialement,\n{signature}"
                    ]
                ];
                break;

            case 'Remerciements':
                $templates = [
                    [
                        'nom' => 'Remerciements professionnels',
                        'description' => 'Lettre de remerciement formelle',
                        'objet' => 'Remerciements - {occasion}',
                        'contenu' => "Madame, Monsieur {destinataire},\n\nJe tenais à vous remercier chaleureusement pour {motif_remerciement}.\n\n{message_personnalise}\n\nVotre {qualite} a été très appréciée et nous espérons pouvoir collaborer à nouveau avec vous.\n\nAvec toute ma reconnaissance,\n{signature}"
                    ]
                ];
                break;
        }

        foreach ($templates as $template) {
            CourrierTemplate::create(array_merge($template, ['category_id' => $category->id]));
        }
    }
}