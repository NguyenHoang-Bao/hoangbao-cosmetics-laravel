<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Nghiệp vụ tính giá khuyến mãi & lọc sản phẩm theo đợt sale đang diễn ra.
 * Được đăng ký dạng scoped trong AppServiceProvider để chỉ truy vấn bảng promotions
 * tối đa 1 lần mỗi request (tránh N+1 query trên danh sách sản phẩm).
 */
class PromotionService
{
    /** @var Collection<int, Promotion>|null */
    private ?Collection $runningCache = null;

    /** Xóa cache trong request hiện tại (gọi sau khi Admin tạo/sửa/xóa/bật-tắt đợt sale) */
    public function clearCache(): void
    {
        $this->runningCache = null;
    }

    /** @return Collection<int, Promotion> */
    public function runningPromotions(): Collection
    {
        if ($this->runningCache === null) {
            $this->runningCache = Promotion::running()
                ->with(['products:id', 'category:id,name', 'brand:id,name'])
                ->orderBy('end_at')
                ->get();
        }

        return $this->runningCache;
    }

    /** Đợt sale chính hiển thị ở khung Flash Sale trang chủ (ưu tiên đợt sắp kết thúc nhất) */
    public function activeFlashSale(): ?Promotion
    {
        return $this->runningPromotions()->first();
    }

    /**
     * Tìm đợt sale có lợi nhất (cho giá bán cuối thấp nhất) áp dụng lên sản phẩm.
     * Trả về null nếu không có đợt sale nào áp dụng hoặc không làm giảm giá.
     */
    public function bestPromotionFor(Product $product): ?Promotion
    {
        $basePrice = (int) $product->price;
        if ($basePrice <= 0) {
            return null;
        }

        $best      = null;
        $bestPrice = $basePrice;

        foreach ($this->runningPromotions() as $promotion) {
            if (!$promotion->appliesTo($product)) {
                continue;
            }

            $candidate = $promotion->calculatePrice($basePrice);
            if ($candidate < $bestPrice) {
                $bestPrice = $candidate;
                $best      = $promotion;
            }
        }

        return $best;
    }

    /** Giá bán cuối cùng khách phải trả (đã áp dụng đợt sale tốt nhất nếu có) */
    public function effectivePrice(Product $product): int
    {
        $basePrice = (int) $product->price;
        $promotion = $this->bestPromotionFor($product);

        return $promotion ? $promotion->calculatePrice($basePrice) : $basePrice;
    }

    /** Giá gạch ngang hiển thị trên giao diện */
    public function strikePrice(Product $product): int
    {
        $basePrice = (int) $product->price;
        $original  = (int) $product->original_price;

        if ($this->bestPromotionFor($product) !== null) {
            return max($original, $basePrice);
        }

        return $original;
    }

    /** Phần trăm giảm thực tế giữa giá gạch ngang và giá bán cuối cùng */
    public function discountPercent(Product $product): int
    {
        $final  = $this->effectivePrice($product);
        $strike = $this->strikePrice($product);

        if ($strike <= 0 || $final >= $strike) {
            return 0;
        }

        return (int) round(($strike - $final) / $strike * 100);
    }

    /**
     * Lọc Query Builder chỉ lấy sản phẩm thuộc 1 đợt sale cụ thể.
     */
    public function scopeForPromotion(Builder $query, Promotion $promotion): Builder
    {
        return match ($promotion->scope) {
            Promotion::SCOPE_ALL      => $query,
            Promotion::SCOPE_CATEGORY => $query->where('category_id', $promotion->category_id),
            Promotion::SCOPE_BRAND    => $query->where('brand_id', $promotion->brand_id),
            Promotion::SCOPE_PRODUCTS => $query->whereHas(
                'promotions',
                fn (Builder $q) => $q->where('promotions.id', $promotion->id)
            ),
            default => $query->whereRaw('1 = 0'),
        };
    }

