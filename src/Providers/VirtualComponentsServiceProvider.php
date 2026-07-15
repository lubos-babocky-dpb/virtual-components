<?php

namespace Dpb\VirtualComponents\Providers;

use Dpb\VirtualComponents\Repositories\DismountedComponentRepository;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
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
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'dpb-virtual-components');
    }

    private function configureWtfConnection(): void
    {
        $dbConfig = config('virtual-components.connections.wtf');
        Config::set('database.connections.wtf_external_db', [
            'driver'    => 'mysql',
            'host'      => $dbConfig['host'],
            'port'      => $dbConfig['port'],
            'database'  => $dbConfig['database'],
            'username'  => $dbConfig['username'],
            'password'  => $dbConfig['password'],
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => '',
            'strict'    => true,
        ]);
    }
}