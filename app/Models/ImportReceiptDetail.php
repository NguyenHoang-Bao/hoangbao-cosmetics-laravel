<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportReceiptDetail extends Model
{
    protected $fillable = ['receipt_id', 'product_id', 'quantity', 'import_price'];

    protected $casts = [
        'quantity'     => 'integer',
        'import_price' => 'integer',
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(ImportReceipt::class, 'receipt_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute(): int
    {
        return $this->quantity * $this->import_price;
    }
}
