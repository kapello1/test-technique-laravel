<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Panel;
use Filament\PanelRegistry;

class FilamentPanelServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register a minimal default Filament panel so artisan commands (like make:filament-user)
        // can operate during development.
        $panel = Panel::make()
            ->id('admin')
            ->path('admin')
            ->default();

        app(PanelRegistry::class)->register($panel);
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        // No bindings required.
    }
}
