<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateCategory;
use App\Models\CourrierTemplate;
use Illuminate\Http\Request;

class TemplateAdminController extends Controller
{
    // Gestion des Catégories
    
    public function categoriesIndex()
    {
        $categories = TemplateCategory::withCount('templates')
            ->orderBy('ordre')
            ->paginate(10);
        
        return view('admin.templates.categories.index', compact('categories'));
    }

    public function categoriesCreate()
    {
        return view('admin.templates.categories.create');
    }

    public function categoriesStore(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icone' => 'required|string|max:100',
            'couleur' => 'required|string|max:7',
            'ordre' => 'nullable|integer',
            'actif' => 'boolean'
        ]);

        $validated['ordre'] = $validated['ordre'] ?? TemplateCategory::max('ordre') + 1;
        $validated['actif'] = $request->has('actif');

        TemplateCategory::create($validated);

        return redirect()->route('admin.templates.categories.index')
            ->with('success', 'Catégorie créée avec succès!');
    }

    public function categoriesEdit(TemplateCategory $category)
    {
        return view('admin.templates.categories.edit', compact('category'));
    }

    public function categoriesUpdate(Request $request, TemplateCategory $category)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icone' => 'required|string|max:100',
            'couleur' => 'required|string|max:7',
            'ordre' => 'nullable|integer',
            'actif' => 'boolean'
        ]);

        $validated['actif'] = $request->has('actif');

        $category->update($validated);

        return redirect()->route('admin.templates.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès!');
    }

    public function categoriesDestroy(TemplateCategory $category)
    {
        if ($category->templates()->count() > 0) {
            return redirect()->route('admin.templates.categories.index')
                ->with('error', 'Impossible de supprimer une catégorie contenant des templates!');
        }

        $category->delete();

        return redirect()->route('admin.templates.categories.index')
            ->with('success', 'Catégorie supprimée avec succès!');
    }

    // Gestion des Templates

    public function templatesIndex()
    {
        $templates = CourrierTemplate::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.templates.templates.index', compact('templates'));
    }

    public function templatesCreate()
    {
        $categories = TemplateCategory::where('actif', true)
            ->orderBy('ordre')
            ->get();
        
        return view('admin.templates.templates.create', compact('categories'));
    }

    public function templatesStore(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:template_categories,id',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'objet' => 'required|string|max:255',
            'contenu' => 'required|string',
            'variables' => 'nullable|string',
            'actif' => 'boolean'
        ]);

        // Convertir les variables en array
        if (!empty($validated['variables'])) {
            $variables = array_map('trim', explode(',', $validated['variables']));
            $validated['variables'] = $variables;
        } else {
            $validated['variables'] = [];
        }

        $validated['actif'] = $request->has('actif');

        CourrierTemplate::create($validated);

        return redirect()->route('admin.templates.templates.index')
            ->with('success', 'Template créé avec succès!');
    }

    public function templatesEdit(CourrierTemplate $template)
    {
        $categories = TemplateCategory::where('actif', true)
            ->orderBy('ordre')
            ->get();
        
        return view('admin.templates.templates.edit', compact('template', 'categories'));
    }

    public function templatesUpdate(Request $request, CourrierTemplate $template)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:template_categories,id',
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'objet' => 'required|string|max:255',
            'contenu' => 'required|string',
            'variables' => 'nullable|string',
            'actif' => 'boolean'
        ]);

        // Convertir les variables en array
        if (!empty($validated['variables'])) {
            $variables = array_map('trim', explode(',', $validated['variables']));
            $validated['variables'] = $variables;
        } else {
            $validated['variables'] = [];
        }

        $validated['actif'] = $request->has('actif');

        $template->update($validated);

        return redirect()->route('admin.templates.templates.index')
            ->with('success', 'Template mis à jour avec succès!');
    }

    public function templatesDestroy(CourrierTemplate $template)
    {
        $template->delete();

        return redirect()->route('admin.templates.templates.index')
            ->with('success', 'Template supprimé avec succès!');
    }

    public function templatesDuplicate(CourrierTemplate $template)
    {
        $newTemplate = $template->replicate();
        $newTemplate->titre = $template->titre . ' (Copie)';
        $newTemplate->utilisation_count = 0;
        $newTemplate->save();

        return redirect()->route('admin.templates.templates.edit', $newTemplate)
            ->with('success', 'Template dupliqué avec succès!');
    }
}