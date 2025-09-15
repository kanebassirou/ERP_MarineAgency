<?php

namespace App\Exports;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;

class GrandLivreExport
{
    private $compte;
    private $ecritures;
    private $soldeDebit;
    private $soldeCredit;
    private $solde;
    private $filtres;

    public function __construct($compte, $ecritures, $soldeDebit, $soldeCredit, $solde, $filtres = [])
    {
        $this->compte = $compte;
        $this->ecritures = $ecritures;
        $this->soldeDebit = $soldeDebit;
        $this->soldeCredit = $soldeCredit;
        $this->solde = $solde;
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'grand_livre_');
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
            'GRAND LIVRE - ' . $this->compte->code . ' - ' . $this->compte->intitule,
            '',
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
            if (isset($this->filtres['du'])) {
                $infos[] = "Période: Du " . $this->filtres['du'] . " au " . ($this->filtres['au'] ?? 'aujourd\'hui');
            }

            if (!empty($infos)) {
                $writer->addRow(Row::fromValues([implode(' | ', $infos)]));
            }
        }

        // Résumé du compte
        $writer->addRow(Row::fromValues([''])); // Ligne vide
        $writer->addRow(Row::fromValues([
            'Total Débit: ' . number_format($this->soldeDebit, 2, ',', ' ') . ' FCFA',
            'Total Crédit: ' . number_format($this->soldeCredit, 2, ',', ' ') . ' FCFA',
            'Solde: ' . number_format($this->solde, 2, ',', ' ') . ' FCFA (' . ($this->solde >= 0 ? 'Débiteur' : 'Créditeur') . ')'
        ]));

        $writer->addRow(Row::fromValues([''])); // Ligne vide

        // En-têtes colonnes
        $writer->addRow(Row::fromValues([
            'Date',
            'Journal',
            'Référence',
            'Libellé',
            'Compte Contrepartie',
            'Débit',
            'Crédit',
            'Solde'
        ], $headerStyle));

        // Données
        $solde_cumul = 0;
        foreach ($this->ecritures as $ecriture) {
            $est_debit = $ecriture->compte_debit_id == $this->compte->id;
            $montant_debit = $est_debit ? $ecriture->montant : 0;
            $montant_credit = !$est_debit ? $ecriture->montant : 0;
            $solde_cumul += $montant_debit - $montant_credit;
            $compte_contrepartie = $est_debit ? $ecriture->compteCredit : $ecriture->compteDebit;

            $writer->addRow(Row::fromValues([
                $ecriture->date_ecriture?->format('d/m/Y'),
                $ecriture->journal?->code,
                $ecriture->reference,
                $ecriture->description,
                $compte_contrepartie?->code . ' - ' . $compte_contrepartie?->intitule,
                $montant_debit ? number_format($montant_debit, 2, ',', ' ') . ' FCFA' : '',
                $montant_credit ? number_format($montant_credit, 2, ',', ' ') . ' FCFA' : '',
                number_format($solde_cumul, 2, ',', ' ') . ' FCFA'
            ]));
        }

        $writer->close();

        return $tempFile;
    }
}