    /**
     * Lọc các sản phẩm đang sale (thuộc bất kỳ đợt sale nào đang chạy HOẶC có giá gạch ngang thủ công).
     */
    public function scopeOnSale(Builder $query): Builder
    {
        $running = $this->runningPromotions();

        if ($running->isEmpty()) {
            return $query->whereColumn('original_price', '>', 'price');
        }

        // Nếu có đợt sale áp dụng toàn shop thì mọi sản phẩm active đều đang sale
        if ($running->contains('scope', Promotion::SCOPE_ALL)) {
            return $query;
        }

        $categoryIds = $running->where('scope', Promotion::SCOPE_CATEGORY)->pluck('category_id')->filter()->unique()->all();
        $brandIds    = $running->where('scope', Promotion::SCOPE_BRAND)->pluck('brand_id')->filter()->unique()->all();
        $productIds  = $running->where('scope', Promotion::SCOPE_PRODUCTS)
            ->flatMap(fn (Promotion $p) => $p->products->pluck('id'))
            ->unique()
            ->all();

        return $query->where(function (Builder $q) use ($categoryIds, $brandIds, $productIds) {
            $q->whereColumn('original_price', '>', 'price');

            if (!empty($categoryIds)) {
                $q->orWhereIn('category_id', $categoryIds);
            }
            if (!empty($brandIds)) {
                $q->orWhereIn('brand_id', $brandIds);
            }
            if (!empty($productIds)) {
                $q->orWhereIn('id', $productIds);
            }
        });
    }

    /**
     * Lọc các sản phẩm KHÔNG giảm giá (không có giá gạch ngang thủ công VÀ không thuộc đợt sale nào đang chạy).
     */
    public function scopeNotOnSale(Builder $query): Builder
    {
        $query->whereColumn('original_price', '<=', 'price');

        $running = $this->runningPromotions();
        if ($running->isEmpty()) {
            return $query;
        }

        if ($running->contains('scope', Promotion::SCOPE_ALL)) {
            return $query->whereRaw('1 = 0');
        }

        $categoryIds = $running->where('scope', Promotion::SCOPE_CATEGORY)->pluck('category_id')->filter()->unique()->all();
        $brandIds    = $running->where('scope', Promotion::SCOPE_BRAND)->pluck('brand_id')->filter()->unique()->all();
        $productIds  = $running->where('scope', Promotion::SCOPE_PRODUCTS)
            ->flatMap(fn (Promotion $p) => $p->products->pluck('id'))
            ->unique()
            ->all();

        if (!empty($categoryIds)) {
            $query->whereNotIn('category_id', $categoryIds);
        }
        if (!empty($brandIds)) {
            $query->where(function (Builder $q) use ($brandIds) {
                $q->whereNull('brand_id')->orWhereNotIn('brand_id', $brandIds);
            });
        }
        if (!empty($productIds)) {
            $query->whereNotIn('id', $productIds);
        }

        return $query;
    }

    /**
     * Lấy danh sách sản phẩm cho khung Flash Sale trang chủ:
     * ưu tiên sản phẩm còn hàng & danh mục đang bật thuộc các đợt sale đang chạy.
     *
     * @return Collection<int, Product>
     */
    public function flashSaleProducts(int $limit = 5): Collection
    {
        $running = $this->runningPromotions();

        $baseQuery = Product::active()
            ->where('stock', '>', 0)
            ->whereHas('category', fn (Builder $q) => $q->active());

        if ($running->isNotEmpty()) {
            $flash = $this->activeFlashSale();
            $query = (clone $baseQuery);
            $this->scopeForPromotion($query, $flash);

            $items = $query->get()
                ->sortByDesc(fn (Product $p) => $this->discountPercent($p))
                ->take($limit)
                ->values();

            if ($items->isNotEmpty()) {
                return $items;
            }
        }

        // Fallback khi chưa có đợt sale nào đang chạy: lấy sản phẩm giảm giá thủ công còn hàng
        return $baseQuery
            ->whereColumn('original_price', '>', 'price')
            ->orderByRaw('CASE WHEN original_price > 0 THEN (original_price - price) / original_price ELSE 0 END DESC')
            ->take($limit)
            ->get();
    }
}
