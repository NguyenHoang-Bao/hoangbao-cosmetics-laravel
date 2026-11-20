<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * In hóa đơn mua hàng cho 1 đơn (giao kèm cho khách).
     *   /staff/orders/{order}/invoice              -> xem PDF trên trình duyệt
     *   /staff/orders/{order}/invoice?download=1   -> tải file PDF
     *
     * Dùng thư viện barryvdh/laravel-dompdf:
     *   composer require barryvdh/laravel-dompdf
     * Nếu máy chưa cài thư viện, hệ thống hiển thị bản HTML để in bằng trình duyệt (Ctrl + P).
     */
    public function show(Request $request, Order $order)
    {
        if (in_array($order->status, ['pending', 'cancelled'], true)) {
            return redirect()
                ->route('staff.orders.show', $order)
                ->with('error', 'Chỉ in hóa đơn cho đơn đã được duyệt (Đang xử lý / Đang giao / Hoàn thành).');
        }

        $order->load(['details.product', 'user']);

        $data = [
            'order'     => $order,
            'staff'     => auth()->user(),
            'printedAt' => now(),
        ];

        $fileName = 'HoaDon_' . $order->order_code . '.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('staff.invoices.pdf_template', $data)
                ->setPaper('a4', 'portrait');

            return $request->boolean('download')
                ? $pdf->download($fileName)
                : $pdf->stream($fileName);
        }

        // Fallback: chưa cài dompdf -> trả HTML có nút in
        return view('staff.invoices.pdf_template', $data + ['browserPrint' => true]);
    }
}
