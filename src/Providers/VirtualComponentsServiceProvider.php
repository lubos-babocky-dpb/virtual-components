<?php

namespace Dpb\VirtualComponents\Providers;

use Dpb\VirtualComponents\Http\Controllers\AggregateStreamController;
use Dpb\VirtualComponents\Http\Controllers\AggregateSyncController;
use Dpb\VirtualComponents\Repositories\DismountedComponentRepository;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class VirtualComponentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/virtual-components.php', 'virtual-components');
        $this->configureWtfConnection();

        $this->app->when(DismountedComponentRepository::class)
            ->needs(ConnectionInterface::class)
            ->give(fn() => DB::connection('wtf_external_db'));
        $this->registerRoutes();
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'dpb-virtual-components');
        $this->registerFilamentAssets();
        return;

        FilamentAsset::register([
            Js::make('dpb-aggregates', __DIR__ . '/../../dist/bundle.mjs')->module(),
        ], 'dpb/virtual-components');
    }

    private function configureWtfConnection(): void
    {
        $dbConfig = config('virtual-components.connections.wtf');
        Config::set('database.connections.wtf_external_db', [
            'driver' => 'mysql',
            'host' => $dbConfig['host'],
            'port' => $dbConfig['port'],
            'database' => $dbConfig['database'],
            'username' => $dbConfig['username'],
            'password' => $dbConfig['password'],
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
        ]);
    }

    private function registerRoutes(): void
    {
        Route::prefix('api/aggregates')
            ->name('dpb.aggregates.')
            ->group(function (): void {
                Route::get('stream', AggregateStreamController::class)
                    ->name('stream');
                Route::get('sync', AggregateSyncController::class)
                    ->name('sync');
            });
    }

    private function registerFilamentAssets(): void
    {
        if (app()->environment('local')) {
            FilamentAsset::register([
                Js::make(
                    'dpb-aggregates',
                    Vite::asset('packages/dpb/virtual-components/resources/js/index.js')
                )->module(),
            ], 'dpb/virtual-components');

            return;
        }

        FilamentAsset::register([
            Js::make(
                'dpb-aggregates',
                __DIR__ . '/../../dist/bundle.mjs'
            )->module(),
        ], 'dpb/virtual-components');
    }
}