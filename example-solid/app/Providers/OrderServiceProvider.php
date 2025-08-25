<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\OrderRepositoryInterface as OrderRepositoryInterface;
use App\Contracts\OrderServiceInterface as OrderServiceInterface;
use App\Repositories\OrderRepository;
use App\Services\OrderService;

class OrderServiceProvider extends ServiceProvider
{
  public array $bindings = [
    OrderRepositoryInterface::class => OrderRepository::class,
    OrderServiceInterface::class => OrderService::class,
  ];
  public function register(): void {}

  public function boot(): void {}
}
