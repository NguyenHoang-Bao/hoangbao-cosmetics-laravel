<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVoucherRequest;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        $now     = now();

        $query = Voucher::query();

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")
                  ->orWhere('name', 'like', "%{$s}%");
            });
        }
        if (!empty($filters['status'])) {
            match ($filters['status']) {
                'running'   => $query->available($now),
                'upcoming'  => $query->where('is_active', true)->where('start_at', '>', $now),
                'exhausted' => $query->where('is_active', true)->whereNotNull('usage_limit')->whereColumn('used_count', '>=', 'usage_limit'),
                'ended'     => $query->where('is_active', true)->where('end_at', '<', $now),
                'inactive'  => $query->where('is_active', false),
                default     => null,
            };
        }

        $vouchers = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.vouchers.index', compact('vouchers', 'filters'));
    }

    public function create()
    {
        return view('admin.vouchers.create');
    }

    public function store(StoreVoucherRequest $request)
    {
        $data = $request->validated();

        $voucher = Voucher::create([
            'code'             => $data['code'],
            'name'             => $data['name'],
            'discount_type'    => $data['discount_type'],
            'discount_value'   => (int) $data['discount_value'],
            'max_discount'     => $data['discount_type'] === Voucher::TYPE_PERCENT ? ($data['max_discount'] ?? null) : null,
            'min_order_amount' => (int) ($data['min_order_amount'] ?? 0),
            'usage_limit'      => $data['usage_limit'] ?? null,
            'start_at'         => $data['start_at'],
            'end_at'           => $data['end_at'],
            'is_active'        => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Tạo mã giảm giá "' . $voucher->code . '" thành công!');
    }

    public function edit(Voucher $voucher)
    {
        return view('admin.vouchers.edit', compact('voucher'));
    }

    public function update(StoreVoucherRequest $request, Voucher $voucher)
    {
        $data = $request->validated();

        $voucher->update([
            'code'             => $data['code'],
            'name'             => $data['name'],
            'discount_type'    => $data['discount_type'],
            'discount_value'   => (int) $data['discount_value'],
            'max_discount'     => $data['discount_type'] === Voucher::TYPE_PERCENT ? ($data['max_discount'] ?? null) : null,
            'min_order_amount' => (int) ($data['min_order_amount'] ?? 0),
            'usage_limit'      => $data['usage_limit'] ?? null,
            'start_at'         => $data['start_at'],
            'end_at'           => $data['end_at'],
            'is_active'        => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Cập nhật mã giảm giá "' . $voucher->code . '" thành công!');
    }

    public function toggle(Voucher $voucher)
    {
        $voucher->update(['is_active' => !$voucher->is_active]);

        $msg = $voucher->is_active
            ? 'Đã bật mã giảm giá "' . $voucher->code . '".'
            : 'Đã tắt mã giảm giá "' . $voucher->code . '".';

        return back()->with('success', $msg);
    }

    public function destroy(Voucher $voucher)
    {
        if ($voucher->orders()->exists()) {
            return back()->with('error', 'Mã giảm giá đã có đơn hàng sử dụng nên không thể xóa. Hãy tắt trạng thái kích hoạt.');
        }

        $code = $voucher->code;
        $voucher->delete();

        return redirect()->route('admin.vouchers.index')
            ->with('success', 'Đã xóa mã giảm giá "' . $code . '".');
    }
}
