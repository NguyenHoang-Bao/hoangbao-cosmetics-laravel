<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\PromotionService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CartService::class);
        $this->app->scoped(PromotionService::class);
    }

    public function boot(): void
    {
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Phân trang dùng Bootstrap 5 (trang Staff gọi links('pagination::bootstrap-5'))
        Paginator::useBootstrapFive();

        // Gate (Lab 9 BT09): quyền chung, không gắn với bản ghi nào. Dùng: @can('admin'), Gate::allows('admin')
        Gate::define('admin', fn (User $user) => $user->isAdmin());

        // Giới hạn tần suất chatbot: 10 tin/phút/user (khách vãng lai tính theo IP)
        RateLimiter::for('chat', function (Request $request) {
            $key = $request->user()
                ? 'user:' . $request->user()->id
                : 'ip:' . $request->ip();

            return Limit::perMinute(10)
                ->by($key)
                ->response(fn () => response()->json([
                    'message' => 'Bạn gửi hơi nhanh. Vui lòng thử lại sau ít phút nhé.',
                ], 429));
        });

        // Dữ liệu dùng chung cho header/footer của layout khách hàng
        View::composer('layouts.partials.header', function ($view) {
            $view->with([
                'navCategories' => Category::active()->orderBy('id')->get(['id', 'name', 'slug']),
                'cartCount'     => app(CartService::class)->count(),
            ]);
        });

        // Badge đếm số lượng cần xử lý trên sidebar Admin
        View::composer('layouts.partials.admin-sidebar', function ($view) {
            $view->with('sidebarCounts', [
                'pending_orders'     => Order::where('status', 'pending')->count(),
                'unread_contacts'    => Contact::where('status', 'unread')->count(),
                'unreplied_reviews'  => Review::whereNull('admin_reply')->count(),
                'running_promotions'     => Promotion::running()->count(),
                'active_vouchers'        => Voucher::available()->count(),
                'attention_transactions' => PaymentTransaction::whereIn('status', [
                    PaymentTransaction::STATUS_UNDERPAID,
                    PaymentTransaction::STATUS_EXPIRED_ORDER,
                    PaymentTransaction::STATUS_STOCK_SHORTAGE,
                    PaymentTransaction::STATUS_UNMATCHED,
                ])->count(),
            ]);
        });
    }
}
