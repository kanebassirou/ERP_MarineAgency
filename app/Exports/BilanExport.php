<?php

namespace App\Exports;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;

class BilanExport
{
    private $bilan;
    private $filtres;

    public function __construct($bilan, $filtres = [])
    {
        $this->bilan = $bilan;
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'bilan_');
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
            'BILAN COMPTABLE',
            '',
            '',
            ''
        ], $headerStyle));

        // Informations filtres
        if (!empty($this->filtres)) {
            $infos = [];
            if (isset($this->filtres['au'])) {
                $infos[] = "Arrêté au: " . $this->filtres['au'];
            }

            if (!empty($infos)) {
                $writer->addRow(Row::fromValues([implode(' | ', $infos)]));
            }
        }

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // Structure du bilan en deux colonnes
        $writer->addRow(Row::fromValues([
            'ACTIF',
            '',
            'PASSIF',
            ''
        ], $sectionStyle));

        // ACTIF
        $writer->addRow(Row::fromValues([
            'ACTIF IMMOBILISÉ',
            '',
            'CAPITAUX PROPRES',
            ''
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([
            'Immobilisations (21000)',
            number_format($this->bilan['actif']['immobilisations'], 2, ',', ' ') . ' FCFA',
            'Capital social (101000)',
            number_format($this->bilan['passif']['capital'], 2, ',', ' ') . ' FCFA'
        ]));

        $writer->addRow(Row::fromValues([
            'Autres immobilisations',
            '0,00 FCFA',
            'Réserves (106000)',
            number_format($this->bilan['passif']['reserves'], 2, ',', ' ') . ' FCFA'
        ]));

        $writer->addRow(Row::fromValues([
            'TOTAL ACTIF IMMOBILISÉ',
            number_format($this->bilan['actif']['total_immobilise'], 2, ',', ' ') . ' FCFA',
            'Résultat de l\'exercice',
            number_format($this->bilan['passif']['resultat'], 2, ',', ' ') . ' FCFA'
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        $writer->addRow(Row::fromValues([
            'ACTIF CIRCULANT',
            '',
            'TOTAL CAPITAUX PROPRES',
            number_format($this->bilan['passif']['total_capitaux'], 2, ',', ' ') . ' FCFA'
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([
            'Stocks (31000)',
            number_format($this->bilan['actif']['stocks'], 2, ',', ' ') . ' FCFA',
            '',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'Clients (411000)',
            number_format($this->bilan['actif']['clients'], 2, ',', ' ') . ' FCFA',
            'DETTES',
            ''
        ]));

        $writer->addRow(Row::fromValues([
            'Banque (512000)',
            number_format($this->bilan['actif']['banque'], 2, ',', ' ') . ' FCFA',
            'Fournisseurs (401000)',
            number_format($this->bilan['passif']['fournisseurs'], 2, ',', ' ') . ' FCFA'
        ]));

        $writer->addRow(Row::fromValues([
            'Caisse (531000)',
            number_format($this->bilan['actif']['caisse'], 2, ',', ' ') . ' FCFA',
            'Autres dettes',
            '0,00 FCFA'
        ]));

        $writer->addRow(Row::fromValues([
            'TOTAL ACTIF CIRCULANT',
            number_format($this->bilan['actif']['total_circulant'], 2, ',', ' ') . ' FCFA',
            'TOTAL DETTES',
            number_format($this->bilan['passif']['total_dettes'], 2, ',', ' ') . ' FCFA'
        ], $sectionStyle));

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // TOTAUX
        $totalStyle = (new Style())
            ->setFontBold()
            ->setFontSize(12)
            ->setBackgroundColor(Color::rgb(79, 129, 189))
            ->setFontColor(Color::WHITE);

        $writer->addRow(Row::fromValues([
            'TOTAL ACTIF',
            number_format($this->bilan['actif']['total_actif'], 2, ',', ' ') . ' FCFA',
            'TOTAL PASSIF',
            number_format($this->bilan['passif']['total_passif'], 2, ',', ' ') . ' FCFA'
        ], $totalStyle));

        // Vérification équilibre
        $writer->addRow(Row::fromValues([''])); // Ligne vide
        $equilibre = $this->bilan['actif']['total_actif'] - $this->bilan['passif']['total_passif'];
        $equilibreStyle = (new Style())
            ->setFontBold()
            ->setBackgroundColor($equilibre == 0 ? Color::rgb(198, 239, 206) : Color::rgb(255, 199, 206));

        $writer->addRow(Row::fromValues([
            'VÉRIFICATION ÉQUILIBRE',
            abs($equilibre) < 0.01 ? 'ÉQUILIBRÉ' : 'DÉSÉQUILIBRE: ' . number_format($equilibre, 2, ',', ' ') . ' FCFA',
            '',
            ''
        ], $equilibreStyle));

        $writer->close();

        return $tempFile;
    }
}
