<?php

namespace App\Services\Chat;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Services\Chat\Tools\ToolRegistry;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Điều phối hội thoại chatbot: quản lý phiên, lưu tin nhắn,
 * gọi Gemini (function calling) và trả câu trả lời an toàn.
 */
class ChatService
{
    private const COOKIE = 'hb_chat_token';

    /** Cookie nhớ phiên chat 30 ngày, kể cả khi khách đóng trình duyệt. */
    private const COOKIE_MINUTES = 60 * 24 * 30;

    public function __construct(
        private readonly ToolRegistry $tools,
        private readonly ChatPrompt $prompt,
    ) {
    }

    /**
     * Lấy phiên chat của khách hiện tại (tạo mới nếu chưa có).
     *
     * - Đã đăng nhập: ưu tiên phiên gắn với tài khoản -> đổi máy hoặc xoá cookie
     *   vẫn giữ được lịch sử trò chuyện.
     * - Khách vãng lai: nhận diện bằng token trong cookie.
     */
    public function sessionFromRequest(Request $request): ChatSession
    {
        $user = $request->user();

        if ($user) {
            $session = ChatSession::where('user_id', $user->id)
                ->orderByDesc('last_message_at')
                ->orderByDesc('id')
                ->first();

            if ($session) {
                $this->rememberToken($request, $session->token);

                return $session;
            }

            // Tài khoản chưa có phiên nào: tận dụng phiên khách vãng lai đang mở
            // để không mất đoạn hội thoại vừa chat trước khi đăng nhập.
            $guest = $this->sessionFromToken($request);
            if ($guest && $guest->user_id === null) {
                $guest->update(['user_id' => $user->id]);
                $this->rememberToken($request, $guest->token);

                return $guest;
            }

            return $this->createSession($request, $user->id);
        }

        $session = $this->sessionFromToken($request);

        // Token trỏ tới phiên của một tài khoản -> không dùng cho khách vãng lai.
        // Tránh lộ hội thoại khi máy dùng chung hoặc đăng xuất không xoá cookie.
        if ($session && $session->user_id !== null) {
            $session = null;
        }

        return $session ?? $this->createSession($request, null);
    }

    /**
     * Đăng nhập tài khoản khác trên cùng trình duyệt: cắt phiên chat cũ nếu nó
     * thuộc người khác, để tài khoản mới không đọc được hội thoại người trước.
     */
    public function handleLogin(Request $request, int $userId): void
    {
        $session = $this->sessionFromToken($request);

        // Không có phiên, hoặc phiên khách vãng lai chưa thuộc ai -> giữ nguyên,
        // sessionFromRequest() sẽ gắn user vào khi khách mở lại chat.
        if (! $session || $session->user_id === null) {
            return;
        }

        if ((int) $session->user_id !== $userId) {
            $this->forgetCurrentSession($request);
        }
    }

    /** Đăng xuất: trả trình duyệt về trạng thái khách vãng lai với phiên mới. */
    public function forgetCurrentSession(Request $request): void
    {
        Cookie::queue(Cookie::forget(self::COOKIE));
        $request->session()->forget(self::COOKIE);
    }

    /** Tin nhắn mới hơn $afterId (dùng cho widget tải lịch sử / polling). */
    public function messagesAfter(ChatSession $session, int $afterId): array
    {
        return $session->messages()
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->limit(100)
            ->get()
            ->map(fn (ChatMessage $message) => $message->toChatArray())
            ->all();
    }

    /**
     * Lưu tin nhắn của khách và trả lời bằng AI (nếu phiên vẫn do bot phụ trách).
     *
     * @return array<int, ChatMessage> các tin nhắn mới phát sinh
     */
    public function send(ChatSession $session, string $message): array
    {
        $messages = [$session->addMessage(ChatMessage::SENDER_CUSTOMER, $message)];

        // Sau này khi nhân viên tiếp quản (status khác bot) thì bot không chen vào nữa.
        if ($session->status !== ChatSession::STATUS_BOT) {
            return $messages;
        }

        $reply = $this->generateReply($session);

        $messages[] = $session->addMessage(
            ChatMessage::SENDER_BOT,
            $reply['content'],
            $reply['meta'],
        );

        return $messages;
    }

