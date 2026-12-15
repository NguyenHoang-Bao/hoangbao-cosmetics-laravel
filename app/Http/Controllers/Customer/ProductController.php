<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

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
    public function index(Request $request, PromotionService $promotionService)
    {
        $keyword   = trim((string) $request->query('q'));
        $category  = $request->filled('category')
            ? Category::active()->where('slug', $request->query('category'))->first()
            : null;
        $brand     = $request->filled('brand') ? Brand::find($request->query('brand')) : null;
        $promotion = $request->filled('promotion')
            ? Promotion::running()->with(['category:id,name', 'brand:id,name'])->where('slug', $request->query('promotion'))->first()
            : null;
        $price     = array_key_exists($request->query('price'), self::PRICE_RANGES) ? $request->query('price') : null;
        $sale      = $request->boolean('sale');
        $sort      = array_key_exists($request->query('sort'), self::SORTS) ? $request->query('sort') : 'newest';

        $query = Product::query()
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
            // Lọc theo đợt sale cụ thể (?promotion=slug)
            ->when($promotion, fn ($q) => $promotionService->scopeForPromotion($q, $promotion))
            ->when($sale && !$promotion, fn ($q) => $promotionService->scopeOnSale($q));

        $perPage           = (int) config('shop.per_page', 12);
        $hasRunningPromo   = $promotionService->runningPromotions()->isNotEmpty();
        $needsDynamicPrice = $hasRunningPromo && ($price !== null || in_array($sort, ['price-asc', 'price-desc', 'discount'], true));

        if ($needsDynamicPrice) {
            // Khi có đợt sale đang chạy, lọc khoảng giá & sắp xếp theo giá cuối cùng sau khuyến mãi
            $collection = $query->get();

            if ($price !== null) {
                $range      = self::PRICE_RANGES[$price];
                $collection = $collection->filter(function (Product $p) use ($range) {
                    $final = $p->final_price;
                    if ($range['min'] !== null && $final < $range['min']) {
                        return false;
                    }
                    if ($range['max'] !== null && $final >= $range['max']) {
                        return false;
                    }

                    return true;
                });
            }

            $collection = match ($sort) {
                'price-asc'  => $collection->sortBy('final_price'),
                'price-desc' => $collection->sortByDesc('final_price'),
                'discount'   => $collection->sortByDesc('discount_percent'),
                'name'       => $collection->sortBy('name'),
                default      => $collection->sortByDesc('id'),
            };

            $collection = $collection->values();
            $page       = LengthAwarePaginator::resolveCurrentPage();
            $products   = (new LengthAwarePaginator(
                $collection->forPage($page, $perPage)->values(),
                $collection->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            ));
        } else {
            $products = $query
                ->when($price, function ($q) use ($price) {
                    $range = self::PRICE_RANGES[$price];
                    if ($range['min'] !== null) {
                        $q->where('price', '>=', $range['min']);
                    }
                    if ($range['max'] !== null) {
                        $q->where('price', '<', $range['max']);
                    }
                })
                ->when($sort === 'newest', fn ($q) => $q->latest('id'))
                ->when($sort === 'price-asc', fn ($q) => $q->orderBy('price'))
                ->when($sort === 'price-desc', fn ($q) => $q->orderByDesc('price'))
                ->when($sort === 'discount', fn ($q) => $q->orderByRaw('CASE WHEN original_price > 0 THEN (original_price - price) / original_price ELSE 0 END DESC'))
                ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
                ->paginate($perPage)
                ->withQueryString();
        }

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
            'products'         => $products,
            'categories'       => $categories,
            'brands'           => $brands,
            'currentCat'       => $category,
            'currentBrand'     => $brand,
            'currentPromotion' => $promotion,
            'keyword'          => $keyword,
            'price'            => $price,
            'sale'             => $sale,
            'sort'             => $sort,
            'priceRanges'      => self::PRICE_RANGES,
            'sorts'            => self::SORTS,
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['brand', 'category']);

        abort_if($product->status !== 'active' || $product->category?->status !== 'active', 404);

        // Sản phẩm liên quan: cùng danh mục, ưu tiên cùng thương hiệu
        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->orderByRaw('brand_id = ? DESC', [$product->brand_id ?? 0])
            ->latest('id')
            ->take(4)
            ->get();

        // Đánh giá sản phẩm
        $reviews      = $product->reviews()->with('user:id,name')->latest()->get();
        $reviewCount  = $reviews->count();
        $averageRating = $reviewCount ? round((float) $reviews->avg('rating'), 1) : 0;

        $hasReviewed = false;
        $canReview   = false;
        $user        = auth()->user();

        if ($user && $user->isCustomer()) {
            $hasReviewed = $reviews->contains(fn (Review $r) => $r->user_id === $user->id);

            if (!$hasReviewed) {
                $canReview = $product->orderDetails()
                    ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'completed'))
                    ->exists();
            }
        }

        return view('customer.products.show', compact(
            'product', 'related', 'reviews', 'reviewCount', 'averageRating',
            'hasReviewed', 'canReview'
        ));
    }
}
