<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ImportReceipt;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Số đơn theo từng trạng thái: ['pending' => 3, 'shipping' => 2, ...]
        $statusCounts = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'pending'    => $statusCounts['pending'] ?? 0,
            'processing' => $statusCounts['processing'] ?? 0,
            'shipping'   => $statusCounts['shipping'] ?? 0,
            'today'      => Order::whereDate('created_at', today())->count(),
            'low_stock'  => Product::where('stock', '>', 0)->where('stock', '<', 5)->count(),
            'out_stock'  => Product::where('stock', '<=', 0)->count(),
        ];

        // 5 đơn chờ xác nhận mới nhất -> nhân viên cần xử lý ngay
        $pendingOrders = Order::where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Sản phẩm sắp hết / đã hết hàng (stock < 5)
        $lowStockProducts = Product::with('brand')
            ->where('stock', '<', 5)
            ->orderBy('stock')
            ->take(8)
            ->get();

        // Phiếu nhập gần đây
        $recentReceipts = ImportReceipt::with('supplier')
            ->latest()
            ->take(5)
            ->get();

        return view('staff.dashboard', compact('stats', 'pendingOrders', 'lowStockProducts', 'recentReceipts'));
    }
}
