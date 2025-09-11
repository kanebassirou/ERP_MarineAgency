<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // 👈 Import du logger

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::orderBy('id', 'desc')->get();
        return view('rh-paie.employee.index', compact('employees'));
    }

    public function create(){
        return view('rh-paie.employee.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:employees,matricule',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:employees,email',
            'telephone' => 'nullable|string|max:50',
            'date_naissance' => 'nullable|date',
            'date_arrivee' => 'required|date',
            'date_depart' => 'nullable|date',
            'salaire_base' => 'nullable|numeric',
            'statut' => 'nullable|boolean',
        ]);

        $validated['statut'] = (bool) $request->statut;
        Employee::create($validated);

        return redirect()->back()->with('success', 'Employé créer avec succès');

//        return response()->json([
//            'success' => true,
//            'message' => __('Employé créé avec succès'),
//            'data' => $employee
//        ]);
    }

    public function edit(Employee $employee)
    {
        return view('rh-paie.employee.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:employees,matricule,' . $employee->id,
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'telephone' => 'nullable|string|max:50',
            'date_naissance' => 'nullable|date',
            'date_arrivee' => 'required|date',
            'date_depart' => 'nullable|date',
            'salaire_base' => 'nullable|numeric',
            'statut' => 'nullable|boolean',
        ]);

        $validated['statut'] = $request->has('statut');

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employé mis à jour avec succès');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

//        return response()->json([
//            'success' => true,
//            'message' => __('Employé supprimé avec succès')
//        ]);

        return redirect()->back()->with('success', 'Suppression de l\'employé reussi');
    }


}
