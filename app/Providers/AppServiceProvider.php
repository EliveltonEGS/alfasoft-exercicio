<?php

namespace App\Providers;

use App\Repository\Contact\ContactRepository;
use App\Repository\Contact\ContactRepositoryInterface;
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
        $binds = [
            ContactRepositoryInterface::class => ContactRepository::class
        ];

        foreach ($binds as $interface => $repository) {
            $this->app->bind($interface, $repository);
        }
    }
}
