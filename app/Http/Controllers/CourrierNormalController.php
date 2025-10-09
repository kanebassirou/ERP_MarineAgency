<?php

namespace App\Http\Controllers;

use App\Models\CourrierNormal;
use App\Models\CourrierTemplate;
use App\Models\TemplateCategory;
use App\Mail\CourrierNormalMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class CourrierNormalController extends Controller
{
    public function index()
    {
        $courriers = CourrierNormal::with(['template', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('courriers-normaux.index', compact('courriers'));
    }

    public function selectCategorie()
    {
        $categories = TemplateCategory::where('actif', true)
            ->withCount('templatesActifs')
            ->orderBy('ordre')
            ->get();
        
        return view('courriers-normaux.select-categorie', compact('categories'));
    }

    public function selectTemplate($categoryId)
    {
        $category = TemplateCategory::findOrFail($categoryId);
        $templates = CourrierTemplate::where('category_id', $categoryId)
            ->where('actif', true)
            ->orderBy('utilisation_count', 'desc')
            ->get();
        
        return view('courriers-normaux.select-template', compact('category', 'templates'));
    }

    public function create(Request $request)
    {
        $template = null;
        
        if ($request->has('template_id')) {
            $template = CourrierTemplate::findOrFail($request->template_id);
            $template->incrementUtilisation();
        }
        
        return view('courriers-normaux.create', compact('template'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'nullable|exists:courrier_templates,id',
            'destinataire_nom' => 'required|string|max:255',
            'destinataire_email' => 'required|email|max:255',
            'destinataire_telephone' => 'nullable|string|max:20',
            'destinataire_adresse' => 'nullable|string',
            'objet' => 'required|string|max:255',
            'contenu' => 'required|string',
            'piece_jointe' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'statut' => 'required|in:brouillon,envoye',
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('piece_jointe')) {
            $validated['piece_jointe'] = $request->file('piece_jointe')->store('courriers-normaux', 'public');
        }

        if ($validated['statut'] === 'envoye') {
            $validated['date_envoi'] = now();
        }

        $courrier = CourrierNormal::create($validated);

        return redirect()->route('courriers-normaux.show', $courrier)
            ->with('success', 'Courrier créé avec succès!');
    }

    public function show(CourrierNormal $courriersNormaux)
    {
        $courriersNormaux->load(['template', 'user']);
        return view('courriers-normaux.show', ['courrier' => $courriersNormaux]);
    }

    public function edit(CourrierNormal $courriersNormaux)
    {
        return view('courriers-normaux.edit', ['courrier' => $courriersNormaux]);
    }

    public function update(Request $request, CourrierNormal $courriersNormaux)
    {
        $validated = $request->validate([
            'destinataire_nom' => 'required|string|max:255',
            'destinataire_email' => 'required|email|max:255',
            'destinataire_telephone' => 'nullable|string|max:20',
            'destinataire_adresse' => 'nullable|string',
            'objet' => 'required|string|max:255',
            'contenu' => 'required|string',
            'piece_jointe' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'statut' => 'required|in:brouillon,envoye,archive',
        ]);

        if ($request->hasFile('piece_jointe')) {
            if ($courriersNormaux->piece_jointe) {
                Storage::disk('public')->delete($courriersNormaux->piece_jointe);
            }
            $validated['piece_jointe'] = $request->file('piece_jointe')->store('courriers-normaux', 'public');
        }

        if ($validated['statut'] === 'envoye' && !$courriersNormaux->date_envoi) {
            $validated['date_envoi'] = now();
        }

        $courriersNormaux->update($validated);

        return redirect()->route('courriers-normaux.show', $courriersNormaux)
            ->with('success', 'Courrier modifié avec succès!');
    }

    public function destroy(CourrierNormal $courriersNormaux)
    {
        if ($courriersNormaux->piece_jointe) {
            Storage::disk('public')->delete($courriersNormaux->piece_jointe);
        }
        
        $courriersNormaux->delete();

        return redirect()->route('courriers-normaux.index')
            ->with('success', 'Courrier supprimé avec succès!');
    }

    public function download(CourrierNormal $courriersNormaux)
    {
        if (!$courriersNormaux->piece_jointe) {
            abort(404);
        }

        return Storage::disk('public')->download($courriersNormaux->piece_jointe);
    }
}