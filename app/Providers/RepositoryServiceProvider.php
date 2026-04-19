<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\PersonRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Eloquent\PersonRepository;
use App\Repositories\Eloquent\ProjectRepository;
use App\Services\CivilRegistryService;
use App\Services\DashboardService;
use App\Services\PersonService;
use App\Services\ProjectService;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind Person Repository
        $this->app->bind(
            PersonRepositoryInterface::class,
            PersonRepository::class
        );

        // Bind Project Repository
        $this->app->bind(
            ProjectRepositoryInterface::class,
            ProjectRepository::class
        );

        // Bind Services
        $this->app->singleton(CivilRegistryService::class, function ($app) {
            return new CivilRegistryService();
        });

        $this->app->singleton(PersonService::class, function ($app) {
            return new PersonService(
                $app->make(PersonRepositoryInterface::class),
                $app->make(CivilRegistryService::class)
            );
        });

        $this->app->singleton(ProjectService::class, function ($app) {
            return new ProjectService(
                $app->make(ProjectRepositoryInterface::class)
            );
        });

        $this->app->singleton(DashboardService::class, function ($app) {
            return new DashboardService(
                $app->make(PersonRepositoryInterface::class)
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
