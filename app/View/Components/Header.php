<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\NotificationNoteFrais;

class Header extends Component
{
    public $notificationsNonLues;
    public $dernieresNotifications;

    public function __construct()
    {
        if (Auth::check()) {
            $this->notificationsNonLues = NotificationNoteFrais::where('utilisateur_id', Auth::id())
                ->where('lue', false)
                ->count();

            $this->dernieresNotifications = NotificationNoteFrais::where('utilisateur_id', Auth::id())
                ->with('noteFrais')
                ->latest()
                ->limit(5)
                ->get();
        } else {
            $this->notificationsNonLues = 0;
            $this->dernieresNotifications = collect();
        }
    }

    public function render()
    {
        return view('components.header');
    }
}
