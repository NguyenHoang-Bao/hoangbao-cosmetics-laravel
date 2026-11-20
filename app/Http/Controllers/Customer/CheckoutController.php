<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống, hãy chọn sản phẩm trước khi thanh toán.');
        }

        return view('customer.checkout.index', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
            'user'  => auth()->user(),
        ]);
    }

    /**
     * Lưu đơn hàng.
     * LƯU Ý (thống nhất với phần Staff): KHÔNG trừ tồn kho ở đây.
     * Đơn mới luôn ở trạng thái 'pending', tồn kho chỉ bị trừ khi nhân viên Duyệt đơn.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'    => ['required', 'string', 'max:255'],
            'customer_phone'   => ['required', 'regex:/^0\d{9}$/'],
            'customer_address' => ['required', 'string', 'max:500'],
            'payment_method'   => ['required', Rule::in(array_keys(Order::PAYMENT_LABELS))],
            'note'             => ['nullable', 'string', 'max:1000'],
        ], [
            'customer_name.required'    => 'Vui lòng nhập họ tên người nhận.',
            'customer_phone.required'   => 'Vui lòng nhập số điện thoại.',
            'customer_phone.regex'      => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
            'customer_address.required' => 'Vui lòng nhập địa chỉ nhận hàng.',
            'payment_method.required'   => 'Vui lòng chọn phương thức thanh toán.',
        ]);

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        // Kiểm tra tồn kho tại thời điểm đặt (chỉ kiểm tra, không trừ)
        foreach ($items as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')->with('error',
                    "\"{$item->product->name}\" chỉ còn {$item->product->stock} sản phẩm, vui lòng cập nhật lại số lượng.");
            }
        }

        $order = DB::transaction(function () use ($data, $items) {
            $order = Order::create($data + [
                'order_code'   => Order::generateCode(),
                'user_id'      => auth()->id(),     // NULL nếu khách vãng lai
                'total_amount' => $items->sum('subtotal'),
                'status'       => 'pending',
            ]);

            foreach ($items as $item) {
                $order->details()->create([
                    'product_id' => $item->product->id,
                    'price'      => $item->product->price,
                    'quantity'   => $item->quantity,
                ]);
            }

            return $order;
        });

        $this->cart->clear();

        // Cho phép khách vãng lai xem trang "đặt hàng thành công" của đơn vừa đặt
        session()->push('placed_orders', $order->order_code);

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        $mine = auth()->check() && $order->user_id === auth()->id();
        abort_unless($mine || in_array($order->order_code, session('placed_orders', []), true), 404);

        $order->load('details.product');

        return view('customer.checkout.success', compact('order'));
    }
}
