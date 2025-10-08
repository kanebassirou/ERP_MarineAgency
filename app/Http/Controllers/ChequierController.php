<?php

namespace App\Http\Controllers;

use App\Models\Check;
use Illuminate\Http\Request;

class ChequierController extends Controller
{
    public function index(){
        $incomingCheckCount = Check::where('type', 'entrant')->count();
        $outgoingCheckCount = Check::where('type', 'entrant')->count();
        $incomingCheckSum = Check::where('type', 'entrant')->sum('montant');
        $outgoingCheckSum = Check::where('type', 'sortant')->sum('montant');
        $incomingCheck = Check::where('type', 'entrant')->get();
        $outgoingCheck = Check::where('type', 'sortant')->get();
        return view('check.index', compact('incomingCheck', 'outgoingCheck', 'incomingCheckCount', 'outgoingCheckCount',
            'incomingCheckSum', 'outgoingCheckSum'

        ));
    }

    public function create(){
        return view('check.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|unique:checks',
            'type' => 'required|in:entrant,sortant',
            'montant' => 'required|numeric',
            'date_emission' => 'required|date',
            'date_echeance' => 'nullable|date|after_or_equal:date_emission',
            'banque' => 'required|string|max:255',
            'titulaire' => 'required|string|max:255',
        ]);

        Check::create($validated);

        return redirect()->route('check.index')->with('success', 'Chèque enregistré avec succès');
    }

    public function edit(Check $check)
    {
        return view('check.edit', compact('check'));
    }

    public function update(Request $request, Check $check)
    {
        $request->validate([
            'numero' => 'required|string|max:255',
            'montant' => 'required|numeric|min:0',
            'banque' => 'required|string|max:255',
            'titulaire' => 'required|string|max:255',
            'date_emission' => 'required|date',
            'date_echeance' => 'required|date|after_or_equal:date_emission',
        ]);

        $check->update($request->all());

        return redirect()->route('check.index')->with('success', 'Chèque modifié avec succès.');
    }

    public function destroy(Check $check)
    {
        $check->delete();
        return redirect()->route('check.index')->with('success', 'Chèque supprimé avec succès.');
    }

    /**
     * Afficher la balance du compte chèque
     */
    public function balance()
    {
        // Récupérer tous les chèques
        $cheques = Check::orderBy('date_emission', 'desc')->get();

        // Calculer les soldes
        $entrees = Check::where('type', 'entrant')->sum('montant');
        $sorties = Check::where('type', 'sortant')->sum('montant');
        $solde = $entrees - $sorties;

        // Statistiques détaillées
        $stats = [
            'total_cheques' => $cheques->count(),
            'cheques_entrants' => Check::where('type', 'entrant')->count(),
            'cheques_sortants' => Check::where('type', 'sortant')->count(),
            'total_entrees' => $entrees,
            'total_sorties' => $sorties,
            'solde' => $solde,

            // Statistiques par statut (si le champ existe)
            'cheques_encaisses' => Check::where('statut', 'encaisse')->count(),
            'cheques_en_attente' => Check::where('statut', 'en_attente')->count(),
            'cheques_annules' => Check::where('statut', 'annule')->count(),

            // Montants par statut
            'montant_encaisse' => Check::where('statut', 'encaisse')->sum('montant'),
            'montant_en_attente' => Check::where('statut', 'en_attente')->sum('montant'),
        ];

        // Chèques récents
        $chequesRecents = Check::orderBy('date_emission', 'desc')->take(10)->get();

        return view('check.balance', compact('cheques', 'stats', 'chequesRecents'));
    }

}
