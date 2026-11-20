<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public const LOW_STOCK = 5; // Cảnh báo khi tồn kho < 5

    // Bảng theo dõi tồn kho từng sản phẩm
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('keyword'));
        $filter  = $request->query('filter'); // low | out | null
        $sort    = $request->query('sort', 'stock_asc');

        $products = Product::query()
            ->with(['category', 'brand'])
            ->when($keyword !== '', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->query('category_id')))
            ->when($filter === 'low', fn ($q) => $q->where('stock', '>', 0)->where('stock', '<', self::LOW_STOCK))
            ->when($filter === 'out', fn ($q) => $q->where('stock', '<=', 0))
            ->when($sort === 'stock_asc', fn ($q) => $q->orderBy('stock')->orderBy('name'))
            ->when($sort === 'stock_desc', fn ($q) => $q->orderByDesc('stock')->orderBy('name'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_products' => Product::count(),
            'total_units'    => (int) Product::sum('stock'),
            'low'            => Product::where('stock', '>', 0)->where('stock', '<', self::LOW_STOCK)->count(),
            'out'            => Product::where('stock', '<=', 0)->count(),
        ];

        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('staff.inventory.index', compact('products', 'summary', 'categories', 'filter', 'sort'));
    }
}
