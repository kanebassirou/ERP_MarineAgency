<?php

namespace App\Http\Controllers;

use App\Models\ServiceAchat;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class ServicesAchatController extends Controller
{
    /**
     * Affichage de la liste des services d'achat
     */
    public function index()
    {
        $services = ServiceAchat::with('fournisseur')->paginate(15);
        $fournisseurs = Fournisseur::all();
        
        return view('servicesAchats.index', compact('services', 'fournisseurs'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $fournisseurs = Fournisseur::all();
        return view('servicesAchats.create', compact('fournisseurs'));
    }

    /**
     * Enregistrer un nouveau service d'achat
     */
    public function store(Request $request)
    {
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'produit_service' => 'required|string|max:255',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'tva' => 'required|numeric|min:0|max:100',
            'remise' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            ServiceAchat::create([
                'fournisseur_id' => $request->fournisseur_id,
                'produit_service' => $request->produit_service,
                'quantite' => $request->quantite,
                'prix_unitaire' => $request->prix_unitaire,
                'tva' => $request->tva,
                'remise' => $request->remise ?? 0,
                'description' => $request->description,
            ]);

            return redirect()->route('services-achat.index')
                ->with('success', 'Service d\'achat créé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création du service d\'achat.')
                ->withInput();
        }
    }

    /**
     * Afficher un service d'achat spécifique
     */
    /**
     * Afficher un service d'achat spécifique
     */
    public function show(ServiceAchat $serviceAchat)
    {
        $serviceAchat->load('fournisseur');
        
        // Passer la variable avec le nom attendu par la vue
        $service = $serviceAchat;
        
        return view('servicesAchats.show', compact('service'));
    }
    /**
     * Afficher le formulaire d'édition
     */
    public function edit(ServiceAchat $serviceAchat)
    {
        $fournisseurs = Fournisseur::all();
        return view('servicesAchats.edit', compact('serviceAchat', 'fournisseurs'));
    }

    /**
     * Mettre à jour un service d'achat
     */
    public function update(Request $request, ServiceAchat $serviceAchat)
    {
        $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'produit_service' => 'required|string|max:255',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'tva' => 'required|numeric|min:0|max:100',
            'remise' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            $serviceAchat->update([
                'fournisseur_id' => $request->fournisseur_id,
                'produit_service' => $request->produit_service,
                'quantite' => $request->quantite,
                'prix_unitaire' => $request->prix_unitaire,
                'tva' => $request->tva,
                'remise' => $request->remise ?? 0,
                'description' => $request->description,
            ]);

            return redirect()->route('services-achat.index')
                ->with('success', 'Service d\'achat mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du service d\'achat.')
                ->withInput();
        }
    }

    /**
     * Supprimer un service d'achat
     */
    public function destroy(ServiceAchat $serviceAchat)
    {
        try {
            $serviceAchat->delete();
            return redirect()->route('services-achat.index')
                ->with('success', 'Service d\'achat supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du service d\'achat.');
        }
    }
}