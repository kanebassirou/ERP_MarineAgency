<?php

namespace App\Http\Controllers;

use App\Models\CourrierSortant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CourrierSortantController extends Controller
{
    /**
     * Afficher la liste des courriers sortants
     */
    public function index(Request $request)
    {
        $query = CourrierSortant::query()->latest();

        // Filtres
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                  ->orWhere('to_name', 'like', "%{$search}%")
                  ->orWhere('to_vessel', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $courriers = $query->paginate(15);

        return view('courriers-sortants.index', compact('courriers'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $salutations = [
            'Dear Captain',
            'Dear Sir',
            'Dear Madam',
            'Dear Sir/Madam',
            'To Whom It May Concern',
        ];

        $titles = [
            'Master',
            'Chief Engineer',
            'Chief Officer',
            'Owner',
            'Operator',
            'Manager',
        ];

        return view('courriers-sortants.create', compact('salutations', 'titles'));
    }

    /**
     * Enregistrer un nouveau courrier
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|string|max:255',
            'on_behalf_of_receivers' => 'required|string|max:255',
            'to_name' => 'required|string|max:255',
            'to_vessel' => 'nullable|string|max:255',
            'to_title' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'body' => 'required|string',
            'place' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'salutation' => 'required|string|max:100',
            'signed_by' => 'required|string|max:255',
            'signed_title' => 'required|string|max:255',
            'signed_on_behalf_of' => 'nullable|string|max:255',
            'status' => 'required|in:draft,sent',
        ]);

        // Générer le numéro de référence
        $validated['reference_number'] = CourrierSortant::generateReferenceNumber();

        $courrier = CourrierSortant::create($validated);

        return redirect()
            ->route('courriers-sortants.show', $courrier)
            ->with('success', 'Courrier sortant créé avec succès. Référence: ' . $courrier->reference_number);
    }

    /**
     * Afficher un courrier
     */
    public function show(CourrierSortant $courriersSortant)
    {
        return view('courriers-sortants.show', compact('courriersSortant'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(CourrierSortant $courriersSortant)
    {
        $salutations = [
            'Dear Captain',
            'Dear Sir',
            'Dear Madam',
            'Dear Sir/Madam',
            'To Whom It May Concern',
        ];

        $titles = [
            'Master',
            'Chief Engineer',
            'Chief Officer',
            'Owner',
            'Operator',
            'Manager',
        ];

        return view('courriers-sortants.edit', compact('courriersSortant', 'salutations', 'titles'));
    }

    /**
     * Mettre à jour un courrier
     */
    public function update(Request $request, CourrierSortant $courriersSortant)
    {
        $validated = $request->validate([
            'from' => 'required|string|max:255',
            'on_behalf_of_receivers' => 'required|string|max:255',
            'to_name' => 'required|string|max:255',
            'to_vessel' => 'nullable|string|max:255',
            'to_title' => 'required|string|max:255',
            'subject' => 'required|string|max:500',
            'body' => 'required|string',
            'place' => 'required|string|max:255',
            'letter_date' => 'required|date',
            'salutation' => 'required|string|max:100',
            'signed_by' => 'required|string|max:255',
            'signed_title' => 'required|string|max:255',
            'signed_on_behalf_of' => 'nullable|string|max:255',
            'status' => 'required|in:draft,sent,archived',
        ]);

        $courriersSortant->update($validated);

        return redirect()
            ->route('courriers-sortants.show', $courriersSortant)
            ->with('success', 'Courrier mis à jour avec succès.');
    }

    /**
     * Supprimer un courrier
     */
    public function destroy(CourrierSortant $courriersSortant)
    {
        $courriersSortant->delete();

        return redirect()
            ->route('courriers-sortants.index')
            ->with('success', 'Courrier supprimé avec succès.');
    }

    /**
     * Générer le PDF du courrier
     */
    /**
 * Générer le PDF du courrier
 */
public function generatePdf(CourrierSortant $courriersSortant)
{
    // Nettoyer le reference_number pour enlever les caractères interdits dans les noms de fichiers
    $safeName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|', ' '], '-', $courriersSortant->reference_number);
    
    $pdf = Pdf::loadView('courriers-sortants.pdf', compact('courriersSortant'))
              ->setPaper('a4', 'portrait');
    
    return $pdf->download('courrier-' . $safeName . '.pdf');
}

    /**
     * Prévisualiser le courrier
     */
    public function preview(CourrierSortant $courriersSortant)
    {
        return view('courriers-sortants.preview', compact('courriersSortant'));
    }
}