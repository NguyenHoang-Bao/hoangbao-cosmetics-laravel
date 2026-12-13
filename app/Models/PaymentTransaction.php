<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    public const STATUS_PROCESSED      = 'processed';
    public const STATUS_UNDERPAID      = 'underpaid';
    public const STATUS_EXPIRED_ORDER  = 'expired_order';
    public const STATUS_UNMATCHED      = 'unmatched';
    public const STATUS_STOCK_SHORTAGE = 'stock_shortage';
    public const STATUS_IGNORED        = 'ignored';

    public const STATUS_LABELS = [
        self::STATUS_PROCESSED      => 'Đã khớp & xử lý',
        self::STATUS_UNDERPAID      => 'Chuyển thiếu tiền',
        self::STATUS_EXPIRED_ORDER  => 'Đơn đã hủy/hết hạn',
        self::STATUS_UNMATCHED      => 'Không khớp đơn',
        self::STATUS_STOCK_SHORTAGE => 'Đã thu tiền (thiếu kho)',
        self::STATUS_IGNORED        => 'Bỏ qua',
    ];

    protected $fillable = [
        'sepay_id',
        'order_id',
        'order_code_matched',
        'gateway',
        'transaction_date',
        'account_number',
        'sub_account',
        'transfer_type',
        'transfer_amount',
        'content',
        'reference_code',
        'status',
        'note',
        'raw_payload',
    ];

    protected $casts = [
        'sepay_id'         => 'integer',
        'transfer_amount'  => 'integer',
        'transaction_date' => 'datetime',
        'raw_payload'      => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PROCESSED      => 'success',
            self::STATUS_UNDERPAID      => 'warning text-dark',
            self::STATUS_EXPIRED_ORDER  => 'danger',
            self::STATUS_STOCK_SHORTAGE => 'danger',
            self::STATUS_UNMATCHED      => 'info text-dark',
            default                     => 'secondary',
        };
    }
}
