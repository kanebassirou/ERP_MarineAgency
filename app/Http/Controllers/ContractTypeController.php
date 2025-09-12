<?php

namespace App\Http\Controllers;

use App\Models\ContractType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContractTypeController extends Controller
{
    public function index()
    {
        $contractTypes = ContractType::all();
        return view('rh-paie.contract-type.index', compact('contractTypes'));
    }

    public function create()
    {
        return view('rh-paie.contract-type.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'jours_conges_annuels' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        ContractType::create($validated);

        return redirect()->route('type.contrat.index')
            ->with('success', 'Type de contrat créé avec succès');
    }

    public function edit($id)
    {
        $contractType = ContractType::findOrFail($id);
        return view('rh-paie.contract-type.edit', compact('contractType'));
    }

    public function update(Request $request, $id)
    {
        $contractType = ContractType::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'jours_conges_annuels' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        $contractType->update($validated);

        return redirect()->route('type.contrat.index')
            ->with('success', 'Type de contrat mis à jour');
    }

    public function destroy($id)
    {
        $contractType = ContractType::findOrFail($id);
        $contractType->delete();

        return redirect()->route('type.contrat.index')
            ->with('success', 'Type de contrat supprimé');
    }
}
