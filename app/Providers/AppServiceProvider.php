<?php

namespace App\Providers;

use App\Services\Deployment\Ssh\TargetAddressPolicy;
use App\Services\Deployment\Ssh\InventoryCommandSet;
use App\Services\Deployment\Ssh\InventoryCollector;
use App\Services\Deployment\Ssh\DeploymentTargetSshFactory;
use App\Services\Deployment\Ssh\SshHostKeyDiscovery;
use Illuminate\Support\ServiceProvider;
use App\Services\Deployment\Ssh\SshHostKeyDiscoverer;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(InventoryCommandSet::class);

        $this->app->singleton(InventoryCollector::class);

        $this->app->singleton(DeploymentTargetSshFactory::class);

        $this->app->singleton(SshHostKeyDiscovery::class);
        $this->app->singleton(SshHostKeyDiscoverer::class, SshHostKeyDiscovery::class);

        $this->app->singleton(
            TargetAddressPolicy::class,
            fn () => new TargetAddressPolicy(
                config('deployment.network.blocked_target_addresses', [])
            )
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
