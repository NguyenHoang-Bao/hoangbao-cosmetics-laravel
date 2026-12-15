<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Nghiệp vụ tạo mã VietQR động & xử lý Webhook tự động từ SePay.
 */
class SepayService
{
    public function __construct(private OrderService $orderService) {}

    /** Tạo URL ảnh mã VietQR động của SePay cho 1 đơn hàng */
    public function buildQrUrl(Order $order): string
    {
        $base = rtrim((string) config('sepay.qr_base_url', 'https://qr.sepay.vn/img'), '/');

        $query = http_build_query([
            'acc'      => (string) config('sepay.account_no'),
            'bank'     => (string) config('sepay.bank_code'),
            'amount'   => max(0, (int) $order->total_amount),
            'des'      => $order->transfer_content,
            'template' => (string) config('sepay.qr_template', 'compact'),
        ]);

        return $base . '?' . $query;
    }

    /**
     * Xác thực Header Authorization từ SePay Webhook.
     * Hỗ trợ "Authorization: Apikey <KEY>" (mặc định SePay), "Authorization: Bearer <KEY>",
     * fallback đọc REDIRECT_HTTP_AUTHORIZATION / apache_request_headers() khi chạy sau Apache/Proxy,
     * và header X-Api-Key nếu proxy cắt mất Authorization.
     */
    public function verifyWebhookAuth(Request $request): bool
    {
        return $this->diagnoseWebhookAuthFailure($request) === null;
    }

    /**
     * Trả về mã lý do xác thực thất bại (không lộ giá trị key) để ghi log chẩn đoán,
     * hoặc null nếu hợp lệ.
     */
    public function diagnoseWebhookAuthFailure(Request $request): ?string
    {
        $expectedKey = trim((string) config('sepay.api_key', ''));
        if ($expectedKey === '') {
            return 'missing_server_api_key';
        }

        $header = $this->extractAuthorizationHeader($request);
        if ($header !== '') {
            if (!preg_match('/^(?:Apikey|Bearer)\s+(.+)$/i', $header, $matches)) {
                return 'invalid_authorization_format';
            }

            return hash_equals($expectedKey, trim($matches[1]))
                ? null
                : 'api_key_mismatch';
        }

        $altKey = trim((string) $request->header('X-Api-Key', ''));
        if ($altKey !== '') {
            return hash_equals($expectedKey, $altKey)
                ? null
                : 'api_key_mismatch';
        }

        return 'missing_authorization_header';
    }

    private function extractAuthorizationHeader(Request $request): string
    {
        foreach ([
            $request->header('Authorization'),
            $request->server('HTTP_AUTHORIZATION'),
            $request->server('REDIRECT_HTTP_AUTHORIZATION'),
        ] as $candidate) {
            $value = trim((string) $candidate);
            if ($value !== '') {
                return $value;
            }
        }

        if (function_exists('apache_request_headers')) {
            $headers = @apache_request_headers();
            if (is_array($headers)) {
                foreach ($headers as $name => $value) {
                    if (strcasecmp((string) $name, 'Authorization') === 0 && trim((string) $value) !== '') {
                        return trim((string) $value);
                    }
                }
            }
        }

        return '';
    }

    /**
     * Tách mã đơn hàng từ nội dung chuyển khoản (VD: "MBVCB.12345 HBC2612131234 CT" -> "HBC-2612131234").
     * Hỗ trợ cả dạng có dấu gạch (HBC-2612131234), dấu cách (HBC 2612131234) và viết liền (HBC2612131234).
     */
    public function extractOrderCode(string $content, ?string $sepayCode = null): ?string
    {
        $prefix = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', (string) config('sepay.order_prefix', 'HBC'))) ?: 'HBC';
        $quoted = preg_quote($prefix, '/');
        $haystack = trim(($sepayCode ?? '') . ' ' . $content);

        // Khớp mã sinh chuẩn của hệ thống: PREFIX + optional(-/space) + 10 chữ số (yymmdd + 4 số)
        if (preg_match('/\b' . $quoted . '[\s\-_]?(\d{6,14})\b/i', $haystack, $m)) {
            $normalized = $prefix . '-' . $m[1];
            if (Order::where('order_code', $normalized)->exists()) {
                return $normalized;
            }

            $compact = $prefix . $m[1];
            if (Order::where('order_code', $compact)->exists()) {
                return $compact;
            }

            return $normalized;
        }

        return null;
    }

