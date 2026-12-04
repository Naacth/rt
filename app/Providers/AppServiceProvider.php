<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        RateLimiter::for('public-form', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip().'|'.$request->input('email'));
        });

        Gate::define('manage-cms', fn (User $user) => $user->canManageCms());
        Gate::define('manage-cash', fn (User $user) => $user->canManageCash());
        Gate::define('view-households', fn (User $user) => $user->canViewHouseholds());
        Gate::define('approve-cash', fn (User $user) => $user->canApproveCash());
        Gate::define('lock-period', fn (User $user) => $user->canLockPeriod());
        Gate::define('manage-documents', fn (User $user) => $user->canManageDocuments());
        Gate::define('manage-users', fn (User $user) => $user->isSuperAdmin());
    }
}
