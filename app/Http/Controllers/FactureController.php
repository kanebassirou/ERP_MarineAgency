<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Achat;
use App\Models\Fournisseur;
use App\Models\Devis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FactureController extends Controller
{
    /**
     * Afficher la liste des factures
     */
    public function index()
    {
        $factures = Facture::with(['achat', 'fournisseur', 'devis'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistiques pour le tableau de bord
        $stats = [
            'total' => Facture::count(),
            'brouillons' => Facture::where('statut_facture', 'Brouillon')->count(),
            'envoyees' => Facture::where('statut_facture', 'Envoyée')->count(),
            'payees' => Facture::where('statut_facture', 'Payée')->count(),
            'en_retard' => Facture::where('statut_facture', 'En retard')->count(),
            'pro_forma' => Facture::where('type', 'Pro Forma')->count(),
            'avec_tva' => Facture::where('type', 'Avec TVA')->count(),
            'sans_tva' => Facture::where('type', 'Sans TVA')->count(),
        ];

        return view('factures.index', compact('factures', 'stats'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        // Factures depuis achats (existant)
        $achats = Achat::where('statut', 'Validé')
            ->whereDoesntHave('facture')
            ->with('fournisseur')
            ->get();

        // Factures depuis devis (nouveau)
        $devis = Devis::where('statut', 'accepte')
            ->whereNull('facture_id')
            ->get();

        return view('factures.create', compact('achats', 'devis'));
    }

    /**
     * Créer automatiquement une facture depuis un devis
     */
    public function creerDepuisDevis(Devis $devis)
    {
        try {
            // Vérifier si le devis peut être facturé
            if (!$devis->peutEtreFacture()) {
                return redirect()->back()
                    ->with('error', 'Ce devis ne peut pas être facturé (statut invalide ou déjà facturé).');
            }

            // Créer la facture automatiquement
            $facture = Facture::creerDepuisDevis($devis);

            return redirect()->route('factures.show', $facture)
                ->with('success', "Facture {$facture->numero_facture} créée avec succès depuis le devis {$devis->numero}.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la facture : ' . $e->getMessage());
        }
    }

    /**
     * Créer une facture pro forma depuis un devis
     */
    public function creerProForma(Devis $devis)
    {
        try {
            $facture = Facture::creerProForma($devis);

            return redirect()->route('factures.show', $facture)
                ->with('success', "Facture Pro Forma {$facture->numero_facture} créée avec succès.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la facture pro forma : ' . $e->getMessage());
        }
    }

    /**
     * Enregistrer une nouvelle facture
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), Facture::rules());

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Récupérer l'achat pour les informations
            $achat = Achat::findOrFail($request->achat_id);

            // Créer la facture
            $facture = Facture::create([
                'achat_id' => $request->achat_id,
                'fournisseur_id' => $achat->fournisseur_id,
                'date_facture' => $request->date_facture,
                'date_echeance' => $request->date_echeance,
                'montant_ht' => $request->montant_ht,
                'tva' => $request->tva,
                'montant_ttc' => $request->montant_ttc,
                'statut_paiement' => $request->statut_paiement,
                'notes' => $request->notes,
            ]);

            // Calculer automatiquement le montant TTC si pas fourni
            if (!$request->montant_ttc) {
                $facture->calculerTTC();
                $facture->save();
            }

            DB::commit();

            return redirect()->route('factures.index')
                ->with('success', 'Facture créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de la création de la facture.'])
                ->withInput();
        }
    }

    /**
     * Afficher une facture
     */
    public function show(Facture $facture)
    {
        $facture->load(['achat', 'fournisseur']);
        return view('factures.show', compact('facture'));
    }

    /**
     * Afficher le formulaire de modification
     */
    public function edit(Facture $facture)
    {
        // Seules les factures en brouillon peuvent être modifiées
        if ($facture->statut_facture !== 'Brouillon' && $facture->statut_paiement !== 'En attente') {
            return redirect()->route('factures.show', $facture)
                ->with('warning', 'Seules les factures en brouillon peuvent être modifiées.');
        }

        return view('factures.edit', compact('facture'));
    }

    /**
     * Mettre à jour une facture
     */
    public function update(Request $request, Facture $facture)
    {
        // Seules les factures en brouillon peuvent être modifiées
        if ($facture->statut_facture !== 'Brouillon' && $facture->statut_paiement !== 'En attente') {
            return redirect()->back()
                ->with('error', 'Seules les factures en brouillon peuvent être modifiées.');
        }

        $request->validate([
            'client' => 'required|string|max:255',
            'type' => 'required|in:Pro Forma,Avec TVA,Sans TVA,Standard',
            'date_facture' => 'required|date',
            'date_echeance' => 'required|date|after:date_facture',
            'montant_ht' => 'required|numeric|min:0',
            'tva_taux' => 'nullable|numeric|min:0|max:100',
            'description' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            // Calculer les montants
            $montantHT = $request->montant_ht;
            $tvaTaux = $request->tva_taux ?? 0;
            $tvaMontant = $montantHT * ($tvaTaux / 100);
            $montantTTC = $montantHT + $tvaMontant;

            // Préparer les données de mise à jour
            $updateData = [
                'client' => $request->client,
                'type' => $request->type,
                'date_facture' => $request->date_facture,
                'date_echeance' => $request->date_echeance,
                'montant_ht' => $montantHT,
                'tva' => $tvaTaux, // Champ existant
                'montant_ttc' => $montantTTC,
                'description' => $request->description,
                'notes' => $request->notes,
            ];

            // Ajouter les nouveaux champs seulement s'ils existent dans la table
            try {
                if (Schema::hasColumn('factures', 'tva_taux')) {
                    $updateData['tva_taux'] = $tvaTaux;
                }
                if (Schema::hasColumn('factures', 'tva_montant')) {
                    $updateData['tva_montant'] = $tvaMontant;
                }
            } catch (\Exception $e) {
                // Ignorer les erreurs de vérification de colonnes
            }

            // Mettre à jour la facture
            $facture->update($updateData);

            DB::commit();

            return redirect()->route('factures.show', $facture)
                ->with('success', 'Facture mise à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de la mise à jour de la facture : ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Supprimer une facture
     */
    public function destroy(Facture $facture)
    {
        try {
            $numeroFacture = $facture->numero_facture;
            $typeFacture = $facture->type;

            $facture->delete();

            $message = "Facture {$typeFacture} {$numeroFacture} supprimée avec succès.";

            // Redirection selon le type de facture
            if ($facture->isProForma()) {
                return redirect()->route('vent-module')
                    ->with('success', $message);
            } else {
                return redirect()->route('factures.index')
                    ->with('success', $message);
            }

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la facture : ' . $e->getMessage());
        }
    }

    /**
     * Marquer une facture comme payée
     */
    public function marquerPayee(Facture $facture)
    {
        $facture->update(['statut_paiement' => 'Payé']);

        return redirect()->back()
            ->with('success', 'Facture marquée comme payée.');
    }

    /**
     * Marquer une facture comme en retard
     */
    public function marquerEnRetard(Facture $facture)
    {
        $facture->update(['statut_paiement' => 'En retard']);

        return redirect()->back()
            ->with('success', 'Facture marquée comme en retard.');
    }

    /**
     * Télécharger une facture (PDF)
     */
    public function telecharger(Facture $facture)
    {
        // Charger les relations nécessaires
        $facture->load(['achat', 'fournisseur', 'devis']);

        // Retourner la vue PDF formatée pour impression
        return view('factures.pdf', compact('facture'));
    }

    /**
     * Changer le statut d'une facture avec validation des transitions
     */
    public function changerStatut(Request $request, Facture $facture)
    {
        $request->validate([
            'statut' => 'required|string|max:50',
            'commentaire' => 'nullable|string|max:500'
        ]);

        // Statuts valides
        $statutsValides = ['Brouillon', 'Envoyée', 'Payée', 'Partiellement payée', 'En retard', 'Annulée'];

        if (!in_array($request->statut, $statutsValides)) {
            return redirect()->back()
                ->withErrors(['error' => 'Statut non valide.']);
        }

        try {
            // Essayer d'abord avec la validation stricte
            $success = $facture->updateStatus(
                $request->statut,
                $request->commentaire,
                auth()->id()
            );

            $message = "Statut changé vers '{$request->statut}' avec succès.";

            return redirect()->back()
                ->with('success', $message);

        } catch (\InvalidArgumentException $e) {
            // En cas d'échec de la validation stricte, utiliser le mode fallback
            try {
                $ancienStatut = $facture->statut_facture ?? 'Brouillon';

                // Mise à jour directe en mode fallback
                $facture->update([
                    'statut_facture' => $request->statut,
                    'statut_version' => ($facture->statut_version ?? 0) + 1,
                ]);

                // Enregistrer dans l'historique
                \App\Models\FactureStatusHistory::enregistrer(
                    $facture,
                    $ancienStatut,
                    $request->statut,
                    auth()->id(),
                    $request->commentaire ?? "Changement de statut (mode libre): {$ancienStatut} → {$request->statut}"
                );

                $message = "Statut changé vers '{$request->statut}' avec succès (mode libre).";

                return redirect()->back()
                    ->with('success', $message);

            } catch (\Exception $fallbackException) {
                return redirect()->back()
                    ->withErrors(['error' => 'Erreur lors du changement de statut : ' . $fallbackException->getMessage()]);
            }

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors du changement de statut : ' . $e->getMessage()]);
        }
    }

    /**
     * Enregistrer un paiement
     */
    public function enregistrerPaiement(Request $request, Facture $facture)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0.01',
            'methode_paiement' => 'required|string|max:100',
            'commentaire' => 'nullable|string|max:500'
        ]);

        try {
            $success = $facture->recordPayment(
                $request->montant,
                $request->methode_paiement,
                $request->commentaire,
                auth()->id()
            );

            $message = "Paiement de " . number_format($request->montant, 2) . " € enregistré avec succès.";

            return redirect()->back()
                ->with('success', $message);

        } catch (\InvalidArgumentException $e) {
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Erreur lors de l\'enregistrement du paiement : ' . $e->getMessage()]);
        }
    }

    /**
     * Afficher l'historique des statuts d'une facture
     */
    public function historique(Facture $facture)
    {
        $historique = $facture->getHistoriqueStatuts();

        return view('factures.historique', compact('facture', 'historique'));
    }

    /**
     * Obtenir les statuts possibles pour une facture (API)
     */
    public function getStatutsPossibles(Facture $facture)
    {
        return response()->json([
            'statut_actuel' => $facture->statut_facture,
            'statuts_possibles' => $facture->getStatutsPossibles(),
            'tous_les_statuts' => Facture::getTousLesStatuts()
        ]);
    }

    /**
     * Marquer automatiquement les factures en retard
     */
    public function marquerFacturesEnRetard()
    {
        $facturesMarquees = 0;
        $erreurs = [];

        $facturesEnRetard = Facture::where(function($query) {
                $query->where('due_date', '<', now()->toDateString())
                      ->orWhere(function($subQuery) {
                          $subQuery->whereNull('due_date')
                                   ->where('date_echeance', '<', now()->toDateString());
                      });
            })
            ->whereIn('statut_facture', [Facture::STATUT_ENVOYEE, Facture::STATUT_PARTIELLEMENT_PAYEE])
            ->get();

        foreach ($facturesEnRetard as $facture) {
            try {
                if ($facture->verifierEtMarquerRetard(auth()->id())) {
                    $facturesMarquees++;
                }
            } catch (\Exception $e) {
                $erreurs[] = "Facture {$facture->numero_facture}: " . $e->getMessage();
            }
        }

        $message = "{$facturesMarquees} facture(s) marquée(s) en retard.";

        if (!empty($erreurs)) {
            $message .= " Erreurs: " . implode(', ', $erreurs);
        }

        return redirect()->back()
            ->with('success', $message);
    }

    /**
     * Afficher les factures par type
     */
    public function parType(string $type)
    {
        $typesValides = ['pro_forma', 'avec_tva', 'sans_tva'];

        if (!in_array($type, $typesValides)) {
            return redirect()->route('factures.index')
                ->with('error', 'Type de facture invalide.');
        }

        // Convertir le type URL en type base de données
        $typeDB = match($type) {
            'pro_forma' => 'Pro Forma',
            'avec_tva' => 'Avec TVA',
            'sans_tva' => 'Sans TVA',
        };

        $factures = Facture::where('type', $typeDB)
                           ->with(['achat', 'fournisseur', 'devis'])
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);

        $titre = match($type) {
            'pro_forma' => 'Factures Pro Forma',
            'avec_tva' => 'Factures avec TVA',
            'sans_tva' => 'Factures sans TVA',
        };

        return view('factures.par-type', compact('factures', 'type', 'titre'));
    }

    /**
     * Envoyer une facture par email (simulation)
     */
    public function envoyerEmail(Request $request, Facture $facture)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Simulation d'envoi d'email
        $facture->update(['statut_facture' => 'Envoyée']);

        return redirect()->back()
            ->with('success', "Facture envoyée à {$request->email} (simulation).");
    }
}
