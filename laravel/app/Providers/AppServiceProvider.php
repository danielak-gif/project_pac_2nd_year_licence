<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use App\Enums\TypeRole;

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
        Paginator::useBootstrap();

        Gate::define('manage-users', function (User $user) {
            return $user->hasRole(TypeRole::ADMINISTRATEUR);
        });

        // creation et export projet
        Gate::define('create-export-project', function (User $user) {
            return $user->hasRole(TypeRole::DATA_ANALYST);
        });

        // consulter prediction
        Gate::define('view-prediction', function (User $user) {
            return $user->hasAnyRole([TypeRole::DECIDEUR, TypeRole::DATA_ANALYST, TypeRole::AGENT_MARITIME]);
        });

        // suivre performance modele 
        Gate::define('view-model-performance', function (User $user) {
            return $user->hasAnyRole([TypeRole::DECIDEUR, TypeRole::DATA_ANALYST]);
        });

        // entrainer modele ML
        Gate::define('train-model', function (User $user) {
            return $user->hasRole(TypeRole::DATA_ANALYST);
        });

        //Consulter historique activité 
        Gate::define('logs-activities', function (User $user) {
            return $user->hasAnyRole([TypeRole::ADMINISTRATEUR, TypeRole::AUDITEUR]);
        });

    }
}
