<?php

namespace App\Http\Controllers;

use App\Models\TypeDepense;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TypeDepenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TypeDepense::query();

        // Filtre par statut actif/inactif
        if ($request->filled('actif')) {
            $actif = filter_var($request->actif, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!is_null($actif)) {
                $query->where('actif', $actif);
            }
        }

        // Filtre par TVA obligatoire
        if ($request->filled('tva')) {
            $tva = filter_var($request->tva, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!is_null($tva)) {
                $query->where('avec_tva_obligatoire', $tva);
            }
        }

        // Pagination et tri
        $typesDepenses = $query->orderBy('nom', 'asc')->paginate(15)->withQueryString();

        // Statistiques globales
        $total = TypeDepense::count();
        $actifs = TypeDepense::where('actif', true)->count();
        $avecTva = TypeDepense::where('avec_tva_obligatoire', true)->count();
        $avecPlafond = TypeDepense::whereNotNull('plafond_montant')->count();

        return view('types-depenses.index', compact(
            'typesDepenses', 
            'total', 
            'actifs', 
            'avecTva', 
            'avecPlafond'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('types-depenses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255|unique:types_depenses,nom',
            'description' => 'nullable|string|max:1000',
            'avec_tva_obligatoire' => 'nullable|boolean',
            'taux_tva_defaut' => 'nullable|numeric|min:0|max:100',
            'plafond_montant' => 'nullable|numeric|min:0',
            'justificatif' => 'nullable|boolean',
        ], [
            'nom.required' => 'Le nom du type de dépense est obligatoire.',
            'nom.unique' => 'Ce nom de type de dépense existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'taux_tva_defaut.numeric' => 'Le taux de TVA doit être un nombre.',
            'taux_tva_defaut.min' => 'Le taux de TVA ne peut pas être négatif.',
            'taux_tva_defaut.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
            'plafond_montant.numeric' => 'Le plafond doit être un nombre.',
            'plafond_montant.min' => 'Le plafond ne peut pas être négatif.',
        ]);

        // Si TVA non obligatoire, on supprime le taux par défaut
        if (!($validatedData['avec_tva_obligatoire'] ?? false)) {
            $validatedData['taux_tva_defaut'] = null;
        }

        $typeDepense = TypeDepense::create([
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'] ?? null,
            'avec_tva_obligatoire' => $validatedData['avec_tva_obligatoire'] ?? false,
            'taux_tva_defaut' => $validatedData['taux_tva_defaut'],
            'plafond_montant' => $validatedData['plafond_montant'],
            'justificatif' => $validatedData['justificatif'] ?? false,
            'actif' => true // Par défaut actif à la création
        ]);

        // Si c'est une requête AJAX (pour les formulaires dynamiques)
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'type' => $typeDepense,
                'message' => 'Type de dépense créé avec succès !',
                'redirect' => route('types-depenses.show', $typeDepense->id)
            ], 201);
        }

        return redirect()->route('types-depenses.index')
            ->with('success', 'Type de dépense créé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $typeDepense = TypeDepense::with(['depenses.noteFrais'])->findOrFail($id);
            
            return view('types-depenses.show', compact('typeDepense'));
        } catch (\Exception $e) {
            return redirect()->route('types-depenses.index')
                ->with('error', 'Type de dépense introuvable.');
        }
    }

    /**
     * Alternative show method using route model binding
     */
    public function showWithBinding(TypeDepense $typeDepense)
    {
        // Vérifier que le modèle existe
        if (!$typeDepense->exists) {
            abort(404, 'Type de dépense introuvable');
        }

        // Charger les relations
        $typeDepense->load(['depenses.noteFrais']);
        
        return view('types-depenses.show', compact('typeDepense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $typeDepense = TypeDepense::with('depenses')->findOrFail($id);
            
            return view('types-depenses.edit', compact('typeDepense'));
        } catch (\Exception $e) {
            return redirect()->route('types-depenses.index')
                ->with('error', 'Type de dépense introuvable.');
        }
    }

    /**
     * Alternative edit method using route model binding
     */
    public function editWithBinding(TypeDepense $typeDepense)
    {
        // Vérifier que le modèle existe
        if (!$typeDepense->exists) {
            abort(404, 'Type de dépense introuvable');
        }

        // Charger les relations pour afficher les informations d'utilisation
        $typeDepense->load('depenses');
        
        return view('types-depenses.edit', compact('typeDepense'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $typeDepense = TypeDepense::findOrFail($id);
        } catch (\Exception $e) {
            return redirect()->route('types-depenses.index')
                ->with('error', 'Type de dépense introuvable.');
        }

        $validatedData = $request->validate([
            'nom' => ['required', 'string', 'max:255', Rule::unique('types_depenses')->ignore($typeDepense->id)],
            'description' => 'nullable|string|max:1000',
            'avec_tva_obligatoire' => 'nullable|boolean',
            'taux_tva_defaut' => 'nullable|numeric|min:0|max:100',
            'plafond_montant' => 'nullable|numeric|min:0',
            'justificatif_obligatoire' => 'nullable|boolean',
            'actif' => 'nullable|boolean'
        ], [
            'nom.required' => 'Le nom du type de dépense est obligatoire.',
            'nom.unique' => 'Ce nom de type de dépense existe déjà.',
            'nom.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'taux_tva_defaut.numeric' => 'Le taux de TVA doit être un nombre.',
            'taux_tva_defaut.min' => 'Le taux de TVA ne peut pas être négatif.',
            'taux_tva_defaut.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
            'plafond_montant.numeric' => 'Le plafond doit être un nombre.',
            'plafond_montant.min' => 'Le plafond ne peut pas être négatif.',
        ]);

        // Si TVA non obligatoire, on supprime le taux par défaut
        if (!($validatedData['avec_tva_obligatoire'] ?? false)) {
            $validatedData['taux_tva_defaut'] = null;
        }

        $typeDepense->update([
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'],
            'avec_tva_obligatoire' => $validatedData['avec_tva_obligatoire'] ?? false,
            'taux_tva_defaut' => $validatedData['taux_tva_defaut'],
            'plafond_montant' => $validatedData['plafond_montant'],
            'justificatif' => $validatedData['justificatif'] ?? false,
            'actif' => $validatedData['actif'] ?? false
        ]);

        // Si c'est une requête AJAX
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'type' => $typeDepense->fresh(),
                'message' => 'Type de dépense mis à jour avec succès !',
                'redirect' => route('types-depenses.show', $typeDepense->id)
            ]);
        }

        return redirect()->route('types-depenses.show', $typeDepense->id)
            ->with('success', 'Type de dépense mis à jour avec succès !');
    }

    /**
     * Alternative update method using route model binding
     */
    public function updateWithBinding(Request $request, TypeDepense $typeDepense)
    {
        $validatedData = $request->validate([
            'nom' => ['required', 'string', 'max:255', Rule::unique('types_depenses')->ignore($typeDepense->id)],
            'description' => 'nullable|string|max:1000',
            'avec_tva_obligatoire' => 'nullable|boolean',
            'taux_tva_defaut' => 'nullable|numeric|min:0|max:100',
            'plafond_montant' => 'nullable|numeric|min:0',
            'justificatif_obligatoire' => 'nullable|boolean',
            'actif' => 'nullable|boolean'
        ]);

        // Si TVA non obligatoire, on supprime le taux par défaut
        if (!($validatedData['avec_tva_obligatoire'] ?? false)) {
            $validatedData['taux_tva_defaut'] = null;
        }

        $typeDepense->update([
            'nom' => $validatedData['nom'],
            'description' => $validatedData['description'],
            'avec_tva_obligatoire' => $validatedData['avec_tva_obligatoire'] ?? false,
            'taux_tva_defaut' => $validatedData['taux_tva_defaut'],
            'plafond_montant' => $validatedData['plafond_montant'],
            'justificatif_obligatoire' => $validatedData['justificatif_obligatoire'] ?? false,
            'actif' => $validatedData['actif'] ?? false
        ]);

        return redirect()->route('types-depenses.show', $typeDepense->id)
            ->with('success', 'Type de dépense mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $typeDepense = TypeDepense::with('depenses')->findOrFail($id);
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Type de dépense introuvable.'
                ], 404);
            }
            
            return redirect()->route('types-depenses.index')
                ->with('error', 'Type de dépense introuvable.');
        }

        // Vérifier s'il y a des dépenses associées
        if ($typeDepense->depenses->count() > 0) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Impossible de supprimer ce type car il est utilisé dans ' . $typeDepense->depenses->count() . ' dépense(s).'
                ], 400);
            }
            
            return redirect()->route('types-depenses.index')
                ->with('error', 'Impossible de supprimer ce type car il est utilisé dans ' . $typeDepense->depenses->count() . ' dépense(s).');
        }

        $nom = $typeDepense->nom;
        $typeDepense->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Type de dépense '{$nom}' supprimé avec succès !"
            ]);
        }

        return redirect()->route('types-depenses.index')
            ->with('success', "Type de dépense '{$nom}' supprimé avec succès !");
    }

    /**
     * Alternative destroy method using route model binding
     */
    public function destroyWithBinding(TypeDepense $typeDepense)
    {
        // Charger les dépenses pour vérifier s'il y en a
        $typeDepense->load('depenses');
        
        // Vérifier s'il y a des dépenses associées
        if ($typeDepense->depenses->count() > 0) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Impossible de supprimer ce type car il est utilisé dans des dépenses.'
                ], 400);
            }
            
            return redirect()->route('types-depenses.index')
                ->with('error', 'Impossible de supprimer ce type car il est utilisé dans des dépenses.');
        }

        $nom = $typeDepense->nom;
        $typeDepense->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Type de dépense '{$nom}' supprimé avec succès !"
            ]);
        }

        return redirect()->route('types-depenses.index')
            ->with('success', "Type de dépense '{$nom}' supprimé avec succès !");
    }

    /**
     * Toggle the active status of the specified resource.
     */
    public function toggleStatus($id)
    {
        try {
            $typeDepense = TypeDepense::findOrFail($id);
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Type de dépense introuvable.'
                ], 404);
            }
            
            return redirect()->route('types-depenses.index')
                ->with('error', 'Type de dépense introuvable.');
        }

        $typeDepense->update(['actif' => !$typeDepense->actif]);

        $status = $typeDepense->actif ? 'activé' : 'désactivé';
        $message = "Type de dépense '{$typeDepense->nom}' {$status} avec succès !";

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'nouveau_statut' => $typeDepense->actif
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Alternative toggle method using route model binding
     */
    public function toggleStatusWithBinding(TypeDepense $typeDepense)
    {
        $typeDepense->update(['actif' => !$typeDepense->actif]);

        $status = $typeDepense->actif ? 'activé' : 'désactivé';
        $message = "Type de dépense '{$typeDepense->nom}' {$status} avec succès !";
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'nouveau_statut' => $typeDepense->actif
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Get active types for AJAX requests (for select dropdowns)
     */
    public function getActiveTypes(Request $request)
    {
        $types = TypeDepense::where('actif', true)
            ->orderBy('nom')
            ->get(['id', 'nom', 'avec_tva_obligatoire', 'taux_tva_defaut', 'plafond_montant', 'justificatif_obligatoire']);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'types' => $types
            ]);
        }

        return $types;
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics()
    {
        $stats = [
            'total' => TypeDepense::count(),
            'actifs' => TypeDepense::where('actif', true)->count(),
            'inactifs' => TypeDepense::where('actif', false)->count(),
            'avec_tva' => TypeDepense::where('avec_tva_obligatoire', true)->count(),
            'avec_plafond' => TypeDepense::whereNotNull('plafond_montant')->count(),
            'avec_justificatif' => TypeDepense::where('justificatif_obligatoire', true)->count(),
        ];

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'statistics' => $stats
            ]);
        }

        return $stats;
    }

    /**
     * Search types for autocomplete
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $limit = $request->get('limit', 10);

        $types = TypeDepense::where('actif', true)
            ->where('nom', 'LIKE', "%{$query}%")
            ->orderBy('nom')
            ->limit($limit)
            ->get(['id', 'nom', 'description']);

        return response()->json([
            'success' => true,
            'types' => $types,
            'count' => $types->count()
        ]);
    }

    public function getDepensesWithJustificatifs($id)
{
    try {
        // On récupère le type de dépense avec ses dépenses liées
        $typeDepense = TypeDepense::with(['depenses' => function($query) {
            $query->select('id', 'type_depense_id', 'montant', 'justificatif'); // inclure le champ justificatif
        }])->findOrFail($id);

        $depenses = $typeDepense->depenses;

        return response()->json([
            'success' => true,
            'type_depense' => $typeDepense->nom,
            'depenses' => $depenses
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Type de dépense introuvable.'
        ], 404);
    }
}

}