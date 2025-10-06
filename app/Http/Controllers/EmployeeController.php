<?php

namespace App\Http\Controllers;

use App\Mail\NewUserMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = User::orderBy('id', 'desc')->get();
        return view('rh-paie.employee.index', compact('employees'));
    }

    public function create(){
        $roles = Role::all();
        return view('rh-paie.employee.create', compact('roles'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'prenom'        => 'required|string|max:100',
            'email'         => 'nullable|email|unique:users,email',
            'telephone'     => 'nullable|string|max:50',
            'date_naissance'=> 'nullable|date',
            'date_arrivee'  => 'required|date',
            'date_depart'   => 'nullable|date',
            'salaire_base'  => 'nullable|numeric',
            'statut'        => 'nullable|boolean',
            'role'          => 'required|string',
        ]);


        $plainPassword = '@Marine2024';

        $validated['matricule'] = 'EMP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        $validated['statut']    = (bool) $request->statut;
        $validated['password']  = Hash::make($plainPassword);

        $user = User::create($validated);

        $user->assignRole($validated['role']);

        $mailData = $validated;
        $mailData['password'] = $plainPassword;

        if ($user->email) {
            Mail::to($user->email)->send(new NewUserMail($mailData));
        }

        return redirect()->back()->with('success', 'Employé créé avec succès et rôle attribué');
    }

    public function edit(User $employee)
    {
        $roles = Role::all();
        return view('rh-paie.employee.edit', compact('employee', 'roles'));
    }


    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'nullable|email|unique:users,email,' . $employee->id,
            'telephone' => 'nullable|string|max:50',
            'date_naissance' => 'nullable|date',
            'date_arrivee' => 'required|date',
            'date_depart' => 'nullable|date',
            'salaire_base' => 'nullable|numeric',
            'statut' => 'nullable|boolean',
            'role' => 'required|string',
        ]);

        $validated['statut'] = $request->has('statut');

        $employee->update($validated);
        $employee->syncRoles($validated['role']); // Met à jour le rôle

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
