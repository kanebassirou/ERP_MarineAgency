<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // 👈 Import du logger

class EmployeeController extends Controller
{
    public function index()
    {
        try {
            return response()->json(Employee::all());
        } catch (\Exception $e) {
            Log::error("Erreur lors du chargement des employés : " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Erreur serveur'], 500);
        }
    }

    public function show($id)
    {
        try {
            $employee = Employee::find($id);
            if (!$employee) {
                Log::warning("Employé non trouvé (id=$id)");
                return response()->json(['success' => false, 'message' => 'Employé non trouvé'], 404);
            }
            return response()->json($employee);
        } catch (\Exception $e) {
            Log::error("Erreur show employé $id : " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur serveur'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'matricule' => 'required|unique:employees,matricule',
                'nom' => 'required',
                'prenom' => 'required',
                'email' => 'nullable|email|unique:employees,email',
                'telephone' => 'nullable|string',
                'date_naissance' => 'nullable|date',
                'date_arrivee' => 'required|date',
                'date_depart' => 'nullable|date',
                'salaire_base' => 'nullable|numeric',
                'statut' => 'nullable|boolean',
            ]);

            $employee = Employee::create($request->all());

            return response()->json(['success' => true, 'message' => 'Employé créé avec succès', 'employee' => $employee]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning("Erreur validation store employé : " . json_encode($e->errors()));
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error("Erreur store employé : " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Erreur serveur'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $employee = Employee::find($id);
            if (!$employee) {
                Log::warning("Tentative de modification employé inexistant (id=$id)");
                return response()->json(['success' => false, 'message' => 'Employé non trouvé'], 404);
            }

            $request->validate([
                'matricule' => 'required|unique:employees,matricule,' . $employee->id,
                'nom' => 'required',
                'prenom' => 'required',
                'email' => 'nullable|email|unique:employees,email,' . $employee->id,
                'telephone' => 'nullable|string',
                'date_naissance' => 'nullable|date',
                'date_arrivee' => 'required|date',
                'date_depart' => 'nullable|date',
                'salaire_base' => 'nullable|numeric',
                'statut' => 'nullable|boolean',
            ]);

            $employee->update($request->all());

            return response()->json(['success' => true, 'message' => 'Employé mis à jour', 'employee' => $employee]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning("Erreur validation update employé $id : " . json_encode($e->errors()));
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error("Erreur update employé $id : " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur serveur'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $employee = Employee::find($id);
            if (!$employee) {
                Log::warning("Tentative suppression employé inexistant (id=$id)");
                return response()->json(['success' => false, 'message' => 'Employé non trouvé'], 404);
            }

            $employee->delete();
            return response()->json(['success' => true, 'message' => 'Employé supprimé']);
        } catch (\Exception $e) {
            Log::error("Erreur suppression employé $id : " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur serveur'], 500);
        }
    }
}
