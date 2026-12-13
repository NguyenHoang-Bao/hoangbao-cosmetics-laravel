<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn {{ $order->order_code }}</title>
    <style>
        /* DejaVu Sans có sẵn trong dompdf và hiển thị đúng tiếng Việt */
        * { font-family: 'DejaVu Sans', sans-serif; }
        body { font-size: 12px; color: #222; margin: 0; }
        .wrap { padding: 24px 28px; }
        .header td { vertical-align: top; }
        .brand { font-size: 20px; font-weight: bold; color: #d63384; }
        .muted { color: #666; }
        .title { text-align: center; font-size: 18px; font-weight: bold; margin: 18px 0 4px; letter-spacing: 1px; }
        .code { text-align: center; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        .info td { padding: 3px 0; vertical-align: top; }
        .items { margin-top: 14px; }
        .items th { background: #f3f3f3; border: 1px solid #ccc; padding: 6px; font-size: 11px; }
        .items td { border: 1px solid #ccc; padding: 6px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .total-row td { font-weight: bold; font-size: 13px; }
        .sign td { text-align: center; padding-top: 30px; }
        .thanks { text-align: center; margin-top: 60px; font-style: italic; color: #666; }
        .print-bar { text-align: center; padding: 12px; background: #fff3cd; border-bottom: 1px solid #ffe08a; }
        .print-bar button { padding: 6px 18px; cursor: pointer; }
        @media print { .print-bar { display: none; } }
    </style>
</head>
<body>
@if(!empty($browserPrint))
    <div class="print-bar">
        Máy chưa cài <b>barryvdh/laravel-dompdf</b> nên đang hiển thị bản HTML.
        <button onclick="window.print()">In / Lưu PDF (Ctrl + P)</button>
    </div>
@endif

<div class="wrap">
    <table class="header">
        <tr>
            <td style="width: 60%;">
                <div class="brand">SHOP COSMETICS</div>
                <div class="muted">Mỹ phẩm chính hãng</div>
                <div class="muted">Hotline: 0359 490 221 · shopcosmetics.vn</div>
            </td>
            <td class="right">
                <div><b>Ngày đặt:</b> {{ $order->created_at?->format('d/m/Y H:i') }}</div>
                <div><b>Ngày in:</b> {{ $printedAt->format('d/m/Y H:i') }}</div>
                <div><b>Thanh toán:</b> {{ $order->payment_label }} ({{ $order->payment_status_label }})</div>
            </td>
        </tr>
    </table>

    <div class="title">HÓA ĐƠN BÁN HÀNG</div>
    <div class="code">Mã đơn: <b>{{ $order->order_code }}</b></div>

    <table class="info">
        <tr><td style="width: 22%;"><b>Khách hàng:</b></td><td>{{ $order->customer_name }}</td></tr>
        <tr><td><b>Điện thoại:</b></td><td>{{ $order->customer_phone }}</td></tr>
        <tr><td><b>Địa chỉ giao:</b></td><td>{{ $order->customer_address }}</td></tr>
        @if($order->note)
            <tr><td><b>Ghi chú:</b></td><td>{!! nl2br(e($order->note)) !!}</td></tr>
        @endif
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 6%;">STT</th>
                <th>Tên sản phẩm</th>
                <th style="width: 9%;">SL</th>
                <th style="width: 17%;">Đơn giá</th>
                <th style="width: 19%;">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->display_name }}</td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->price, 0, ',', '.') }}đ</td>
                    <td class="right">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="right">Tạm tính</td>
                <td class="right">{{ number_format($order->details->sum('subtotal'), 0, ',', '.') }}đ</td>
            </tr>
            @if($order->discount_amount > 0)
                <tr>
                    <td colspan="4" class="right">Mã giảm giá ({{ $order->voucher_code }})</td>
                    <td class="right">-{{ number_format($order->discount_amount, 0, ',', '.') }}đ</td>
                </tr>
            @endif
            <tr class="total-row">
                <td colspan="4" class="right">TỔNG THANH TOÁN</td>
                <td class="right">{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
            </tr>
        </tfoot>
    </table>

    <table class="sign">
        <tr>
            <td style="width: 50%;"><b>Khách hàng</b><br><span class="muted">(Ký, ghi rõ họ tên)</span></td>
            <td><b>Nhân viên lập hóa đơn</b><br><span class="muted">(Ký, ghi rõ họ tên)</span><br><br><br><br>{{ $staff->name ?? '' }}</td>
        </tr>
    </table>

    <div class="thanks">Cảm ơn quý khách đã mua sắm tại Shop Cosmetics!</div>
</div>
</body>
</html>
