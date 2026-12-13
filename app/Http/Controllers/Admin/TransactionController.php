<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /** Danh sách lịch sử giao dịch SePay Webhook phục vụ đối soát Admin */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);

        $transactions = PaymentTransaction::with('order:id,order_code,status,payment_status')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_code_matched', 'like', "%{$search}%")
                      ->orWhere('reference_code', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%")
                      ->orWhere('sepay_id', $search);
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_in'  => (int) PaymentTransaction::where('transfer_type', 'in')
                ->where('status', PaymentTransaction::STATUS_PROCESSED)
                ->sum('transfer_amount'),
            'processed' => PaymentTransaction::where('status', PaymentTransaction::STATUS_PROCESSED)->count(),
            'attention' => PaymentTransaction::whereIn('status', [
                PaymentTransaction::STATUS_UNDERPAID,
                PaymentTransaction::STATUS_EXPIRED_ORDER,
                PaymentTransaction::STATUS_STOCK_SHORTAGE,
                PaymentTransaction::STATUS_UNMATCHED,
            ])->count(),
        ];

        return view('admin.transactions.index', compact('transactions', 'filters', 'summary'));
    }
}
