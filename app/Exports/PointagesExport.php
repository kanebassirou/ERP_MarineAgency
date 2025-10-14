<?php

namespace App\Exports;

use App\Models\Pointage;
use Carbon\Carbon;
// Pas d'import direct d'OpenSpout ici; on gère v3/v4 dynamiquement

class PointagesExport
{
    /** @var \Illuminate\Support\Collection<int, Pointage> */
    private $pointages;
    private string $mois;

    public function __construct($pointages, string $mois)
    {
        $this->pointages = $pointages;
        $this->mois = $mois;
    }

    public function export(): string
    {
        $writer = $this->createWriter();
        // Créer un chemin unique (.xlsx) qui n'existe pas encore
        $xlsxFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pointages_' . uniqid('', true) . '.xlsx';
        $writer->openToFile($xlsxFile);
        $this->writeRows($writer);
        $writer->close();
        return $xlsxFile;
    }

    public function exportToOutput(): void
    {
        $writer = $this->createWriter();
        $writer->openToFile('php://output');
        $this->writeRows($writer);
        $writer->close();
    }

    private function writeRows($writer): void
    {
        $writer->addRow($this->rowFromArray([
            'RAPPORT DE POINTAGE', 'Mois: ' . $this->mois
        ]));

        $writer->addRow($this->rowFromArray(['']));

        $writer->addRow($this->rowFromArray([
            'Date', 'Matricule', 'Prénom', 'Nom', 'Email', 'Heure arrivée', 'Heure départ', 'Durée (min)', 'Durée (hh:mm)'
        ]));

        $total = 0;
        foreach ($this->pointages as $p) {
            $total += (int)($p->duree_minutes ?? 0);
            $h = intdiv((int)($p->duree_minutes ?? 0), 60);
            $m = ((int)($p->duree_minutes ?? 0)) % 60;
            // Résoudre la date réelle du pointage de façon robuste
            $dateCol = \App\Models\Pointage::dateColumn();
            $dateVal = $p->{$dateCol} ?? null;
            $dateStr = '';
            if ($dateVal) {
                try { $dateStr = Carbon::parse($dateVal)->format('d/m/Y'); } catch (\Throwable $e) { $dateStr = (string)$dateVal; }
            }
            $writer->addRow($this->rowFromArray([
                $dateStr,
                $p->employee?->matricule ?? '—',
                $p->employee?->prenom ?? '—',
                // Supprimer visuellement le suffixe "Connecté"
                ($p->employee?->nom === 'Connecté' ? '' : ($p->employee?->nom ?? '—')),
                $p->employee?->email ?? '—',
                $p->heure_arrivee ? Carbon::parse($p->heure_arrivee)->format('H:i') : '',
                $p->heure_depart ? Carbon::parse($p->heure_depart)->format('H:i') : '',
                $p->duree_minutes ?? 0,
                sprintf('%02dh%02d', $h, $m)
            ]));
        }

        $writer->addRow($this->rowFromArray(['']));
        $writer->addRow($this->rowFromArray([
            '', 'TOTAL MOIS', '', '', $total, sprintf('%02dh%02d', intdiv($total, 60), $total % 60)
        ]));
    }

    private function createWriter()
    {
        // OpenSpout v4: \OpenSpout\Writer\Common\Creator\WriterEntityFactory::createXLSXWriter()
        // OpenSpout v4
        $factoryClass = 'OpenSpout\\Writer\\Common\\Creator\\WriterEntityFactory';
        if (class_exists($factoryClass) && method_exists($factoryClass, 'createXLSXWriter')) {
            return call_user_func([$factoryClass, 'createXLSXWriter']);
        }
        // OpenSpout v3
        $writerClass = 'OpenSpout\\Writer\\XLSX\\Writer';
        if (class_exists($writerClass)) {
            return new $writerClass();
        }
        throw new \RuntimeException('OpenSpout XLSX Writer introuvable. Vérifiez l\'installation du package.');
    }

    private function rowFromArray(array $values)
    {
        // v4: WriterEntityFactory::createRowFromArray
        // v4
        $factoryClass = 'OpenSpout\\Writer\\Common\\Creator\\WriterEntityFactory';
        if (class_exists($factoryClass) && method_exists($factoryClass, 'createRowFromArray')) {
            return call_user_func([$factoryClass, 'createRowFromArray'], $values);
        }
        // v3
        $rowClass = 'OpenSpout\\Common\\Entity\\Row';
        if (class_exists($rowClass) && method_exists($rowClass, 'fromValues')) {
            return call_user_func([$rowClass, 'fromValues'], $values);
        }
        throw new \RuntimeException('OpenSpout Row factory introuvable.');
    }

    /**
     * Fallback: export CSV simple si XLSX échoue côté ouverture Excel.
     */
    public function exportCsv(): string
    {
        $csvFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'pointages_' . uniqid('', true) . '.csv';
        $fh = fopen($csvFile, 'w');
        if (!$fh) {
            throw new \RuntimeException('Impossible de créer le fichier CSV temporaire');
        }

        // Entête
        fputcsv($fh, ['RAPPORT DE POINTAGE', 'Mois: ' . $this->mois], ';');
        fputcsv($fh, [''], ';');
    fputcsv($fh, ['Date', 'Matricule', 'Prénom', 'Nom', 'Email', 'Heure arrivée', 'Heure départ', 'Durée (min)', 'Durée (hh:mm)'], ';');

        $total = 0;
        foreach ($this->pointages as $p) {
            $total += (int)($p->duree_minutes ?? 0);
            $h = intdiv((int)($p->duree_minutes ?? 0), 60);
            $m = ((int)($p->duree_minutes ?? 0)) % 60;
            $dateCol = \App\Models\Pointage::dateColumn();
            $dateVal = $p->{$dateCol} ?? null;
            $dateStr = '';
            if ($dateVal) {
                try { $dateStr = Carbon::parse($dateVal)->format('d/m/Y'); } catch (\Throwable $e) { $dateStr = (string)$dateVal; }
            }
            fputcsv($fh, [
                $dateStr,
                $p->employee?->matricule ?? '—',
                $p->employee?->prenom ?? '—',
                ($p->employee?->nom === 'Connecté' ? '' : ($p->employee?->nom ?? '—')),
                $p->employee?->email ?? '—',
                $p->heure_arrivee ? Carbon::parse($p->heure_arrivee)->format('H:i') : '',
                $p->heure_depart ? Carbon::parse($p->heure_depart)->format('H:i') : '',
                (int)($p->duree_minutes ?? 0),
                sprintf('%02dh%02d', $h, $m),
            ], ';');
        }

        fputcsv($fh, [''], ';');
        fputcsv($fh, ['', 'TOTAL MOIS', '', '', (int)$total, sprintf('%02dh%02d', intdiv($total, 60), $total % 60)], ';');

        fclose($fh);
        return $csvFile;
    }
}
