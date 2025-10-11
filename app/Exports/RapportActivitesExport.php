<?php

namespace App\Exports;

use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\CellAlignment;

class RapportActivitesExport
{
    private $taches;
    private $filtres;

    public function __construct($taches, $filtres = [])
    {
        $this->taches = $taches;
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'rapport_activites_');
        $writer->openToFile($tempFile);

        // Style en-tête
        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(12)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::rgb(79, 129, 189))
            ->setCellAlignment(CellAlignment::CENTER);

        // Titre
        $writer->addRow(Row::fromValues(['RAPPORT D\'ACTIVITÉS - TÂCHES'], $headerStyle));

        // Filtres
        if (!empty($this->filtres)) {
            $infos = [];
            if (!empty($this->filtres['employe_id'])) { $infos[] = 'Employé ID: ' . $this->filtres['employe_id']; }
            if (!empty($this->filtres['statut'])) { $infos[] = 'Statut: ' . $this->filtres['statut']; }
            if (!empty($this->filtres['date_from']) || !empty($this->filtres['date_to'])) {
                $infos[] = 'Période: ' . ($this->filtres['date_from'] ?? '...') . ' au ' . ($this->filtres['date_to'] ?? '...');
            }
            if (!empty($infos)) {
                $writer->addRow(Row::fromValues([implode(' | ', $infos)]));
            }
        }

        $writer->addRow(Row::fromValues(['']));

        // En-têtes colonnes
        $writer->addRow(Row::fromValues([
            'Employé', 'Titre', 'Description', 'Statut', 'Assignée le', 'Démarrage', 'Échéance', 'Fin', 'Priorité'
        ], $headerStyle));

        foreach ($this->taches as $t) {
            $writer->addRow(Row::fromValues([
                optional($t->employe)->name,
                $t->titre,
                $t->description,
                $t->statut_text,
                optional($t->date_assignation)?->format('d/m/Y H:i'),
                optional($t->date_demarrage)?->format('d/m/Y H:i'),
                optional($t->date_echeance)?->format('d/m/Y'),
                optional($t->date_completion)?->format('d/m/Y H:i'),
                ucfirst($t->priorite ?? '')
            ]));
        }

        $writer->close();

        return $tempFile;
    }
}
