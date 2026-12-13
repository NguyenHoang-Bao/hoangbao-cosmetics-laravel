<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePromotionRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status', 'scope']);
        $now     = now();

        $query = Promotion::with(['category:id,name', 'brand:id,name'])
            ->withCount('products');

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }
        if (!empty($filters['scope'])) {
            $query->where('scope', $filters['scope']);
        }
        if (!empty($filters['status'])) {
            match ($filters['status']) {
                'running'  => $query->running($now),
                'upcoming' => $query->where('is_active', true)->where('start_at', '>', $now),
                'sold_out' => $query->where('is_active', true)->whereNotNull('max_uses')->whereColumn('used_count', '>=', 'max_uses'),
                'ended'    => $query->where('is_active', true)->where('end_at', '<', $now),
                'inactive' => $query->where('is_active', false),
                default    => null,
            };
        }

        $promotions = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.promotions.index', compact('promotions', 'filters'));
    }

    public function create()
    {
        return view('admin.promotions.create', $this->formOptions());
    }

    public function store(StorePromotionRequest $request, PromotionService $promotionService)
    {
        $data = $request->validated();

        $promotion = DB::transaction(function () use ($request, $data) {
            $promotion = Promotion::create([
                'name'           => $data['name'],
                'slug'           => $this->makeUniqueSlug(Promotion::class, $data['name'], null, 'dot-sale'),
                'description'    => $data['description'] ?? null,
                'discount_type'  => $data['discount_type'],
                'discount_value' => (int) $data['discount_value'],
                'scope'          => $data['scope'],
                'category_id'    => $data['scope'] === Promotion::SCOPE_CATEGORY ? $data['category_id'] : null,
                'brand_id'       => $data['scope'] === Promotion::SCOPE_BRAND ? $data['brand_id'] : null,
                'start_at'       => $data['start_at'],
                'end_at'         => $data['end_at'],
                'is_active'      => $request->boolean('is_active', true),
                'max_uses'       => $data['max_uses'] ?? null,
            ]);

            if ($data['scope'] === Promotion::SCOPE_PRODUCTS) {
                $promotion->products()->sync($data['product_ids'] ?? []);
            }

            return $promotion;
        });

        $promotionService->clearCache();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Tạo đợt sale "' . $promotion->name . '" thành công!');
    }

    public function edit(Promotion $promotion)
    {
        $promotion->load('products:id');

        return view('admin.promotions.edit', array_merge($this->formOptions(), [
            'promotion'          => $promotion,
            'selectedProductIds' => $promotion->products->pluck('id')->all(),
        ]));
    }

    public function update(StorePromotionRequest $request, Promotion $promotion, PromotionService $promotionService)
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $promotion, $data) {
            $slug = $data['name'] !== $promotion->name
                ? $this->makeUniqueSlug(Promotion::class, $data['name'], $promotion->id, 'dot-sale')
                : $promotion->slug;

            $promotion->update([
                'name'           => $data['name'],
                'slug'           => $slug,
                'description'    => $data['description'] ?? null,
                'discount_type'  => $data['discount_type'],
                'discount_value' => (int) $data['discount_value'],
                'scope'          => $data['scope'],
                'category_id'    => $data['scope'] === Promotion::SCOPE_CATEGORY ? $data['category_id'] : null,
                'brand_id'       => $data['scope'] === Promotion::SCOPE_BRAND ? $data['brand_id'] : null,
                'start_at'       => $data['start_at'],
                'end_at'         => $data['end_at'],
                'is_active'      => $request->boolean('is_active'),
                'max_uses'       => $data['max_uses'] ?? null,
            ]);

            $promotion->products()->sync(
                $data['scope'] === Promotion::SCOPE_PRODUCTS ? ($data['product_ids'] ?? []) : []
            );
        });

        $promotionService->clearCache();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Cập nhật đợt sale "' . $promotion->name . '" thành công!');
    }

    public function toggle(Promotion $promotion, PromotionService $promotionService)
    {
        $promotion->update(['is_active' => !$promotion->is_active]);
        $promotionService->clearCache();

        $msg = $promotion->is_active
            ? 'Đã bật đợt sale "' . $promotion->name . '".'
            : 'Đã tắt đợt sale "' . $promotion->name . '".';

        return back()->with('success', $msg);
    }

    public function destroy(Promotion $promotion, PromotionService $promotionService)
    {
        if (OrderDetail::where('promotion_id', $promotion->id)->exists()) {
            return back()->with('error', 'Đợt sale đã phát sinh đơn hàng nên không thể xóa. Hãy tắt trạng thái kích hoạt.');
        }

        $name = $promotion->name;
        $promotion->delete();
        $promotionService->clearCache();

        return redirect()->route('admin.promotions.index')
            ->with('success', 'Đã xóa đợt sale "' . $name . '".');
    }

    private function formOptions(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'brands'     => Brand::orderBy('name')->get(['id', 'name']),
            'products'   => Product::active()->orderBy('name')->get(['id', 'name', 'price', 'stock']),
        ];
    }
}
