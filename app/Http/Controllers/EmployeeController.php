<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return response()->json(Employee::all());
    }

    public function show($id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employé non trouvé'], 404);
        }
        return response()->json($employee);
    }

    public function store(Request $request)
    {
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
    }

    public function update(Request $request, $id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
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
    }

    public function destroy($id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employé non trouvé'], 404);
        }

        $employee->delete();
        return response()->json(['success' => true, 'message' => 'Employé supprimé']);
    }
}
