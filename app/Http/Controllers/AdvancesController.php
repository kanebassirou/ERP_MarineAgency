<?php

namespace App\Http\Controllers;

use App\Models\SalaryAdvance;
use Illuminate\Http\Request;

class AdvancesController extends Controller
{
    public function index(){
        $advances = SalaryAdvance::orderBy('id', 'desc')->where('employee_id', auth()->user()->id)->get();
        return view('request.advances.index', compact('advances'));
    }

    public function create(){
        return view('request.advances.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0',
            'date_avance' => 'required|date',
            'motif' => 'nullable|string|max:1000',
        ]);

        $advancesCount = SalaryAdvance::where('employee_id', auth()->user()->id)
            ->whereColumn('montant', '!=', 'montant_rembourse')
            ->count();

        if ($request->montant > auth()->user()->salaire_base){
            return redirect()->route('advance.index')->with('error', 'Votre demande ne peut pas depasser votre salaire de base.');
        }

//        if ($advancesCount != 0){
//            return redirect()->route('advance.index')->with('error', 'Vous avez déjà une demande qui n\'est pas remboursé en totalité.');
//
//        }

        SalaryAdvance::create([
            'employee_id' => auth()->id(),
            'montant_rembourse' => 0,
            'montant' => $request->montant,
            'date_avance' => $request->date_avance,
            'motif' => $request->motif,
        ]);

        return redirect()->route('advance.index')->with('success', 'Demande d\'avance enregistrée avec succès.');
    }

    public function edit(SalaryAdvance $advance)
    {
        if ($advance->employee_id !== auth()->id()) {
            return redirect()->route('advance.index')->with('error', "Vous ne pouvez pas modifier cette demande.");
        }

        return view('request.advances.edit', compact('advance'));
    }

    public function update(Request $request, SalaryAdvance $advance)
    {
        if ($advance->employee_id !== auth()->id()) {
            return redirect()->route('advance.index')
                ->with('error', "Vous ne pouvez pas modifier cette demande.");
        }

        $validated = $request->validate([
            'montant' => 'required|numeric|min:1',
            'date_avance' => 'required|date',
            'motif' => 'nullable|string|max:255',
        ]);

        $advance->update($validated);

        return redirect()->route('advance.index')
            ->with('success', "La demande d'avance a été mise à jour avec succès.");
    }

    public function destroy(SalaryAdvance $advance)
    {
        if ($advance->employee_id !== auth()->id()) {
            return redirect()->route('advance.index')
                ->with('error', "Vous ne pouvez pas supprimer cette demande.");
        }

        $advance->delete();

        return redirect()->route('advance.index')
            ->with('success', "La demande d'avance a été supprimée avec succès.");
    }

    public function indexAdmin(){
        $advances = SalaryAdvance::with('employee')->orderBy('id', 'desc')->get();
        return view('rh-paie.salary-request.index', compact('advances'));
    }

    public function confirmAdmin($id)
    {
        $advance = SalaryAdvance::findOrFail($id);
        $advance->statut = 1;
        $advance->save();

        return redirect()->back()->with('success', 'Demande confirmée avec succès.');
    }


    public function rejectAdmin($id){
        $advance = SalaryAdvance::findOrFail($id);
        $advance->statut = 2;
        $advance->save();

        return redirect()->back()->with('success', 'Demande rejectée avec succès.');
    }

    public function refund(Request $request, $id)
    {
        $advance = SalaryAdvance::findOrFail($id);

        $request->validate([
            'montant_rembourse' => 'required|numeric|min:0|max:' . $advance->montant,
        ]);

        $advance->montant_rembourse = $request->montant_rembourse;

        // Si le remboursement est complet, on peut mettre à jour le statut
        if ($advance->montant_rembourse >= $advance->montant) {
            $advance->rembourse = 1;
        }

        $advance->save();

        return redirect()->back()->with('success', 'Montant remboursé avec succès.');
    }




}
