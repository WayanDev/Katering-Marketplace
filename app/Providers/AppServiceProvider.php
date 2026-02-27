<?php

namespace App\Providers;

use App\Menu\Contracts\MenuRepositoryInterface;
use App\Menu\Repositories\EloquentMenuRepository;
use App\Order\Contracts\OrderRepositoryInterface;
use App\Order\Repositories\EloquentOrderRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MenuRepositoryInterface::class, EloquentMenuRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
