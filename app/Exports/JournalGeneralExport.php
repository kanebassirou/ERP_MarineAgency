<?php

namespace App\Exports;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Entity\SheetView;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use App\Models\EcritureComptable;

class JournalGeneralExport
{
    private $ecritures;
    private $filtres;

    public function __construct($ecritures, $filtres = [])
    {
        $this->ecritures = $ecritures;
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'journal_general_');
        $writer->openToFile($tempFile);

        // Style en-tête
        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(12)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::rgb(79, 129, 189))
            ->setCellAlignment(CellAlignment::CENTER);

        // En-tête du rapport
        $writer->addRow(Row::fromValues([
            'JOURNAL GÉNÉRAL',
            '',
            '',
            '',
            '',
            '',
            ''
        ], $headerStyle));

        // Informations filtres
        if (!empty($this->filtres)) {
            $infos = [];
            if (isset($this->filtres['journal'])) {
                $infos[] = "Journal: " . $this->filtres['journal'];
            }
            if (isset($this->filtres['du'])) {
                $infos[] = "Période: Du " . $this->filtres['du'] . " au " . ($this->filtres['au'] ?? 'aujourd\'hui');
            }

            if (!empty($infos)) {
                $writer->addRow(Row::fromValues([implode(' | ', $infos)]));
            }
        }

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // En-têtes colonnes
        $writer->addRow(Row::fromValues([
            'Date',
            'Journal',
            'Référence',
            'Compte Débit',
            'Compte Crédit',
            'Montant',
            'Libellé'
        ], $headerStyle));

        // Données
        $total = 0;
        foreach ($this->ecritures as $ecriture) {
            $total += $ecriture->montant;

            $writer->addRow(Row::fromValues([
                $ecriture->date_ecriture?->format('d/m/Y'),
                $ecriture->journal?->code,
                $ecriture->reference,
                $ecriture->compteDebit?->code . ' - ' . $ecriture->compteDebit?->intitule,
                $ecriture->compteCredit?->code . ' - ' . $ecriture->compteCredit?->intitule,
                number_format($ecriture->montant, 2, ',', ' ') . ' FCFA',
                $ecriture->description
            ]));
        }

        // Total
        $totalStyle = (new Style())->setFontBold()->setBackgroundColor(Color::rgb(242, 242, 242));
        $writer->addRow(Row::fromValues([
            '',
            '',
            '',
            '',
            'TOTAL',
            number_format($total, 2, ',', ' ') . ' FCFA',
            ''
        ], $totalStyle));

        $writer->close();

        return $tempFile;
    }
}
