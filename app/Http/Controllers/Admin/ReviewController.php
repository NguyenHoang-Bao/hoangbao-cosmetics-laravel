<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Danh sách đánh giá + tìm kiếm + lọc theo số sao
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'rating']);

        $reviews = Review::query()
            ->with(['product:id,name,thumbnail', 'user:id,name,email'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('comment', 'like', "%{$search}%")
                      ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('user', function ($u) use ($search) {
                          $u->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->when($filters['rating'] ?? null, fn ($query, $rating) => $query->where('rating', (int) $rating))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total'      => Review::count(),
            'average'    => round((float) (Review::avg('rating') ?? 0), 1),
            'unreplied'  => Review::whereNull('admin_reply')->count(),
            'low'        => Review::where('rating', '<=', 2)->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'filters', 'stats'));
    }

    // Admin phản hồi đánh giá
    public function reply(Request $request, Review $review)
    {
        $data = $request->validate([
            'admin_reply' => ['required', 'string', 'max:1000'],
        ], [
            'admin_reply.required' => 'Vui lòng nhập nội dung phản hồi.',
            'admin_reply.max'      => 'Nội dung phản hồi tối đa 1000 ký tự.',
        ]);

        $review->update([
            'admin_reply' => $data['admin_reply'],
            'replied_at'  => now(),
        ]);

        return back()->with('success', 'Đã gửi phản hồi đánh giá.');
    }

    // Admin xóa đánh giá
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Đã xóa đánh giá.');
    }
}
