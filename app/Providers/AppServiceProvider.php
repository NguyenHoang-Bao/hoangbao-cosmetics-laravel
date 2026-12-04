<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
    }

    public function boot(): void
    {
        // Phân trang dùng Bootstrap 5 (trang Staff gọi links('pagination::bootstrap-5'))
        Paginator::useBootstrapFive();

        // Gate (Lab 9 BT09): quyền chung, không gắn với bản ghi nào. Dùng: @can('admin'), Gate::allows('admin')
        Gate::define('admin', fn (User $user) => $user->isAdmin());

        // Dữ liệu dùng chung cho header/footer của layout khách hàng
        View::composer('layouts.partials.header', function ($view) {
            $view->with([
                'navCategories' => Category::active()->orderBy('id')->get(['id', 'name', 'slug']),
                'cartCount'     => app(CartService::class)->count(),
            ]);
        });
    }
}
