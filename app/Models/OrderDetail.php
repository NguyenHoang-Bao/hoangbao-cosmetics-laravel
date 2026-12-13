<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $fillable = ['order_id', 'product_id', 'product_name', 'promotion_id', 'price', 'quantity'];

    protected $casts = [
        'price'    => 'integer',
        'quantity' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    /** Tên hiển thị ưu tiên snapshot tại thời điểm đặt hàng */
    public function getDisplayNameAttribute(): string
    {
        if (filled($this->product_name)) {
            return (string) $this->product_name;
        }

        return $this->product?->name ?? 'Sản phẩm #' . $this->product_id;
    }

    /** Thành tiền = giá mua x số lượng ($item->subtotal) */
    public function getSubtotalAttribute(): int
    {
        return $this->price * $this->quantity;
    }
}
