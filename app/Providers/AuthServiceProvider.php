<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('extrair extratos', function ($user) {
            return $user->hasPermission('extrair extratos');
        });

        Gate::define('baixar extratos', function ($user) {
            return $user->hasPermission('baixar extratos');
        });

        Gate::define('ver borderaux', function ($user) {
            return $user->hasPermission('ver borderaux');
        });

        Gate::define('baixar borderaux', function ($user) {
            return $user->hasPermission('baixar borderaux');
        });

    }
}
