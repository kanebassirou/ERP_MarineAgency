<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotificationNoteFrais;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = NotificationNoteFrais::with(['noteFrais', 'noteFrais.employe'])
            ->where('utilisateur_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $notificationsNonLues = NotificationNoteFrais::compterNonLues(Auth::id());

        return view('notifications.index', compact('notifications', 'notificationsNonLues'));
    }

    public function marquerLue(NotificationNoteFrais $notification)
    {
        // Vérifier que la notification appartient à l'utilisateur connecté
        if ($notification->utilisateur_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        $notification->marquerCommeLue();

        // Rediriger vers la note de frais concernée
        return redirect()->route('notes-frais.show', $notification->note_frais_id)
            ->with('success', 'Notification marquée comme lue');
    }

    public function toutesLues()
    {
        $count = NotificationNoteFrais::marquerToutesCommeLues(Auth::id());

        return back()->with('success', $count . ' notification(s) marquée(s) comme lue(s)');
    }

    public function supprimer(NotificationNoteFrais $notification)
    {
        // Vérifier que la notification appartient à l'utilisateur connecté
        if ($notification->utilisateur_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        $notification->delete();

        return back()->with('success', 'Notification supprimée');
    }

    public function supprimerToutesLues()
    {
        $count = NotificationNoteFrais::where('utilisateur_id', Auth::id())
            ->where('lue', true)
            ->delete();

        return back()->with('success', $count . ' notification(s) supprimée(s)');
    }

    // API pour récupérer le nombre de notifications non lues (pour AJAX si besoin)
    public function countNonLues()
    {
        $count = NotificationNoteFrais::compterNonLues(Auth::id());
        
        return response()->json(['count' => $count]);
    }
}