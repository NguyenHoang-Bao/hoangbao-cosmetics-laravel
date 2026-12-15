<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Voucher;
use App\Services\SepayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SepayVietQrPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private User $customer;
    private Category $category;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sepay.api_key'        => 'TEST_SEPAY_SECRET_KEY',
            'sepay.bank_code'      => 'VCB',
            'sepay.bank_name'      => 'Vietcombank',
            'sepay.account_no'     => '0359490221',
            'sepay.account_name'   => 'SHOP COSMETICS',
            'sepay.expire_minutes' => 15,
            'sepay.auto_approve'   => true,
            'sepay.order_prefix'   => 'HBC',
        ]);

        $this->admin = User::create([
            'name' => 'Admin', 'username' => 'admin_sp', 'email' => 'admin_sp@test.vn',
            'password' => '123456', 'role' => User::ROLE_ADMIN, 'status' => 'active',
        ]);
        $this->staff = User::create([
            'name' => 'Staff', 'username' => 'staff_sp', 'email' => 'staff_sp@test.vn',
            'password' => '123456', 'role' => User::ROLE_STAFF, 'status' => 'active',
        ]);
        $this->customer = User::create([
            'name' => 'Khách QR', 'username' => 'khach_qr', 'email' => 'khach_qr@test.vn',
            'password' => '123456', 'role' => User::ROLE_CUSTOMER, 'status' => 'active',
        ]);

        $this->category = Category::create(['name' => 'Serum', 'slug' => 'serum', 'status' => 'active']);
        $this->product  = Product::create([
            'category_id'    => $this->category->id,
            'name'           => 'Serum Vitamin C',
            'slug'           => 'serum-vitamin-c',
            'price'          => 250000,
            'original_price' => 300000,
            'stock'          => 5,
            'status'         => 'active',
        ]);
    }

    public function test_vietqr_checkout_redirects_to_qr_page_and_blocks_manual_approval_before_payment(): void
    {
        $response = $this->actingAs($this->customer)
            ->withSession(['cart' => [$this->product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách QR',
                'customer_phone'   => '0912345678',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'BANK_TRANSFER',
            ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.payment', $order));

        $this->assertSame('pending', $order->status);
        $this->assertSame(Order::PAYMENT_PENDING, $order->payment_status);
        $this->assertNotNull($order->payment_expired_at);
        $this->assertSame(500000, $order->total_amount);

        // Trang QR hiển thị link ảnh qr.sepay.vn và nội dung chuyển khoản chuẩn không dấu gạch
        $this->actingAs($this->customer)
            ->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertSee('https://qr.sepay.vn/img', false)
            ->assertSee($order->transfer_content);

        // Staff / Admin không thể duyệt thủ công đơn chuyển khoản khi chưa thanh toán
        $this->actingAs($this->staff)
            ->patch(route('staff.orders.updateStatus', $order), ['status' => 'processing'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(5, $this->product->fresh()->stock);
    }

    public function test_sepay_webhook_verifies_auth_auto_approves_order_deducts_stock_and_is_idempotent(): void
    {
        $this->actingAs($this->customer)
            ->withSession(['cart' => [$this->product->id => 2]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách QR',
                'customer_phone'   => '0912345678',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'BANK_TRANSFER',
            ]);

        $order = Order::firstOrFail();

        // 1. Sai API key -> 401
        $this->postJson(route('api.webhooks.sepay'), ['id' => 1001], [
            'Authorization' => 'Apikey WRONG_KEY',
        ])->assertUnauthorized();

        // 2. Chuyển thiếu tiền -> lưu log underpaid, đơn vẫn pending & chưa trừ kho
        $this->postJson(route('api.webhooks.sepay'), [
            'id'              => 1002,
            'gateway'         => 'Vietcombank',
            'transactionDate' => now()->format('Y-m-d H:i:s'),
            'accountNumber'   => '0359490221',
            'content'         => 'MBVCB.9999 ' . $order->transfer_content . ' chuyen thieu',
            'transferType'    => 'in',
            'transferAmount'  => 200000,
            'referenceCode'   => 'REF_UNDERPAID',
        ], [
            'Authorization' => 'Apikey TEST_SEPAY_SECRET_KEY',
        ])->assertOk()
            ->assertJson(['success' => true, 'status' => PaymentTransaction::STATUS_UNDERPAID]);

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(Order::PAYMENT_PENDING, $order->fresh()->payment_status);
        $this->assertSame(5, $this->product->fresh()->stock);

        // 3. Chuyển đủ tiền -> tự động đánh dấu PAID + tự động duyệt đơn (processing) + trừ kho (5 -> 3)
        $validPayload = [
            'id'              => 1003,
            'gateway'         => 'Vietcombank',
            'transactionDate' => now()->format('Y-m-d H:i:s'),
            'accountNumber'   => '0359490221',
            'content'         => 'MBVCB.88888 ' . $order->transfer_content . ' thanh toan don',
            'transferType'    => 'in',
            'transferAmount'  => 500000,
            'referenceCode'   => 'REF_SUCCESS_1003',
        ];

        $this->postJson(route('api.webhooks.sepay'), $validPayload, [
            'Authorization' => 'Apikey TEST_SEPAY_SECRET_KEY',
        ])->assertOk()
            ->assertJson([
                'success'            => true,
                'status'             => PaymentTransaction::STATUS_PROCESSED,
                'order_code_matched' => $order->order_code,
            ]);

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame('processing', $order->status);
        $this->assertSame(3, $this->product->fresh()->stock);

        // 4. SePay retry bắn lại cùng sepay_id=1003 -> idempotent, không trừ kho lần 2
        $this->postJson(route('api.webhooks.sepay'), $validPayload, [
            'Authorization' => 'Apikey TEST_SEPAY_SECRET_KEY',
        ])->assertOk()
            ->assertJson(['success' => true, 'sepay_id' => 1003]);

        $this->assertSame(3, $this->product->fresh()->stock);
        $this->assertSame(1, PaymentTransaction::where('sepay_id', 1003)->count());

        // 5. Polling API báo is_paid = true kèm redirect_url
        $this->actingAs($this->customer)
            ->getJson(route('checkout.payment.status', $order))
            ->assertOk()
            ->assertJson([
                'is_paid'      => true,
                'status'       => 'processing',
                'redirect_url' => route('checkout.success', $order),
            ]);

        // 6. Khách không thể tự hủy đơn đã thanh toán
        $this->actingAs($this->customer)
            ->patch(route('orders.cancel', $order))
            ->assertForbidden();

        // 7. Admin hủy đơn đã thanh toán -> hoàn kho (3 -> 5) & chuyển payment_status -> refund_pending -> xác nhận hoàn tiền
        $this->actingAs($this->admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status'        => 'cancelled',
                'cancel_reason' => 'Khách yêu cầu hủy',
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame(Order::PAYMENT_REFUND_PENDING, $order->payment_status);
        $this->assertSame(5, $this->product->fresh()->stock);

        $this->actingAs($this->admin)
            ->patch(route('admin.orders.refund', $order), ['refund_note' => 'Đã CK hoàn 500k'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::PAYMENT_REFUNDED, $order->fresh()->payment_status);

        // 8. Màn hình Admin đối soát giao dịch SePay render thành công
        $this->actingAs($this->admin)
            ->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('REF_SUCCESS_1003')
            ->assertSee($order->order_code);
    }

    public function test_overdue_vietqr_order_auto_expires_releases_quota_and_logs_late_payment(): void
    {
        $promo = Promotion::create([
            'name'           => 'Flash Sale QR',
            'slug'           => 'flash-sale-qr',
            'discount_type'  => 'percent',
            'discount_value' => 20, // 250k -> 200k
            'scope'          => 'all',
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
            'max_uses'       => 2,
        ]);

        $voucher = Voucher::create([
            'code'             => 'QR50K',
            'name'             => 'Giảm 50K',
            'discount_type'    => 'fixed',
            'discount_value'   => 50000,
            'min_order_amount' => 100000,
            'usage_limit'      => 1,
            'start_at'         => now()->subHour(),
            'end_at'           => now()->addDay(),
            'is_active'        => true,
        ]);

        $this->actingAs($this->customer)
            ->withSession(['cart' => [$this->product->id => 1], 'checkout_voucher' => 'QR50K'])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách QR',
                'customer_phone'   => '0912345678',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'BANK_TRANSFER',
            ]);

        $order = Order::firstOrFail();
        $this->assertSame(150000, $order->total_amount); // 200k - 50k
        $this->assertSame(1, $promo->fresh()->used_count);
        $this->assertSame(1, $voucher->fresh()->used_count);
        $this->assertSame(4, $this->product->fresh()->availableStock());

        // Giả lập quá hạn 15 phút
        Order::whereKey($order->id)->update(['payment_expired_at' => now()->subMinute()]);

        // Gọi polling status -> hệ thống tự động hủy đơn & hoàn giữ chỗ + suất sale + voucher
        $this->actingAs($this->customer)
            ->getJson(route('checkout.payment.status', $order))
            ->assertOk()
            ->assertJson([
                'is_paid'        => false,
                'is_expired'     => true,
                'status'         => 'cancelled',
                'payment_status' => Order::PAYMENT_EXPIRED,
            ]);

        $this->assertSame(0, $promo->fresh()->used_count);
        $this->assertSame(0, $voucher->fresh()->used_count);
        $this->assertSame(5, $this->product->fresh()->availableStock());

        // Nếu khách vẫn chuyển khoản muộn sau khi đơn hết hạn -> Webhook lưu log expired_order để Admin đối soát
        $this->postJson(route('api.webhooks.sepay'), [
            'id'              => 2001,
            'gateway'         => 'Vietcombank',
            'transactionDate' => now()->format('Y-m-d H:i:s'),
            'accountNumber'   => '0359490221',
            'content'         => $order->transfer_content,
            'transferType'    => 'in',
            'transferAmount'  => 150000,
            'referenceCode'   => 'REF_LATE_2001',
        ], [
            'Authorization' => 'Apikey TEST_SEPAY_SECRET_KEY',
        ])->assertOk()
            ->assertJson(['success' => true, 'status' => PaymentTransaction::STATUS_EXPIRED_ORDER]);

        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_guest_can_cancel_unpaid_vietqr_order_from_payment_page(): void
    {
        $this->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách vãng lai',
                'customer_phone'   => '0988888888',
                'customer_address' => 'Hà Nội',
                'payment_method'   => 'BANK_TRANSFER',
            ]);

        $order = Order::firstOrFail();

        $this->patch(route('checkout.payment.cancel', $order))
            ->assertRedirect(route('checkout.payment', $order))
            ->assertSessionHas('success');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(Order::PAYMENT_UNPAID, $order->fresh()->payment_status);
        $this->assertSame(5, $this->product->fresh()->availableStock());
    }

    public function test_webhook_auth_supports_apache_redirect_header_x_api_key_and_diagnoses_failures(): void
    {
        $service = app(SepayService::class);

        // 1. REDIRECT_HTTP_AUTHORIZATION (Apache/CGI rewrite fallback)
        $apacheReq = Request::create('/api/webhooks/sepay', 'POST', [], [], [], [
            'REDIRECT_HTTP_AUTHORIZATION' => 'Apikey TEST_SEPAY_SECRET_KEY',
        ]);
        $this->assertTrue($service->verifyWebhookAuth($apacheReq));
        $this->assertNull($service->diagnoseWebhookAuthFailure($apacheReq));

        // 2. X-Api-Key fallback khi proxy cắt header Authorization
        $this->postJson(route('api.webhooks.sepay'), [
            'id'             => 3001,
            'transferType'   => 'out',
            'transferAmount' => 0,
        ], [
            'X-Api-Key' => 'TEST_SEPAY_SECRET_KEY',
        ])->assertOk()->assertJson(['success' => true, 'status' => PaymentTransaction::STATUS_IGNORED]);

        // 3. Chẩn đoán lý do 401 rõ ràng
        $missingHeader = Request::create('/api/webhooks/sepay', 'POST');
        $this->assertSame('missing_authorization_header', $service->diagnoseWebhookAuthFailure($missingHeader));

        $badFormat = Request::create('/api/webhooks/sepay', 'POST', [], [], [], [
            'HTTP_AUTHORIZATION' => 'Basic abc123',
        ]);
        $this->assertSame('invalid_authorization_format', $service->diagnoseWebhookAuthFailure($badFormat));

        $wrongKey = Request::create('/api/webhooks/sepay', 'POST', [], [], [], [
            'HTTP_AUTHORIZATION' => 'Apikey WRONG',
        ]);
        $this->assertSame('api_key_mismatch', $service->diagnoseWebhookAuthFailure($wrongKey));

        config(['sepay.api_key' => '']);
        $this->assertSame('missing_server_api_key', $service->diagnoseWebhookAuthFailure($apacheReq));
    }

    public function test_payment_page_uses_relative_polling_url_and_can_disable_webhook_mail(): void
    {
        Mail::fake();
        config(['sepay.send_confirmation_mail' => false]);

        $this->actingAs($this->customer)
            ->withSession(['cart' => [$this->product->id => 1]])
            ->post(route('checkout.store'), [
                'customer_name'    => 'Khách HTTPS',
                'customer_phone'   => '0912345678',
                'customer_email'   => 'https@test.vn',
                'customer_address' => 'TP.HCM',
                'payment_method'   => 'BANK_TRANSFER',
            ]);

        $order = Order::firstOrFail();

        // Polling URL phải là đường dẫn tương đối để không bị Mixed Content khi chạy HTTPS
        $relativeStatusUrl = route('checkout.payment.status', $order, false);
        $this->actingAs($this->customer)
            ->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertSee(json_encode($relativeStatusUrl), false);

        // Khi SEPAY_SEND_CONFIRMATION_MAIL=false -> vẫn duyệt đơn bình thường và không gọi SMTP
        $this->postJson(route('api.webhooks.sepay'), [
            'id'              => 3002,
            'gateway'         => 'Vietcombank',
            'transactionDate' => now()->format('Y-m-d H:i:s'),
            'accountNumber'   => '0359490221',
            'content'         => $order->transfer_content,
            'transferType'    => 'in',
            'transferAmount'  => (int) $order->total_amount,
        ], [
            'Authorization' => 'Apikey TEST_SEPAY_SECRET_KEY',
        ])->assertOk();

        $this->assertSame(Order::PAYMENT_PAID, $order->fresh()->payment_status);
        Mail::assertNothingSent();
    }
}
