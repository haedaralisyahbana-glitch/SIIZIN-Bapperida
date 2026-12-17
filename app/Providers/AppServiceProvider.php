<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        Blade::if('canMutate', fn (string $permission) => auth()->user()?->canMutate($permission) ?? false);

        Blade::if('editMode', fn () => auth()->check()
            && auth()->user()->isAffectedByEditMode()
            && (bool) session('edit_mode', false));
    }
}