    /**
     * Gọi Gemini theo vòng lặp function calling.
     *
     * @return array{content: string, meta: array<string, mixed>}
     */
    private function generateReply(ChatSession $session): array
    {
        if (config('ai.provider') !== 'gemini' || blank(config('ai.api_key'))) {
            Log::warning('Chatbot chưa được cấu hình', [
                'provider' => config('ai.provider'),
                'has_key'  => filled(config('ai.api_key')),
            ]);

            return $this->fallback('not_configured');
        }

        try {
            $contents = $this->buildContents($session);
            $products = [];
            $usedTools = [];
            $maxRounds = max(1, (int) config('ai.max_tool_rounds', 3));

            for ($round = 0; $round < $maxRounds; $round++) {
                $reply = $this->callGemini($contents);

                if ($reply['calls'] === []) {
                    if ($reply['text'] === '') {
                        return $this->fallback('empty_reply');
                    }

                    $meta = [];
                    if ($products !== []) {
                        $meta['products'] = $products;
                    }
                    if ($usedTools !== []) {
                        $meta['tools'] = array_values(array_unique($usedTools));
                    }

                    return ['content' => $reply['text'], 'meta' => $meta];
                }

                // Ghi lại phần model yêu cầu gọi tool — dùng nguyên parts nhận được
                // để giữ cả thoughtSignature của model Gemini 2.5 (bắt buộc khi gửi lại).
                $modelParts = $reply['parts'] !== []
                    ? $reply['parts']
                    : [['text' => $reply['text']]];
                $contents[] = ['role' => 'model', 'parts' => $modelParts];

                // Chạy tool và gửi kết quả lại cho model
                $responseParts = [];
                foreach ($reply['calls'] as $call) {
                    $usedTools[] = $call['name'];
                    $result = $this->tools->run($call['name'], $call['args'], $session);

                    if ($call['name'] === 'search_products' && ! empty($result['products'])) {
                        $products = $result['products'];
                    }
                    if ($call['name'] === 'get_product_detail' && ! empty($result['product'])) {
                        $products = [$result['product']];
                    }

                    $responseParts[] = [
                        'functionResponse' => [
                            'name'     => $call['name'],
                            'response' => $result,
                        ],
                    ];
                }
                $contents[] = ['role' => 'user', 'parts' => $responseParts];
            }

            Log::warning('Chatbot vượt quá số vòng gọi tool', ['session_id' => $session->id]);

            return $this->fallback('tool_rounds');
        } catch (ConnectionException $e) {
            Log::warning('Chatbot: không kết nối được tới Gemini', ['error' => $e->getMessage()]);

            return $this->fallback('timeout');
        } catch (Throwable $e) {
            Log::warning('Chatbot: lỗi khi gọi LLM', ['error' => $e->getMessage()]);

            return $this->fallback('error');
        }
    }

    /**
     * Lịch sử hội thoại -> contents của Gemini.
     *
     * @return array<int, array{role: string, parts: array<int, array<string, mixed>>}>
     */
    private function buildContents(ChatSession $session): array
    {
        $history = $session->messages()
            ->whereIn('sender', [ChatMessage::SENDER_CUSTOMER, ChatMessage::SENDER_BOT])
            ->latest('id')
            ->limit(max(2, (int) config('ai.history_limit', 12)))
            ->get()
            ->reverse();

        $contents = [];

        foreach ($history as $message) {
            $text = trim($message->content);
            if ($text === '') {
                continue;
            }

            $role = $message->sender === ChatMessage::SENDER_CUSTOMER ? 'user' : 'model';
            $last = count($contents) - 1;

            // Gemini cần luân phiên user/model: gộp các tin liên tiếp cùng vai.
            if ($last >= 0 && $contents[$last]['role'] === $role) {
                $contents[$last]['parts'][] = ['text' => $text];
            } else {
                $contents[] = ['role' => $role, 'parts' => [['text' => $text]]];
            }
        }

        if ($contents !== [] && $contents[0]['role'] === 'model') {
            array_unshift($contents, [
                'role'  => 'user',
                'parts' => [['text' => 'Xin chào']],
            ]);
        }

        return $contents;
    }

