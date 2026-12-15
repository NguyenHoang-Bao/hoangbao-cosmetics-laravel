<?php

namespace App\Services\Chat\Tools;

use App\Models\ChatSession;

/**
 * Một công cụ (function calling) mà chatbot được phép gọi.
 * Mỗi tool khai báo schema tham số theo chuẩn JSON Schema mà Gemini hiểu
 * (type viết HOA: OBJECT, STRING, NUMBER, INTEGER).
 */
abstract class ChatTool
{
    abstract public function name(): string;

    abstract public function description(): string;

    /** @return array<string, mixed> JSON Schema cho parameters */
    abstract public function parameters(): array;

    /**
     * @param  array<string, mixed> $args    Tham số LLM truyền vào
     * @param  ChatSession          $session Phiên chat hiện tại
     * @return array<string, mixed> Kết quả dạng mảng (sẽ gửi lại cho LLM)
     */
    abstract public function run(array $args, ChatSession $session): array;

    /** Định nghĩa tool theo format functionDeclarations của Gemini. */
    public function definition(): array
    {
        return [
            'name'        => $this->name(),
            'description' => $this->description(),
            'parameters'  => $this->parameters(),
        ];
    }
}
