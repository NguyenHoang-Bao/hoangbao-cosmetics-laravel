<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_if($product->status !== 'active' || $product->category?->status !== 'active', 404);

        $user = $request->user();

        $data = $request->validate([
            'rating'  => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            'rating.required'  => 'Vui lòng chọn số sao.',
            'rating.between'   => 'Số sao phải từ 1 đến 5.',
            'comment.required' => 'Vui lòng nhập nội dung đánh giá.',
            'comment.min'      => 'Nội dung đánh giá quá ngắn.',
            'comment.max'      => 'Nội dung đánh giá tối đa 1000 ký tự.',
        ]);

        // Chỉ customer đã mua sản phẩm (có đơn hoàn thành chứa sản phẩm) mới được đánh giá
        $order = $user->orders()
            ->where('status', 'completed')
            ->whereHas('details', fn ($q) => $q->where('product_id', $product->id))
            ->latest('id')
            ->first();

        if (!$order) {
            return back()->withInput()
                ->with('error', 'Bạn cần mua và nhận hàng thành công sản phẩm này để đánh giá.');
        }

        if (Review::where('product_id', $product->id)->where('user_id', $user->id)->exists()) {
            return back()->withInput()
                ->with('error', 'Bạn đã đánh giá sản phẩm này rồi.');
        }

        Review::create([
            'product_id' => $product->id,
            'user_id'    => $user->id,
            'order_id'   => $order->id,
            'rating'     => (int) $data['rating'],
            'comment'    => $data['comment'],
        ]);

        return redirect()
            ->to(route('products.show', $product) . '#reviews')
            ->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }
}
