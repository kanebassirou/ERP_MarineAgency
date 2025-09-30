<?php

// Dans votre fichier app/Providers/AppServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\NotificationComposer;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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
        // Configuration UTF-8 pour la base de données
        Schema::defaultStringLength(191);

        // Forcer l'encodage UTF-8 pour toutes les connexions MySQL
        if (config('database.default') === 'mysql') {
            DB::statement("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
            DB::statement("SET CHARACTER SET utf8mb4");
        }

        // Configuration pour les vues Blade
        view()->composer('*', function ($view) {
            // Forcer l'encodage UTF-8 pour toutes les vues
            if (!headers_sent()) {
                header('Content-Type: text/html; charset=UTF-8');
            }
        });

        // Fonction helper pour corriger l'encodage UTF-8
        require_once app_path('Helpers/Utf8Helper.php');

        // Enregistrer le composant de notifications pour toutes les vues
        View::composer('*', NotificationComposer::class);
    }
}
