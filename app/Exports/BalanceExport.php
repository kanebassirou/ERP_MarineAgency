<?php

namespace App\Exports;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use App\Models\CompteComptable;

class BalanceExport
{
    private $comptes;
    private $filtres;

    public function __construct($comptes, $filtres = [])
    {
        $this->comptes = $comptes;
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'balance_');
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
            'BALANCE COMPTABLE',
            '',
            '',
            '',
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

        // En-têtes colonnes
        $writer->addRow(Row::fromValues([
            'Code',
            'Intitulé',
            'Total Débit',
            'Total Crédit',
            'Solde Débiteur',
            'Solde Créditeur'
        ], $headerStyle));

        // Données
        $totalDebit = 0;
        $totalCredit = 0;
        $totalSoldeDebiteur = 0;
        $totalSoldeCrediteur = 0;

        foreach ($this->comptes as $compte) {
            $soldeDebit = $compte->solde_debit ?? 0;
            $soldeCredit = $compte->solde_credit ?? 0;
            $solde = $soldeDebit - $soldeCredit;

            $totalDebit += $soldeDebit;
            $totalCredit += $soldeCredit;

            if ($solde >= 0) {
                $soldeDebiteur = $solde;
                $soldeCrediteur = 0;
                $totalSoldeDebiteur += $solde;
            } else {
                $soldeDebiteur = 0;
                $soldeCrediteur = abs($solde);
                $totalSoldeCrediteur += abs($solde);
            }

            $writer->addRow(Row::fromValues([
                $compte->code,
                $compte->intitule,
                number_format($soldeDebit, 2, ',', ' ') . ' FCFA',
                number_format($soldeCredit, 2, ',', ' ') . ' FCFA',
                $soldeDebiteur > 0 ? number_format($soldeDebiteur, 2, ',', ' ') . ' FCFA' : '',
                $soldeCrediteur > 0 ? number_format($soldeCrediteur, 2, ',', ' ') . ' FCFA' : ''
            ]));
        }

        // Totaux
        $totalStyle = (new Style())->setFontBold()->setBackgroundColor(Color::rgb(242, 242, 242));
        $writer->addRow(Row::fromValues([
            '',
            'TOTAUX',
            number_format($totalDebit, 2, ',', ' ') . ' FCFA',
            number_format($totalCredit, 2, ',', ' ') . ' FCFA',
            number_format($totalSoldeDebiteur, 2, ',', ' ') . ' FCFA',
            number_format($totalSoldeCrediteur, 2, ',', ' ') . ' FCFA'
        ], $totalStyle));

        $writer->close();

        return $tempFile;
    }
}
