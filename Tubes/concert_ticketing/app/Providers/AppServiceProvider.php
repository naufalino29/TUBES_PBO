<?php

namespace App\Providers;

use App\Repositories\Contracts\ConcertRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PromoCodeRepositoryInterface;
use App\Repositories\Contracts\TicketCategoryRepositoryInterface;
use App\Repositories\Eloquent\ConcertRepository;
use App\Repositories\Eloquent\OrderRepository;
use App\Repositories\Eloquent\PromoCodeRepository;
use App\Repositories\Eloquent\TicketCategoryRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ConcertRepositoryInterface::class, ConcertRepository::class);
        $this->app->bind(TicketCategoryRepositoryInterface::class, TicketCategoryRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
        $this->app->bind(PromoCodeRepositoryInterface::class, PromoCodeRepository::class);
    }

    public function boot(): void
    {
        //
    }
}