    /**
     * Gọi Gemini generateContent, trả về text + danh sách functionCall.
     *
     * @param  array<int, array<string, mixed>> $contents
     * @return array{text: string, calls: array<int, array{name: string, args: array<string, mixed>}>, parts: array<int, array<string, mixed>>}
     */
    private function callGemini(array $contents): array
    {
        $model = (string) config('ai.model');
        $url = rtrim((string) config('ai.base_url'), '/')
            . '/models/' . rawurlencode($model) . ':generateContent';

        $payload = [
            'systemInstruction' => [
                'parts' => [['text' => $this->prompt->system()]],
            ],
            'contents' => $contents,
            'tools' => [
                ['functionDeclarations' => $this->tools->definitions()],
            ],
            'generationConfig' => [
                'temperature'     => (float) config('ai.temperature', 0.4),
                'maxOutputTokens' => (int) config('ai.max_output_tokens', 800),
            ],
        ];

        $response = Http::timeout(max(5, (int) config('ai.timeout', 25)))
            ->acceptJson()
            ->asJson()
            ->withQueryParameters(['key' => (string) config('ai.api_key')])
            ->post($url, $payload);

        if ($response->failed()) {
            // Chỉ log status, không log body (có thể chứa thông tin provider / key).
            Log::warning('Chatbot: Gemini trả lỗi HTTP', [
                'status' => $response->status(),
                'model'  => $model,
            ]);

            throw new RuntimeException('llm_http_error');
        }

        $data = $response->json();

        if (! is_array($data) || isset($data['error'])) {
            throw new RuntimeException('llm_invalid_response');
        }

        $candidate = $data['candidates'][0] ?? null;
        if (! is_array($candidate)) {
            Log::warning('Chatbot: Gemini không trả candidate', [
                'block_reason' => $data['promptFeedback']['blockReason'] ?? null,
            ]);

            throw new RuntimeException('llm_empty_candidate');
        }

        $text = '';
        $calls = [];
        $rawParts = array_values(array_filter(
            (array) ($candidate['content']['parts'] ?? []),
            'is_array',
        ));

        foreach ($rawParts as &$rawPart) {
            if (isset($rawPart['functionCall']) && is_array($rawPart['functionCall'])) {
                $args = $rawPart['functionCall']['args'] ?? [];
                // Gemini yêu cầu args là object (Struct), không được là mảng rỗng []
                $rawPart['functionCall']['args'] = (array) $args === [] ? (object) [] : (array) $args;
            }
        }
        unset($rawPart);

        foreach ($rawParts as $part) {
            // Bỏ qua phần "suy nghĩ" (thinking) của Gemini 2.5, chỉ lấy câu trả lời thật
            if (isset($part['text']) && empty($part['thought'])) {
                $text .= $part['text'];
            }

            if (isset($part['functionCall']['name'])) {
                $calls[] = [
                    'name' => (string) $part['functionCall']['name'],
                    'args' => (array) ($part['functionCall']['args'] ?? []),
                ];
            }
        }

        return ['text' => trim($text), 'calls' => $calls, 'parts' => $rawParts];
    }

    /** Câu trả lời an toàn — không lộ lỗi, key hay chi tiết kỹ thuật. */
    private function fallback(string $reason): array
    {
        $hotline = config('shop.hotline');

        $content = $reason === 'not_configured'
            ? "Trợ lý AI đang tạm bảo trì. Bạn vui lòng gọi hotline {$hotline} hoặc để lại lời nhắn ở trang Liên hệ để được tư vấn nhé."
            : "Mình đang hơi quá tải nên chưa trả lời được ngay. Bạn thử lại sau ít phút, hoặc gọi hotline {$hotline} để được nhân viên hỗ trợ nhé.";

        return ['content' => $content, 'meta' => []];
    }

    /** Tạo phiên chat mới và ghi token vào cookie + session của trình duyệt. */
    private function createSession(Request $request, ?int $userId): ChatSession
    {
        $session = ChatSession::create(['user_id' => $userId]);
        $this->rememberToken($request, $session->token);

        return $session;
    }

    /** Phiên chat đang gắn với trình duyệt này (theo cookie, dự phòng session). */
    private function sessionFromToken(Request $request): ?ChatSession
    {
        $token = (string) $request->cookie(self::COOKIE);
        if ($token === '') {
            $token = (string) $request->session()->get(self::COOKIE);
        }

        return $token !== ''
            ? ChatSession::where('token', $token)->first()
            : null;
    }

    private function rememberToken(Request $request, string $token): void
    {
        Cookie::queue(self::COOKIE, $token, self::COOKIE_MINUTES);
        $request->session()->put(self::COOKIE, $token);
    }
}
