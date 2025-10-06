<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Afficher la liste des rôles avec leurs permissions.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('role.index', compact('roles', 'permissions'));
    }

    /**
     * Enregistrer un nouveau rôle.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
//            'guard_name' => 'required|string',
        ]);

        try {
            Role::create([
                'name' => $request->name,
//                'guard_name' => $request->guard_name,
            ]);

            return redirect()->route('role.index')->with('success', 'Rôle créé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la création du rôle : ' . $e->getMessage());
        }
    }

    /**
     * Mettre à jour un rôle existant.
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
//            'guard_name' => 'required|string',
        ]);

        try {
            $role->update([
                'name' => $request->name,
//                'guard_name' => $request->guard_name,
            ]);

            return redirect()->route('role.index')->with('success', 'Rôle mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un rôle.
     */
    public function destroy($id)
    {
        try {
            $role = Role::findOrFail($id);
            $role->delete();

            return redirect()->route('role.index')->with('success', 'Rôle supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Assigner des permissions à un rôle.
     */
    public function assignPermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        try {
            $permissions = $request->permissions ?? [];
            $role->syncPermissions($permissions);

            return redirect()->route('role.index')->with('success', 'Permissions mises à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l’attribution des permissions : ' . $e->getMessage());
        }
    }
}
