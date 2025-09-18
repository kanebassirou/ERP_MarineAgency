<?php

namespace App\Http\Controllers;

use App\Models\Achat;
use App\Models\Fournisseur;
use App\Models\ServiceAchat;
use App\Models\Facture;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AchatController extends Controller
{
    public function index()
    {
        $achats = Achat::with(['fournisseur', 'servicesAchat'])
                      ->latest()
                      ->paginate(15);
        $services = ServiceAchat::latest()->take(10)->get();
        return view('achats.index', compact('achats', 'services'));
    }

    public function module()
    {
        $achats = Achat::with(['fournisseur', 'servicesAchat', 'facture'])
                      ->latest()
                      ->get();

        // Récupérer les factures d'achat pour l'onglet facturation
        $factures = Facture::with(['achat', 'fournisseur'])
                          ->whereNotNull('achat_id')
                          ->latest()
                          ->get();

        $servicesAchat = ServiceAchat::latest()
                                   ->take(10)
                                   ->get();

        $stats = [
            'total_achats' => $achats->count(),
            'achats_en_attente' => $achats->where('statut', 'En attente')->count(),
            'achats_valides' => $achats->where('statut', 'Validé')->count(),
            'montant_total' => $achats->sum(fn($a) => $a->getMontantTotal()),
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

        DB::beginTransaction();
        
        try {
            // Créer l'achat
            $achat = Achat::create([
                'fournisseur_id' => $validatedData['fournisseur_id'],
                'statut' => $validatedData['statut'],
                'date_validite' => $validatedData['date_validite'],
            ]);

            // Attacher les services avec calculs corrects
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

            // Si l'achat est créé avec le statut "Validé", créer la facture automatiquement
            if ($validatedData['statut'] === 'Validé') {
                $facture = $this->creerFactureAutomatique($achat);
                
                // Comptabilité
                try {
                    app(\App\Services\AccountingService::class)->enregistrerAchat($achat);
                } catch (\Throwable $e) {
                    Log::warning('Écriture comptable achat échouée: ' . $e->getMessage());
                }
                
                DB::commit();
                
                // Rediriger directement vers la facture
                return redirect()
                    ->route('factures.show', $facture->id)
                    ->with('success', 'Achat créé avec succès et facture générée. Vous êtes maintenant sur la facture associée.');
            }

            DB::commit();

            return redirect()
                ->route('achats.module')
                ->with('success', 'Achat créé avec succès. Numéro: ' . $achat->numero);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création achat: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de l\'achat: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Achat $achat)
    {
        $achat->load(['fournisseur', 'servicesAchat', 'facture']);
        
        // Si l'achat est validé et a une facture, rediriger vers la facture
        if ($achat->statut === 'Validé' && $achat->facture) {
            return redirect()
                ->route('factures.show', $achat->facture->id)
                ->with('info', 'Achat validé - redirection vers la facture associée.');
        }
        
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

        DB::beginTransaction();

        try {
            $ancienStatut = $achat->statut;
            $nouveauStatut = $validatedData['statut'];

            // Mettre à jour l'achat
            $achat->update([
                'fournisseur_id' => $validatedData['fournisseur_id'],
                'statut' => $nouveauStatut,
                'date_validite' => $validatedData['date_validite'],
            ]);

            // Synchroniser les services avec calculs corrects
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

            // Si passage à "Validé", créer facture et rediriger
            if ($ancienStatut !== 'Validé' && $nouveauStatut === 'Validé') {
                $facture = $this->creerFactureAutomatique($achat);
                
                // Comptabilité
                try {
                    app(\App\Services\AccountingService::class)->enregistrerAchat($achat);
                } catch (\Throwable $e) {
                    Log::warning('Écriture comptable (update) achat échouée: ' . $e->getMessage());
                }

                DB::commit();

                return redirect()
                    ->route('factures.show', $facture->id)
                    ->with('success', 'Achat validé avec succès et facture générée. Vous êtes maintenant sur la facture associée.');
            }

            // Si déjà validé, rediriger vers la facture existante
            if ($nouveauStatut === 'Validé' && $achat->facture) {
                DB::commit();
                return redirect()
                    ->route('factures.show', $achat->facture->id)
                    ->with('success', 'Achat mis à jour. Redirection vers la facture associée.');
            }

            DB::commit();

            return redirect()
                ->route('achats.module')
                ->with('success', 'Achat mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour achat: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Créer automatiquement une facture depuis un achat validé
     */
   private function creerFactureAutomatique(Achat $achat)
    {
        try {
            // Vérifier qu'une facture n'existe pas déjà
            if ($achat->facture) {
                Log::info("Facture déjà existante pour l'achat {$achat->numero}");
                return $achat->facture;
            }

            Log::info("Création automatique de facture pour l'achat {$achat->numero}");

            // Charger les relations nécessaires
            $achat->load(['fournisseur', 'servicesAchat']);

            // Calculer les totaux
            $montantHT = 0;
            $montantTVA = 0;
            $montantTTC = 0;

            foreach ($achat->servicesAchat as $service) {
                $montantHT += $service->pivot->total_ht ?? 0;
                $montantTVA += $service->pivot->tva ?? 0;
                $montantTTC += $service->pivot->total_ttc ?? 0;
            }

            // Créer la facture avec les bonnes données
            $facture = Facture::create([
                'achat_id' => $achat->id,
                'fournisseur_id' => $achat->fournisseur_id,
                'client' => $achat->fournisseur->nom,
                'type' => $montantTVA > 0 ? Facture::TYPE_AVEC_TVA : Facture::TYPE_SANS_TVA,
                'date_facture' => now(),
                'date_echeance' => now()->addDays(30),
                'due_date' => now()->addDays(30),
                'montant_ht' => $montantHT,
                'tva_taux' => $montantHT > 0 ? ($montantTVA / $montantHT) * 100 : 0,
                'tva_montant' => $montantTVA,
                'montant_ttc' => $montantTTC,
                'montant_paye' => 0,
                'solde_restant' => $montantTTC,
                'statut_facture' => Facture::STATUT_BROUILLON,
                'statut_paiement' => 'En attente',
                'description' => 'Facture générée automatiquement depuis l\'achat ' . $achat->numero,
                'notes' => 'Facture créée automatiquement le ' . now()->format('d/m/Y à H:i'),
            ]);

            Log::info("Facture {$facture->numero_facture} créée avec succès pour l'achat {$achat->numero}");
            
            return $facture;

        } catch (\Exception $e) {
            Log::error("Erreur création facture automatique pour achat {$achat->numero}: " . $e->getMessage());
            throw $e;
        }
    }


    public function destroy(Achat $achat)
    {
        try {
            $numero = $achat->numero;
            
            // Supprimer la facture liée si elle existe
            if ($achat->facture) {
                $achat->facture->delete();
            }
            
            $achat->delete();

            return redirect()
                ->route('achats.module')
                ->with('success', 'Achat ' . $numero . ' supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()
                ->route('achats.module')
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
      public function creerFacture(Achat $achat)
    {
        if ($achat->statut !== 'Validé') {
            return redirect()->back()
                ->with('error', 'Seuls les achats validés peuvent être facturés.');
        }

        if ($achat->facture) {
            return redirect()->route('factures.show', $achat->facture->id)
                ->with('info', 'Une facture existe déjà pour cet achat.');
        }

        try {
            DB::beginTransaction();
            
            $facture = $this->creerFactureAutomatique($achat);
            
            DB::commit();

            return redirect()->route('factures.show', $facture->id)
                ->with('success', 'Facture créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur création facture manuelle: " . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la facture: ' . $e->getMessage());
        }
    }
     public function voirFacture(Achat $achat)
    {
        try {
            // Vérifier le statut de l'achat
            if ($achat->statut !== 'Validé') {
                return redirect()->back()
                    ->with('error', 'Seuls les achats validés ont une facture.');
            }

            // Charger la relation facture pour être sûr
            $achat->load('facture');

            // Si pas de facture mais achat validé, la créer automatiquement
            if (!$achat->facture) {
                Log::info("Création automatique de facture pour achat {$achat->id} depuis voirFacture");
                
                DB::beginTransaction();
                
                try {
                    $facture = $this->creerFactureAutomatique($achat);
                    DB::commit();
                    
                    // Vérifier que la facture a bien été créée
                    if (!$facture) {
                        throw new \Exception("Échec de la création de la facture");
                    }
                    
                    Log::info("Facture {$facture->id} créée avec succès pour achat {$achat->id}");
                    
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error("Erreur création facture pour achat {$achat->id}: " . $e->getMessage());
                    return redirect()->back()
                        ->with('error', 'Erreur lors de la génération de la facture: ' . $e->getMessage());
                }
            }

            // Recharger l'achat avec la facture mise à jour
            $achat = $achat->fresh(['facture']);
            
            // Vérification finale que la facture existe
            if (!$achat->facture) {
                Log::error("Facture toujours manquante après création pour achat {$achat->id}");
                return redirect()->back()
                    ->with('error', 'Impossible de générer la facture. Veuillez réessayer.');
            }

            // Rediriger vers la facture avec l'ID correct
            return redirect()->route('factures.show', $achat->facture->id)
                ->with('success', 'Facture de l\'achat ' . $achat->numero . ' - N° ' . $achat->facture->numero_facture);

        } catch (\Exception $e) {
            Log::error("Erreur dans voirFacture pour achat {$achat->id}: " . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'accès à la facture: ' . $e->getMessage());
        }
    }
}