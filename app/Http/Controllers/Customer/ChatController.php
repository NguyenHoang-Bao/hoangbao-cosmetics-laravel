<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Chat\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API nhỏ cho widget chat nổi (fetch JSON).
 *   GET  /chat?after_id=  -> lịch sử / tin nhắn mới
 *   POST /chat            -> khách gửi tin, trả về tin khách + câu trả lời bot
 */
class ChatController extends Controller
{
    public function __construct(private readonly ChatService $chat)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $session = $this->chat->sessionFromRequest($request);
        $afterId = max(0, (int) $request->query('after_id', 0));

        return response()->json([
            'status'   => $session->status,
            'messages' => $this->chat->messagesAfter($session, $afterId),
        ]);
    }

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'message.required' => 'Vui lòng nhập nội dung cần tư vấn.',
            'message.max'      => 'Tin nhắn tối đa 1000 ký tự.',
        ]);

        $session = $this->chat->sessionFromRequest($request);
        $messages = $this->chat->send($session, trim($validated['message']));

        return response()->json([
            'status'   => $session->fresh()->status,
            'messages' => array_map(fn ($message) => $message->toChatArray(), $messages),
        ]);
    }
}
