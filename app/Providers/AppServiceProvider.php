<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;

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
        try {
            Permission::get()->map(fn ($permission) => Gate::define($permission->name, fn ($user) => $user->hasPermissionTo($permission->name)));
        } catch (\Throwable $e) {
            // Permissions table may not exist yet (e.g. before migrations).
        }
    }
}
