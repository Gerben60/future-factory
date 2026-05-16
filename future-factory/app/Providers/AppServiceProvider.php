<?php

namespace App\Providers;

use App\Models\User; // Zorg dat deze use statement bovenaan staat
use Illuminate\Support\Facades\Gate; // Zorg dat deze use statement bovenaan staat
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
        // Definieer de 'isInkoper' Gate
        Gate::define('isInkoper', function (User $user) {
            return $user->role === 'inkoper';
        });

        // Definieer de 'isMonteur' Gate
        Gate::define('isMonteur', function (User $user) {
            return $user->role === 'monteur';
        });

        // Je kunt ook een Gate voor 'admin' toevoegen als je die rol hebt
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('isPlanner', function (User $user) {
            return $user->role === 'planner';
        });

        Gate::define('isCustomer', function (User $user) {
            return $user->role === 'klant';
        });
    }
}