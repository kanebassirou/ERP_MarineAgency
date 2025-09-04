<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContractType;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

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
        try {
            Log::info('Entez dans la fonction store');

            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'jours_conges_annuels' => 'required|numeric',
                'description' => 'nullable|string',
            ]);

            Log::info('Recuperation des informations');

            $contractType = ContractType::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Type de contrat créé avec succès',
                'data' => $contractType
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        }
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
