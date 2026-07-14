<?php

namespace Dpb\VirtualComponents\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class VirtualComponentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/virtual-components.php', 'virtual-components');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'dpb-virtual-components');

        $this->configureWtfConnection();
    }

    private function configureWtfConnection(): void
    {
        Config::set('database.connections.wtf_external_db', [
            'driver' => 'mysql',
            'host' => env('WTF_DB_HOST', '127.0.0.1'),
            'database' => env('WTF_DB_DATABASE', 'wtf_db'),
            'username' => env('WTF_DB_USERNAME', 'root'),
            'password' => env('WTF_DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
        ]);
    }
}