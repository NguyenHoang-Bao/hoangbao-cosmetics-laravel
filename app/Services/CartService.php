<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Giỏ hàng lưu trong Session.
 * Cấu trúc: session('cart') = [product_id => quantity, ...]
 * Giá & tồn kho luôn đọc lại từ CSDL nên không bị sai khi admin đổi giá.
 */
class CartService
{
    private const KEY = 'cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    /** Danh sách dòng giỏ: [product, quantity, subtotal] */
    public function items(): Collection
    {
        $raw = $this->raw();
        if (empty($raw)) {
            return collect();
        }

        $products = Product::with('brand')
            ->whereIn('id', array_keys($raw))
            ->active()
            ->whereHas('category', fn ($q) => $q->active())
            ->get()
            ->keyBy('id');

        // Sản phẩm bị ẩn / xóa thì tự bỏ khỏi giỏ
        $clean = array_intersect_key($raw, $products->all());
        if (count($clean) !== count($raw)) {
            session([self::KEY => $clean]);
        }

        return collect($clean)->map(function ($qty, $id) use ($products) {
            $product   = $products[$id];
            $unitPrice = $product->final_price;

            return (object) [
                'product'    => $product,
                'quantity'   => (int) $qty,
                'unit_price' => $unitPrice,
                'subtotal'   => $unitPrice * (int) $qty,
                'promotion'  => $product->active_promotion,
            ];
        })->values();
    }

    public function add(Product $product, int $qty = 1): int
    {
        $cart      = $this->raw();
        $available = $product->availableStock();
        $new       = ($cart[$product->id] ?? 0) + max(1, $qty);
        $capped    = min($new, max(0, $available));

        if ($capped <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $capped;
        }

        session([self::KEY => $cart]);

        return $capped;
    }

    /** Trả về số lượng thực tế sau khi chặn trần theo tồn kho khả dụng */
    public function update(Product $product, int $qty): int
    {
        $cart = $this->raw();

        if ($qty <= 0) {
            unset($cart[$product->id]);
            session([self::KEY => $cart]);

            return 0;
        }

        $available = $product->availableStock();
        $capped    = min($qty, max(0, $available));

        if ($capped <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $capped;
        }

        session([self::KEY => $cart]);

        return $capped;
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return (int) array_sum($this->raw());
    }

    public function total(): int
    {
        return (int) $this->items()->sum('subtotal');
    }
}
