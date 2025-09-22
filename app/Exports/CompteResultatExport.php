<?php

namespace App\Exports;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;

class CompteResultatExport
{
    private $compteResultat;
    private $filtres;

    public function __construct($compteResultat, $filtres = [])
    {
        $this->compteResultat = $compteResultat;
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'compte_resultat_');
        $writer->openToFile($tempFile);

        // Style en-tête
        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(12)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::rgb(79, 129, 189))
            ->setCellAlignment(CellAlignment::CENTER);

        // Style sections
        $sectionStyle = (new Style())
            ->setFontBold()
            ->setFontSize(11)
            ->setBackgroundColor(Color::rgb(220, 230, 241));

        // En-tête du rapport
        $writer->addRow(Row::fromValues([
            'COMPTE DE RÉSULTAT',
            '',
            ''
        ], $headerStyle));

        // Informations filtres
        if (!empty($this->filtres)) {
            $infos = [];
            if (isset($this->filtres['du'])) {
                $infos[] = "Période: Du " . $this->filtres['du'] . " au " . ($this->filtres['au'] ?? 'aujourd\'hui');
            }

            if (!empty($infos)) {
                $writer->addRow(Row::fromValues([implode(' | ', $infos)]));
            }
        }

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // CHARGES
        $writer->addRow(Row::fromValues([
            'CHARGES',
            '',
            ''
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([
            'Achats et charges (606000)',
            number_format($this->compteResultat['charges']['achats'], 2, ',', ' ') . ' FCFA',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'Autres charges',
            '0,00 FCFA',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'TOTAL CHARGES',
            number_format($this->compteResultat['charges']['total_charges'], 2, ',', ' ') . ' FCFA',
            ''
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // PRODUITS
        $writer->addRow(Row::fromValues([
            'PRODUITS',
            '',
            ''
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([
            'Ventes (706000)',
            number_format($this->compteResultat['produits']['ventes'], 2, ',', ' ') . ' FCFA',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'Autres produits',
            '0,00 FCFA',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'TOTAL PRODUITS',
            number_format($this->compteResultat['produits']['total_produits'], 2, ',', ' ') . ' FCFA',
            ''
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // RÉSULTAT
        $resultatStyle = (new Style())
            ->setFontBold()
            ->setFontSize(12)
            ->setBackgroundColor($this->compteResultat['resultat'] >= 0 ? Color::rgb(198, 239, 206) : Color::rgb(255, 199, 206));

        $writer->addRow(Row::fromValues([
            'RÉSULTAT NET',
            number_format($this->compteResultat['resultat'], 2, ',', ' ') . ' FCFA',
            $this->compteResultat['resultat'] >= 0 ? 'BÉNÉFICE' : 'PERTE'
        ], $resultatStyle));

        // Détail du calcul
        $writer->addRow(Row::fromValues([''])); // Ligne vide
        $writer->addRow(Row::fromValues([
            'DÉTAIL DU CALCUL',
            '',
            ''
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([
            'Total des Produits',
            '+ ' . number_format($this->compteResultat['produits']['total_produits'], 2, ',', ' ') . ' FCFA',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'Total des Charges',
            '- ' . number_format($this->compteResultat['charges']['total_charges'], 2, ',', ' ') . ' FCFA',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'Résultat Net',
            '= ' . number_format($this->compteResultat['resultat'], 2, ',', ' ') . ' FCFA',
            ''
        ], $resultatStyle));

        // Ratios si produits > 0
        if ($this->compteResultat['produits']['total_produits'] > 0) {
            $writer->addRow(Row::fromValues([''])); // Ligne vide
            $writer->addRow(Row::fromValues([
                'RATIOS DE PERFORMANCE',
                '',
                ''
            ], $sectionStyle));

            $marge = ($this->compteResultat['resultat'] / $this->compteResultat['produits']['total_produits']) * 100;
            $tauxCharges = ($this->compteResultat['charges']['total_charges'] / $this->compteResultat['produits']['total_produits']) * 100;

            $writer->addRow(Row::fromValues([
                'Marge Brute',
                number_format($marge, 1) . '%',
                ''
            ]));

            $writer->addRow(Row::fromValues([
                'Taux de Charges',
                number_format($tauxCharges, 1) . '%',
                ''
            ]));

            $writer->addRow(Row::fromValues([
                'CA Période',
                number_format($this->compteResultat['produits']['total_produits'], 0, ',', ' ') . ' FCFA',
                ''
            ]));
        }

        $writer->close();

        return $tempFile;
    }
}
