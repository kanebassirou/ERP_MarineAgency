<?php
namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\Facture;
use App\Models\Service;
use App\Models\FactureAvoir;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;

class DevisController extends Controller
{
    // Afficher la vue avec tous les devis
    public function index(Request $request)
    {
        $devis = Devis::orderBy('created_at', 'desc')->get();

        // Récupérer les factures Pro Forma liées aux devis
        $facturesProForma = Facture::where('type', 'Pro Forma')
                                  ->with('devis')
                                  ->orderBy('created_at', 'desc')
                                  ->get();

        // Récupérer les factures d'avoir
        $avoirs = FactureAvoir::with('facture', 'user')
                             ->orderBy('created_at', 'desc')
                             ->paginate(20);

        // Récupérer les données de rapport si demandées
        $rapportController = new RapportVenteController();
        $rapportData = $rapportController->index($request);

        return view('vent-module', compact('devis', 'facturesProForma', 'avoirs', 'rapportData'));
    }

    // Afficher le formulaire de création
    public function create()
    {
    // Charger la liste des services pour le sélecteur
    $services = Service::orderBy('nom')->get();
    return view('devis.create', compact('services'));
    }

    // Ajouter un devis (traitement du formulaire)
    public function store(Request $request)
    {
        $baseRules = [
            'client'    => 'required|string|max:255',
            'montant'   => 'required|numeric',
            'devise'    => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'date'      => 'required|date',
            'statut'    => 'nullable|string|max:50',
            'particulier_entreprise' => 'required|in:particulier,entreprise,navire',
            'entreprise_site_url' => 'nullable|url|max:255',
            'entreprise_reference' => 'nullable|string|max:255',
            'entreprise_numero_tva' => 'nullable|string|max:100',
            // Champs navire
            'navire_nom' => 'nullable|string|max:255',
            'navire_imo' => 'nullable|string|max:50',
            'navire_commandant' => 'nullable|string|max:255',
            'navire_email' => 'nullable|email|max:255',
            'navire_contact' => 'nullable|string|max:50',
            'navire_agence_sc' => 'nullable|string|max:255',
            'services' => 'nullable|array',
            'services.*.service_id' => 'required_with:services|exists:services,id',
            'services.*.quantite' => 'required_with:services|numeric|min:1',
            'services.*.prix' => 'nullable|numeric|min:0',
        ];

        $validator = Validator::make($request->all(), $baseRules);

        // Si client = particulier, telephone et email requis
        $validator->sometimes(['telephone', 'email'], 'required', function ($input) {
            return isset($input->particulier_entreprise) && $input->particulier_entreprise === 'particulier';
        });

        // Si client = entreprise, infos entreprise requises
        $validator->sometimes(['entreprise_site_url', 'entreprise_reference', 'entreprise_numero_tva'], 'required', function ($input) {
            return isset($input->particulier_entreprise) && $input->particulier_entreprise === 'entreprise';
        });

        // Si client = navire, infos navire requises
        $validator->sometimes(['navire_nom','navire_imo','navire_commandant','navire_email','navire_contact','navire_agence_sc'], 'required', function ($input) {
            return isset($input->particulier_entreprise) && $input->particulier_entreprise === 'navire';
        });

        $validated = $validator->validate();

        // Nettoyer les champs non pertinents selon le type de client
        if (isset($validated['particulier_entreprise']) && $validated['particulier_entreprise'] === 'particulier') {
            // supprimer les champs entreprise
            $validated['entreprise_site_url'] = null;
            $validated['entreprise_reference'] = null;
            $validated['entreprise_numero_tva'] = null;
            // supprimer champs navire
            $validated['navire_nom'] = null;
            $validated['navire_imo'] = null;
            $validated['navire_commandant'] = null;
            $validated['navire_email'] = null;
            $validated['navire_contact'] = null;
            $validated['navire_agence_sc'] = null;
        } else {
            // supprimer les champs particulier (si non pertinents)
            $validated['telephone'] = $validated['telephone'] ?? null;
            $validated['email'] = $validated['email'] ?? null;

            if ($validated['particulier_entreprise'] === 'entreprise') {
                // supprimer champs navire
                $validated['navire_nom'] = null;
                $validated['navire_imo'] = null;
                $validated['navire_commandant'] = null;
                $validated['navire_email'] = null;
                $validated['navire_contact'] = null;
                $validated['navire_agence_sc'] = null;
            } elseif ($validated['particulier_entreprise'] === 'navire') {
                // supprimer champs entreprise
                $validated['entreprise_site_url'] = null;
                $validated['entreprise_reference'] = null;
                $validated['entreprise_numero_tva'] = null;
            }
        }

        // Générer automatiquement le numéro de devis séquentiel
        $validated['numero'] = Devis::genererNumero();

        // Créer le devis
        $devis = Devis::create($validated);

        // Attacher les services si fournis
        if ($request->filled('services')) {
            $attachData = [];
            foreach ($request->input('services') as $s) {
                $attachData[$s['service_id']] = [
                    'quantite' => Arr::get($s, 'quantite', 1),
                    'prix' => Arr::get($s, 'prix', null),
                ];
            }
            $devis->services()->sync($attachData);
        }

        // Générer automatiquement une facture Pro Forma, sauf si le statut du devis est validé
        if ($devis->statut === 'Validé') {
            try {
                $facture = Facture::creerFactureSansTVA($devis);
                $message = "Devis validé et facture sans TVA {$facture->numero_facture} créée automatiquement.";
            } catch (\Exception $e) {
                $message = "Devis ajouté, mais erreur lors de la création de la facture : " . $e->getMessage();
            }
        } else {
            try {
                $factureProForma = Facture::creerProForma($devis);
                $message = "Devis ajouté avec succès. Facture Pro Forma {$factureProForma->numero_facture} créée automatiquement.";
            } catch (\Exception $e) {
                $message = "Devis ajouté avec succès, mais erreur lors de la création de la facture Pro Forma : " . $e->getMessage();
            }
        }

        return redirect()->route('vent-module')->with('success', $message);
    }

