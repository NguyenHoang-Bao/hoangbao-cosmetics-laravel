<?php

namespace App\Models;

use App\Support\Img;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    public function importReceiptDetails(): HasMany
    {
        return $this->hasMany(ImportReceiptDetail::class);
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

    /** Có giảm giá khi original_price > price */
    public function getOnSaleAttribute(): bool
    {
        return $this->original_price > $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if (!$this->on_sale || $this->original_price <= 0) {
            return 0;
        }

        return (int) round(($this->original_price - $this->price) / $this->original_price * 100);
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    /** Tồn kho thấp (dưới ngưỡng cảnh báo) */
    public function isLowStock(): bool
    {
        $threshold = config('shop.low_stock', 5);
        return $this->stock > 0 && $this->stock <= $threshold;
    }
}
