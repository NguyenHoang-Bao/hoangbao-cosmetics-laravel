<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * Kiểm thử Authorization (Lab 9).
 * Chạy: php artisan test --filter=Lab9AuthorizationTest
 */
class Lab9AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $customerA;
    private User $customerB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customerA = $this->makeUser('khacha', 'customer');
        $this->customerB = $this->makeUser('khachb', 'customer');
    }

    private function makeUser(string $username, string $role): User
    {
        return User::create([
            'name' => $username, 'username' => $username, 'email' => $username . '@test.vn',
            'password' => '123456', 'role' => $role, 'status' => 'active',
        ]);
    }

    private function makeOrder(User $owner, string $code, string $status = 'pending'): Order
    {
        return Order::create([
            'order_code' => $code, 'user_id' => $owner->id, 'customer_name' => $owner->name,
            'customer_phone' => '0912345678', 'customer_address' => 'TP.HCM',
            'total_amount' => 100000, 'payment_method' => 'COD', 'status' => $status,
        ]);
    }

    /* ---------- Phase 5: OrderPolicy ---------- */

    public function test_customer_cannot_view_or_cancel_order_of_another_customer(): void
    {
        $order = $this->makeOrder($this->customerB, 'HB-B001');
        $this->actingAs($this->customerA);

        $this->get(route('orders.show', $order))->assertForbidden();
        $this->patch(route('orders.cancel', $order))->assertForbidden();

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_customer_can_view_and_cancel_own_pending_order(): void
    {
        $order = $this->makeOrder($this->customerA, 'HB-A001');
        $this->actingAs($this->customerA);

        $this->get(route('orders.show', $order))->assertOk();
        $this->patch(route('orders.cancel', $order), ['cancel_reason' => 'Đặt nhầm'])
            ->assertSessionHas('success', 'Đã hủy đơn HB-A001.');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertStringContainsString('Đặt nhầm', $order->fresh()->note);
    }

    public function test_order_that_is_no_longer_pending_cannot_be_cancelled(): void
    {
        $this->actingAs($this->customerA);

        foreach (['processing', 'shipping', 'completed', 'cancelled'] as $i => $status) {
            $order = $this->makeOrder($this->customerA, 'HB-S00' . $i, $status);

            $this->patch(route('orders.cancel', $order))
                ->assertForbidden()
                ->assertSee('Đơn hàng đã được cửa hàng xử lý'); // thông báo cũ vẫn hiện trên trang 403
            $this->assertSame($status, $order->fresh()->status);
        }
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $order = $this->makeOrder($this->customerA, 'HB-A002');

        $this->get(route('orders.show', $order))->assertRedirect(route('login'));
        $this->patch(route('orders.cancel', $order))->assertRedirect(route('login'));
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_cancel_button_only_shows_for_cancellable_order(): void
    {
        $pending    = $this->makeOrder($this->customerA, 'HB-A003');
        $processing = $this->makeOrder($this->customerA, 'HB-A004', 'processing');
        $this->actingAs($this->customerA);

        $this->get(route('orders.show', $pending))
            ->assertOk()
            ->assertSee('Hủy đơn hàng')
            ->assertSee(route('orders.cancel', $pending));

        $this->get(route('orders.show', $processing))
            ->assertOk()
            ->assertDontSee('Hủy đơn hàng')
            ->assertDontSee(route('orders.cancel', $processing));
    }

    /* ---------- Phase 6: Gate ---------- */

    public function test_admin_gate_only_allows_admin(): void
    {
        $this->actingAs($this->makeUser('quantri', 'admin'));
        $this->assertTrue(Gate::allows('admin'));

        $this->actingAs($this->makeUser('nhanvien', 'staff'));
        $this->assertFalse(Gate::allows('admin'));

        $this->actingAs($this->customerA);
        $this->assertFalse(Gate::allows('admin'));
    }

    public function test_admin_link_in_header_only_shows_for_admin(): void
    {
        $label = 'Trang Quản Trị (Admin)';

        $this->get(route('home'))->assertOk()->assertDontSee($label); // khách chưa đăng nhập

        $this->actingAs($this->customerA)->get(route('home'))->assertOk()->assertDontSee($label);
        $this->actingAs($this->makeUser('nhanvien', 'staff'))->get(route('home'))->assertOk()->assertDontSee($label);
        $this->actingAs($this->makeUser('quantri', 'admin'))->get(route('home'))->assertOk()->assertSee($label);
    }
}
