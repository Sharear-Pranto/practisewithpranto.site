<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->app['router']->pushMiddlewareToGroup('web', \App\Http\Middleware\SecurityHeaders::class);
        // login attempts are counted in the file cache, so no cache table is needed
        config(['cache.limiter' => 'file']);

        // every permission becomes a Gate, so views can use @can('questions.delete') and so on
        foreach (array_keys((array) config('permissions.list', [])) as $permission) {
            Gate::define($permission, fn (User $user) => $user->allows($permission));
        }

        Gate::define('admin', fn (User $user) => $user->isAdmin());
    }
}