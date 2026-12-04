<?php
namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        // Authorization: hanya admin yang boleh mengelola Game & Produk
        Gate::define('admin', fn ($user) => $user->role === 'admin');
    }
}