    /**
     * Xử lý payload Webhook từ SePay một cách idempotent & an toàn trong DB Transaction.
     *
     * Payload chuẩn của SePay:
     * {
     *   "id": 92704,
     *   "gateway": "Vietcombank",
     *   "transactionDate": "2026-12-13 14:02:37",
     *   "accountNumber": "0359490221",
     *   "code": null,
     *   "content": "HBC2612131234",
     *   "transferType": "in",
     *   "transferAmount": 250000,
     *   "referenceCode": "MBVCB.3278907687",
     *   "subAccount": null
     * }
     */
    public function handleWebhook(array $payload): PaymentTransaction
    {
        $sepayId = (int) ($payload['id'] ?? 0);
        if ($sepayId <= 0) {
            throw new RuntimeException('Payload SePay thiếu mã giao dịch (id).');
        }

        // 1. Idempotency: nếu giao dịch này đã từng được xử lý thì trả về bản ghi cũ luôn
        $existing = PaymentTransaction::where('sepay_id', $sepayId)->first();
        if ($existing) {
            return $existing;
        }

        $transferType   = strtolower(trim((string) ($payload['transferType'] ?? '')));
        $transferAmount = (int) round((float) ($payload['transferAmount'] ?? 0));
        $content        = trim((string) ($payload['content'] ?? ''));
        $sepayCode      = isset($payload['code']) ? trim((string) $payload['code']) : null;
        $accountNumber  = trim((string) ($payload['accountNumber'] ?? ''));
        $gateway        = trim((string) ($payload['gateway'] ?? ''));
        $referenceCode  = isset($payload['referenceCode']) ? trim((string) $payload['referenceCode']) : null;
        $subAccount     = isset($payload['subAccount']) ? trim((string) $payload['subAccount']) : null;
        $txDate         = $this->parseTransactionDate($payload['transactionDate'] ?? null);

        $baseAttributes = [
            'sepay_id'         => $sepayId,
            'gateway'          => $gateway !== '' ? $gateway : null,
            'transaction_date' => $txDate,
            'account_number'   => $accountNumber !== '' ? $accountNumber : null,
            'sub_account'      => $subAccount !== '' ? $subAccount : null,
            'transfer_type'    => $transferType !== '' ? $transferType : 'unknown',
            'transfer_amount'  => max(0, $transferAmount),
            'content'          => $content !== '' ? $content : null,
            'reference_code'   => $referenceCode !== '' ? $referenceCode : null,
            'raw_payload'      => $payload,
        ];

        // 2. Chỉ xử lý giao dịch tiền VÀO ('in')
        if ($transferType !== 'in') {
            return PaymentTransaction::create($baseAttributes + [
                'status' => PaymentTransaction::STATUS_IGNORED,
                'note'   => 'Bỏ qua giao dịch tiền ra / không phải chuyển khoản vào.',
            ]);
        }

        // 3. Nếu cấu hình STK và payload có gửi STK -> kiểm tra khớp tài khoản nhận
        $configuredAccount = preg_replace('/\D/', '', (string) config('sepay.account_no', ''));
        $incomingAccount   = preg_replace('/\D/', '', $accountNumber);
        if ($configuredAccount !== '' && $incomingAccount !== '' && $configuredAccount !== $incomingAccount) {
            return PaymentTransaction::create($baseAttributes + [
                'status' => PaymentTransaction::STATUS_IGNORED,
                'note'   => "Tài khoản nhận ({$accountNumber}) không khớp tài khoản shop.",
            ]);
        }

        // 4. Tách mã đơn hàng từ nội dung chuyển khoản
        $matchedCode = $this->extractOrderCode($content, $sepayCode);
        if ($matchedCode === null) {
            return PaymentTransaction::create($baseAttributes + [
                'status' => PaymentTransaction::STATUS_UNMATCHED,
                'note'   => 'Không tìm thấy mã đơn hàng hợp lệ trong nội dung chuyển khoản.',
            ]);
        }

        return DB::transaction(function () use ($baseAttributes, $sepayId, $matchedCode, $transferAmount, $gateway, $referenceCode) {
            // Re-check idempotency bên trong transaction chống race condition webhook bắn song song
            if ($dup = PaymentTransaction::where('sepay_id', $sepayId)->lockForUpdate()->first()) {
                return $dup;
            }

            $order = Order::where('order_code', $matchedCode)->lockForUpdate()->first();

            if (!$order) {
                return PaymentTransaction::create($baseAttributes + [
                    'order_code_matched' => $matchedCode,
                    'status'             => PaymentTransaction::STATUS_UNMATCHED,
                    'note'               => "Không tìm thấy đơn hàng {$matchedCode} trong hệ thống.",
                ]);
            }

            // Đơn đã được thanh toán từ trước
            if ($order->isPaid()) {
                return PaymentTransaction::create($baseAttributes + [
                    'order_id'           => $order->id,
                    'order_code_matched' => $order->order_code,
                    'status'             => PaymentTransaction::STATUS_IGNORED,
                    'note'               => 'Đơn hàng đã được thanh toán trước đó (cần đối soát nếu khách chuyển 2 lần).',
                ]);
            }

            // Đơn không phải phương thức chuyển khoản (VD COD) nhưng khách chuyển nhầm
            if (!$order->isBankTransfer()) {
                return PaymentTransaction::create($baseAttributes + [
                    'order_id'           => $order->id,
                    'order_code_matched' => $order->order_code,
                    'status'             => PaymentTransaction::STATUS_UNMATCHED,
                    'note'               => 'Đơn hàng có phương thức COD nhưng nhận được chuyển khoản — cần Admin đối soát.',
                ]);
            }

            // Đơn đã bị hủy hoặc đã hết hạn thanh toán
            if ($order->status === 'cancelled' || $order->payment_status === Order::PAYMENT_EXPIRED) {
                return PaymentTransaction::create($baseAttributes + [
                    'order_id'           => $order->id,
                    'order_code_matched' => $order->order_code,
                    'status'             => PaymentTransaction::STATUS_EXPIRED_ORDER,
                    'note'               => 'Khách chuyển khoản sau khi đơn đã hủy/hết hạn — cần Admin đối soát hoàn tiền.',
                ]);
            }

            // Kiểm tra số tiền chuyển (cộng dồn các giao dịch hợp lệ hoặc kiểm tra đủ số tiền đơn)
            if ($transferAmount < $order->total_amount) {
                $missing = $order->total_amount - $transferAmount;
                $note    = 'Chuyển thiếu tiền: nhận ' . number_format($transferAmount, 0, ',', '.') . '₫ / cần '
                    . number_format($order->total_amount, 0, ',', '.') . '₫ (thiếu '
                    . number_format($missing, 0, ',', '.') . '₫).';

                return PaymentTransaction::create($baseAttributes + [
                    'order_id'           => $order->id,
                    'order_code_matched' => $order->order_code,
                    'status'             => PaymentTransaction::STATUS_UNDERPAID,
                    'note'               => $note,
                ]);
            }

            // Số tiền hợp lệ (>= total_amount) -> ghi nhận ĐÃ THANH TOÁN
            $paidAt  = now();
            $refText = $referenceCode ? " (Mã GD: {$referenceCode})" : '';
            $logLine = '[SePay xác nhận thanh toán - ' . $paidAt->format('d/m/Y H:i') . '] Nhận '
                . number_format($transferAmount, 0, ',', '.') . '₫ qua ' . ($gateway ?: 'Ngân hàng') . $refText . '.';

            $orderUpdate = [
                'payment_status' => Order::PAYMENT_PAID,
                'paid_at'        => $paidAt,
            ];
            $txStatus = PaymentTransaction::STATUS_PROCESSED;
            $txNote   = 'Thanh toán thành công.';

            // Tự động duyệt đơn (pending -> processing + trừ kho) ngay khi nhận tiền nếu bật auto_approve
            if ($order->status === 'pending' && (bool) config('sepay.auto_approve', true)) {
                $details = $order->details()->orderBy('product_id')->get();
                try {
                    $this->orderService->deductStockForDetails($details);
                    $orderUpdate['status'] = 'processing';
                    $logLine .= ' Hệ thống tự động duyệt đơn & trừ kho.';
                    $txNote   = 'Thanh toán thành công & tự động duyệt đơn.';
                } catch (RuntimeException $e) {
                    // Đã thu tiền nhưng kho thực tế không đủ (trường hợp hi hữu): vẫn đánh dấu PAID và cảnh báo Admin
                    Log::warning('SePay auto-approve stock shortage', [
                        'order_code' => $order->order_code,
                        'sepay_id'   => $sepayId,
                        'error'      => $e->getMessage(),
                    ]);
                    $logLine .= ' [CẢNH BÁO TỰ DUYỆT THẤT BẠI: ' . $e->getMessage() . ']';
                    $txStatus = PaymentTransaction::STATUS_STOCK_SHORTAGE;
                    $txNote   = 'Đã thu tiền nhưng không đủ kho để tự duyệt: ' . $e->getMessage();
                }
            }

            $orderUpdate['note'] = trim(($order->note ? $order->note . "\n" : '') . $logLine);
            $order->update($orderUpdate);

            $tx = PaymentTransaction::create($baseAttributes + [
                'order_id'           => $order->id,
                'order_code_matched' => $order->order_code,
                'status'             => $txStatus,
                'note'               => $txNote,
            ]);

            // Gửi email xác nhận thanh toán thành công sau khi commit & sau khi trả HTTP 200 cho SePay
            if (filled($order->customer_email) && (bool) config('sepay.send_confirmation_mail', true)) {
                $paidOrder = $order->fresh('details');
                DB::afterCommit(static function () use ($paidOrder): void {
                    app()->terminating(static function () use ($paidOrder): void {
                        if (! app()->runningInConsole() && function_exists('fastcgi_finish_request')) {
                            @fastcgi_finish_request();
                        }
                        app(ShopMailService::class)->sendOrderConfirmation($paidOrder);
                    });
                });
            }

            return $tx;
        });
    }

    private function parseTransactionDate(mixed $raw): ?Carbon
    {
        if (!is_string($raw) || trim($raw) === '') {
            return null;
        }

        try {
            return Carbon::parse($raw, config('app.timezone', 'Asia/Ho_Chi_Minh'));
        } catch (\Throwable) {
            return null;
        }
    }
}
