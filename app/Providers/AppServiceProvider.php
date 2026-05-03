<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\MovieRepositoryInterface;
use App\Repositories\MovieRepository;
// 1. Tambahkan import ini
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            MovieRepositoryInterface::class,
            MovieRepository::class
        );
    }

    public function boot(): void
    {
        // 2. Tambahkan baris ini agar pagination menggunakan styling Bootstrap
        Paginator::useBootstrapFive();
    }
}