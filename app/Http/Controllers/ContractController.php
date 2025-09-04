<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with(['employee', 'contractType'])->get();
        return response()->json($contracts);
    }

    public function show($id)
    {
        $contract = Contract::with(['employee', 'contractType'])->findOrFail($id);
        return response()->json($contract);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'contract_type_id' => 'required|exists:contract_types,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire' => 'required|numeric',
            'actif' => 'boolean',
        ]);

        $contract = Contract::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Contrat créé avec succès',
            'data' => $contract->load(['employee', 'contractType']),
        ]);
    }

    public function update(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'contract_type_id' => 'required|exists:contract_types,id',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'salaire' => 'required|numeric',
            'actif' => 'boolean',
        ]);

        $contract->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Contrat mis à jour avec succès',
            'data' => $contract->load(['employee', 'contractType']),
        ]);
    }

    public function destroy($id)
    {
        $contract = Contract::findOrFail($id);
        $contract->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contrat supprimé avec succès'
        ]);
    }
}
