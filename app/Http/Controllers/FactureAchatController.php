<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\FactureAchat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FactureAchatController extends Controller
{
    public function index()
    {
        $factures = FactureAchat::with(['achat.fournisseur'])
                               ->latest('date_facture')
                               ->paginate(15);

        return view('factures-achats.index', compact('factures'));
    }

     public function show(FactureAchat $factureAchat, Request $request)
    {
        // Charger les relations nécessaires
        $factureAchat->load(['achat.fournisseur', 'achat.servicesAchat']);
        
        // La langue est déjà stockée dans la base de données
        // Pas besoin de setLanguage() ici car on utilise getCurrentLanguage()
        
        return view('factures-achats.show', compact('factureAchat'));
    }

    /**
     * Changer la langue de la facture
     */
   public function changeLanguage(FactureAchat $factureAchat, Request $request)
    {
        $request->validate([
            'lang' => 'required|in:fr,en'
        ]);

        $language = $request->get('lang');
        
        try {
            // Mettre à jour la langue dans la base de données
            $factureAchat->update(['language' => $language]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Langue changée avec succès',
                    'language' => $language
                ]);
            }

            return redirect()->route('factures-achats.show', $factureAchat)
                            ->with('success', 'Langue changée avec succès.');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors du changement de langue'
                ], 500);
            }

            return redirect()->back()->with('error', 'Erreur lors du changement de langue.');
        }
    }


    /**
     * Afficher la facture en version imprimable avec langue spécifique
     */
    public function print(FactureAchat $factureAchat, Request $request)
    {
        $language = $request->get('lang', $factureAchat->language ?? 'fr');
        
        if (in_array($language, ['fr', 'en'])) {
            $factureAchat->setLanguage($language);
        }
        
        $factureAchat->load(['achat.fournisseur', 'achat.servicesAchat']);

        return view('factures-achats.print', compact('factureAchat'));
    }

    public function create(Achat $achat)
    {
        // Vérifier que l'achat est validé et n'a pas déjà de facture
        if ($achat->statut !== 'Validé') {
            return redirect()->back()->with('error', 'Seuls les achats validés peuvent avoir une facture.');
        }

        $existingFacture = FactureAchat::where('achat_id', $achat->id)->first();
        if ($existingFacture) {
            return redirect()->route('factures-achats.show', $existingFacture)
                           ->with('info', 'Cette achat a déjà une facture.');
        }

        $achat->load(['fournisseur', 'servicesAchat']);

        return view('factures-achats.create', compact('achat'));
    }

   
   public function store(Request $request, Achat $achat)
    {
        $validatedData = $request->validate([
            'notes' => 'nullable|string|max:1000',
            'conditions_paiement' => 'nullable|string|max:500',
            'language' => 'nullable|in:fr,en',
            'banque_nom' => 'nullable|string|max:100',
            'banque_code' => 'nullable|string|max:20',
            'banque_swift' => 'nullable|string|max:20',
            'banque_guichet' => 'nullable|string|max:20',
            'banque_compte' => 'nullable|string|max:50',
            'banque_iban' => 'nullable|string|max:50',
        ]);

        try {
            DB::beginTransaction();

            $facture = new FactureAchat();
            $facture->achat_id = $achat->id;

            // Informations client (fournisseur)
            $facture->client_nom = $achat->fournisseur->nom;
            $facture->client_email = $achat->fournisseur->email;
            $facture->client_telephone = $achat->fournisseur->telephone;
            $facture->client_adresse = $achat->fournisseur->adresse;

            // Langue par défaut français
            $facture->language = $validatedData['language'] ?? 'fr';
            $facture->notes = $validatedData['notes'] ?? null;
            $facture->conditions_paiement = $validatedData['conditions_paiement'] ?? 'Paiement à 30 jours';

            // Informations bancaires avec valeurs par défaut
            $facture->banque_nom = $validatedData['banque_nom'] ?? 'BSIC TOGO';
            $facture->banque_code = $validatedData['banque_code'] ?? 'TG133';
            $facture->banque_swift = $validatedData['banque_swift'] ?? 'QRBTGTG';
            $facture->banque_guichet = $validatedData['banque_guichet'] ?? '01001';
            $facture->banque_compte = $validatedData['banque_compte'] ?? '78574400501';
            $facture->banque_iban = $validatedData['banque_iban'] ?? 'TG53TG16010078574400500192';

            // Calculer les totaux
            $facture->calculerTotaux();
            $facture->save();

            DB::commit();

            return redirect()->route('factures-achats.show', $facture)
                           ->with('success', 'Facture créée avec succès. Numéro: ' . $facture->numero_facture);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->with('error', 'Erreur lors de la création de la facture: ' . $e->getMessage())
                           ->withInput();
        }
    }

    public function createFromAchat(Achat $achat)
    {
        if ($achat->statut !== 'Validé') {
            return redirect()->back()->with('error', 'Seuls les achats validés peuvent avoir une facture.');
        }

        $existingFacture = FactureAchat::where('achat_id', $achat->id)->first();
        if ($existingFacture) {
            return redirect()->route('factures-achats.show', $existingFacture)
                           ->with('info', 'Cette achat a déjà une facture.');
        }

        try {
            DB::beginTransaction();

            $achat->load(['fournisseur', 'servicesAchat']);

            $facture = new FactureAchat();
            $facture->achat_id = $achat->id;

            // Informations client
            $facture->client_nom = $achat->fournisseur->nom;
            $facture->client_email = $achat->fournisseur->email;
            $facture->client_telephone = $achat->fournisseur->telephone;
            $facture->client_adresse = $achat->fournisseur->adresse;

            // Langue par défaut français
            $facture->language = 'fr';
            $facture->conditions_paiement = 'Paiement à 30 jours';
            
            // Informations bancaires par défaut
            $facture->banque_nom = 'BSIC TOGO';
            $facture->banque_code = 'TG133';
            $facture->banque_swift = 'QRBTGTG';
            $facture->banque_guichet = '01001';
            $facture->banque_compte = '78574400501';
            $facture->banque_iban = 'TG53TG16010078574400500192';

            $facture->calculerTotaux();
            $facture->save();

            DB::commit();

            return redirect()->route('factures-achats.show', $facture)
                           ->with('success', 'Facture créée avec succès. Numéro: ' . $facture->numero_facture);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->with('error', 'Erreur lors de la création de la facture: ' . $e->getMessage());
        }
    }

    public function edit(FactureAchat $factureAchat)
    {
        $factureAchat->load(['achat.fournisseur']);

        return view('factures-achats.edit', compact('factureAchat'));
    }

    public function update(Request $request, FactureAchat $factureAchat)
    {
        $validatedData = $request->validate([
            'statut' => 'required|in:Validé,En cours,Payé',
            'language' => 'nullable|in:fr,en',
            'notes' => 'nullable|string|max:1000',
            'conditions_paiement' => 'nullable|string|max:500',
            'banque_nom' => 'nullable|string|max:100',
            'banque_code' => 'nullable|string|max:20',
            'banque_swift' => 'nullable|string|max:20',
            'banque_guichet' => 'nullable|string|max:20',
            'banque_compte' => 'nullable|string|max:50',
            'banque_iban' => 'nullable|string|max:50',
        ]);

        try {
            $factureAchat->update($validatedData);

            return redirect()->route('factures-achats.show', $factureAchat)
                           ->with('success', 'Facture mise à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                           ->withInput();
        }
    }

    public function destroy(FactureAchat $factureAchat)
    {
        try {
            $numero = $factureAchat->numero_facture;
            $factureAchat->delete();

            return redirect()->route('factures-achats.index')
                           ->with('success', 'Facture ' . $numero . ' supprimée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    public function telecharger(FactureAchat $factureAchat)
    {
        // Cette méthode sera pour générer un PDF de la facture
        // Pour l'instant, on redirige vers l'affichage
        return redirect()->route('factures-achats.show', $factureAchat);
    }
}