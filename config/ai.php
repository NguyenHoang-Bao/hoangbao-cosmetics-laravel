<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Chatbot tư vấn (function calling)
    |--------------------------------------------------------------------------
    | Provider mặc định: Gemini. Không hard-code key trong code — chỉ đọc từ .env.
    |   AI_PROVIDER=gemini
    |   AI_API_KEY=...
    |   AI_MODEL=gemini-3.5-flash-lite
    |
    | Lưu ý: Google ngừng hỗ trợ một số model cũ theo thời gian (ví dụ gemini-2.5-flash
    | đã bị chặn với tài khoản mới), nếu gọi API trả lỗi 404/model not found thì chỉ cần
    | đổi AI_MODEL sang model còn hoạt động trong tài khoản — xem danh sách tại
    | https://ai.google.dev/gemini-api/docs/models
    */

    'provider' => env('AI_PROVIDER', 'gemini'),

    'api_key' => env('AI_API_KEY'),

    'model' => env('AI_MODEL', 'gemini-3.5-flash-lite'),

    'base_url' => env('AI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),

    // Giây — đặt thấp hơn max_execution_time để kịp trả fallback cho khách
    'timeout' => (int) env('AI_TIMEOUT', 25),

    'temperature' => (float) env('AI_TEMPERATURE', 0.4),

    'max_output_tokens' => (int) env('AI_MAX_OUTPUT_TOKENS', 800),

    // Số vòng gọi tool tối đa trong 1 lượt trả lời (tránh lặp vô hạn)
    'max_tool_rounds' => 3,

    // Số tin nhắn gần nhất gửi kèm làm ngữ cảnh
    'history_limit' => 12,
];
