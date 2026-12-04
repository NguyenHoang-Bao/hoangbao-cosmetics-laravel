<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kiểm thử Authentication (Lab 9).
 * Chạy: php artisan test --filter=Lab9AuthenticationTest
 */
class Lab9AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /* ---------- Phase 2: Throttle ---------- */

    public function test_sixth_failed_login_within_a_minute_returns_429(): void
    {
        User::create([
            'name' => 'Khách', 'username' => 'khach', 'email' => 'khach@test.vn',
            'password' => 'dung-mat-khau', 'role' => 'customer', 'status' => 'active',
        ]);
        $wrong = ['login' => 'khach@test.vn', 'password' => 'sai-mat-khau'];

        // 5 lần đầu: vẫn được xử lý, chỉ báo sai thông tin
        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('login.submit'), $wrong)
                ->assertStatus(302)
                ->assertSessionHasErrors('login');
        }

        // Lần thứ 6: bị chặn
        $this->post(route('login.submit'), $wrong)->assertStatus(429);
        $this->assertGuest();
    }

    /* ---------- Phase 8: Nút Google / Facebook ---------- */

    public function test_login_and_register_pages_still_show_social_buttons(): void
    {
        foreach (['login', 'register'] as $page) {
            $this->get(route($page))
                ->assertOk()
                ->assertSee('data-social="google"', false)
                ->assertSee('data-social="facebook"', false);
        }
    }
}
