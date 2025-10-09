<?php

namespace App\Http\Controllers;

use App\Models\CompteComptable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompteComptableController extends Controller
{
    /**
     * Afficher la liste des comptes comptables
     */
    public function index(Request $request)
    {
        $query = CompteComptable::query();

        // Filtrer par classe de compte
        if ($request->filled('classe')) {
            $query->where('code', 'like', $request->classe . '%');
        }

        // Recherche par code ou intitulé
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%$search%")
                  ->orWhere('intitule', 'like', "%$search%");
            });
        }

        $comptes = $query->orderBy('code')->paginate(20);

        // Statistiques
        $stats = [
            'total' => CompteComptable::count(),
            'classe_1' => CompteComptable::where('code', 'like', '1%')->count(),
            'classe_2' => CompteComptable::where('code', 'like', '2%')->count(),
            'classe_3' => CompteComptable::where('code', 'like', '3%')->count(),
            'classe_4' => CompteComptable::where('code', 'like', '4%')->count(),
            'classe_5' => CompteComptable::where('code', 'like', '5%')->count(),
            'classe_6' => CompteComptable::where('code', 'like', '6%')->count(),
            'classe_7' => CompteComptable::where('code', 'like', '7%')->count(),
        ];

        return view('compta.comptes.index', compact('comptes', 'stats'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('compta.comptes.create');
    }

    /**
     * Enregistrer un nouveau compte
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:comptes_comptables,code',
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            $compte = CompteComptable::create($validated);

            return redirect()->route('comptes-comptables.index')
                ->with('success', "Compte {$compte->code} - {$compte->intitule} créé avec succès.");
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la création du compte : ' . $e->getMessage()]);
        }
    }

    /**
     * Afficher un compte
     */
    public function show(CompteComptable $compte)
    {
        // Récupérer les écritures liées au compte
        $ecritures = DB::table('ecritures_comptables as e')
            ->leftJoin('comptes_comptables as cd', 'e.compte_debit_id', '=', 'cd.id')
            ->leftJoin('comptes_comptables as cc', 'e.compte_credit_id', '=', 'cc.id')
            ->leftJoin('journaux_comptables as j', 'e.journal_id', '=', 'j.id')
            ->where(function($q) use ($compte) {
                $q->where('e.compte_debit_id', $compte->id)
                  ->orWhere('e.compte_credit_id', $compte->id);
            })
            ->select(
                'e.*',
                'cd.code as compte_debit_code',
                'cd.intitule as compte_debit_intitule',
                'cc.code as compte_credit_code',
                'cc.intitule as compte_credit_intitule',
                'j.code as journal_code'
            )
            ->orderByDesc('e.date_ecriture')
            ->orderByDesc('e.id')
            ->paginate(20);

        // Calculer les soldes
        $soldeDebit = DB::table('ecritures_comptables')
            ->where('compte_debit_id', $compte->id)
            ->sum('montant');

        $soldeCredit = DB::table('ecritures_comptables')
            ->where('compte_credit_id', $compte->id)
            ->sum('montant');

        $solde = $soldeDebit - $soldeCredit;

        return view('compta.comptes.show', compact('compte', 'ecritures', 'soldeDebit', 'soldeCredit', 'solde'));
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit(CompteComptable $compte)
    {
        return view('compta.comptes.edit', compact('compte'));
    }

    /**
     * Mettre à jour un compte
     */
    public function update(Request $request, CompteComptable $compte)
    {
        $validated = $request->validate([
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            $compte->update($validated);

            return redirect()->route('comptes-comptables.index')
                ->with('success', "Compte {$compte->code} modifié avec succès.");
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la modification : ' . $e->getMessage()]);
        }
    }

    /**
     * Supprimer un compte (seulement si aucune écriture)
     */
    public function destroy(CompteComptable $compte)
    {
        // Vérifier si le compte a des écritures
        $hasEcritures = DB::table('ecritures_comptables')
            ->where('compte_debit_id', $compte->id)
            ->orWhere('compte_credit_id', $compte->id)
            ->exists();

        if ($hasEcritures) {
            return back()->withErrors(['error' => 'Impossible de supprimer ce compte car il a des écritures associées.']);
        }

        try {
            $code = $compte->code;
            $compte->delete();

            return redirect()->route('comptes-comptables.index')
                ->with('success', "Compte {$code} supprimé avec succès.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la suppression : ' . $e->getMessage()]);
        }
    }
}

