<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Flash sale: 5 sản phẩm giảm giá sâu nhất
        $flashSale = Product::active()
            ->whereColumn('original_price', '>', 'price')
            ->orderByRaw('(original_price - price) / original_price DESC')
            ->take(5)
            ->get();

        // Hàng mới về: 8 sản phẩm mới nhất
        $newArrivals = Product::active()
            ->latest('id')
            ->take(8)
            ->get();

        // Danh mục có ảnh banner
        $categories = Category::active()
            ->orderBy('id')
            ->get()
            ->filter(fn ($c) => $c->banner_url)
            ->values();

        $brands = Brand::orderBy('name')->get();

        return view('customer.home', compact('flashSale', 'newArrivals', 'categories', 'brands'));
    }
}
