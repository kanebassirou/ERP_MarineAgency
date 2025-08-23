<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceController extends Controller
{
    /**
     * Affiche la liste des services
     */
    public function index(): View
    {
        $services = Service::orderBy('created_at', 'desc')->get();

        return view('services.index', compact('services'));
    }

    /**
     * Affiche le formulaire de création d'un service
     */
    public function create(): View
    {
        return view('services.create');
    }

    /**
     * Stocke un nouveau service
     */
    public function store(Request $request)
    {
        $request->validate([
            'produit_service' => 'required|string|max:255',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'tva' => 'nullable|numeric|min:0|max:100',
            'remise' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
        ], [
            'produit_service.required' => 'Le nom du produit/service est obligatoire.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.min' => 'La quantité doit être au moins de 1.',
            'prix_unitaire.required' => 'Le prix unitaire est obligatoire.',
            'prix_unitaire.min' => 'Le prix unitaire ne peut pas être négatif.',
            'tva.max' => 'La TVA ne peut pas dépasser 100%.',
            'remise.max' => 'La remise ne peut pas dépasser 100%.',
        ]);

        try {
            // garantir des valeurs par défaut si l'appel AJAX oublie certains champs
            $quantite = $request->input('quantite', 1);
            $prixUnitaire = $request->input('prix_unitaire', 0);

            $service = Service::create([
                'produit_service' => $request->input('produit_service'),
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'tva' => $request->input('tva', 0),
                'remise' => $request->input('remise', 0),
                'description' => $request->input('description'),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                // normaliser la forme retournée par l'API pour le front-end
                return response()->json([
                    'success' => true,
                    'message' => 'Service ajouté avec succès!',
                    'service' => [
                        'id' => $service->id,
                        'nom' => $service->produit_service,
                        'type' => 'service',
                        'prix' => (float) $service->prix_unitaire,
                    ]
                ]);
            }

            return redirect()->route('services.index')
                ->with('success', 'Service ajouté avec succès!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'ajout du service.',
                    'error' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Erreur lors de l\'ajout du service.')
                ->withInput();
        }
    }

    /**
     * Affiche le formulaire d'édition d'un service
     */
    public function edit(Service $service): View
    {
        return view('services.edit', compact('service'));
    }

    /**
     * Met à jour un service
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $request->validate([
            'produit_service' => 'required|string|max:255',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'tva' => 'nullable|numeric|min:0|max:100',
            'remise' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
        ], [
            'produit_service.required' => 'Le nom du produit/service est obligatoire.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.min' => 'La quantité doit être au moins de 1.',
            'prix_unitaire.required' => 'Le prix unitaire est obligatoire.',
            'prix_unitaire.min' => 'Le prix unitaire ne peut pas être négatif.',
            'tva.max' => 'La TVA ne peut pas dépasser 100%.',
            'remise.max' => 'La remise ne peut pas dépasser 100%.',
        ]);

        try {
            $service->update([
                'produit_service' => $request->produit_service,
                'quantite' => $request->quantite,
                'prix_unitaire' => $request->prix_unitaire,
                'tva' => $request->tva ?? 0,
                'remise' => $request->remise ?? 0,
                'description' => $request->description,
            ]);

            return redirect()->route('services.index')
                ->with('success', 'Service mis à jour avec succès!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du service.')
                ->withInput();
        }
    }

    /**
     * Supprime un service
     */
    public function destroy(Service $service): RedirectResponse
    {
        try {
            $service->delete();

            return redirect()->route('services.index')
                ->with('success', 'Service supprimé avec succès!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du service.');
        }
    }

    /**
     * Calcule le montant TTC via AJAX
     */
    public function calculerMontant(Request $request): JsonResponse
    {
        $quantite = $request->input('quantite', 0);
        $prix_unitaire = $request->input('prix_unitaire', 0);
        $tva = $request->input('tva', 0);
        $remise = $request->input('remise', 0);

        $montant = Service::calculerMontant($quantite, $prix_unitaire, $tva, $remise);

        return response()->json([
            'montant' => $montant
        ]);
    }

    /**
     * Retourne JSON pour les selects AJAX (id, nom, type, prix)
     */
    public function apiIndex()
    {
        // Retourner une liste stabilisée (id, nom, type, prix) pour les selects AJAX
        $services = Service::orderBy('produit_service')->get()->map(function ($s) {
            return [
                'id' => $s->id,
                'nom' => $s->produit_service,
                'produit_service' => $s->produit_service,
                'type' => 'service',
                'prix' => (float) $s->prix_unitaire,
                'prix_unitaire' => (float) $s->prix_unitaire,
                'tva' => $s->tva ?? 0,
                'quantite' => $s->quantite ?? 0,
            ];
        });

        return response()->json($services);
    }
}
