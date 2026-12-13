<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\PromotionService;

class HomeController extends Controller
{
    public function index(PromotionService $promotionService)
    {
        // Đợt Flash Sale đang diễn ra (dữ liệu thật từ bảng promotions)
        $activePromotion  = $promotionService->activeFlashSale();
        $flashSale        = $promotionService->flashSaleProducts(5);
        $flashMaxDiscount = (int) ($flashSale->max('discount_percent') ?? 0);

        // Hàng mới về: 8 sản phẩm mới nhất
        $newArrivals = Product::active()
            ->whereHas('category', fn ($q) => $q->active())
            ->latest('id')
            ->take(8)
            ->get();

        // Danh mục có ảnh banner
        $categories = Category::active()
            ->orderBy('id')
            ->get()
            ->filter(fn ($c) => $c->banner_url)
            ->values();

        // Thương hiệu nổi bật: hiển thị đúng 2 hàng × 9 cột (tối đa 18 thương hiệu có logo)
        $brands = Brand::whereNotNull('logo_url')
            ->where('logo_url', '!=', '')
            ->whereNotIn('slug', ['ngo-hong-phuc-1', 'peripera'])
            ->orderBy('name')
            ->take(18)
            ->get();

        return view('customer.home', compact(
            'activePromotion',
            'flashSale',
            'flashMaxDiscount',
            'newArrivals',
            'categories',
            'brands'
        ));
    }
}
