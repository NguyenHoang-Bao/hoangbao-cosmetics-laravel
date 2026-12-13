<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voucher extends Model
{
    public const TYPE_PERCENT = 'percent';
    public const TYPE_FIXED   = 'fixed';

    public const DISCOUNT_TYPES = [
        self::TYPE_PERCENT => 'Giảm theo phần trăm (%)',
        self::TYPE_FIXED   => 'Giảm số tiền cố định (VNĐ)',
    ];

    protected $fillable = [
        'code',
        'name',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_order_amount',
        'usage_limit',
        'used_count',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected $casts = [
        'discount_value'   => 'integer',
        'max_discount'     => 'integer',
        'min_order_amount' => 'integer',
        'usage_limit'      => 'integer',
        'used_count'       => 'integer',
        'start_at'         => 'datetime',
        'end_at'           => 'datetime',
        'is_active'        => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Các voucher đang hoạt động, trong thời hạn và còn lượt dùng */
    public function scopeAvailable(Builder $query, ?CarbonInterface $at = null): Builder
    {
        $now = $at ?? now();

        return $query
            ->where('is_active', true)
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->where(function (Builder $q) {
                $q->whereNull('usage_limit')
                    ->orWhereColumn('used_count', '<', 'usage_limit');
            });
    }

    public function hasRemainingUsage(): bool
    {
        return $this->usage_limit === null || $this->used_count < $this->usage_limit;
    }

    public function getRemainingUsesAttribute(): ?int
    {
        if ($this->usage_limit === null) {
            return null;
        }

        return max(0, $this->usage_limit - $this->used_count);
    }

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
        if (!$this->hasRemainingUsage()) {
            return 'exhausted';
        }

        return 'running';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_key) {
            'running'   => 'Đang hiệu lực',
            'upcoming'  => 'Sắp diễn ra',
            'ended'     => 'Hết hạn',
            'exhausted' => 'Hết lượt',
            default     => 'Đang tắt',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status_key) {
            'running'   => 'success',
            'upcoming'  => 'info text-dark',
            'exhausted' => 'warning text-dark',
            'ended'     => 'secondary',
            default     => 'danger',
        };
    }

    public function getDiscountLabelAttribute(): string
    {
        if ($this->discount_type === self::TYPE_PERCENT) {
            $label = '-' . $this->discount_value . '%';
            if ($this->max_discount) {
                $label .= ' (tối đa ' . number_format($this->max_discount, 0, ',', '.') . 'đ)';
            }

            return $label;
        }

        return '-' . number_format($this->discount_value, 0, ',', '.') . 'đ';
    }
}
