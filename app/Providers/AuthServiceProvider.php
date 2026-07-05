<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('admin.access', fn (User $user) => $user->hasAnyRole(['super_admin', 'admin']));

        Gate::define('admin.network', fn (User $user) => $user->hasAnyRole(['super_admin', 'admin', 'it_staff']));

        Gate::define('admin.users', fn (User $user) => $user->hasAnyRole(['super_admin', 'admin', 'it_staff']));

        Gate::define('admin.billing', fn (User $user) => $user->hasAnyRole(['super_admin', 'admin', 'finance']));

        Gate::define('admin.reports', fn (User $user) => $user->hasAnyRole(['super_admin', 'admin', 'it_staff', 'finance']));

        Gate::define('admin.settings', fn (User $user) => $user->hasRole('super_admin'));
    }
}
