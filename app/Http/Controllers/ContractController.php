<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractType;
use App\Models\User;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with(['employee', 'contractType'])->get();
        return view('rh-paie.contract.index', compact('contracts'));
    }

    public function create(){
        $employees = User::latest()->get();
        $contractTypes = ContractType::latest()->get();
        return view('rh-paie.contract.create', compact('employees', 'contractTypes'));
    }

    public function edit($id){
        $contract = Contract::with(['employee', 'contractType'])->findOrFail($id);
        $employees = User::latest()->get();
        $contractTypes = ContractType::latest()->get();
        return view('rh-paie.contract.edit', compact('employees', 'contractTypes', 'contract'));
    }

    public function show($id)
    {
        $contract = Contract::with(['employee', 'contractType'])->findOrFail($id);
        return response()->json($contract);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'contract_type_id' => 'required|exists:contract_types,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire' => 'required|numeric',
            'actif' => 'boolean',
        ]);

        Contract::create($validated);

        return redirect()->route('contrat.index')->with('success', 'Contrat créer avec succès');
    }

    public function update(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required',
            'contract_type_id' => 'required|exists:contract_types,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire' => 'required|numeric',
            'actif' => 'boolean',
        ]);

        $contract->update($validated);

        return redirect()->route('contrat.index')->with('success', 'Contrat mise à jour avec succès');
    }

    public function destroy($id)
    {
        $contract = Contract::findOrFail($id);
        $contract->delete();

        return redirect()->route('contrat.index')->with('success', 'Contrat supprimer avec succès');

    }
}
