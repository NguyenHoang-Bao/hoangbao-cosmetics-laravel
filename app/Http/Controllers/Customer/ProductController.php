<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** Các mức lọc giá (key trên URL => [min, max]) */
    public const PRICE_RANGES = [
        'under200' => ['label' => 'Dưới 200.000₫',        'min' => null,   'max' => 200000],
        '200to500' => ['label' => '200.000₫ - 500.000₫', 'min' => 200000, 'max' => 500000],
        'above500' => ['label' => 'Trên 500.000₫',        'min' => 500000, 'max' => null],
    ];

    public const SORTS = [
        'newest'     => 'Mới nhất',
        'price-asc'  => 'Giá: Thấp đến Cao',
        'price-desc' => 'Giá: Cao đến Thấp',
        'discount'   => 'Giảm giá nhiều nhất',
        'name'       => 'Tên A - Z',
    ];

    /**
     * Danh sách sản phẩm + tìm kiếm + lọc.
     *   ?q=kem chống nắng     tìm theo tên sản phẩm / tên thương hiệu / tên danh mục
     *   ?category=son-moi     lọc theo danh mục (slug)
     *   ?brand=3              lọc theo thương hiệu (id)
     *   ?price=200to500       lọc theo khoảng giá
     *   ?sale=1               chỉ sản phẩm đang giảm giá
     *   ?sort=price-asc       sắp xếp
     */
    public function index(Request $request)
    {
        $keyword  = trim((string) $request->query('q'));
        $category = $request->filled('category')
            ? Category::active()->where('slug', $request->query('category'))->first()
            : null;
        $brand    = $request->filled('brand') ? Brand::find($request->query('brand')) : null;
        $price    = array_key_exists($request->query('price'), self::PRICE_RANGES) ? $request->query('price') : null;
        $sale     = $request->boolean('sale');
        $sort     = array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'newest';

        $products = Product::query()
            ->with(['brand', 'category'])
            ->active()
            ->whereHas('category', fn ($q) => $q->active())
            // Tìm kiếm
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', "%{$keyword}%"))
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$keyword}%"));
                });
            })
            // Lọc danh mục & thương hiệu
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($brand, fn ($q) => $q->where('brand_id', $brand->id))
            // Lọc giá
            ->when($price, function ($q) use ($price) {
                $range = self::PRICE_RANGES[$price];
                if ($range['min'] !== null) $q->where('price', '>=', $range['min']);
                if ($range['max'] !== null) $q->where('price', '<', $range['max']);
            })
            ->when($sale, fn ($q) => $q->whereColumn('original_price', '>', 'price'))
            // Sắp xếp
            ->when($sort === 'newest', fn ($q) => $q->latest('id'))
            ->when($sort === 'price-asc', fn ($q) => $q->orderBy('price'))
            ->when($sort === 'price-desc', fn ($q) => $q->orderByDesc('price'))
            ->when($sort === 'discount', fn ($q) => $q->orderByRaw('CASE WHEN original_price > 0 THEN (original_price - price) / original_price ELSE 0 END DESC'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->paginate(config('shop.per_page', 12))
            ->withQueryString();

        // Sidebar: danh mục kèm số sản phẩm (đếm theo thương hiệu đang lọc)
        $categories = Category::active()
            ->withCount(['products' => function ($q) use ($brand) {
                $q->active()->when($brand, fn ($b) => $b->where('brand_id', $brand->id));
            }])
            ->orderBy('id')
            ->get();

        // Dropdown thương hiệu: chỉ hiện hãng có sản phẩm trong danh mục đang chọn
        $brands = Brand::query()
            ->withCount(['products' => function ($q) use ($category) {
                $q->active()->when($category, fn ($c) => $c->where('category_id', $category->id));
            }])
            ->orderBy('name')
            ->get()
            ->filter(fn ($b) => $b->products_count > 0 || ($brand && $b->id === $brand->id))
            ->values();

        return view('customer.products.index', [
            'products'    => $products,
            'categories'  => $categories,
            'brands'      => $brands,
            'currentCat'  => $category,
            'currentBrand'=> $brand,
            'keyword'     => $keyword,
            'price'       => $price,
            'sale'        => $sale,
            'sort'        => $sort,
            'priceRanges' => self::PRICE_RANGES,
            'sorts'       => self::SORTS,
        ]);
    }

    public function show(Product $product)
    {
        abort_if($product->status !== 'active', 404);

        $product->load(['brand', 'category']);

        // Sản phẩm liên quan: cùng danh mục, ưu tiên cùng thương hiệu
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderByRaw('brand_id = ? DESC', [$product->brand_id ?? 0])
            ->latest('id')
            ->take(4)
            ->get();

        return view('customer.products.show', compact('product', 'related'));
    }
}
