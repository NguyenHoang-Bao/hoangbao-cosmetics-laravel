<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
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

    public function add(Request $request, Product $product)
    {
        abort_if($product->status !== 'active', 404);

        $qty = max(1, (int) $request->input('quantity', 1));

        if ($product->stock <= 0) {
            return back()->with('error', "\"{$product->name}\" đã hết hàng.");
        }

        $inCart = $this->cart->add($product, $qty);

        // Nút "Mua ngay" -> sang thẳng trang thanh toán
        if ($request->input('buy_now')) {
            return redirect()->route('checkout.index');
        }

        $msg = "Đã thêm \"{$product->name}\" vào giỏ hàng.";
        if ($inCart >= $product->stock) {
            $msg .= " (Tối đa {$product->stock} sản phẩm trong kho)";
        }

        return back()->with('success', $msg);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:999']]);

        $this->cart->update($product, (int) $request->input('quantity'));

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
