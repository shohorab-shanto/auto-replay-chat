<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any application authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('manage-admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('act-as-agent', function ($user) {
            return in_array($user->role, ['agent', 'admin']);
        });
    }
}