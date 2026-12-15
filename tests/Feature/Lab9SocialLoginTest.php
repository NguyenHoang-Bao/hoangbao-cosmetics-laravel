<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialUser;
use Mockery;
use Tests\TestCase;

/**
 * Kiểm thử đăng nhập Google / Facebook. Không gọi ra mạng: dữ liệu từ nhà cung cấp được giả lập.
 * Chạy: php artisan test --filter=Lab9SocialLoginTest
 */
class Lab9SocialLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Dùng mã giả, không phụ thuộc mã thật trong .env của từng máy
        foreach (['google', 'facebook'] as $provider) {
            config(["services.$provider" => ['client_id' => 'id-test', 'client_secret' => 'secret-test', 'redirect' => null]]);
        }
    }

    /** Giả lập thông tin Google / Facebook trả về. Truyền nhiều id thì mỗi lần đăng nhập trả về một id */
    private function fakeProvider(string $provider, ?string $email, array $ids = ['1001'], bool $verified = true): void
    {
        $socials = array_map(fn ($id) => (new SocialUser)
            ->setRaw(['email_verified' => $verified])
            ->map(['id' => $id, 'name' => 'Nguyễn Thử', 'email' => $email]), $ids);

        $driver = Mockery::mock();
        $driver->shouldReceive('user')->andReturn(...$socials);
        Socialite::shouldReceive('driver')->with($provider)->andReturn($driver);
    }

    private function visitCallback(string $provider)
    {
        return $this->get(route('social.callback', ['provider' => $provider, 'code' => 'abc']));
    }

    public function test_not_configured_provider_keeps_under_development_notice(): void
    {
        config(['services.google.client_id' => null, 'services.facebook.client_id' => null]);

        $this->get(route('login'))->assertOk()
            ->assertSee('<button type="button" class="hb-social-btn hb-social-google"', false)
            ->assertDontSee(route('social.redirect', 'google'));

        foreach (['google', 'facebook'] as $provider) {
            $this->get(route('social.redirect', $provider))
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors(['login' => 'Tính năng đang phát triển']);
        }
    }

    public function test_configured_buttons_redirect_to_provider(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee(route('social.redirect', 'google'))
            ->assertSee(route('social.redirect', 'facebook'));

        foreach (['google' => 'accounts.google.com', 'facebook' => 'facebook.com'] as $provider => $host) {
            $location = $this->get(route('social.redirect', $provider))->assertRedirect()->headers->get('Location');

            $this->assertStringContainsString($host, $location);
            $this->assertStringContainsString(urlencode(route('social.callback', $provider)), $location);
        }
    }

    public function test_unknown_provider_returns_404(): void
    {
        $this->get('/auth/github/redirect')->assertNotFound();
    }

    public function test_new_social_user_becomes_customer_and_can_login_again(): void
    {
        foreach (['google' => 'g@test.vn', 'facebook' => 'f@test.vn'] as $provider => $email) {
            $this->fakeProvider($provider, $email);

            $this->visitCallback($provider)->assertRedirect(route('home'));
            $this->assertAuthenticated();
            $this->assertDatabaseHas('users', ['email' => $email, 'role' => 'customer', 'status' => 'active']);

            $this->post(route('logout'));
            $this->visitCallback($provider)->assertRedirect(route('home'));
            $this->assertAuthenticated();
            $this->post(route('logout'));
        }

        $this->assertDatabaseCount('users', 2);
    }

    public function test_existing_customer_can_login_with_verified_google_email(): void
    {
        $user = User::factory()->create(['email' => 'cu@test.vn']);
        $this->fakeProvider('google', 'cu@test.vn');

        $this->visitCallback('google')->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_customer_cannot_link_facebook_without_matching_social_id(): void
    {
        User::factory()->create(['email' => 'cu@test.vn']);
        $this->fakeProvider('facebook', 'cu@test.vn');

        $this->visitCallback('facebook')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['login' => 'Email này đã có tài khoản. Vui lòng đăng nhập bằng mật khẩu.']);
        $this->assertGuest();
    }

    public function test_same_email_with_another_facebook_id_is_refused(): void
    {
        $this->fakeProvider('facebook', 'f@test.vn', ['1001', '2002']);
        $this->visitCallback('facebook')->assertRedirect(route('home'));
        $this->post(route('logout'));

        $this->visitCallback('facebook')->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_admin_and_staff_can_login_with_verified_google_but_not_facebook(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'sep@test.vn']);

        $this->fakeProvider('google', 'sep@test.vn');
        $this->visitCallback('google')->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->post(route('logout'));

        $this->fakeProvider('facebook', 'sep@test.vn');
        $this->visitCallback('facebook')
            ->assertSessionHasErrors(['login' => 'Tài khoản quản trị / nhân viên vui lòng đăng nhập bằng mật khẩu.']);
        $this->assertGuest();
    }

    public function test_staff_can_login_with_verified_google_and_redirects_to_staff_dashboard(): void
    {
        $staff = User::factory()->create(['email' => 'nv@test.vn', 'role' => User::ROLE_STAFF]);

        $this->fakeProvider('google', 'nv@test.vn');
        $this->visitCallback('google')->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticatedAs($staff);
    }

    public function test_blocked_social_user_cannot_login(): void
    {
        $this->fakeProvider('facebook', 'khoa@test.vn');
        $this->visitCallback('facebook');
        $this->post(route('logout'));
        User::where('email', 'khoa@test.vn')->update(['status' => 'blocked']);

        $this->visitCallback('facebook')
            ->assertSessionHasErrors(['login' => 'Tài khoản đã bị khóa. Vui lòng liên hệ cửa hàng.']);
        $this->assertGuest();
    }

    public function test_missing_email_is_refused(): void
    {
        $this->fakeProvider('facebook', null);

        $this->visitCallback('facebook')->assertSessionHasErrors('login');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_unverified_google_email_is_refused(): void
    {
        $this->fakeProvider('google', 'la@test.vn', ['1001'], false);

        $this->visitCallback('google')->assertSessionHasErrors(['login' => 'Email Google này chưa được xác minh.']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_cancel_and_provider_error_return_to_login(): void
    {
        $this->get(route('social.callback', ['provider' => 'google', 'error' => 'access_denied']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['login' => 'Bạn đã hủy đăng nhập bằng Google.']);

        // Mã/state không hợp lệ: không được văng lỗi 500
        $this->visitCallback('google')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['login' => 'Đăng nhập bằng Google không thành công. Vui lòng thử lại.']);
        $this->assertGuest();
    }
}
