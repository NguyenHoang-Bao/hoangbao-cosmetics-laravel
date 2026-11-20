<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $fillable = ['order_id', 'product_id', 'price', 'quantity'];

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

    /** Thành tiền = giá mua x số lượng ($item->subtotal) */
    public function getSubtotalAttribute(): int
    {
        return $this->price * $this->quantity;
    }
}
