<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promotion extends Model
{
    public const TYPE_PERCENT = 'percent';
    public const TYPE_FIXED   = 'fixed';

    public const DISCOUNT_TYPES = [
        self::TYPE_PERCENT => 'Giảm theo phần trăm (%)',
        self::TYPE_FIXED   => 'Giảm số tiền cố định (VNĐ)',
    ];

    public const SCOPE_ALL      = 'all';
    public const SCOPE_CATEGORY = 'category';
    public const SCOPE_BRAND    = 'brand';
    public const SCOPE_PRODUCTS = 'products';

    public const SCOPES = [
        self::SCOPE_ALL      => 'Toàn bộ sản phẩm',
        self::SCOPE_CATEGORY => 'Theo danh mục',
        self::SCOPE_BRAND    => 'Theo thương hiệu',
        self::SCOPE_PRODUCTS => 'Chọn sản phẩm cụ thể',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'discount_type',
        'discount_value',
        'scope',
        'category_id',
        'brand_id',
        'start_at',
        'end_at',
        'is_active',
        'max_uses',
        'used_count',
    ];

    protected $casts = [
        'discount_value' => 'integer',
        'start_at'       => 'datetime',
        'end_at'         => 'datetime',
        'is_active'      => 'boolean',
        'max_uses'       => 'integer',
        'used_count'     => 'integer',
    ];

    /* ---------- Quan hệ ---------- */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'promotion_product');
    }

    /* ---------- Scope ---------- */

    /** Các đợt sale đang bật, nằm trong khung giờ hiệu lực và còn suất mua */
    public function scopeRunning(Builder $query, ?CarbonInterface $at = null): Builder
    {
        $now = $at ?? now();

        return $query
            ->where('is_active', true)
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->where(function (Builder $q) {
                $q->whereNull('max_uses')
                    ->orWhereColumn('used_count', '<', 'max_uses');
            });
    }

    /** Kiểm tra đợt sale còn đủ $qty suất mua hay không */
    public function hasRemainingQuota(int $qty = 1): bool
    {
        return $this->max_uses === null || ($this->used_count + $qty) <= $this->max_uses;
    }

    public function getRemainingUsesAttribute(): ?int
    {
        if ($this->max_uses === null) {
            return null;
        }

        return max(0, $this->max_uses - $this->used_count);
    }

    /* ---------- Nghiệp vụ tính giá & phạm vi ---------- */

    /** Kiểm tra đợt sale này có áp dụng cho sản phẩm $product không */
    public function appliesTo(Product $product): bool
    {
        return match ($this->scope) {
            self::SCOPE_ALL      => true,
            self::SCOPE_CATEGORY => $this->category_id !== null && (int) $product->category_id === (int) $this->category_id,
            self::SCOPE_BRAND    => $this->brand_id !== null && (int) $product->brand_id === (int) $this->brand_id,
            self::SCOPE_PRODUCTS => $this->relationLoaded('products')
                ? $this->products->contains('id', $product->id)
                : $this->products()->whereKey($product->id)->exists(),
            default => false,
        };
    }

    /** Tính giá sau giảm từ giá bán cơ sở (không để giá giảm về âm hoặc 0đ khi sản phẩm >= 1.000đ) */
    public function calculatePrice(int $basePrice): int
    {
        if ($basePrice <= 0) {
            return 0;
        }

        if ($this->discount_type === self::TYPE_PERCENT) {
            $percent = max(0, min(90, $this->discount_value));
            $result  = (int) round($basePrice * (100 - $percent) / 100);
        } else {
            $result = $basePrice - max(0, $this->discount_value);
        }

        $floor = $basePrice >= 1000 ? 1000 : 0;

        return max($floor, min($basePrice, $result));
    }

    /** Phần trăm giảm thực tế trên 1 mức giá cơ sở */
    public function discountPercentFor(int $basePrice): int
    {
        if ($basePrice <= 0) {
            return 0;
        }

        $final = $this->calculatePrice($basePrice);

        return $final < $basePrice
            ? (int) round(($basePrice - $final) / $basePrice * 100)
            : 0;
    }

    /* ---------- Accessor hiển thị ---------- */

    public function getStatusKeyAttribute(): string
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        $now = now();

        if ($this->start_at && $now->lt($this->start_at)) {
            return 'upcoming';
        }

        if ($this->end_at && $now->gt($this->end_at)) {
            return 'ended';
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'sold_out';
        }

        return 'running';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_key) {
            'running'  => 'Đang diễn ra',
            'upcoming' => 'Sắp diễn ra',
            'sold_out' => 'Hết suất',
            'ended'    => 'Đã kết thúc',
            default    => 'Đang tắt',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status_key) {
            'running'  => 'success',
            'upcoming' => 'info text-dark',
            'sold_out' => 'warning text-dark',
            'ended'    => 'secondary',
            default    => 'danger',
        };
    }

    public function getDiscountLabelAttribute(): string
    {
        return $this->discount_type === self::TYPE_PERCENT
            ? '-' . $this->discount_value . '%'
            : '-' . number_format($this->discount_value, 0, ',', '.') . 'đ';
    }

    public function getScopeLabelAttribute(): string
    {
        return match ($this->scope) {
            self::SCOPE_ALL      => 'Toàn bộ sản phẩm',
            self::SCOPE_CATEGORY => 'Danh mục: ' . ($this->category?->name ?? '—'),
            self::SCOPE_BRAND    => 'Thương hiệu: ' . ($this->brand?->name ?? '—'),
            self::SCOPE_PRODUCTS => ($this->products_count ?? $this->products()->count()) . ' sản phẩm',
            default              => $this->scope,
        };
    }
}
