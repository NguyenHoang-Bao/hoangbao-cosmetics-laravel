<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Quyền riêng tư của phiên chat:
 * - Đã đăng nhập thì ưu tiên phiên gắn với tài khoản (đổi máy vẫn còn lịch sử).
 * - Đổi tài khoản trên cùng trình duyệt không đọc được hội thoại của người trước.
 *
 * Chạy: php artisan test --filter=ChatSessionPrivacyTest
 */
class ChatSessionPrivacyTest extends TestCase
{
    use RefreshDatabase;

    /** Tạo 1 phiên chat kèm 1 tin nhắn của khách. */
    private function sessionOf(?User $user, string $message): ChatSession
    {
        $session = ChatSession::create(['user_id' => $user?->id]);
        $session->addMessage(ChatMessage::SENDER_CUSTOMER, $message);

        return $session;
    }

    public function test_account_history_is_available_on_another_device(): void
    {
        $user = User::factory()->create();
        $this->sessionOf($user, 'Hỏi từ máy khác');

        // Không mang cookie nào -> vẫn phải thấy lịch sử của tài khoản
        $this->actingAs($user)
            ->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.content', 'Hỏi từ máy khác');
    }

    public function test_logged_in_user_ignores_cookie_of_another_session(): void
    {
        $user = User::factory()->create();
        $this->sessionOf($user, 'Lịch sử của tôi');
        $other = $this->sessionOf(null, 'Hội thoại khách khác');

        $this->actingAs($user)
            ->withCookie('hb_chat_token', $other->token)
            ->withCredentials()
            ->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.content', 'Lịch sử của tôi');
    }

    public function test_guest_cannot_read_chat_session_owned_by_an_account(): void
    {
        $owner = User::factory()->create();
        $owned = $this->sessionOf($owner, 'Bí mật của chủ tài khoản');

        $this->withCookie('hb_chat_token', $owned->token)
            ->withCredentials()
            ->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(0, 'messages');

        // Phiên cũ giữ nguyên, trình duyệt nhận phiên khách mới tinh
        $this->assertSame(2, ChatSession::count());
        $this->assertSame(1, ChatSession::whereNull('user_id')->count());
    }

    public function test_logging_in_as_another_account_starts_a_fresh_chat(): void
    {
        $owner = User::factory()->create(['email' => 'a@test.vn']);
        $owned = $this->sessionOf($owner, 'Bí mật của A');

        $newUser = User::factory()->create(['email' => 'b@test.vn']);

        // B đăng nhập trên trình duyệt còn cookie phiên của A
        $this->withCookie('hb_chat_token', $owned->token)
            ->post('/login', ['login' => 'b@test.vn', 'password' => 'password'])
            ->assertRedirect()
            ->assertCookieExpired('hb_chat_token');

        $this->assertAuthenticatedAs($newUser);

        // Trình duyệt đã bị xoá cookie -> chat mới, không thấy tin của A
        $this->defaultCookies = [];

        $this->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(0, 'messages');

        $this->assertSame($newUser->id, ChatSession::latest('id')->first()->user_id);
    }

    public function test_guest_chat_is_kept_when_guest_then_logs_in(): void
    {
        $guest = $this->sessionOf(null, 'Tư vấn trước khi đăng nhập');
        $user = User::factory()->create(['email' => 'moi@test.vn']);

        $this->withCookie('hb_chat_token', $guest->token)
            ->post('/login', ['login' => 'moi@test.vn', 'password' => 'password'])
            ->assertRedirect();

        $this->withCredentials()
            ->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.content', 'Tư vấn trước khi đăng nhập');

        // Phiên khách vãng lai được gắn vào tài khoản vừa đăng nhập
        $this->assertSame($user->id, $guest->fresh()->user_id);
    }

    public function test_blocked_customer_visiting_shop_route_forgets_chat_cookie(): void
    {
        $user = User::factory()->create(['status' => 'blocked']);
        $owned = $this->sessionOf($user, 'Hội thoại trước khi bị khóa');

        $this->actingAs($user)
            ->withCookie('hb_chat_token', $owned->token)
            ->get(route('cart.index'))
            ->assertRedirect(route('login'))
            ->assertCookieExpired('hb_chat_token');

        $this->assertGuest();
    }
}
