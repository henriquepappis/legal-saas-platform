<?php

declare(strict_types=1);

namespace Modules\Tenancy;

use Illuminate\Support\ServiceProvider;

class TenancyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registrar bindings de repositórios e serviços
    }

    public function boot(): void
    {
        if (file_exists(__DIR__.'/Infrastructure/Database/Migrations')) {
            $this->loadMigrationsFrom(__DIR__.'/Infrastructure/Database/Migrations');
        }
    }
}
