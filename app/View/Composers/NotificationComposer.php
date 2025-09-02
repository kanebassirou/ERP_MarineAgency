<?php



namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\NotificationNoteFrais;
use App\Models\Employe;
use App\Models\TypeDepense;
use Illuminate\Support\Facades\Auth;

class NotificationComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        if (Auth::check()) {
            $view->with([
                'notificationsNonLues' => NotificationNoteFrais::where('utilisateur_id', Auth::id())
                    ->where('lue', false)
                    ->count(),
                'employesInactifs' => Employe::where('actif', false)->count(),
                'typesDepensesInactifs' => TypeDepense::where('actif', false)->count(),
                'notificationsUrgentes' => NotificationNoteFrais::where('utilisateur_id', Auth::id())
                    ->where('lue', false)
                    ->where('type', 'soumission')
                    ->count(),
            ]);
        }
    }
}