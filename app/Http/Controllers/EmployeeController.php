<?php

namespace App\Http\Controllers;

use App\Mail\NewUserMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = User::orderBy('id', 'desc')->get();
        return view('rh-paie.employee.index', compact('employees'));
    }

    public function create(){
        return view('rh-paie.employee.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:employees,email',
            'telephone' => 'nullable|string|max:50',
            'date_naissance' => 'nullable|date',
            'date_arrivee' => 'required|date',
            'date_depart' => 'nullable|date',
            'salaire_base' => 'nullable|numeric',
            'statut' => 'nullable|boolean',
        ]);

        $plainPassword = '@Marine2024';

        $validated['matricule'] = 'EMP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $validated['statut'] = (bool) $request->statut;

        $validated['password'] = Hash::make($plainPassword);

        $user = User::create($validated);

        $mailData = $validated;
        $mailData['password'] = $plainPassword;

        Mail::to($user->email)->send(new NewUserMail($mailData));

        return redirect()->back()->with('success', 'Employé créer avec succès');

//        return response()->json([
//            'success' => true,
//            'message' => __('Employé créé avec succès'),
//            'data' => $employee
//        ]);
    }

    public function edit(User $employee)
    {
        return view('rh-paie.employee.edit', compact('employee'));
    }

    public function update(Request $request, User $employee)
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

    public function destroy(User $employee)
    {
        $employee->delete();

//        return response()->json([
//            'success' => true,
//            'message' => __('Employé supprimé avec succès')
//        ]);

        return redirect()->back()->with('success', 'Suppression de l\'employé reussi');
    }


}
