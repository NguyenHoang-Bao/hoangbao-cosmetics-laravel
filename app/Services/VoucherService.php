<?php

namespace App\Services;

use App\Models\Voucher;
use RuntimeException;

/**
 * Nghiệp vụ kiểm tra & tính toán Mã giảm giá (Voucher / Coupon) tại trang Thanh toán.
 */
class VoucherService
{
    public const SESSION_KEY = 'checkout_voucher';

    public static function normalizeCode(?string $code): string
    {
        return strtoupper(trim((string) $code));
    }

    /**
     * Kiểm tra mã giảm giá với tổng tạm tính đơn hàng.
     *
     * @throws RuntimeException với thông báo lỗi tiếng Việt cụ thể khi không hợp lệ
     */
    public function validate(string $rawCode, int $subtotal, bool $lock = false): Voucher
    {
        $code = self::normalizeCode($rawCode);

        if ($code === '') {
            throw new RuntimeException('Vui lòng nhập mã giảm giá.');
        }

        $query = Voucher::where('code', $code);
        if ($lock) {
            $query->lockForUpdate();
        }

        $voucher = $query->first();

        if (!$voucher) {
            throw new RuntimeException("Mã giảm giá \"{$code}\" không tồn tại.");
        }
        if (!$voucher->is_active) {
            throw new RuntimeException("Mã giảm giá \"{$code}\" hiện đang tạm ngưng.");
        }

        $now = now();
        if ($voucher->start_at && $now->lt($voucher->start_at)) {
            throw new RuntimeException("Mã giảm giá \"{$code}\" chưa đến thời gian áp dụng.");
        }
        if ($voucher->end_at && $now->gt($voucher->end_at)) {
            throw new RuntimeException("Mã giảm giá \"{$code}\" đã hết hạn sử dụng.");
        }
        if (!$voucher->hasRemainingUsage()) {
            throw new RuntimeException("Mã giảm giá \"{$code}\" đã hết lượt sử dụng.");
        }
        if ($subtotal < $voucher->min_order_amount) {
            $min = number_format($voucher->min_order_amount, 0, ',', '.');
            throw new RuntimeException("Đơn hàng cần tối thiểu {$min}₫ để dùng mã \"{$code}\".");
        }

        return $voucher;
    }

    /** Tính số tiền giảm (VNĐ), không vượt quá tổng tạm tính */
    public function calculateDiscount(Voucher $voucher, int $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        if ($voucher->discount_type === Voucher::TYPE_PERCENT) {
            $percent  = max(0, min(90, $voucher->discount_value));
            $discount = (int) round($subtotal * $percent / 100);
            if ($voucher->max_discount !== null && $voucher->max_discount > 0) {
                $discount = min($discount, $voucher->max_discount);
            }
        } else {
            $discount = max(0, $voucher->discount_value);
        }

        return min($subtotal, $discount);
    }

    public function sessionCode(): ?string
    {
        $code = session(self::SESSION_KEY);

        return is_string($code) && $code !== '' ? $code : null;
    }

    public function rememberCode(string $code): void
    {
        session([self::SESSION_KEY => self::normalizeCode($code)]);
    }

    public function forgetCode(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
