<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending'    => 'Chờ xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao hàng',
        'completed'  => 'Hoàn thành',
        'cancelled'  => 'Đã hủy',
    ];

    public const STATUS_LABELS = [
        'pending'    => 'Chờ xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao hàng',
        'completed'  => 'Hoàn thành',
        'cancelled'  => 'Đã hủy',
    ];

    public const PAYMENT_LABELS = [
        'COD'           => 'Thanh toán khi nhận hàng (COD)',
        'BANK_TRANSFER' => 'Chuyển khoản ngân hàng',
    ];

    protected $fillable = [
        'order_code', 'user_id', 'customer_name', 'customer_phone', 'customer_address',
        'total_amount', 'payment_method', 'status', 'note',
    ];

    protected $casts = [
        'total_amount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Trả về class Bootstrap cho badge trạng thái (dùng trong view: bg-{{ $order->status_color }})
     * Thêm "text-dark" cho màu sáng để chữ hiển thị rõ.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'warning text-dark',
            'processing' => 'info text-dark',
            'shipping'   => 'primary',
            'completed'  => 'success',
            'cancelled'  => 'danger',
            default      => 'secondary',
        };
    }

    /** Khách chỉ được tự hủy khi đơn còn "Chờ xác nhận" (chưa trừ kho) */
    public function getCanCancelAttribute(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Trả về các trạng thái tiếp theo hợp lệ từ trạng thái hiện tại.
     * Admin dùng để hiển thị nút cập nhật trạng thái đơn hàng.
     */
    public function nextStatuses(): array
    {
        return match ($this->status) {
            'pending'    => ['processing' => 'Đang xử lý', 'cancelled' => 'Đã hủy'],
            'processing' => ['shipping'   => 'Đang giao hàng', 'cancelled' => 'Đã hủy'],
            'shipping'   => ['completed'  => 'Hoàn thành'],
            default      => [],
        };
    }

    /**
     * Trả về class màu Bootstrap theo trạng thái (dùng cho progress bar trong dashboard).
     */
    public static function colorOf(string $status): string
    {
        return match ($status) {
            'pending'    => 'warning',
            'processing' => 'info',
            'shipping'   => 'primary',
            'completed'  => 'success',
            'cancelled'  => 'danger',
            default      => 'secondary',
        };
    }

    /** Sinh mã đơn: HBC-yymmdd + 4 số ngẫu nhiên, đảm bảo không trùng */
    public static function generateCode(): string
    {
        do {
            $code = 'HBC-' . now()->format('ymd') . random_int(1000, 9999);
        } while (static::where('order_code', $code)->exists());

        return $code;
    }
}
