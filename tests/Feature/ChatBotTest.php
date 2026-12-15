<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\Chat\Tools\ProductDetailTool;
use App\Services\Chat\Tools\SearchProductsTool;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Kiểm thử chatbot tư vấn (Gemini function calling).
 * Không gọi API thật — Http::fake đóng vai Gemini.
 * Chạy: php artisan test --filter=ChatBotTest
 */
class ChatBotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'ai.provider' => 'gemini',
            'ai.api_key'  => 'test-secret-key',
            'ai.model'    => 'gemini-2.5-flash',
            'ai.base_url' => 'https://gemini.test/v1beta',
        ]);
    }

    /* ---------- Helpers: dựng response Gemini giả ---------- */

    private function geminiText(string $text): array
    {
        return [
            'candidates' => [[
                'content' => [
                    'role'  => 'model',
                    'parts' => [['text' => $text]],
                ],
            ]],
        ];
    }

    private function geminiCall(string $name, array $args): array
    {
        return [
            'candidates' => [[
                'content' => [
                    'role'  => 'model',
                    'parts' => [['functionCall' => ['name' => $name, 'args' => $args]]],
                ],
            ]],
        ];
    }

    private function makeCategory(string $name = 'Kem dưỡng', string $slug = 'kem-duong'): Category
    {
        return Category::firstOrCreate(
            ['slug' => $slug],
            ['name' => $name, 'status' => 'active'],
        );
    }

    private function makeProduct(array $attributes = []): Product
    {
        return Product::factory()->create(array_merge([
            'category_id' => $this->makeCategory()->id,
            'name'        => 'Gel giảm mụn CeraVe',
            'description' => 'Gel cho da dầu mụn, kiểm soát bã nhờn, giảm mụn hiệu quả.',
            'price'       => 250000,
            'stock'       => 10,
            'status'      => 'active',
        ], $attributes));
    }

    /* ---------- 1. Widget ---------- */

    public function test_home_page_shows_chat_widget(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="hb-chat"', false)
            ->assertSee('id="hb-chat-panel"', false)
            ->assertSee('assets/js/hb-chat.js', false)
            ->assertSee(route('chat.send'), false);
    }

    /* ---------- 2. Luồng gửi tin + gọi Gemini ---------- */

    public function test_guest_sends_message_and_receives_bot_reply(): void
    {
        Http::fake(['*' => Http::response($this->geminiText('Dạ shop nghe ạ, bạn cần tư vấn gì?'), 200)]);

        $response = $this->postJson('/chat', ['message' => 'Chào shop']);

        $response->assertOk()
            ->assertJsonPath('status', 'bot')
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.0.sender', 'customer')
            ->assertJsonPath('messages.1.sender', 'bot')
            ->assertJsonPath('messages.1.content', 'Dạ shop nghe ạ, bạn cần tư vấn gì?');

        $this->assertDatabaseHas('chat_sessions', ['status' => 'bot']);
        $this->assertDatabaseHas('chat_messages', ['sender' => 'customer', 'content' => 'Chào shop']);
        $this->assertDatabaseHas('chat_messages', ['sender' => 'bot']);

        Http::assertSent(function (HttpRequest $request) {
            return str_contains($request->url(), 'gemini-2.5-flash:generateContent')
                && $request['systemInstruction']['parts'][0]['text'] !== ''
                && isset($request['tools'][0]['functionDeclarations']);
        });
    }

    public function test_history_is_loaded_for_same_session_only(): void
    {
        Http::fake(['*' => Http::response($this->geminiText('Dạ vâng ạ.'), 200)]);

        $this->postJson('/chat', ['message' => 'Xin chào'])->assertOk();

        $token = ChatSession::firstOrFail()->token;

        $this->withSession(['hb_chat_token' => $token])
            ->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(2, 'messages')
            ->assertJsonPath('messages.0.content', 'Xin chào');

        // Một phiên khác không thấy tin của phiên trên
        $this->withSession(['hb_chat_token' => 'token-khac'])
            ->getJson('/chat?after_id=0')
            ->assertOk()
            ->assertJsonCount(0, 'messages');
    }

    /* ---------- 3. Function calling ---------- */

    public function test_chatbot_calls_search_products_then_returns_product_cards(): void
    {
        $product = $this->makeProduct();

        Http::fake([
            '*' => Http::sequence()
                ->push($this->geminiCall('search_products', [
                    'loai_da'    => 'da dầu mụn',
                    'gia_toi_da' => 300000,
                ]), 200)
                ->push($this->geminiText('Mình gợi ý Gel giảm mụn CeraVe giá 250.000₫.'), 200),
        ]);

        $response = $this->postJson('/chat', ['message' => 'Da dầu mụn dưới 300k']);

        $response->assertOk()
            ->assertJsonPath('status', 'bot')
            ->assertJsonPath('messages.1.content', 'Mình gợi ý Gel giảm mụn CeraVe giá 250.000₫.');

        $bot = ChatMessage::where('sender', 'bot')->firstOrFail();
        $this->assertSame($product->id, $bot->meta['products'][0]['id'] ?? null);
        $this->assertSame('Gel giảm mụn CeraVe', $bot->meta['products'][0]['name'] ?? null);

        Http::assertSentCount(2);

        // Request thứ 2 phải chứa kết quả tool (functionResponse) gửi lại cho Gemini
        $recorded = Http::recorded();
        $secondPayload = json_encode($recorded[1][0]->data(), JSON_UNESCAPED_UNICODE);
        $this->assertStringContainsString('functionResponse', $secondPayload);
        $this->assertStringContainsString('Gel giảm mụn CeraVe', $secondPayload);
    }

    public function test_chatbot_calls_get_product_detail_tool(): void
    {
        $product = $this->makeProduct();

        Http::fake([
            '*' => Http::sequence()
                ->push($this->geminiCall('get_product_detail', ['id' => $product->id]), 200)
                ->push($this->geminiText('Sản phẩm này phù hợp da dầu mụn.'), 200),
        ]);

        $this->postJson('/chat', ['message' => 'Chi tiết sản phẩm đó giúp mình'])
            ->assertOk()
            ->assertJsonPath('messages.1.sender', 'bot');

        $bot = ChatMessage::where('sender', 'bot')->firstOrFail();
        $this->assertSame($product->id, $bot->meta['products'][0]['id'] ?? null);
    }

    /* ---------- 4. Tool search_products ---------- */

    public function test_search_products_only_active_in_stock_and_under_price_max_5(): void
    {
        $category = $this->makeCategory();

        // 7 sản phẩm hợp lệ
        for ($i = 1; $i <= 7; $i++) {
            Product::factory()->create([
                'category_id' => $category->id,
                'name'        => "Sản phẩm hợp lệ $i",
                'description' => 'Gel cho da dầu mụn, kiểm soát bã nhờn, giảm mụn.',
                'price'       => 100000 + $i * 10000,
                'stock'       => 10,
                'status'      => 'active',
            ]);
        }

        // Không hợp lệ: hết hàng / ngừng bán / quá giá / không khớp loại da
        Product::factory()->create([
            'category_id' => $category->id, 'name' => 'SP hết hàng',
            'description' => 'da dầu mụn', 'price' => 150000, 'stock' => 0, 'status' => 'active',
        ]);
        Product::factory()->inactive()->create([
            'category_id' => $category->id, 'name' => 'SP ngừng bán',
            'description' => 'da dầu mụn', 'price' => 150000, 'stock' => 10,
        ]);
        Product::factory()->create([
            'category_id' => $category->id, 'name' => 'SP quá giá',
            'description' => 'da dầu mụn', 'price' => 450000, 'stock' => 10, 'status' => 'active',
        ]);
        Product::factory()->create([
            'category_id' => $category->id, 'name' => 'SP da khô',
            'description' => 'Kem dưỡng ẩm cho da khô ráp', 'price' => 150000, 'stock' => 10, 'status' => 'active',
        ]);

        $session = ChatSession::create([]);
        $result = app(SearchProductsTool::class)->run(
            ['loai_da' => 'da dầu mụn', 'gia_toi_da' => 300000],
            $session,
        );

        $this->assertSame(5, $result['count']);
        $this->assertCount(5, $result['products']);

        $names = array_column($result['products'], 'name');
        foreach ($names as $name) {
            $this->assertStringStartsWith('Sản phẩm hợp lệ', $name);
        }
        foreach ($result['products'] as $item) {
            $this->assertLessThanOrEqual(300000, $item['price']);
            $this->assertTrue($item['in_stock']);
        }
    }

    public function test_search_products_returns_no_result_message(): void
    {
        $this->makeProduct(['name' => 'Son lì', 'description' => 'Son môi màu đỏ']);

        $result = app(SearchProductsTool::class)->run(
            ['loai_da' => 'da khô', 'gia_toi_da' => 100000],
            ChatSession::create([]),
        );

        $this->assertSame(0, $result['count']);
        $this->assertSame([], $result['products']);
        $this->assertArrayHasKey('message', $result);
    }

    public function test_get_product_detail_rejects_out_of_stock_and_unknown(): void
    {
        $inStock = $this->makeProduct();
        $outStock = $this->makeProduct(['name' => 'SP hết hàng', 'stock' => 0]);

        $tool = app(ProductDetailTool::class);
        $session = ChatSession::create([]);

        $ok = $tool->run(['id' => $inStock->id], $session);
        $this->assertTrue($ok['found']);
        $this->assertSame($inStock->id, $ok['product']['id']);

        $this->assertFalse($tool->run(['id' => $outStock->id], $session)['found']);
        $this->assertFalse($tool->run(['id' => 999999], $session)['found']);
    }

    public function test_chat_tools_use_promotional_final_price_consistently(): void
    {
        $category = $this->makeCategory();
        $product = $this->makeProduct([
            'category_id'    => $category->id,
            'name'           => 'Serum Sale Flash',
            'description'    => 'Serum kiềm dầu cho da dầu mụn.',
            'price'          => 400000,
            'original_price' => 400000,
            'stock'          => 10,
        ]);

        Promotion::create([
            'name'           => 'Flash Sale 30%',
            'slug'           => 'flash-sale-30',
            'discount_type'  => Promotion::TYPE_PERCENT,
            'discount_value' => 30,
            'scope'          => Promotion::SCOPE_CATEGORY,
            'category_id'    => $category->id,
            'start_at'       => now()->subHour(),
            'end_at'         => now()->addDay(),
            'is_active'      => true,
        ]);

        $session = ChatSession::create([]);

        // Giá gốc 400k giảm 30% = 280k -> phải khớp ngân sách tối đa 300k
        $search = app(SearchProductsTool::class)->run(
            ['loai_da' => 'da dầu mụn', 'gia_toi_da' => 300000],
            $session,
        );

        $this->assertSame(1, $search['count']);
        $this->assertSame(280000, $search['products'][0]['price']);
        $this->assertSame('280.000₫', $search['products'][0]['price_text']);
        $this->assertSame(400000, $search['products'][0]['original_price']);
        $this->assertSame(30, $search['products'][0]['discount_percent']);

        $detail = app(ProductDetailTool::class)->run(['id' => $product->id], $session);
        $this->assertTrue($detail['found']);
        $this->assertSame(280000, $detail['product']['price']);
        $this->assertSame('280.000₫', $detail['product']['price_text']);
        $this->assertSame(400000, $detail['product']['original_price']);
        $this->assertSame(30, $detail['product']['discount_percent']);
    }

    /* ---------- 5. Rate limit 10/phút ---------- */

    public function test_chat_send_is_limited_to_10_requests_per_minute(): void
    {
        Http::fake(['*' => Http::response($this->geminiText('Dạ vâng ạ.'), 200)]);

        for ($i = 1; $i <= 10; $i++) {
            $this->postJson('/chat', ['message' => "Tin nhắn $i"])->assertOk();
        }

        $this->postJson('/chat', ['message' => 'Tin nhắn thứ 11'])
            ->assertStatus(429)
            ->assertJsonPath('message', 'Bạn gửi hơi nhanh. Vui lòng thử lại sau ít phút nhé.');
    }

    /* ---------- 6. Fallback khi lỗi API / chưa cấu hình ---------- */

    public function test_api_error_returns_fallback_without_leaking_key_or_details(): void
    {
        Http::fake([
            '*' => Http::response([
                'error' => ['message' => 'API key not valid: test-secret-key INTERNAL_TRACE'],
            ], 400),
        ]);

        $response = $this->postJson('/chat', ['message' => 'Tư vấn giúp mình']);

        $response->assertOk()
            ->assertJsonPath('messages.1.sender', 'bot');

        $content = $response->json('messages.1.content');
        $this->assertStringContainsString('hotline', $content);
        $this->assertStringNotContainsString('test-secret-key', $content);
        $this->assertStringNotContainsString('INTERNAL_TRACE', $content);
        $this->assertStringNotContainsString('test-secret-key', $response->getContent());
        $this->assertStringNotContainsString('INTERNAL_TRACE', $response->getContent());
    }

    public function test_connection_timeout_returns_fallback(): void
    {
        Http::fake(function () {
            throw new \Illuminate\Http\Client\ConnectionException('cURL error 28: timed out');
        });

        $this->postJson('/chat', ['message' => 'Còn hàng không shop?'])
            ->assertOk()
            ->assertJsonPath('messages.1.sender', 'bot');
    }

    public function test_missing_api_key_returns_maintenance_message_without_calling_api(): void
    {
        config(['ai.api_key' => null]);
        Http::fake();

        $response = $this->postJson('/chat', ['message' => 'Xin chào']);

        $response->assertOk();
        $this->assertStringContainsString('bảo trì', $response->json('messages.1.content'));
        Http::assertNothingSent();
    }
}
