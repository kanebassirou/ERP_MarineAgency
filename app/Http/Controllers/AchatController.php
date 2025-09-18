<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\Fournisseur;
use App\Models\ServiceAchat;
use App\Models\FactureAchat;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AchatController extends Controller
{
    public function index()
    {
        $achats = Achat::with(['fournisseur', 'servicesAchat', 'factureAchat'])
                      ->latest()
                      ->paginate(15);
        $services = ServiceAchat::latest()->take(10)->get();
        return view('achats.index', compact('achats', 'services'));
    }

    public function module()
{
    // Récupérer tous les achats avec leurs relations
    $achats = Achat::with(['fournisseur', 'servicesAchat', 'factureAchat'])
                  ->latest()
                  ->get();

    // Récupérer TOUS les services d'achat (pas seulement 10)
    $servicesAchat = ServiceAchat::latest()->get();

    // Récupérer les factures d'achat pour l'onglet facturation
    $factures = FactureAchat::with(['achat.fournisseur'])
                           ->latest('date_facture')
                           ->take(20)
                           ->get();

    // Statistiques
    $stats = [
        'total_achats' => $achats->count(),
        'achats_en_attente' => $achats->where('statut', 'En attente')->count(),
        'achats_valides' => $achats->where('statut', 'Validé')->count(),
        'montant_total' => $achats->sum(function($achat) {
            return $achat->getMontantTotal();
        }),
    ];

    return view('achats.module', compact('achats', 'servicesAchat', 'stats', 'factures'));
}

    public function create()
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $servicesAchat = ServiceAchat::orderBy('produit_service')->get();

        return view('achats.create', compact('fournisseurs', 'servicesAchat'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'statut' => 'required|in:En attente,Validé,Annulé',
            'date_validite' => 'required|date|after:today',
            'services_achat_ids' => 'required|array|min:1',
            'services_achat_ids.*' => 'required|exists:services_achat,id',
        ]);

        // Créer l'achat
        $achat = Achat::create([
            'fournisseur_id' => $validatedData['fournisseur_id'],
            'statut' => $validatedData['statut'],
            'date_validite' => $validatedData['date_validite'],
        ]);

        // Attacher les services
        foreach ($request->services_achat_ids as $serviceId) {
            $service = ServiceAchat::find($serviceId);
            
            $quantite = $service->quantite;
            $prixUnitaire = $service->prix_unitaire;
            
            $totalHT = $quantite * $prixUnitaire;
            $tva = $totalHT * ($service->tva / 100);
            $totalTTC = $totalHT + $tva;

            $achat->servicesAchat()->attach($serviceId, [
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'total_ht' => $totalHT,
                'tva' => $tva,
                'total_ttc' => $totalTTC,
            ]);
        }

        return redirect()
            ->route('achats.module')
            ->with('success', 'Achat créé avec succès. Numéro: ' . $achat->numero);
    }

    public function show(Achat $achat)
    {
        $achat->load(['fournisseur', 'servicesAchat', 'factureAchat']);

        return view('achats.show', compact('achat'));
    }

    public function edit(Achat $achat)
    {
        $fournisseurs = Fournisseur::orderBy('nom')->get();
        $servicesAchat = ServiceAchat::orderBy('produit_service')->get();

        return view('achats.edit', compact('achat', 'fournisseurs', 'servicesAchat'));
    }

    public function update(Request $request, Achat $achat)
    {
        $validatedData = $request->validate([
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'statut' => 'required|in:En attente,Validé,Annulé',
            'date_validite' => 'required|date',
            'services_achat_ids' => 'required|array|min:1',
            'services_achat_ids.*' => 'required|exists:services_achat,id',
        ]);

        // Mettre à jour l'achat
        $achat->update([
            'fournisseur_id' => $validatedData['fournisseur_id'],
            'statut' => $validatedData['statut'],
            'date_validite' => $validatedData['date_validite'],
        ]);

        // Synchroniser les services
        $pivotData = [];
        foreach ($request->services_achat_ids as $serviceId) {
            $service = ServiceAchat::find($serviceId);
            $quantite = $service->quantite;
            $prixUnitaire = $service->prix_unitaire;
            
            $totalHT = $quantite * $prixUnitaire;
            $tva = $totalHT * ($service->tva / 100);
            $totalTTC = $totalHT + $tva;

            $pivotData[$serviceId] = [
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'total_ht' => $totalHT,
                'tva' => $tva,
                'total_ttc' => $totalTTC,
            ];
        }

        $achat->servicesAchat()->sync($pivotData);

        return redirect()
            ->route('achats.module')
            ->with('success', 'Achat mis à jour avec succès.');
    }

    public function destroy(Achat $achat)
    {
        $numero = $achat->numero;
        $achat->delete();

        return redirect()
            ->route('achats.module')
            ->with('success', 'Achat ' . $numero . ' supprimé avec succès.');
    }
}