<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ImportReceipt;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImportReceiptController extends Controller
{
    // Danh sách phiếu nhập kho
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('keyword'));

        $receipts = ImportReceipt::query()
            ->with(['supplier', 'staff'])
            ->withCount('details')
            ->withSum('details as total_quantity', 'quantity')
            ->when($keyword !== '', fn ($q) => $q->where('receipt_code', 'like', "%{$keyword}%"))
            ->when($request->filled('supplier_id'), fn ($q) => $q->where('supplier_id', $request->query('supplier_id')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);

        return view('staff.import_receipts.index', compact('receipts', 'suppliers'));
    }

    // Form tạo phiếu nhập (có thể chọn sẵn sản phẩm qua ?product_id=)
    public function create(Request $request)
    {
        $suppliers = Supplier::orderBy('name')->get(['id', 'name']);
        $products  = Product::orderBy('name')->get(['id', 'name', 'stock', 'price']);
        $preselectProductId = $request->query('product_id');

        return view('staff.import_receipts.create', compact('suppliers', 'products', 'preselectProductId'));
    }

    // Lưu phiếu nhập + cộng tồn kho
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id'          => ['required', 'exists:suppliers,id'],
            'note'                 => ['nullable', 'string', 'max:255'],
            'items'                => ['required', 'array', 'min:1'],
            'items.*.product_id'   => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity'     => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.import_price' => ['required', 'numeric', 'min:0'],
        ], [
            'supplier_id.required'          => 'Vui lòng chọn nhà cung cấp.',
            'items.required'                => 'Phiếu nhập phải có ít nhất 1 sản phẩm.',
            'items.*.product_id.required'   => 'Vui lòng chọn sản phẩm.',
            'items.*.product_id.distinct'   => 'Một sản phẩm bị chọn trùng nhiều dòng.',
            'items.*.quantity.min'          => 'Số lượng nhập phải lớn hơn 0.',
            'items.*.quantity.integer'      => 'Số lượng nhập phải là số nguyên.',
            'items.*.import_price.required' => 'Vui lòng nhập giá nhập.',
            'items.*.import_price.min'      => 'Giá nhập không được âm.',
        ]);

        $receipt = DB::transaction(function () use ($validated) {
            $receipt = ImportReceipt::create([
                'receipt_code' => $this->generateReceiptCode(),
                'supplier_id'  => $validated['supplier_id'],
                'user_id'      => auth()->id(),
                'total_cost'   => 0,
                'note'         => $validated['note'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $receipt->details()->create([
                    'product_id'   => $item['product_id'],
                    'quantity'     => $item['quantity'],
                    'import_price' => $item['import_price'],
                ]);

                // Cộng số lượng vào tồn kho
                Product::whereKey($item['product_id'])->increment('stock', $item['quantity']);

                $total += $item['quantity'] * $item['import_price'];
            }

            $receipt->update(['total_cost' => $total]);

            return $receipt;
        });

        return redirect()
            ->route('staff.import_receipts.show', $receipt)
            ->with('success', "Đã tạo phiếu nhập {$receipt->receipt_code} và cập nhật tồn kho.");
    }

    // Chi tiết phiếu nhập
    public function show(ImportReceipt $importReceipt)
    {
        $importReceipt->load(['supplier', 'staff', 'details.product']);

        return view('staff.import_receipts.show', compact('importReceipt'));
    }

    // Sinh mã phiếu: PNK-2026-007 (tăng dần theo năm)
    private function generateReceiptCode(): string
    {
        $prefix = 'PNK-' . now()->year . '-';

        $last = ImportReceipt::where('receipt_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('receipt_code')
            ->value('receipt_code');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
