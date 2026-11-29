<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // Liens de pagination aux couleurs de Bootstrap
        Paginator::useBootstrapFive();

        // L'admin a tous les droits ; null = on continue vers les règles normales
        Gate::before(fn (User $user, string $ability) => $user->hasRole('admin') ? true : null);
    }
}
