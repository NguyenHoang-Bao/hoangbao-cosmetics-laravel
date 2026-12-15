<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    private function completedOrderFor(User $user, Product $product, string $status = 'completed'): Order
    {
        $order = Order::create([
            'order_code'       => 'HBC-TEST-' . random_int(1000, 9999),
            'user_id'          => $user->id,
            'customer_name'    => $user->name,
            'customer_phone'   => '0900000000',
            'customer_address' => '123 Đường thử nghiệm',
            'total_amount'     => $product->price,
            'payment_method'   => 'COD',
            'status'           => $status,
        ]);

        OrderDetail::create([
            'order_id'     => $order->id,
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'price'        => $product->price,
            'quantity'     => 1,
        ]);

        return $order;
    }

    public function test_guest_cannot_submit_review(): void
    {
        $product = Product::factory()->create();

        $this->post(route('reviews.store', $product), [
            'rating'  => 5,
            'comment' => 'Sản phẩm rất tốt',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_customer_must_have_completed_order_to_review(): void
    {
        $product = Product::factory()->create();
        $customer = User::factory()->create();

        $this->completedOrderFor($customer, $product, 'shipping');

        $this->actingAs($customer)
            ->post(route('reviews.store', $product), [
                'rating'  => 5,
                'comment' => 'Sản phẩm rất tốt',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 0);

        $this->actingAs($customer)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Bạn cần có')
            ->assertDontSee('Gửi đánh giá');
    }

    public function test_customer_with_completed_order_can_review_and_others_can_see_it(): void
    {
        $product  = Product::factory()->create();
        $customer = User::factory()->create(['name' => 'Khách Hàng A']);
        $other    = User::factory()->create();

        $this->completedOrderFor($customer, $product);

        $this->actingAs($customer)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Viết đánh giá của bạn');

        $this->actingAs($customer)
            ->post(route('reviews.store', $product), [
                'rating'  => 4,
                'comment' => 'Da mình hợp lắm, sẽ mua lại!',
            ])
            ->assertRedirect(route('products.show', $product) . '#reviews')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id'    => $customer->id,
            'rating'     => 4,
        ]);

        // Tài khoản khác (không đăng nhập) vẫn xem được đánh giá
        $this->actingAs($other)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Da mình hợp lắm, sẽ mua lại!')
            ->assertSee('4.0 (1 đánh giá)');
    }

    public function test_cannot_review_same_product_twice(): void
    {
        $product  = Product::factory()->create();
        $customer = User::factory()->create();
        $this->completedOrderFor($customer, $product);

        $this->actingAs($customer)->post(route('reviews.store', $product), [
            'rating'  => 5,
            'comment' => 'Lần một',
        ]);

        $this->actingAs($customer)->post(route('reviews.store', $product), [
            'rating'  => 1,
            'comment' => 'Lần hai',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 1);
        $this->assertDatabaseHas('reviews', ['comment' => 'Lần một']);
    }

    public function test_validation_requires_rating_and_comment(): void
    {
        $product  = Product::factory()->create();
        $customer = User::factory()->create();
        $this->completedOrderFor($customer, $product);

        $this->actingAs($customer)
            ->post(route('reviews.store', $product), ['rating' => 6, 'comment' => ''])
            ->assertSessionHasErrors(['rating', 'comment']);

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_admin_can_reply_and_delete_review(): void
    {
        $product  = Product::factory()->create();
        $customer = User::factory()->create();
        $admin    = User::factory()->admin()->create();
        $this->completedOrderFor($customer, $product);

        $review = Review::create([
            'product_id' => $product->id,
            'user_id'    => $customer->id,
            'rating'     => 1,
            'comment'    => 'Không hài lòng',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reviews.index'))
            ->assertOk()
            ->assertSee('Không hài lòng');

        $this->actingAs($admin)
            ->post(route('admin.reviews.reply', $review), [
                'admin_reply' => 'Xin lỗi bạn, shop sẽ hỗ trợ đổi trả.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'id'          => $review->id,
            'admin_reply' => 'Xin lỗi bạn, shop sẽ hỗ trợ đổi trả.',
        ]);

        $this->get(route('products.show', $product))
            ->assertSee('Phản hồi từ Shop')
            ->assertSee('Xin lỗi bạn, shop sẽ hỗ trợ đổi trả.');

        $this->actingAs($admin)
            ->delete(route('admin.reviews.destroy', $review))
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_non_customer_cannot_submit_review(): void
    {
        $product = Product::factory()->create();
        $staff   = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)
            ->post(route('reviews.store', $product), [
                'rating'  => 5,
                'comment' => 'Thử',
            ])
            ->assertRedirect(route('staff.dashboard'));

        $this->assertDatabaseCount('reviews', 0);
    }
}
