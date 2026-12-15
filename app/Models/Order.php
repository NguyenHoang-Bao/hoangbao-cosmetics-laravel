<?php

namespace App\Models;

use App\Services\OrderService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_LABELS = [
        'pending'    => 'Chờ xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao hàng',
        'completed'  => 'Hoàn thành',
        'cancelled'  => 'Đã hủy',
    ];

    /** Alias của STATUS_LABELS để giữ tương thích ngược với các view cũ */
    public const STATUSES = self::STATUS_LABELS;

    public const PAYMENT_LABELS = [
        'COD'           => 'Thanh toán khi nhận hàng (COD)',
        'BANK_TRANSFER' => 'Chuyển khoản VietQR (SePay)',
    ];

    public const PAYMENT_UNPAID         = 'unpaid';
    public const PAYMENT_PENDING        = 'pending';
    public const PAYMENT_PAID           = 'paid';
    public const PAYMENT_EXPIRED        = 'expired';
    public const PAYMENT_REFUND_PENDING = 'refund_pending';
    public const PAYMENT_REFUNDED       = 'refunded';

    public const PAYMENT_STATUS_LABELS = [
        self::PAYMENT_UNPAID         => 'Chưa thanh toán',
        self::PAYMENT_PENDING        => 'Chờ thanh toán QR',
        self::PAYMENT_PAID           => 'Đã thanh toán',
        self::PAYMENT_EXPIRED        => 'Hết hạn thanh toán',
        self::PAYMENT_REFUND_PENDING => 'Chờ hoàn tiền',
        self::PAYMENT_REFUNDED       => 'Đã hoàn tiền',
    ];

    protected $fillable = [
        'order_code', 'user_id', 'voucher_id', 'voucher_code', 'customer_name', 'customer_phone', 'customer_email', 'customer_address',
        'total_amount', 'discount_amount', 'payment_method', 'payment_status', 'paid_at', 'payment_expired_at',
        'status', 'note',
    ];

    protected $casts = [
        'total_amount'       => 'integer',
        'discount_amount'    => 'integer',
        'paid_at'            => 'datetime',
        'payment_expired_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function isBankTransfer(): bool
    {
        return $this->payment_method === 'BANK_TRANSFER';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    public function isPaymentPending(): bool
    {
        return $this->payment_status === self::PAYMENT_PENDING;
    }

    public function isPaymentExpired(): bool
    {
        return $this->payment_status === self::PAYMENT_EXPIRED
            || ($this->isBankTransfer()
                && $this->status === 'pending'
                && $this->isPaymentPending()
                && $this->payment_expired_at !== null
                && now()->greaterThanOrEqualTo($this->payment_expired_at));
    }

    /** Đơn chuyển khoản còn chờ quét QR thanh toán (chưa hết hạn, tổng tiền > 0) */
    public function needsOnlinePayment(): bool
    {
        return $this->isBankTransfer()
            && $this->status === 'pending'
            && $this->isPaymentPending()
            && $this->total_amount > 0
            && !$this->isPaymentExpired();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_method] ?? $this->payment_method;
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        $key = $this->payment_status ?: self::PAYMENT_UNPAID;

        return self::PAYMENT_STATUS_LABELS[$key] ?? $key;
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return match ($this->payment_status ?: self::PAYMENT_UNPAID) {
            self::PAYMENT_PAID           => 'success',
            self::PAYMENT_PENDING        => 'warning text-dark',
            self::PAYMENT_EXPIRED        => 'secondary',
            self::PAYMENT_REFUND_PENDING => 'danger',
            self::PAYMENT_REFUNDED       => 'info text-dark',
            default                      => 'light text-dark border',
        };
    }

    /** Nội dung chuyển khoản không dấu gạch để mọi app ngân hàng giữ nguyên */
    public function getTransferContentAttribute(): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', (string) $this->order_code));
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

    /** Khách chỉ được tự hủy khi đơn còn "Chờ xác nhận" (chưa trừ kho) VÀ chưa thanh toán online */
    public function getCanCancelAttribute(): bool
    {
        return $this->status === 'pending' && !$this->isPaid();
    }

    /**
     * Trả về MÃ các trạng thái tiếp theo hợp lệ từ trạng thái hiện tại
     * (quy trình nằm trong OrderService::TRANSITIONS).
     */
    public function nextStatuses(): array
    {
        $next = OrderService::nextStatuses($this->status);

        // Chặn duyệt thủ công đơn chuyển khoản khi khách chưa thanh toán
        if ($this->status === 'pending' && $this->isBankTransfer() && !$this->isPaid()) {
            $next = array_values(array_filter($next, fn (string $st) => $st !== 'processing'));
        }

        return $next;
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
        $prefix = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', (string) config('sepay.order_prefix', 'HBC'))) ?: 'HBC';

        do {
            $code = $prefix . '-' . now()->format('ymd') . random_int(1000, 9999);
        } while (static::where('order_code', $code)->exists());

        return $code;
    }
}
