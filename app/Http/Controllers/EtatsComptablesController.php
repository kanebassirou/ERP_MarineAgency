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

        // Actif
        $clients = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '411000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '411000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $banque = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '512000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '512000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        // Passif
        $fournisseurs = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '401000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant') -
            EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '401000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        // Résultat (Produits - Charges)
        $ventes = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '706000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $charges = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '606000')->first()?->id)
            ->whereDate('date_ecriture', '<=', $au)->sum('montant');

        $resultat = $ventes - $charges;

        $bilan = [
            'actif' => [
                'clients' => max(0, $clients),
                'banque' => max(0, $banque),
                'total_actif' => max(0, $clients) + max(0, $banque),
            ],
            'passif' => [
                'fournisseurs' => max(0, $fournisseurs),
                'resultat' => $resultat,
                'total_passif' => max(0, $fournisseurs) + $resultat,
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

        // Produits
        $ventes = EcritureComptable::where('compte_credit_id', CompteComptable::where('code', '706000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        // Charges
        $achats = EcritureComptable::where('compte_debit_id', CompteComptable::where('code', '606000')->first()?->id)
            ->whereBetween('date_ecriture', [$du, $au])->sum('montant');

        $resultat = $ventes - $achats;

        $compteResultat = [
            'produits' => [
                'ventes' => $ventes,
                'total_produits' => $ventes,
            ],
            'charges' => [
                'achats' => $achats,
                'total_charges' => $achats,
            ],
            'resultat' => $resultat,
        ];

        return view('compta.compte-resultat', compact('compteResultat'));
    }
}
