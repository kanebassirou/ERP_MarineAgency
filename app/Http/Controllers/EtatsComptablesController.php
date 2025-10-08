<?php

namespace App\Http\Controllers;

use App\Models\{EcritureComptable, JournalComptable, CompteComptable};
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EtatsComptablesController extends Controller
{
    /**
     * Grand Livre par compte
     */
    public function grandLivre(Request $request)
    {
        $compte_id = $request->get('compte_id');
        $du = $request->get('du');
        $au = $request->get('au');

        $comptes = CompteComptable::orderBy('code')->get();

        if ($compte_id) {
            $compte = CompteComptable::findOrFail($compte_id);

            $query = EcritureComptable::with(['journal', 'compteDebit', 'compteCredit'])
                ->where(function($q) use ($compte_id) {
                    $q->where('compte_debit_id', $compte_id)
                      ->orWhere('compte_credit_id', $compte_id);
                })
                ->orderBy('date_ecriture')
                ->orderBy('id');

            if ($du) $query->whereDate('date_ecriture', '>=', $du);
            if ($au) $query->whereDate('date_ecriture', '<=', $au);

            $ecritures = $query->get();

            // Calcul du solde
            $soldeDebit = EcritureComptable::where('compte_debit_id', $compte_id)
                ->when($du, fn($q) => $q->whereDate('date_ecriture', '>=', $du))
                ->when($au, fn($q) => $q->whereDate('date_ecriture', '<=', $au))
                ->sum('montant');

            $soldeCredit = EcritureComptable::where('compte_credit_id', $compte_id)
                ->when($du, fn($q) => $q->whereDate('date_ecriture', '>=', $du))
                ->when($au, fn($q) => $q->whereDate('date_ecriture', '<=', $au))
                ->sum('montant');

            $solde = $soldeDebit - $soldeCredit;

            return view('compta.grand-livre', compact('compte', 'ecritures', 'comptes', 'solde', 'soldeDebit', 'soldeCredit'));
        }

        return view('compta.grand-livre', compact('comptes'));
    }

    /**
     * Balance générale
     */
    public function balance(Request $request)
    {
        $du = $request->get('du');
        $au = $request->get('au');

        $comptes = CompteComptable::select('id', 'code', 'intitule')
            ->with(['ecrituresDebit' => function($query) use ($du, $au) {
                if ($du) $query->whereDate('date_ecriture', '>=', $du);
                if ($au) $query->whereDate('date_ecriture', '<=', $au);
            }, 'ecrituresCredit' => function($query) use ($du, $au) {
                if ($du) $query->whereDate('date_ecriture', '>=', $du);
                if ($au) $query->whereDate('date_ecriture', '<=', $au);
            }])
            ->orderBy('code')
            ->get()
            ->map(function($compte) {
                $debit = $compte->ecrituresDebit->sum('montant');
                $credit = $compte->ecrituresCredit->sum('montant');
                $solde = $debit - $credit;

                return [
                    'code' => $compte->code,
                    'intitule' => $compte->intitule,
                    'debit' => $debit,
                    'credit' => $credit,
                    'solde' => $solde,
                    'solde_debiteur' => $solde > 0 ? $solde : 0,
                    'solde_crediteur' => $solde < 0 ? abs($solde) : 0,
                ];
            })
            ->filter(fn($compte) => $compte['debit'] > 0 || $compte['credit'] > 0);

        $totaux = [
            'debit' => $comptes->sum('debit'),
            'credit' => $comptes->sum('credit'),
            'solde_debiteur' => $comptes->sum('solde_debiteur'),
            'solde_crediteur' => $comptes->sum('solde_crediteur'),
        ];

        return view('compta.balance', compact('comptes', 'totaux'));
    }

    /**
     * Journal général
     */
    public function journalGeneral(Request $request)
    {
        $du = $request->get('du');
        $au = $request->get('au');
        $journal_id = $request->get('journal_id');

        $query = EcritureComptable::with(['journal', 'compteDebit', 'compteCredit'])
            ->orderBy('date_ecriture')
            ->orderBy('id');

        if ($du) $query->whereDate('date_ecriture', '>=', $du);
        if ($au) $query->whereDate('date_ecriture', '<=', $au);
        if ($journal_id) $query->where('journal_id', $journal_id);

        $ecritures = $query->paginate(50)->withQueryString();
        $journaux = JournalComptable::orderBy('code')->get();

        $totaux = [
            'debit' => $ecritures->sum('montant'),
            'credit' => $ecritures->sum('montant'),
        ];

        return view('compta.journal-general', compact('ecritures', 'journaux', 'totaux'));
    }

    /**
     * Bilan simplifié
     */
    public function bilan(Request $request)
    {
        $au = $request->get('au', now()->format('Y-m-d'));
        $du = now()->startOfYear()->format('Y-m-d'); // Pour le calcul du résultat

        // ACTIF
        $clients = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '411000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '411000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $banque = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '512000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '512000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $caisse = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '530000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '530000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $stocks = EcritureComptable::whereHas('compteDebit', fn($q) => $q->where('code', 'like', '3%'))
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::whereHas('compteCredit', fn($q) => $q->where('code', 'like', '3%'))
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        // PASSIF
        $fournisseurs = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '401000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '401000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $personnelDu = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '421000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '421000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        // RÉSULTAT (TOUS les produits - TOUTES les charges)
        // Produits (Classe 7)
        $totalProduits = EcritureComptable::whereHas('compteCredit', function($q) {
                $q->where('code', 'like', '7%');
            })
            ->whereBetween('date_ecriture', [$du, $au])
            ->sum('montant');

        // Charges (Classe 6) - INCLUT maintenant salaires, frais divers, etc.
        $achats = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '606000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $fraisDivers = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '625000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $salaires = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '641000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $chargesSociales = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '645000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $totalCharges = $achats + $fraisDivers + $salaires + $chargesSociales;

        $resultat = $totalProduits - $totalCharges;

        $bilan = [
            'actif' => [
                'clients' => max(0, $clients),
                'banque' => max(0, $banque),
                'caisse' => max(0, $caisse),
                'stocks' => max(0, $stocks),
                'total_actif' => max(0, $clients) + max(0, $banque) + max(0, $caisse) + max(0, $stocks),
            ],
            'passif' => [
                'fournisseurs' => max(0, $fournisseurs),
                'personnel_du' => max(0, $personnelDu),
                'resultat' => $resultat,
                'total_passif' => max(0, $fournisseurs) + max(0, $personnelDu) + $resultat,
            ],
            'detail_resultat' => [
                'produits' => $totalProduits,
                'achats' => $achats,
                'frais_divers' => $fraisDivers,
                'salaires' => $salaires,
                'charges_sociales' => $chargesSociales,
                'total_charges' => $totalCharges,
            ]
        ];

        return view('compta.bilan', compact('bilan'));
    }

    /**
     * Compte de résultat
     */
    public function compteResultat(Request $request)
    {
        $du = $request->get('du', now()->startOfYear()->format('Y-m-d'));
        $au = $request->get('au', now()->format('Y-m-d'));

        // PRODUITS (Classe 7) - Tous les comptes commençant par 7
        $ventes = EcritureComptable::whereHas('compteCredit', function($q) {
                $q->where('code', 'like', '7%');
            })
            ->whereBetween('date_ecriture', [$du, $au])
            ->sum('montant');

        // Détail des ventes
        $ventesDetail = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '706000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $prestations = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '707000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        // CHARGES (Classe 6) - Tous les comptes commençant par 6
        $achats = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '606000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $fraisDivers = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '625000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $salaires = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '641000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $chargesSociales = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '645000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        // Total des charges
        $totalCharges = $achats + $fraisDivers + $salaires + $chargesSociales;

        $resultat = $ventes - $totalCharges;

        $compteResultat = [
            'produits' => [
                'ventes' => $ventesDetail,
                'prestations' => $prestations,
                'total_produits' => $ventes,
            ],
            'charges' => [
                'achats' => $achats,
                'frais_divers' => $fraisDivers,
                'salaires' => $salaires,
                'charges_sociales' => $chargesSociales,
                'total_charges' => $totalCharges,
            ],
            'resultat' => $resultat,
        ];

        return view('compta.compte-resultat', compact('compteResultat'));
    }
}
