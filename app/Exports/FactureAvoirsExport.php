<?php

namespace App\Exports;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use App\Models\FactureAvoir;

class FactureAvoirsExport
{
    private $avoirs;
    private $filtres;

    public function __construct($avoirs = null, $filtres = [])
    {
        $this->avoirs = $avoirs ?? FactureAvoir::with(['facture', 'user'])->orderBy('created_at', 'desc')->get();
        $this->filtres = $filtres;
    }

    public function export()
    {
        $writer = new Writer();
        $tempFile = tempnam(sys_get_temp_dir(), 'factures_avoirs_');
        $writer->openToFile($tempFile);

        // Style en-tête
        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor(Color::rgb(37, 99, 235))
            ->setCellAlignment(CellAlignment::CENTER);

        // Style des données
        $dataStyle = (new Style())
            ->setCellAlignment(CellAlignment::LEFT);

        // En-têtes
        $headers = [
            'Numéro d\'avoir',
            'Date',
            'Facture associée',
            'Client',
            'Montant (FCFA)',
            'Motif',
            'Description',
            'Créé par',
            'Date de création'
        ];

        $headerRow = Row::fromValues($headers, $headerStyle);
        $writer->addRow($headerRow);

        // Données
        foreach ($this->avoirs as $avoir) {
            $data = [
                $avoir->numero_avoir ?? 'N/A',
                $avoir->created_at ? $avoir->created_at->format('d/m/Y') : 'N/A',
                $avoir->facture ? $avoir->facture->numero_facture : 'N/A',
                $avoir->facture ? $avoir->facture->client : 'N/A',
                number_format($avoir->montant ?? 0, 2, ',', ' '),
                $avoir->motif ?? 'N/A',
                $avoir->description ?? 'N/A',
                $avoir->user ? $avoir->user->name : 'N/A',
                $avoir->created_at ? $avoir->created_at->format('d/m/Y H:i:s') : 'N/A'
            ];

            $dataRow = Row::fromValues($data, $dataStyle);
            $writer->addRow($dataRow);
        }

        $writer->close();

        return $tempFile;
    }
}
