<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    public function index()
    {
        // $employes = Employe::orderBy('nom', 'asc')->get();
        $employes = Employe::orderBy('nom', 'asc')->paginate(10); // par exemple 10 par page

        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $employes
            ]);
        }
        
        return view('employes.index', compact('employes'));
    }
 public function create()
    {
        $numeroEmploye = Employe::genererNumeroEmploye();
        return view('employes.create', compact('numeroEmploye'));
    }

   public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:employes,email',
        'telephone' => 'nullable|string|max:20',
        'poste' => 'nullable|string|max:255',
        'departement' => 'nullable|string|max:255',
        'salaire' => 'nullable|numeric|min:0',
        'date_embauche' => 'nullable|date',
    ]);

    // 🔹 Génération automatique du numéro employé
    $lastId = Employe::max('id') ?? 0;
    $numeroEmploye = 'EMP-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

    $employe = Employe::create([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'telephone' => $request->telephone,
        'poste' => $request->poste,
        'departement' => $request->departement,
        'salaire' => $request->salaire,
        'date_embauche' => $request->date_embauche,
        'numero_employe' => $numeroEmploye, // 👈 obligatoire
        'actif' => true
    ]);

    return redirect()->route('employes.index')
        ->with('success', 'Employé créé avec succès !');
}


    public function show(Employe $employe)
    {
        $employe->load('notesFrais');
        return view('employes.show', compact('employe'));
    }

    public function update(Request $request, Employe $employe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email,' . $employe->id,
            'telephone' => 'nullable|string|max:20',
            'poste' => 'required|string|max:255',
            'departement' => 'nullable|string|max:255',
            'salaire' => 'nullable|numeric|min:0',
            'date_embauche' => 'required|date',
            'actif' => 'boolean'
        ]);

        $employe->update($request->all());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'employe' => $employe,
                'message' => 'Employé mis à jour avec succès !'
            ]);
        }

        return redirect()->route('employes.show', $employe)
            ->with('success', 'Employé mis à jour avec succès !');
    }

    public function destroy(Employe $employe)
    {
        if ($employe->notesFrais()->count() > 0) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Impossible de supprimer cet employé car il a des notes de frais associées.'
                ], 400);
            }
            
            return redirect()->route('employes.index')
                ->with('error', 'Impossible de supprimer cet employé car il a des notes de frais associées.');
        }

        $employe->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Employé supprimé avec succès !'
            ]);
        }

        return redirect()->route('employes.index')
            ->with('success', 'Employé supprimé avec succès !');
    }
}