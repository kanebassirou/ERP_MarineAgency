<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContractType;

class ContractTypeController extends Controller
{
    // Liste
    public function index()
    {
        $contractTypes = ContractType::orderBy('created_at', 'desc')->get();
        return response()->json($contractTypes);
    }

    // Détails d’un item
    public function show($id)
    {
        $contractType = ContractType::findOrFail($id);
        return response()->json($contractType);
    }

    // Création
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'jours_conges_annuels' => 'numeric',
            'description' => 'nullable|string',
        ]);

        $contractType = ContractType::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'jours_conges_annuels' => $request->jours_conges_annuels,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Type de contrat créé avec succès',
            'data' => $contractType
        ]);
    }

    // Edition
    public function update(Request $request, $id)
    {
        $contractType = ContractType::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'jours_conges_annuels' => 'required|integer',
            'description' => 'nullable|string'
        ]);

        $contractType = ContractType::findOrFail($id);
        $contractType->update($validated);



        return response()->json([
            'success' => true,
            'message' => 'Type de contrat mis à jour',
            'data' => $contractType
        ]);
    }

    // Suppression
    public function destroy($id)
    {
        $contractType = ContractType::findOrFail($id);
        $contractType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Type de contrat supprimé'
        ]);
    }
}
