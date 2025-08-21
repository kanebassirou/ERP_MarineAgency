<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\Fournisseur;
use App\Models\Facture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AchatController extends Controller
{
    /**
     * Afficher la liste des achats
     */
    public function index()
    {
        $achats = Achat::with('fournisseur')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('achats.index', compact('achats'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        return view('achats.create', compact('fournisseurs'));
    }

    /**
     * Enregistrer un nouvel achat
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), Achat::rules());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Préparer les données pour l'insertion
            $achatData = [
                'numero' => 'DP' . str_pad(Achat::count() + 1, 3, '0', STR_PAD_LEFT),
                'fournisseur_id' => $request->fournisseur_id,
                'fournisseur' => $request->produit, // Le nom du produit va dans la colonne 'fournisseur'
                'montant' => $request->montant,
                'devise' => $request->devise,
                'date' => $request->date_demande,
                'statut' => $request->statut ?? 'En attente',
                'description' => $request->description,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'quantite' => $request->quantite,
                'prix_unitaire' => $request->prix_unitaire,
                'tva' => $request->tva ?? 0,
            ];

            $achat = Achat::create($achatData);
            
            // Calculer les totaux si quantité et prix unitaire sont fournis
            if ($request->quantite && $request->prix_unitaire) {
                $achat->calculerTotaux();
                $achat->save();
            }

            DB::commit();

            return redirect()->route('achats.module')
                ->with('success', 'Achat ajouté avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de l\'ajout de l\'achat: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Afficher un achat
     */
    public function show(Achat $achat)
    {
        $achat->load('fournisseur');
        return view('achats.show', compact('achat'));
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit(Achat $achat)
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        return view('achats.edit', compact('achat', 'fournisseurs'));
    }

    /**
     * Mettre à jour un achat
     */
    public function update(Request $request, Achat $achat)
    {
        $validator = Validator::make($request->all(), Achat::rules());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Préparer les données pour la mise à jour
            $achatData = [
                'fournisseur_id' => $request->fournisseur_id,
                'fournisseur' => $request->produit, // Le nom du produit va dans la colonne 'fournisseur'
                'montant' => $request->montant,
                'devise' => $request->devise,
                'date' => $request->date_demande,
                'statut' => $request->statut,
                'description' => $request->description,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'quantite' => $request->quantite,
                'prix_unitaire' => $request->prix_unitaire,
                'tva' => $request->tva ?? 0,
            ];

            $achat->update($achatData);
            
            // Calculer les totaux si quantité et prix unitaire sont fournis
            if ($request->quantite && $request->prix_unitaire) {
                $achat->calculerTotaux();
                $achat->save();
            }

            DB::commit();

            return redirect()->route('achats.module')
                ->with('success', 'Achat mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de la mise à jour de l\'achat: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Supprimer un achat
     */
    public function destroy(Achat $achat)
    {
        // Vérifier s'il y a une facture liée
        if (Facture::where('achat_id', $achat->id)->exists()) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer cet achat car il a une facture associée.');
        }

        $achat->delete();

        return redirect()->route('achats.module')
            ->with('success', 'Achat supprimé avec succès.');
    }

    /**
     * Valider un achat (changer le statut à "Validé")
     */
    public function valider(Achat $achat)
    {
        $achat->update(['statut' => 'Validé']);

        return redirect()->route('achats.module')
            ->with('success', 'Achat validé avec succès.');
    }

    /**
     * Annuler un achat (changer le statut à "Annulé")
     */
    public function annuler(Achat $achat)
    {
        $achat->update(['statut' => 'Annulé']);

        return redirect()->route('achats.module')
            ->with('success', 'Achat annulé avec succès.');
    }

    /**
     * Créer une facture pour un achat validé
     */
    public function creerFacture(Achat $achat)
    {
        // Vérifier que l'achat est validé
        if ($achat->statut !== 'Validé') {
            return redirect()->route('achats.module')
                ->with('error', 'Seuls les achats validés peuvent avoir une facture.');
        }

        // Vérifier qu'il n'y a pas déjà une facture
        if (Facture::where('achat_id', $achat->id)->exists()) {
            return redirect()->route('achats.module')
                ->with('error', 'Une facture existe déjà pour cet achat.');
        }

        return view('factures.create', compact('achat'));
    }
}