    // Afficher un devis spécifique
    public function show($id)
    {
        $devis = Devis::findOrFail($id);
        return view('devis.show', compact('devis'));
    }

    // Afficher le formulaire d'édition
    public function edit($id)
    {
    $devis = Devis::with('services')->findOrFail($id);
    // Fournir la liste des services pour le select
    $services = Service::orderBy('produit_service')->get();
    return view('devis.edit', compact('devis', 'services'));
    }

    // Mettre à jour un devis
    public function update(Request $request, $id)
    {
        $devis = Devis::findOrFail($id);

        $baseRules = [
            'client'    => 'required|string|max:255',
            'montant'   => 'required|numeric',
            'devise'    => 'required|string|max:10',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
            'date'      => 'required|date',
            'statut'    => 'nullable|string|max:50',
            'particulier_entreprise' => 'required|in:particulier,entreprise,navire',
            'entreprise_site_url' => 'nullable|url|max:255',
            'entreprise_reference' => 'nullable|string|max:255',
            'entreprise_numero_tva' => 'nullable|string|max:100',
            // Champs navire
            'navire_nom' => 'nullable|string|max:255',
            'navire_imo' => 'nullable|string|max:50',
            'navire_commandant' => 'nullable|string|max:255',
            'navire_email' => 'nullable|email|max:255',
            'navire_contact' => 'nullable|string|max:50',
            'navire_agence_sc' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $baseRules);

        $validator->sometimes(['telephone', 'email'], 'required', function ($input) {
            return isset($input->particulier_entreprise) && $input->particulier_entreprise === 'particulier';
        });

        $validator->sometimes(['entreprise_site_url', 'entreprise_reference', 'entreprise_numero_tva'], 'required', function ($input) {
            return isset($input->particulier_entreprise) && $input->particulier_entreprise === 'entreprise';
        });

        $validator->sometimes(['navire_nom','navire_imo','navire_commandant','navire_email','navire_contact','navire_agence_sc'], 'required', function ($input) {
            return isset($input->particulier_entreprise) && $input->particulier_entreprise === 'navire';
        });

        $validated = $validator->validate();

        // Nettoyer les champs non pertinents
        if (isset($validated['particulier_entreprise']) && $validated['particulier_entreprise'] === 'particulier') {
            $validated['entreprise_site_url'] = null;
            $validated['entreprise_reference'] = null;
            $validated['entreprise_numero_tva'] = null;
            $validated['navire_nom'] = null;
            $validated['navire_imo'] = null;
            $validated['navire_commandant'] = null;
            $validated['navire_email'] = null;
            $validated['navire_contact'] = null;
            $validated['navire_agence_sc'] = null;
        } else {
            $validated['telephone'] = $validated['telephone'] ?? null;
            $validated['email'] = $validated['email'] ?? null;

            if ($validated['particulier_entreprise'] === 'entreprise') {
                $validated['navire_nom'] = null;
                $validated['navire_imo'] = null;
                $validated['navire_commandant'] = null;
                $validated['navire_email'] = null;
                $validated['navire_contact'] = null;
                $validated['navire_agence_sc'] = null;
            } elseif ($validated['particulier_entreprise'] === 'navire') {
                $validated['entreprise_site_url'] = null;
                $validated['entreprise_reference'] = null;
                $validated['entreprise_numero_tva'] = null;
            }
        }

        $originalStatus = $devis->statut;

        $devis->update($validated);

        // Si le statut du devis est changé à "Validé"
        if ($validated['statut'] === 'Validé' && $originalStatus !== 'Validé') {
            // Si une facture Pro Forma existe déjà pour ce devis, la supprimer
            $proFormaExistante = Facture::where('devis_id', $devis->id)
                                      ->where('type', Facture::TYPE_PRO_FORMA)
                                      ->first();
            if ($proFormaExistante) {
                $proFormaExistante->delete();
            }

            // Créer une facture sans TVA
            try {
                $facture = Facture::creerFactureSansTVA($devis);
                return redirect()->route('vent-module')->with('success', "Devis mis à jour et facture sans TVA {$facture->numero_facture} créée avec succès.");
            } catch (\Exception $e) {
                return redirect()->route('vent-module')->with('error', "Devis mis à jour, mais erreur lors de la création de la facture : " . $e->getMessage());
            }
        }
        // Si le statut est changé à autre chose que "Validé" et qu'il n'y a pas déjà une facture Pro Forma
        elseif ($validated['statut'] !== 'Validé' && $originalStatus !== $validated['statut']) {
            // Vérifier si une facture Pro Forma existe déjà
            $proFormaExistante = Facture::where('devis_id', $devis->id)
                                      ->where('type', Facture::TYPE_PRO_FORMA)
                                      ->first();

            if (!$proFormaExistante) {
                try {
                    $factureProForma = Facture::creerProForma($devis);
                    return redirect()->route('vent-module')->with('success', "Devis mis à jour et facture Pro Forma {$factureProForma->numero_facture} créée automatiquement.");
                } catch (\Exception $e) {
                    return redirect()->route('vent-module')->with('error', "Devis mis à jour, mais erreur lors de la création de la facture Pro Forma : " . $e->getMessage());
                }
            }
        }

        return redirect()->route('vent-module')->with('success', 'Devis mis à jour avec succès');
    }

    // Supprimer un devis
    public function destroy($id)
    {
        $devis = Devis::findOrFail($id);
            $devis->delete();
        return redirect()->route('vent-module')->with('success', 'Devis supprimé avec succès');
    }

    // Facturer un devis
    public function facturer($id)
    {
        $devis = Devis::with('services')->findOrFail($id);

        // Mettre à jour le statut du devis
        $devis->update(['statut' => 'Validé']);

        // Générer un numéro de facture
        $numeroFacture = 'FACT' . date('YmdHis') . rand(100, 999);
        $dateFacture = date('d/m/Y');

        // Retourner la vue de facture
        return view('devis.facture', compact('devis', 'numeroFacture', 'dateFacture'));
    }




}
