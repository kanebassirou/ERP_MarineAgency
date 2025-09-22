<?php

namespace App\Services;

use App\Models\NotificationNoteFrais;
use App\Models\NoteFrais;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Créer une notification pour une note de frais
     */
    public function creerNotification($noteFrais, $type, $titre, $message, $envoyerEmail = true)
    {
        $utilisateursANotifier = $this->obtenirUtilisateursANotifier($noteFrais, $type);

        foreach ($utilisateursANotifier as $utilisateur) {
            // Créer la notification en base
            $notification = NotificationNoteFrais::create([
                'note_frais_id' => $noteFrais->id,
                'utilisateur_id' => $utilisateur->id,
                'type' => $type,
                'titre' => $titre,
                'message' => $message
            ]);

            // Envoyer l'email si activé
            if ($envoyerEmail && $utilisateur->email) {
                $this->envoyerEmailNotification($utilisateur, $notification, $noteFrais);
            }
        }
    }

    /**
     * Obtenir la liste des utilisateurs à notifier selon le type d'action
     */
    private function obtenirUtilisateursANotifier($noteFrais, $type)
    {
        $utilisateurs = collect();

        switch ($type) {
            case 'creation':
                // Notifier les managers et RH
                $utilisateurs = User::whereIn('role', ['manager', 'rh'])->get();
                break;

            case 'soumission':
                // Notifier les managers et le créateur
                $managers = User::where('role', 'manager')->get();
                $createur = User::find($noteFrais->createur_id);
                if ($createur) {
                    $utilisateurs = $managers->push($createur);
                } else {
                    $utilisateurs = $managers;
                }
                break;

            case 'validation':
            case 'refus':
                // Notifier le créateur et l'employé concerné
                $createur = User::find($noteFrais->createur_id);
                $employeUser = User::where('email', $noteFrais->employe->email)->first();
                
                if ($createur) $utilisateurs->push($createur);
                if ($employeUser && $employeUser->id !== $noteFrais->createur_id) {
                    $utilisateurs->push($employeUser);
                }
                break;

            case 'remboursement':
                // Notifier le créateur, l'employé et la comptabilité
                $createur = User::find($noteFrais->createur_id);
                $employeUser = User::where('email', $noteFrais->employe->email)->first();
                $comptabilite = User::where('role', 'comptable')->get();
                
                if ($createur) $utilisateurs->push($createur);
                if ($employeUser && $employeUser->id !== $noteFrais->createur_id) {
                    $utilisateurs->push($employeUser);
                }
                $utilisateurs = $utilisateurs->merge($comptabilite);
                break;
        }

        return $utilisateurs->unique('id');
    }

    /**
     * Envoyer un email de notification
     */
    private function envoyerEmailNotification($utilisateur, $notification, $noteFrais)
    {
        try {
            Mail::send('emails.notification-note-frais', [
                'utilisateur' => $utilisateur,
                'notification' => $notification,
                'noteFrais' => $noteFrais,
                'urlNoteFrais' => route('notes-frais.show', $noteFrais->id)
            ], function ($message) use ($utilisateur, $notification) {
                $message->to($utilisateur->email, $utilisateur->name)
                        ->subject('[ERP] ' . $notification->titre);
            });
        } catch (\Exception $e) {
            // Log l'erreur mais ne pas bloquer le processus
            \Log::error('Erreur envoi email notification: ' . $e->getMessage());
        }
    }

    /**
     * Marquer toutes les notifications comme lues pour un utilisateur
     */
    public function marquerToutesLues($utilisateurId)
    {
        NotificationNoteFrais::where('utilisateur_id', $utilisateurId)
            ->where('lue', false)
            ->update([
                'lue' => true,
                'date_lecture' => now()
            ]);
    }

    /**
     * Obtenir le nombre de notifications non lues pour un utilisateur
     */
    public function compterNotificationsNonLues($utilisateurId)
    {
        return NotificationNoteFrais::where('utilisateur_id', $utilisateurId)
            ->where('lue', false)
            ->count();
    }

    /**
     * Obtenir les dernières notifications pour un utilisateur
     */
    public function obtenirDernieresNotifications($utilisateurId, $limite = 5)
    {
        return NotificationNoteFrais::where('utilisateur_id', $utilisateurId)
            ->with('noteFrais')
            ->orderBy('created_at', 'desc')
            ->limit($limite)
            ->get();
    }

    /**
     * Supprimer les anciennes notifications (plus de 30 jours)
     */
    public function nettoyerAnciennesNotifications()
    {
        NotificationNoteFrais::where('created_at', '<', now()->subDays(30))
            ->delete();
    }
}