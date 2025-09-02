<?php

// Dans votre fichier app/Providers/AppServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\NotificationComposer;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enregistrer le composer pour la sidebar et navbar
        // View::composer(['layouts.app', 'partials.sidebar', 'partials.navbar',  'components.header',], NotificationComposer::class);
        
        // Ou si vous avez un layout spécifique, adaptez le nom
        // View::composer('layouts.master', NotificationComposer::class);
    }
}