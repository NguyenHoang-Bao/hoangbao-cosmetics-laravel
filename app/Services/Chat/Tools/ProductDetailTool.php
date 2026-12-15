<?php

namespace App\Services\Chat\Tools;

use App\Models\ChatSession;
use App\Models\Product;
use Illuminate\Support\Str;

/**
 * Xem chi tiết 1 sản phẩm đang bán và còn hàng theo id.
 */
class ProductDetailTool extends ChatTool
{
    public function name(): string
    {
        return 'get_product_detail';
    }

    public function description(): string
    {
        return 'Lấy thông tin chi tiết (mô tả, công dụng, thành phần, giá, tồn kho, link) của một sản phẩm đang bán và còn hàng theo id. '
            . 'Dùng khi khách hỏi sâu về một sản phẩm vừa tìm thấy từ search_products.';
    }

    public function parameters(): array
    {
        return [
            'type' => 'OBJECT',
            'properties' => [
                'id' => [
                    'type' => 'INTEGER',
                    'description' => 'Id sản phẩm lấy từ kết quả search_products.',
                ],
            ],
            'required' => ['id'],
        ];
    }

    public function run(array $args, ChatSession $session): array
    {
        $id = (int) ($args['id'] ?? 0);
        if ($id <= 0) {
            return [
                'found'   => false,
                'message' => 'Thiếu id sản phẩm hợp lệ.',
            ];
        }

        $product = Product::query()
            ->with(['brand', 'category'])
            ->active()
            ->find($id);

        if (! $product || ! $product->category || $product->category->status !== 'active') {
            return [
                'found'   => false,
                'message' => 'Không tìm thấy sản phẩm này hoặc sản phẩm đã ngừng bán.',
            ];
        }

        if ($product->stock <= 0) {
            return [
                'found'   => false,
                'message' => 'Sản phẩm "' . $product->name . '" hiện đã hết hàng.',
            ];
        }

        $finalPrice    = $product->final_price;
        $originalPrice = $product->display_original_price;

        return [
            'found'   => true,
            'product' => [
                'id'               => $product->id,
                'name'             => $product->name,
                'url'              => route('products.show', $product),
                'price'            => $finalPrice,
                'price_text'       => number_format($finalPrice, 0, ',', '.') . '₫',
                'original_price'   => $originalPrice,
                'discount_percent' => $product->discount_percent,
                'in_stock'         => $product->in_stock,
                'stock'            => (int) $product->stock,
                'brand'            => (string) ($product->brand?->name ?? ''),
                'category'         => (string) ($product->category?->name ?? ''),
                'image'            => $product->image_url,
                'description'      => Str::limit(trim(strip_tags((string) $product->description)), 600),
                'usage'            => Str::limit(trim(strip_tags((string) ($product->usage ?? ''))), 400),
                'ingredients'      => Str::limit(trim(strip_tags((string) ($product->ingredients ?? ''))), 400),
            ],
        ];
    }
}
