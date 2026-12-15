<?php

namespace App\Models;

use App\Services\PromotionService;
use App\Support\Img;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const PLACEHOLDER_IMAGE = 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=400&q=80';

    /** Thư mục lưu ảnh upload trong public/ */
    public const UPLOAD_DIR = 'uploads/products';

    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'price', 'original_price',
        'stock', 'thumbnail', 'description', 'usage', 'ingredients', 'status',
    ];

    protected $casts = [
        'price'          => 'integer',
        'original_price' => 'integer',
        'stock'          => 'integer',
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

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function importReceiptDetails(): HasMany
    {
        return $this->hasMany(ImportReceiptDetail::class);
    }

    public function promotions(): BelongsToMany
    {
        return $this->belongsToMany(Promotion::class, 'promotion_product');
    }

    /* ---------- Scope ---------- */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /* ---------- Accessor dùng ở View ---------- */

    /** $product->thumbnail_url : alias của image_url, dùng trong admin views */
    public function getThumbnailUrlAttribute(): string
    {
        return Img::url($this->thumbnail);
    }

    /** $product->image_url : baseURL Cloudinary + cột thumbnail */
    public function getImageUrlAttribute(): string
    {
        return Img::url($this->thumbnail);
    }

    /** Đợt sale tốt nhất đang áp dụng lên sản phẩm (nếu có) */
    public function getActivePromotionAttribute(): ?Promotion
    {
        return app(PromotionService::class)->bestPromotionFor($this);
    }

    /** Giá bán cuối cùng (đã áp dụng đợt sale nếu có, không có thì bằng cột price) */
    public function getFinalPriceAttribute(): int
    {
        return app(PromotionService::class)->effectivePrice($this);
    }

    /** Giá gạch ngang hiển thị trên giao diện */
    public function getDisplayOriginalPriceAttribute(): int
    {
        return app(PromotionService::class)->strikePrice($this);
    }

    /** Có giảm giá khi giá gạch ngang > giá bán cuối cùng */
    public function getOnSaleAttribute(): bool
    {
        return $this->display_original_price > $this->final_price;
    }

    public function getDiscountPercentAttribute(): int
    {
        return app(PromotionService::class)->discountPercent($this);
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    /** Tổng số lượng sản phẩm đang được giữ chỗ trong các đơn 'pending' còn hiệu lực */
    public function reservedStock(): int
    {
        return (int) $this->orderDetails()
            ->whereHas('order', function ($q) {
                $q->where('status', 'pending')
                    ->where(function ($sub) {
                        $sub->where('payment_method', '!=', 'BANK_TRANSFER')
                            ->orWhere('payment_status', '!=', Order::PAYMENT_PENDING)
                            ->orWhereNull('payment_expired_at')
                            ->orWhere('payment_expired_at', '>', now());
                    });
            })
            ->sum('quantity');
    }

    /** Tồn kho khả dụng để đặt mới = tồn kho thực - số lượng đang giữ ở các đơn pending */
    public function availableStock(): int
    {
        return max(0, (int) $this->stock - $this->reservedStock());
    }

    /** Tồn kho thấp (dưới ngưỡng cảnh báo, thống nhất < 5 với Dashboard & Inventory) */
    public function isLowStock(): bool
    {
        $threshold = (int) config('shop.low_stock', 5);

        return $this->stock > 0 && $this->stock < $threshold;
    }
}
