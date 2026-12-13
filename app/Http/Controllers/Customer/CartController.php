<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        return view('customer.cart.index', [
            'items' => $this->cart->items(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request, Product $product, OrderService $orderService)
    {
        abort_if($product->status !== 'active' || $product->category?->status !== 'active', 404);

        $orderService->expirePendingPaymentOrders();

        $qty       = max(1, (int) $request->input('quantity', 1));
        $available = $product->availableStock();

        if ($product->stock <= 0) {
            return back()->with('error', "\"{$product->name}\" đã hết hàng.");
        }
        if ($available <= 0) {
            return back()->with('error', "\"{$product->name}\" hiện đã hết suất đặt do đang có đơn chờ xác nhận.");
        }

        $inCart = $this->cart->add($product, min($qty, $available));

        // Nút "Mua ngay" -> sang thẳng trang thanh toán
        if ($request->input('buy_now')) {
            return redirect()->route('checkout.index');
        }

        $msg = "Đã thêm \"{$product->name}\" vào giỏ hàng.";
        if ($inCart >= $available) {
            $msg .= " (Tối đa {$available} sản phẩm khả dụng)";
        }

        return back()->with('success', $msg);
    }

    public function update(Request $request, Product $product, OrderService $orderService)
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:999']]);

        if ($product->status !== 'active' || $product->category?->status !== 'active') {
            $this->cart->remove($product->id);

            return redirect()->route('cart.index')
                ->with('error', "\"{$product->name}\" hiện không còn mở bán và đã được gỡ khỏi giỏ hàng.");
        }

        $orderService->expirePendingPaymentOrders();

        $requested = (int) $request->input('quantity');
        $available = $product->availableStock();
        $actual    = $this->cart->update($product, $requested);

        if ($requested > 0 && $actual === 0) {
            return redirect()->route('cart.index')
                ->with('error', "\"{$product->name}\" hiện đã hết suất khả dụng và đã được gỡ khỏi giỏ hàng.");
        }

        if ($requested > $available) {
            return redirect()->route('cart.index')
                ->with('success', "Đã cập nhật giỏ hàng. \"{$product->name}\" tối đa {$available} sản phẩm khả dụng.");
        }

        return redirect()->route('cart.index')->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function remove(Product $product)
    {
        $this->cart->remove($product->id);

        return redirect()->route('cart.index')->with('success', "Đã xóa \"{$product->name}\" khỏi giỏ hàng.");
    }

    public function clear()
    {
        $this->cart->clear();

        return redirect()->route('cart.index')->with('success', 'Đã xóa toàn bộ giỏ hàng.');
    }
}
