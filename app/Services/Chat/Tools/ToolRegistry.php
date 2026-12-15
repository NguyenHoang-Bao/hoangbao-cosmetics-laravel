<?php

namespace App\Services\Chat\Tools;

use App\Models\ChatSession;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Danh sách tool chatbot được phép gọi + nơi thực thi an toàn.
 */
class ToolRegistry
{
    /** @var array<string, ChatTool> */
    private array $tools = [];

    public function __construct(SearchProductsTool $searchProducts, ProductDetailTool $productDetail)
    {
        foreach ([$searchProducts, $productDetail] as $tool) {
            $this->tools[$tool->name()] = $tool;
        }
    }

    /** @return array<int, array<string, mixed>> functionDeclarations cho Gemini */
    public function definitions(): array
    {
        return array_values(array_map(fn (ChatTool $tool) => $tool->definition(), $this->tools));
    }

    /**
     * Chạy tool theo tên. Mọi lỗi được nuốt lại và trả về mảng lỗi gọn
     * để không làm sập lượt chat / không lộ chi tiết kỹ thuật cho LLM & client.
     *
     * @param  array<string, mixed> $args
     * @return array<string, mixed>
     */
    public function run(string $name, array $args, ChatSession $session): array
    {
        $tool = $this->tools[$name] ?? null;

        if (! $tool) {
            return ['error' => 'unknown_tool', 'message' => 'Công cụ không tồn tại.'];
        }

        try {
            return $tool->run($args, $session);
        } catch (Throwable $e) {
            Log::warning('Chatbot tool lỗi', ['tool' => $name, 'error' => $e->getMessage()]);

            return ['error' => 'tool_failed', 'message' => 'Không lấy được dữ liệu sản phẩm lúc này.'];
        }
    }
}
