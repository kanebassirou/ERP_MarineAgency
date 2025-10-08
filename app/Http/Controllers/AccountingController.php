<?php

namespace App\Http\Controllers;

use App\Models\{EcritureComptable, JournalComptable, CompteComptable};
use App\Exports\{JournalGeneralExport, GrandLivreExport, BalanceExport, CompteResultatExport, BilanExport};
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function index(Request $request)
    {
        $query = EcritureComptable::with(['journal','compteDebit','compteCredit'])
            ->orderByDesc('date_ecriture')
            ->orderByDesc('id');

        if ($request->filled('journal')) {
            $query->whereHas('journal', fn($q) => $q->where('code', $request->journal));
        }
        if ($request->filled('reference')) {
            $query->where('reference', 'like', '%'.$request->reference.'%');
        }
        if ($request->filled('du')) {
            $query->whereDate('date_ecriture', '>=', $request->du);
        }
        if ($request->filled('au')) {
            $query->whereDate('date_ecriture', '<=', $request->au);
        }

        $ecritures = $query->paginate(20)->withQueryString();
        $journaux = JournalComptable::orderBy('code')->get();

        $totaux = [
            'debit' => $ecritures->sum('montant'),
            'credit' => $ecritures->sum('montant'), // double-entrée: somme égale
        ];

        return view('compta.index', compact('ecritures','journaux','totaux'));
    }

    // Export Journal Général Excel
    public function exportJournalExcel(Request $request)
    {
        $query = EcritureComptable::with(['journal','compteDebit','compteCredit'])
            ->orderByDesc('date_ecriture')
            ->orderByDesc('id');

        if ($request->filled('journal_id')) {
            $query->where('journal_id', $request->journal_id);
        }
        if ($request->filled('du')) {
            $query->whereDate('date_ecriture', '>=', $request->du);
        }
        if ($request->filled('au')) {
            $query->whereDate('date_ecriture', '<=', $request->au);
        }

        $ecritures = $query->get();
        $journaux = JournalComptable::orderBy('code')->get();

        $filtres = [];
        if ($request->filled('journal_id')) {
            $journal = $journaux->find($request->journal_id);
            $filtres['journal'] = $journal?->code . ' - ' . $journal?->intitule;
        }
        if ($request->filled('du')) {
            $filtres['du'] = $request->du;
        }
        if ($request->filled('au')) {
            $filtres['au'] = $request->au;
        }

        $export = new JournalGeneralExport($ecritures, $filtres);
        $filePath = $export->export();

        return response()->download($filePath, 'journal_general_' . date('Y-m-d_H-i-s') . '.xlsx')
            ->deleteFileAfterSend();
    }

    // Export Grand Livre Excel
    public function exportGrandLivreExcel(Request $request)
    {
        if (!$request->filled('compte_id')) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un compte');
        }

        $compte = CompteComptable::findOrFail($request->compte_id);

        $query = EcritureComptable::with(['journal','compteDebit','compteCredit'])
            ->where(function($q) use ($compte) {
                $q->where('compte_debit_id', $compte->id)
                  ->orWhere('compte_credit_id', $compte->id);
            })
            ->orderBy('date_ecriture')
            ->orderBy('id');

        if ($request->filled('du')) {
            $query->whereDate('date_ecriture', '>=', $request->du);
        }
        if ($request->filled('au')) {
            $query->whereDate('date_ecriture', '<=', $request->au);
        }

        $ecritures = $query->get();

        // Calcul des soldes
        $soldeDebit = $ecritures->where('compte_debit_id', $compte->id)->sum('montant');
        $soldeCredit = $ecritures->where('compte_credit_id', $compte->id)->sum('montant');
        $solde = $soldeDebit - $soldeCredit;

        $filtres = [];
        if ($request->filled('du')) {
            $filtres['du'] = $request->du;
        }
        if ($request->filled('au')) {
            $filtres['au'] = $request->au;
        }

        $export = new GrandLivreExport($compte, $ecritures, $soldeDebit, $soldeCredit, $solde, $filtres);
        $filePath = $export->export();

        return response()->download($filePath, 'grand_livre_' . $compte->code . '_' . date('Y-m-d_H-i-s') . '.xlsx')
            ->deleteFileAfterSend();
    }

    // Export Balance Excel
    public function exportBalanceExcel(Request $request)
    {
        $comptes = CompteComptable::with(['ecrituresDebit', 'ecrituresCredit'])->get();

        // Calculer les soldes pour chaque compte
        foreach ($comptes as $compte) {
            $compte->solde_debit = $compte->ecrituresDebit()->sum('montant');
            $compte->solde_credit = $compte->ecrituresCredit()->sum('montant');
        }

        $filtres = [];
        if ($request->filled('du')) {
            $filtres['du'] = $request->du;
        }
        if ($request->filled('au')) {
            $filtres['au'] = $request->au;
        }

        $export = new BalanceExport($comptes, $filtres);
        $filePath = $export->export();

        return response()->download($filePath, 'balance_' . date('Y-m-d_H-i-s') . '.xlsx')
            ->deleteFileAfterSend();
    }

    // Export Compte de Résultat Excel
    public function exportCompteResultatExcel(Request $request)
    {
        $du = $request->input('du', now()->startOfYear()->format('Y-m-d'));
        $au = $request->input('au', now()->format('Y-m-d'));

        // PRODUITS (Classe 7)
        $ventes = EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '7%'))
            ->whereBetween('date_ecriture', [$du, $au])
            ->sum('montant');

        // CHARGES (Classe 6) - TOUTES les charges
        $achats = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '606000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $fraisDivers = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '625000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $salaires = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '641000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $chargesSociales = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '645000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $totalCharges = $achats + $fraisDivers + $salaires + $chargesSociales;

        $compteResultat = [
            'charges' => [
                'achats' => $achats,
                'frais_divers' => $fraisDivers,
                'salaires' => $salaires,
                'charges_sociales' => $chargesSociales,
                'total_charges' => $totalCharges
            ],
            'produits' => [
                'ventes' => $ventes,
                'total_produits' => $ventes
            ],
            'resultat' => $ventes - $totalCharges
        ];

        $filtres = [
            'du' => $du,
            'au' => $au
        ];

        $export = new CompteResultatExport($compteResultat, $filtres);
        $filePath = $export->export();

        return response()->download($filePath, 'compte_resultat_' . date('Y-m-d_H-i-s') . '.xlsx')
            ->deleteFileAfterSend();
    }

    // Export Bilan Excel
    public function exportBilanExcel(Request $request)
    {
        $au = $request->input('au', now()->format('Y-m-d'));

        // Calculer le bilan (logique simplifiée)
        $bilan = [
            'actif' => [
                'immobilisations' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '21%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'stocks' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '31%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'clients' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '411%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'banque' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '512%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'caisse' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '531%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'total_immobilise' => 0,
                'total_circulant' => 0,
                'total_actif' => 0
            ],
            'passif' => [
                'capital' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '101%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'reserves' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '106%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'resultat' => 0, // À calculer
                'fournisseurs' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '401%'))
                    ->whereDate('date_ecriture', '<=', $au)
                    ->sum('montant'),
                'total_capitaux' => 0,
                'total_dettes' => 0,
                'total_passif' => 0
            ]
        ];

        // Calculs des totaux
        $bilan['actif']['total_immobilise'] = $bilan['actif']['immobilisations'];
        $bilan['actif']['total_circulant'] = $bilan['actif']['stocks'] + $bilan['actif']['clients'] + $bilan['actif']['banque'] + $bilan['actif']['caisse'];
        $bilan['actif']['total_actif'] = $bilan['actif']['total_immobilise'] + $bilan['actif']['total_circulant'];

        $bilan['passif']['total_capitaux'] = $bilan['passif']['capital'] + $bilan['passif']['reserves'] + $bilan['passif']['resultat'];
        $bilan['passif']['total_dettes'] = $bilan['passif']['fournisseurs'];
        $bilan['passif']['total_passif'] = $bilan['passif']['total_capitaux'] + $bilan['passif']['total_dettes'];

        $filtres = [
            'au' => $au
        ];

        $export = new BilanExport($bilan, $filtres);
        $filePath = $export->export();

        return response()->download($filePath, 'bilan_' . date('Y-m-d_H-i-s') . '.xlsx')
            ->deleteFileAfterSend();
    }

    // Export Tous les États Excel (Archive ZIP)
    public function exportTousEtatsExcel(Request $request)
    {
        // Créer un dossier temporaire
        $tempDir = sys_get_temp_dir() . '/exports_compta_' . time();
        mkdir($tempDir);

        try {
            // 1. Journal Général
            $ecritures = EcritureComptable::with(['journal','compteDebit','compteCredit'])
                ->orderByDesc('date_ecriture')->get();
            $journalExport = new JournalGeneralExport($ecritures, []);
            $journalFile = $journalExport->export();
            copy($journalFile, $tempDir . '/1_journal_general.xlsx');

            // 2. Balance
            $comptes = CompteComptable::with(['ecrituresDebit', 'ecrituresCredit'])->get();
            foreach ($comptes as $compte) {
                $compte->solde_debit = $compte->ecrituresDebit()->sum('montant');
                $compte->solde_credit = $compte->ecrituresCredit()->sum('montant');
            }
            $balanceExport = new BalanceExport($comptes, []);
            $balanceFile = $balanceExport->export();
            copy($balanceFile, $tempDir . '/2_balance_generale.xlsx');

            // 3. Compte de Résultat
            $du = now()->startOfYear()->format('Y-m-d');
            $au = now()->format('Y-m-d');
            $compteResultat = [
                'charges' => [
                    'achats' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '606%'))
                        ->whereBetween('date_ecriture', [$du, $au])->sum('montant'),
                    'total_charges' => 0
                ],
                'produits' => [
                    'ventes' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '706%'))
                        ->whereBetween('date_ecriture', [$du, $au])->sum('montant'),
                    'total_produits' => 0
                ],
                'resultat' => 0
            ];
            $compteResultat['charges']['total_charges'] = $compteResultat['charges']['achats'];
            $compteResultat['produits']['total_produits'] = $compteResultat['produits']['ventes'];
            $compteResultat['resultat'] = $compteResultat['produits']['total_produits'] - $compteResultat['charges']['total_charges'];

            $resultatExport = new CompteResultatExport($compteResultat, ['du' => $du, 'au' => $au]);
            $resultatFile = $resultatExport->export();
            copy($resultatFile, $tempDir . '/3_compte_resultat.xlsx');

            // 4. Bilan
            $bilan = [
                'actif' => [
                    'immobilisations' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '21%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'stocks' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '31%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'clients' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '411%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'banque' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '512%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'caisse' => EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '531%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'total_immobilise' => 0,
                    'total_circulant' => 0,
                    'total_actif' => 0
                ],
                'passif' => [
                    'capital' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '101%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'reserves' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '106%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'resultat' => 0,
                    'fournisseurs' => EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '401%'))
                        ->whereDate('date_ecriture', '<=', $au)->sum('montant'),
                    'total_capitaux' => 0,
                    'total_dettes' => 0,
                    'total_passif' => 0
                ]
            ];

            $bilan['actif']['total_immobilise'] = $bilan['actif']['immobilisations'];
            $bilan['actif']['total_circulant'] = $bilan['actif']['stocks'] + $bilan['actif']['clients'] + $bilan['actif']['banque'] + $bilan['actif']['caisse'];
            $bilan['actif']['total_actif'] = $bilan['actif']['total_immobilise'] + $bilan['actif']['total_circulant'];
            $bilan['passif']['total_capitaux'] = $bilan['passif']['capital'] + $bilan['passif']['reserves'] + $bilan['passif']['resultat'];
            $bilan['passif']['total_dettes'] = $bilan['passif']['fournisseurs'];
            $bilan['passif']['total_passif'] = $bilan['passif']['total_capitaux'] + $bilan['passif']['total_dettes'];

            $bilanExport = new BilanExport($bilan, ['au' => $au]);
            $bilanFile = $bilanExport->export();
            copy($bilanFile, $tempDir . '/4_bilan_comptable.xlsx');

            // Créer l'archive ZIP
            $zipFile = sys_get_temp_dir() . '/exports_comptabilite_' . date('Y-m-d_H-i-s') . '.zip';
            $zip = new \ZipArchive();
            $zip->open($zipFile, \ZipArchive::CREATE);

            // Ajouter tous les fichiers Excel au ZIP
            $files = glob($tempDir . '/*.xlsx');
            foreach ($files as $file) {
                $zip->addFile($file, basename($file));
            }
            $zip->close();

            // Nettoyer les fichiers temporaires
            array_map('unlink', $files);
            rmdir($tempDir);

            return response()->download($zipFile, 'exports_comptabilite_complets_' . date('Y-m-d_H-i-s') . '.zip')
                ->deleteFileAfterSend();

        } catch (\Exception $e) {
            // Nettoyer en cas d'erreur
            if (is_dir($tempDir)) {
                array_map('unlink', glob($tempDir . '/*'));
                rmdir($tempDir);
            }

            return redirect()->back()->with('error', 'Erreur lors de la génération des exports: ' . $e->getMessage());
        }
    }
}
