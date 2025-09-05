<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Devis;
use App\Models\Facture;
use App\Models\FactureAvoir;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class RapportVenteController extends Controller
{
    /**
     * Affiche les rapports de vente
     */
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'mois'); // mois, trimestre, annee
        $annee = $request->get('annee', Carbon::now()->year);
        $mois = $request->get('mois', Carbon::now()->month);

        try {
            // Vérification des données d'entrée
            if (!in_array($periode, ['mois', 'trimestre', 'annee'])) {
                throw new \InvalidArgumentException("Période non valide: {$periode}");
            }
            
            if (!is_numeric($annee) || $annee < 2000 || $annee > 2100) {
                throw new \InvalidArgumentException("Année non valide: {$annee}");
            }
            
            if (!is_numeric($mois) || $mois < 1 || $mois > 12) {
                throw new \InvalidArgumentException("Mois non valide: {$mois}");
            }

            // Déterminer les dates de début et fin selon la période
            $dates = $this->getDatesPeriode($periode, $annee, $mois);

            // Statistiques générales
            $stats = $this->getStatistiquesGenerales($dates);

            // Évolution des ventes par mois
            $evolutionVentes = $this->getEvolutionVentes($annee);

            // Répartition par type de service
            $repartitionServices = $this->getRepartitionServices($dates);

            // Facturation par statut
            $facturationParStatut = $this->getFacturationParStatut($dates);

            // Top clients
            $topClients = $this->getTopClients($dates);

            // Performance des devis
            $performanceDevis = $this->getPerformanceDevis($dates);

            return [
                'stats' => $stats,
                'evolutionVentes' => $evolutionVentes,
                'repartitionServices' => $repartitionServices,
                'facturationParStatut' => $facturationParStatut,
                'topClients' => $topClients,
                'performanceDevis' => $performanceDevis,
                'periode' => $periode,
                'annee' => $annee,
                'mois' => $mois
            ];
        } catch (\Exception $e) {
            Log::error('Erreur dans RapportVenteController::index: ' . $e->getMessage());
            
            // En cas d'erreur, retourner des données vides
            return [
                'stats' => [
                    'totalDevis' => 0,
                    'devisValides' => 0,
                    'chiffreAffaires' => 0,
                    'devisEnAttente' => 0,
                    'totalFactures' => 0,
                    'totalAvoirs' => 0,
                    'tauxConversion' => 0,
                    'devisMontantTotal' => 0,
                    'totalAvoirsMontant' => 0,
                    'servicesVendus' => 0,
                    'servicesCatalogue' => 0,
                ],
                'evolutionVentes' => [],
                'repartitionServices' => collect([]),
                'facturationParStatut' => collect([]),
                'topClients' => collect([]),
                'performanceDevis' => collect([]),
                'periode' => $periode,
                'annee' => $annee,
                'mois' => $mois,
                'erreur' => $e->getMessage()
            ];
        }
    }

    /**
     * Somme des montants des devis en utilisant montant_ttc si présent sinon montant
     */
    private function sumDevisMontant($query)
    {
        try {
            // Si $query est une instance de Builder, on applique la raw sum
            return $query->select(DB::raw('SUM(COALESCE(montant_ttc, montant, 0)) as total'))->value('total') ?? 0;
        } catch (\Exception $e) {
            Log::warning('sumDevisMontant fallback erreur: ' . $e->getMessage());
            // Tentative basique
            try {
                return $query->sum('montant') ?? 0;
            } catch (\Exception $e) {
                return 0;
            }
        }
    }

    /**
     * Définit les dates de début et fin selon la période
     */
    private function getDatesPeriode($periode, $annee, $mois)
    {
        switch ($periode) {
            case 'mois':
                $debut = Carbon::createFromDate($annee, $mois, 1)->startOfMonth();
                $fin = Carbon::createFromDate($annee, $mois, 1)->endOfMonth();
                break;
            case 'trimestre':
                $trimestre = ceil($mois / 3);
                $debut = Carbon::createFromDate($annee, ($trimestre - 1) * 3 + 1, 1)->startOfMonth();
                $fin = Carbon::createFromDate($annee, $trimestre * 3, 1)->endOfMonth();
                break;
            case 'annee':
                $debut = Carbon::createFromDate($annee, 1, 1)->startOfYear();
                $fin = Carbon::createFromDate($annee, 12, 31)->endOfYear();
                break;
            default:
                $debut = Carbon::now()->startOfMonth();
                $fin = Carbon::now()->endOfMonth();
        }

        return ['debut' => $debut, 'fin' => $fin];
    }

    /**
     * Calcule les statistiques générales
     */
    private function getStatistiquesGenerales($dates)
    {
        try {
            // Nombre total de devis
            $totalDevis = Devis::whereBetween('date', [$dates['debut'], $dates['fin']])->count();

            // Nombre de devis validés
            $devisValides = Devis::whereBetween('date', [$dates['debut'], $dates['fin']])
                ->where('statut', 'Validé')->count();

            // Chiffre d'affaires total (factures payées)
            $chiffreAffaires = Facture::whereBetween('date_facture', [$dates['debut'], $dates['fin']])
                ->where('statut_paiement', 'Payé')
                ->sum('montant_ttc') ?? 0;

            // Montant des devis en attente (utiliser montant_ttc ou fallback sur montant)
            $devisEnAttente = $this->sumDevisMontant(Devis::whereBetween('date', [$dates['debut'], $dates['fin']])->where('statut', 'En attente'));

            // Montant total des devis sur la période (montant_ttc ou fallback montant)
            $devisMontantTotal = $this->sumDevisMontant(Devis::whereBetween('date', [$dates['debut'], $dates['fin']]));

            // Nombre de factures créées
            $totalFactures = Facture::whereBetween('date_facture', [$dates['debut'], $dates['fin']])->count();

            // Nombre d'avoirs émis (vérifier si la table existe)
            $totalAvoirs = 0;
            $totalAvoirsMontant = 0;
            try {
                $totalAvoirs = FactureAvoir::whereBetween('date_avoir', [$dates['debut'], $dates['fin']])->count();
                $totalAvoirsMontant = FactureAvoir::whereBetween('date_avoir', [$dates['debut'], $dates['fin']])->sum('montant') ?? 0;
            } catch (\Exception $e) {
                // Table n'existe pas ou erreur - continuer avec 0
            }

            // Taux de conversion devis -> facture
            $tauxConversion = $totalDevis > 0 ? round(($devisValides / $totalDevis) * 100, 2) : 0;

            // Services vendus (nombre total d'items dans les devis validés)
            $servicesVendus = Devis::whereBetween('date', [$dates['debut'], $dates['fin']])
                ->where('statut', 'Validé')
                ->count();

            // Nombre de services dans le catalogue
            $servicesCatalogue = 0;
            try {
                $servicesCatalogue = \App\Models\Service::count();
            } catch (\Exception $e) {
                // ignore
            }

            return [
                'totalDevis' => $totalDevis,
                'devisValides' => $devisValides,
                'chiffreAffaires' => $chiffreAffaires,
                'devisEnAttente' => $devisEnAttente,
                'totalFactures' => $totalFactures,
                'totalAvoirs' => $totalAvoirs,
                'tauxConversion' => $tauxConversion,
                'devisMontantTotal' => $devisMontantTotal,
                'totalAvoirsMontant' => $totalAvoirsMontant,
                'servicesVendus' => $servicesVendus,
                'servicesCatalogue' => $servicesCatalogue,
            ];
        } catch (\Exception $e) {
            // En cas d'erreur, retourner des valeurs par défaut
            return [
                'totalDevis' => 0,
                'devisValides' => 0,
                'chiffreAffaires' => 0,
                'devisEnAttente' => 0,
                'totalFactures' => 0,
                'totalAvoirs' => 0,
                'tauxConversion' => 0,
                'devisMontantTotal' => 0,
                'totalAvoirsMontant' => 0,
                'servicesVendus' => 0,
                'servicesCatalogue' => 0,
            ];
        }
    }

    /**
     * Évolution des ventes par mois sur l'année
     */
    private function getEvolutionVentes($annee)
    {
        $evolution = [];

        for ($mois = 1; $mois <= 12; $mois++) {
            $debut = Carbon::createFromDate($annee, $mois, 1)->startOfMonth();
            $fin = Carbon::createFromDate($annee, $mois, 1)->endOfMonth();

            $montant = Facture::whereBetween('date_facture', [$debut, $fin])
                ->where('statut_paiement', 'Payé')
                ->sum('montant_ttc');

            $evolution[] = [
                'mois' => $mois,
                'nom_mois' => $debut->translatedFormat('F'),
                'montant' => $montant
            ];
        }

        return $evolution;
    }

    /**
     * Répartition des ventes par type de service
     */
    private function getRepartitionServices($dates)
    {
        try {
            return Devis::join('services', 'devis.service_id', '=', 'services.id')
                ->whereBetween('devis.date', [$dates['debut'], $dates['fin']])
                ->where('devis.statut', 'Validé')
                ->select('services.produit_service as nom', DB::raw('SUM(COALESCE(devis.montant_ttc, devis.montant, 0)) as total'), DB::raw('COUNT(*) as nombre'))
                ->groupBy('services.id', 'services.produit_service')
                ->orderBy('total', 'desc')
                ->get();
        } catch (\Exception $e) {
            // Si la jointure échoue, retourner une collection vide
            return collect([]);
        }
    }

    /**
     * Facturation par statut
     */
    private function getFacturationParStatut($dates)
    {
        return Facture::whereBetween('date_facture', [$dates['debut'], $dates['fin']])
            ->select('statut_paiement', DB::raw('COUNT(*) as nombre'), DB::raw('SUM(montant_ttc) as montant'))
            ->groupBy('statut_paiement')
            ->get();
    }

    /**
     * Top 10 des clients
     */
    private function getTopClients($dates)
    {
        return Devis::whereBetween('date', [$dates['debut'], $dates['fin']])
            ->where('statut', 'Validé')
            ->select('client', DB::raw('SUM(COALESCE(montant_ttc, montant, 0)) as total'), DB::raw('COUNT(*) as nombre_devis'))
            ->groupBy('client')
            ->orderBy('total', 'desc')
            ->take(10)
            ->get();
    }

    /**
     * Performance des devis
     */
    private function getPerformanceDevis($dates)
    {
        $performance = Devis::whereBetween('date', [$dates['debut'], $dates['fin']])
            ->select('statut', DB::raw('COUNT(*) as nombre'), DB::raw('SUM(COALESCE(montant_ttc, montant, 0)) as montant'))
            ->groupBy('statut')
            ->get();

        $total = $performance->sum('nombre');

        return $performance->map(function($item) use ($total) {
            $item->pourcentage = $total > 0 ? round(($item->nombre / $total) * 100, 2) : 0;
            return $item;
        });
    }

    /**
     * Export des données en JSON pour les graphiques
     */
    public function exportJson(Request $request)
    {
        try {
            $data = $this->index($request);
            
                // Vérifier si une erreur est présente dans les données
            if (isset($data['erreur'])) {
                Log::error('Erreur lors du chargement des rapports: ' . $data['erreur']);
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Erreur lors du chargement des rapports',
                        'erreur' => $data['erreur']
                    ], 500);
                }
            }            // Si c'est une demande d'export, exporter en Excel par défaut
            if ($request->has('export')) {
                $format = $request->get('format', 'excel'); // 'excel' est maintenant la valeur par défaut
                
                switch ($format) {
                    case 'pdf':
                        return $this->exportPdf($data);
                    case 'json':
                        return response()->json($data);
                    case 'excel':
                    default:
                        // Exporter en Excel par défaut
                        return $this->exportExcel($data);
                }
            }

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Exception lors de l\'exportation des rapports: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors du chargement des rapports',
                    'erreur' => $e->getMessage()
                ], 500);
            }
            
            throw $e;
        }
    }
    
    /**
     * Exporter les données au format Excel
     */
    private function exportExcel($data)
    {
        // Créer un nouveau fichier Excel
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rapport de Ventes');
        
        // En-têtes du document
        $sheet->setCellValue('A1', 'RAPPORT DE VENTES');
        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Période
        $periodeLabel = $this->getPeriodeLabel($data);
        $sheet->setCellValue('A2', $periodeLabel);
        $sheet->mergeCells('A2:G2');
        $sheet->getStyle('A2')->getFont()->setBold(true);
        
        // Date de génération
        $sheet->setCellValue('A3', 'Généré le: ' . Carbon::now()->translatedFormat('d F Y à H:i'));
        $sheet->mergeCells('A3:G3');
        
        // Statistiques générales
        $sheet->setCellValue('A5', 'STATISTIQUES GÉNÉRALES');
        $sheet->mergeCells('A5:G5');
        $sheet->getStyle('A5')->getFont()->setBold(true);
        $sheet->getStyle('A5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDDDDD');
        
        $sheet->setCellValue('A6', 'Indicateur');
        $sheet->setCellValue('B6', 'Valeur');
        $sheet->getStyle('A6:B6')->getFont()->setBold(true);
        
        $row = 7;
        $stats = [
            'Nombre total de devis' => $data['stats']['totalDevis'],
            'Devis validés' => $data['stats']['devisValides'],
            'Chiffre d\'affaires' => number_format($data['stats']['chiffreAffaires'], 0, ',', ' ') . ' FCFA',
            'Taux de conversion' => $data['stats']['tauxConversion'] . '%',
            'Montant total des devis' => number_format($data['stats']['devisMontantTotal'] ?? 0, 0, ',', ' ') . ' FCFA',
            'Nombre d\'avoirs' => $data['stats']['totalAvoirs'] ?? 0,
            'Montant des avoirs' => number_format($data['stats']['totalAvoirsMontant'] ?? 0, 0, ',', ' ') . ' FCFA',
            'Services au catalogue' => $data['stats']['servicesCatalogue'] ?? 0,
            'Services vendus' => $data['stats']['servicesVendus'] ?? 0
        ];
        
        foreach ($stats as $label => $value) {
            $sheet->setCellValue('A' . $row, $label);
            $sheet->setCellValue('B' . $row, $value);
            $row++;
        }
        
        // Évolution des ventes
        $row += 2;
        $sheet->setCellValue('A' . $row, 'ÉVOLUTION DES VENTES');
        $sheet->mergeCells('A' . $row . ':G' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDDDDD');
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Mois');
        $sheet->setCellValue('B' . $row, 'Montant (FCFA)');
        $sheet->getStyle('A' . $row . ':B' . $row)->getFont()->setBold(true);
        
        $row++;
        foreach ($data['evolutionVentes'] as $item) {
            $sheet->setCellValue('A' . $row, $item['nom_mois']);
            $sheet->setCellValue('B' . $row, $item['montant']);
            $row++;
        }
        
        // Top clients
        $row += 2;
        $sheet->setCellValue('A' . $row, 'TOP 10 CLIENTS');
        $sheet->mergeCells('A' . $row . ':G' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDDDDD');
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Client');
        $sheet->setCellValue('B' . $row, 'Nombre de Devis');
        $sheet->setCellValue('C' . $row, 'Montant Total (FCFA)');
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        
        $row++;
        if (isset($data['topClients']) && count($data['topClients']) > 0) {
            foreach ($data['topClients'] as $client) {
                $sheet->setCellValue('A' . $row, $client->client);
                $sheet->setCellValue('B' . $row, $client->nombre_devis);
                $sheet->setCellValue('C' . $row, $client->total);
                $row++;
            }
        }
        
        // Répartition par service
        $row += 2;
        $sheet->setCellValue('A' . $row, 'RÉPARTITION PAR SERVICE');
        $sheet->mergeCells('A' . $row . ':G' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true);
        $sheet->getStyle('A' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('DDDDDD');
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Service');
        $sheet->setCellValue('B' . $row, 'Nombre de Ventes');
        $sheet->setCellValue('C' . $row, 'Montant Total (FCFA)');
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        
        $row++;
        if (isset($data['repartitionServices']) && count($data['repartitionServices']) > 0) {
            foreach ($data['repartitionServices'] as $service) {
                $sheet->setCellValue('A' . $row, $service->nom);
                $sheet->setCellValue('B' . $row, $service->nombre);
                $sheet->setCellValue('C' . $row, $service->total);
                $row++;
            }
        }
        
        // Ajustement automatique de la largeur des colonnes
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Créer le fichier Excel
        $writer = new Xlsx($spreadsheet);
        $fileName = 'rapport_ventes_' . Carbon::now()->format('Y-m-d_His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'report_');
        $writer->save($tempFile);
        
        return response()->download($tempFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
    
    /**
     * Exporter les données au format PDF
     */
    private function exportPdf($data)
    {
        // Préparer les données pour la vue
        $viewData = [
            'data' => $data,
            'periodeLabel' => $this->getPeriodeLabel($data),
            'dateGeneration' => Carbon::now()->translatedFormat('d F Y à H:i')
        ];
        
        // Générer le PDF avec la vue
        $pdf = PDF::loadView('rapports.export-pdf', $viewData);
        $pdf->setPaper('a4', 'portrait');
        
        $fileName = 'rapport_ventes_' . Carbon::now()->format('Y-m-d_His') . '.pdf';
        return $pdf->download($fileName);
    }
    
    /**
     * Obtenir le libellé de la période
     */
    private function getPeriodeLabel($data)
    {
        switch ($data['periode']) {
            case 'mois':
                $mois = Carbon::createFromDate($data['annee'], $data['mois'], 1)->translatedFormat('F');
                return "Mois: {$mois} {$data['annee']}";
            case 'trimestre':
                $trimestre = ceil($data['mois'] / 3);
                return "Trimestre {$trimestre}, {$data['annee']}";
            case 'annee':
                return "Année: {$data['annee']}";
            default:
                return "Période inconnue";
        }
    }
}
