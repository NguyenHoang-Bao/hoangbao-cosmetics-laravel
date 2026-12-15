<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Mail\ResetPasswordMail;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ShopMailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

/**
 * Kiểm thử chức năng Quên mật khẩu & gửi Email xác nhận đơn hàng.
 * Chạy: php artisan test --filter=MailAndPasswordResetTest
 */
class MailAndPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'kem-duong'],
            ['name' => 'Kem dưỡng', 'status' => 'active'],
        );

        return Product::factory()->create([
            'category_id' => $category->id,
            'name'        => 'Kem dưỡng ẩm CeraVe',
            'price'       => 250000,
            'stock'       => 10,
            'status'      => 'active',
        ]);
    }

    /* ---------- 1. Quên mật khẩu & Đặt lại mật khẩu ---------- */

    public function test_forgot_password_page_is_accessible_and_linked_from_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'), false);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Quên Mật Khẩu');
    }

    public function test_active_user_receives_reset_password_email_and_can_reset_password(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email'    => 'khach@shop.vn',
            'password' => 'matkhaucu',
            'status'   => 'active',
        ]);

        $this->post(route('password.email'), ['email' => 'khach@shop.vn'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $capturedResetUrl = null;

        Mail::assertSent(ResetPasswordMail::class, function (ResetPasswordMail $mail) use ($user, &$capturedResetUrl) {
            $capturedResetUrl = $mail->resetUrl;

            return $mail->hasTo($user->email)
                && str_contains($mail->resetUrl, '/reset-password/');
        });

        $this->assertNotNull($capturedResetUrl);

        // Mở link từ email -> thấy form đặt lại mật khẩu
        $this->get($capturedResetUrl)
            ->assertOk()
            ->assertSee('Đặt Lại Mật Khẩu')
            ->assertSee($user->email);

        // Tách token từ URL /reset-password/{token}?email=...
        $path = (string) parse_url($capturedResetUrl, PHP_URL_PATH);
        $token = basename($path);

        // Gửi mật khẩu mới -> thành công & chuyển về trang đăng nhập
        $this->post(route('password.update'), [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'matkhaumoi123',
            'password_confirmation' => 'matkhaumoi123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('matkhaumoi123', $user->fresh()->password));

        // Token đã dùng không thể tái sử dụng
        $this->post(route('password.update'), [
            'token'                 => $token,
            'email'                 => $user->email,
            'password'              => 'matkhaukhac123',
            'password_confirmation' => 'matkhaukhac123',
        ])->assertSessionHasErrors('email');
    }

    public function test_unknown_or_blocked_email_does_not_receive_reset_email_and_hides_account_existence(): void
    {
        Mail::fake();

        User::factory()->create([
            'email'  => 'khoa@shop.vn',
            'status' => 'blocked',
        ]);

        $this->post(route('password.email'), ['email' => 'khongtontai@shop.vn'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->post(route('password.email'), ['email' => 'khoa@shop.vn'])
            ->assertRedirect()
            ->assertSessionHas('success');

        Mail::assertNothingSent();
    }

    public function test_invalid_reset_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'user@shop.vn']);
        Password::broker()->createToken($user);

        $this->post(route('password.update'), [
            'token'                 => 'token-gia-mao',
            'email'                 => $user->email,
            'password'              => 'matkhaumoi123',
            'password_confirmation' => 'matkhaumoi123',
        ])->assertSessionHasErrors('email');
    }

    public function test_forgot_password_endpoint_is_rate_limited(): void
    {
        Mail::fake();

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('password.email'), ['email' => 'ai@shop.vn'])->assertRedirect();
        }

        $this->post(route('password.email'), ['email' => 'ai@shop.vn'])->assertStatus(429);
    }

    /* ---------- 2. Email xác nhận đơn hàng ---------- */

    public function test_guest_checkout_with_email_saves_customer_email_and_sends_confirmation_mail(): void
    {
        Mail::fake();
        $product = $this->makeProduct();

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();

        $this->post(route('checkout.store'), [
            'customer_name'    => 'Khách Vãng Lai',
            'customer_phone'   => '0912345678',
            'customer_email'   => 'guest@shop.vn',
            'customer_address' => '140 Lê Trọng Tấn, Tân Phú',
            'payment_method'   => 'COD',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertNull($order->user_id);
        $this->assertSame('guest@shop.vn', $order->customer_email);

        Mail::assertSent(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) use ($order) {
            return $mail->hasTo('guest@shop.vn')
                && $mail->order->id === $order->id;
        });
    }

    public function test_guest_checkout_without_email_succeeds_without_sending_mail(): void
    {
        Mail::fake();
        $product = $this->makeProduct();

        $this->post(route('cart.add', $product), ['quantity' => 1])->assertRedirect();

        $this->post(route('checkout.store'), [
            'customer_name'    => 'Khách Không Email',
            'customer_phone'   => '0912345678',
            'customer_email'   => '',
            'customer_address' => 'TP.HCM',
            'payment_method'   => 'COD',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertNull($order->customer_email);
        Mail::assertNothingSent();
    }

    public function test_logged_in_customer_checkout_defaults_to_account_email_and_sends_mail(): void
    {
        Mail::fake();
        $user = User::factory()->create([
            'email' => 'thanhvien@shop.vn',
            'role'  => User::ROLE_CUSTOMER,
        ]);
        $product = $this->makeProduct();

        $this->actingAs($user)
            ->post(route('cart.add', $product), ['quantity' => 1])
            ->assertRedirect();

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'customer_name'    => $user->name,
                'customer_phone'   => '0987654321',
                'customer_address' => 'Quận 1, TP.HCM',
                'payment_method'   => 'COD',
            ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('thanhvien@shop.vn', $order->customer_email);

        Mail::assertSent(OrderConfirmationMail::class, fn (OrderConfirmationMail $mail) => $mail->hasTo('thanhvien@shop.vn'));
    }

    public function test_smtp_error_during_checkout_does_not_abort_order_creation(): void
    {
        $product = $this->makeProduct();

        $mockMailer = $this->mock(ShopMailService::class);
        $mockMailer->shouldReceive('sendOrderConfirmation')->once()->andReturn(false);

        $this->post(route('cart.add', $product), ['quantity' => 1])->assertRedirect();

        $this->post(route('checkout.store'), [
            'customer_name'    => 'Khách Test Lỗi Mail',
            'customer_phone'   => '0912345678',
            'customer_email'   => 'loi@shop.vn',
            'customer_address' => 'TP.HCM',
            'payment_method'   => 'COD',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_name'  => 'Khách Test Lỗi Mail',
            'customer_email' => 'loi@shop.vn',
        ]);
    }

    public function test_bank_transfer_redirects_immediately_to_qr_and_sends_email_only_after_sepay_confirms(): void
    {
        Mail::fake();
        config([
            'sepay.api_key'    => 'test-sepay-key',
            'sepay.account_no' => '0961759314',
        ]);

        $product = $this->makeProduct();

        $this->post(route('cart.add', $product), ['quantity' => 1])->assertRedirect();

        $response = $this->post(route('checkout.store'), [
            'customer_name'    => 'Khách VietQR',
            'customer_phone'   => '0912345678',
            'customer_email'   => 'vietqr@shop.vn',
            'customer_address' => 'TP.HCM',
            'payment_method'   => 'BANK_TRANSFER',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.payment', $order));

        // Chưa thanh toán -> chưa gửi mail xác nhận để chuyển trang QR tức thì
        Mail::assertNothingSent();

        // SePay xác nhận tiền vào -> tự động gửi mail xác nhận đơn đã thanh toán
        $this->withHeaders(['Authorization' => 'Apikey test-sepay-key'])
            ->postJson(route('api.webhooks.sepay'), [
                'id'              => 99887766,
                'gateway'         => 'MBBank',
                'transactionDate' => now()->format('Y-m-d H:i:s'),
                'accountNumber'   => '0961759314',
                'content'         => 'CK ' . $order->transfer_content,
                'transferType'    => 'in',
                'transferAmount'  => (int) $order->total_amount,
            ])->assertOk();

        Mail::assertSent(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) use ($order) {
            return $mail->hasTo('vietqr@shop.vn')
                && $mail->order->id === $order->id
                && $mail->order->isPaid();
        });
    }
}
