<?php

namespace App\Http\Controllers;

use App\Models\Tache;
use App\Models\User; // CHANGÉ : Employee -> User
use App\Models\NotificationTache;
use App\Mail\TacheAssignee;
use App\Mail\TacheTerminee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $filtre = $request->get('filtre');
    
    // Si on filtre sur les terminées
    if ($filtre === 'terminees') {
        $tachesQuery = Tache::where('statut', 'terminee')
            ->where('date_completion', '>=', now()->subDays(7));
    } else {
        $tachesQuery = Tache::query();
    }
        try {
            // CHANGÉ : Récupérer les users actifs au lieu des employés
            // $employes = User::where('statut', true)->get();
            // OU si vous n'avez pas de colonne statut dans users :
            $employes = User::all();
            
            $taches = [
                'en_attente' => Tache::with(['employe', 'assigneur'])
                                     ->where('statut', 'en_attente')
                                     ->orderBy('created_at', 'desc')
                                     ->get(),
                'en_cours' => Tache::with(['employe', 'assigneur'])
                                  ->where('statut', 'en_cours')
                                  ->orderBy('created_at', 'desc')
                                  ->get(),
                'terminee' => Tache::with(['employe', 'assigneur'])
                                  ->where('statut', 'terminee')
                                  ->orderBy('created_at', 'desc')
                                  ->get(),
            ];

            $stats = [
                'total' => Tache::count(),
                'en_attente' => Tache::where('statut', 'en_attente')->count(),
                'en_cours' => Tache::where('statut', 'en_cours')->count(),
                'terminee' => Tache::where('statut', 'terminee')->count(),
            ];

            return view('agenda.index', compact('taches', 'employes', 'stats'));
        } catch (\Exception $e) {
            Log::error('Erreur chargement page agenda: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du chargement de la page agenda');
        }
    }

    public function store(Request $request)
    {
        Log::info('=== CRÉATION TÂCHE AVEC EMAIL ===');
        Log::info('User ID: ' . Auth::id());
        Log::info('Données:', $request->all());
        
        try {
            $request->validate([
                'titre' => 'required|string|max:255',
                'description' => 'nullable|string|max:2000',
                'employe_id' => 'required|exists:users,id', // CHANGÉ : employees -> users
                'priorite' => 'required|in:basse,normale,haute,urgente',
                'date_echeance' => 'nullable|date',
            ]);

            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous devez être connecté'
                ], 401);
            }

            DB::beginTransaction();

            $userId = Auth::id();
            
            // Créer la tâche
            $tache = Tache::create([
                'titre' => $request->titre,
                'description' => $request->description,
                'employe_id' => $request->employe_id,
                'assigneur_id' => $userId,
                'priorite' => $request->priorite,
                'date_echeance' => $request->date_echeance,
                'date_assignation' => now(),
                'statut' => 'en_attente'
            ]);

            Log::info('Tâche créée avec ID: ' . $tache->id);

            // Charger les relations
            $tache->load(['employe', 'assigneur']);

            // Créer la NotificationTache
            NotificationTache::create([
                'type' => 'tache_assignee',
                'titre' => 'Nouvelle tâche assignée',
                'message' => "Une nouvelle tâche '{$tache->titre}' vous a été assignée par {$tache->assigneur->name}.",
                'destinataire_id' => $tache->employe_id,
                'tache_id' => $tache->id
            ]);

            Log::info('NotificationTache créée');

            // ENVOI EMAIL IMMÉDIAT (sans queue)
            $this->envoyerEmailTacheAssignee($tache);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tâche créée avec succès. Email envoyé à l\'utilisateur.',
                'tache' => $tache
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création tâche: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateStatut(Request $request, Tache $tache)
    {
        Log::info('=== MISE À JOUR STATUT ===');
        Log::info('Tâche ' . $tache->id . ' vers statut: ' . $request->statut);
        
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,terminee'
        ]);

        try {
            DB::beginTransaction();

            $ancienStatut = $tache->statut;
            $nouveauStatut = $request->statut;

            $updates = ['statut' => $nouveauStatut];

            if ($nouveauStatut === 'en_cours' && $ancienStatut === 'en_attente') {
                $updates['date_demarrage'] = now();
            } elseif ($nouveauStatut === 'terminee' && $ancienStatut !== 'terminee') {
                $updates['date_completion'] = now();
            }

            $tache->update($updates);
            Log::info('Statut mis à jour');

            // ENVOI EMAIL SI TÂCHE TERMINÉE
            if ($nouveauStatut === 'terminee' && $ancienStatut !== 'terminee') {
                $this->envoyerEmailTacheTerminee($tache);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Statut mis à jour avec succès',
                'tache' => $tache->fresh(['employe', 'assigneur'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour statut: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ENVOI EMAIL TÂCHE ASSIGNÉE (à l'utilisateur)
     */
    private function envoyerEmailTacheAssignee(Tache $tache)
    {
        try {
            Log::info('=== ENVOI EMAIL TÂCHE ASSIGNÉE ===');
            
            if (!$tache->employe || !$tache->employe->email) {
                Log::warning('Pas d\'email pour l\'utilisateur ID: ' . $tache->employe_id);
                return;
            }

            $emailEmploye = $tache->employe->email;
            Log::info('Envoi à l\'utilisateur: ' . $emailEmploye);

            // ENVOI IMMÉDIAT (pas de queue)
            Mail::to($emailEmploye)->send(new TacheAssignee($tache));
            
            Log::info('✅ Email d\'assignation envoyé avec succès à: ' . $emailEmploye);

        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email assignation: ' . $e->getMessage());
            Log::error('Stack: ' . $e->getTraceAsString());
        }
    }

    /**
     * ENVOI EMAIL TÂCHE TERMINÉE (au user assigneur)
     */
    private function envoyerEmailTacheTerminee(Tache $tache)
    {
        try {
            Log::info('=== ENVOI EMAIL TÂCHE TERMINÉE ===');
            
            $tache->load(['employe', 'assigneur']);
            
            if (!$tache->assigneur || !$tache->assigneur->email) {
                Log::warning('Pas d\'email pour l\'assigneur (user) ID: ' . $tache->assigneur_id);
                return;
            }

            $emailAssigneur = $tache->assigneur->email;
            Log::info('Envoi au user assigneur: ' . $emailAssigneur);
            Log::info('Tâche terminée par: ' . $tache->employe->name); // CHANGÉ : name au lieu de prenom/nom

            // Créer NotificationTache
            NotificationTache::create([
                'type' => 'tache_terminee',
                'titre' => 'Tâche terminée',
                'message' => "La tâche '{$tache->titre}' a été terminée par {$tache->employe->name}.", // CHANGÉ : name
                'destinataire_id' => $tache->employe_id,
                'tache_id' => $tache->id
            ]);

            // ENVOI IMMÉDIAT (pas de queue)
            Mail::to($emailAssigneur)->send(new TacheTerminee($tache));
            
            Log::info('✅ Email de tâche terminée envoyé avec succès à: ' . $emailAssigneur);

        } catch (\Exception $e) {
            Log::error('❌ Erreur envoi email tâche terminée: ' . $e->getMessage());
            Log::error('Stack: ' . $e->getTraceAsString());
        }
    }

    public function show(Tache $tache)
    {
        $tache->load(['employe', 'assigneur']);
        return response()->json($tache);
    }

    public function destroy(Tache $tache)
    {
        try {
            if (Auth::id() !== $tache->assigneur_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non autorisé'
                ], 403);
            }
            
            NotificationTache::where('tache_id', $tache->id)->delete();
            $tache->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Tâche supprimée avec succès'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * MÉTHODES DE TEST
     */
    public function testEmailAssignation()
    {
        try {
            $tache = Tache::with(['employe', 'assigneur'])->first();
            if (!$tache) {
                return response()->json(['error' => 'Aucune tâche trouvée']);
            }

            $this->envoyerEmailTacheAssignee($tache);
            
            return response()->json([
                'success' => true,
                'message' => 'Email test d\'assignation envoyé'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function testEmailTerminee()
    {
        try {
            $tache = Tache::with(['employe', 'assigneur'])->first();
            if (!$tache) {
                return response()->json(['error' => 'Aucune tâche trouvée']);
            }

            $this->envoyerEmailTacheTerminee($tache);
            
            return response()->json([
                'success' => true,
                'message' => 'Email test de tâche terminée envoyé'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }
}