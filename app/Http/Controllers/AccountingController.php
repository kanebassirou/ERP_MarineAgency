<?php

namespace App\Http\Controllers;

use App\Models\{EcritureComptable, JournalComptable, CompteComptable};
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
}
