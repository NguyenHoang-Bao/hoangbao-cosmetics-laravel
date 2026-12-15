<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đơn hàng {{ $order->order_code }} - Shop Cosmetics</title>
</head>
<body style="margin:0;padding:0;background-color:#f8f9fa;font-family:'Segoe UI',Roboto,Arial,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#111827;padding:20px 28px;text-align:center;">
                            <div style="font-size:20px;font-weight:700;letter-spacing:1px;color:#ffffff;text-transform:uppercase;">
                                Shop Cosmetics
                            </div>
                            <div style="font-size:13px;color:#fda4af;margin-top:4px;">
                                Xác nhận đơn hàng #{{ $order->order_code }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 10px;font-size:15px;">Xin chào <strong>{{ $order->customer_name }}</strong>,</p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#4b5563;">
                                Cảm ơn bạn đã đặt hàng tại <strong>Shop Cosmetics</strong>. Dưới đây là thông tin chi tiết đơn hàng của bạn:
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;font-size:13px;margin-bottom:20px;">
                                <tr>
                                    <td style="color:#6b7280;width:40%;">Mã đơn hàng</td>
                                    <td style="font-weight:700;color:#e11d48;">{{ $order->order_code }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;">Trạng thái đơn</td>
                                    <td style="font-weight:600;">{{ $order->status_label }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;">Thanh toán</td>
                                    <td>{{ $order->payment_label }} ({{ $order->payment_status_label }})</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;">Số điện thoại</td>
                                    <td>{{ $order->customer_phone }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#6b7280;">Địa chỉ giao hàng</td>
                                    <td>{{ $order->customer_address }}</td>
                                </tr>
                                @if(!empty($order->note))
                                    <tr>
                                        <td style="color:#6b7280;">Ghi chú</td>
                                        <td>{{ $order->note }}</td>
                                    </tr>
                                @endif
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse:collapse;font-size:13px;margin-bottom:16px;">
                                <thead>
                                    <tr style="background:#f3f4f6;border-bottom:1px solid #d1d5db;">
                                        <th align="left" style="padding:8px;">Sản phẩm</th>
                                        <th align="center" style="padding:8px;width:60px;">SL</th>
                                        <th align="right" style="padding:8px;width:110px;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->details as $item)
                                        <tr style="border-bottom:1px solid #e5e7eb;">
                                            <td style="padding:8px;">
                                                <div style="font-weight:600;color:#111827;">{{ $item->product_name }}</div>
                                                <div style="font-size:12px;color:#6b7280;">{{ number_format((int) $item->price, 0, ',', '.') }}₫ / SP</div>
                                            </td>
                                            <td align="center" style="padding:8px;">{{ $item->quantity }}</td>
                                            <td align="right" style="padding:8px;font-weight:600;">{{ number_format((int) $item->price * (int) $item->quantity, 0, ',', '.') }}₫</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="4" style="font-size:14px;margin-bottom:22px;">
                                @if($order->discount_amount > 0)
                                    <tr>
                                        <td align="right" style="color:#e11d48;">Giảm giá ({{ $order->voucher_code }}):</td>
                                        <td align="right" style="width:130px;font-weight:600;color:#e11d48;">-{{ number_format((int) $order->discount_amount, 0, ',', '.') }}₫</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td align="right" style="color:#6b7280;">Phí vận chuyển:</td>
                                    <td align="right" style="width:130px;color:#059669;font-weight:600;">Miễn phí</td>
                                </tr>
                                <tr>
                                    <td align="right" style="font-weight:700;font-size:15px;padding-top:6px;">Tổng thanh toán:</td>
                                    <td align="right" style="width:130px;font-weight:800;font-size:16px;color:#e11d48;padding-top:6px;">{{ number_format((int) $order->total_amount, 0, ',', '.') }}₫</td>
                                </tr>
                            </table>

                            <p style="text-align:center;margin:20px 0;">
                                <a href="{{ $trackingUrl }}"
                                   style="display:inline-block;background:#111827;color:#ffffff;text-decoration:none;font-weight:600;font-size:14px;padding:12px 26px;border-radius:8px;">
                                    Theo dõi đơn hàng
                                </a>
                            </p>

                            <p style="margin:0;font-size:12px;color:#6b7280;text-align:center;">
                                Bạn có thể dùng mã đơn <strong>{{ $order->order_code }}</strong> cùng số điện thoại <strong>{{ $order->customer_phone }}</strong> để tra cứu đơn bất cứ lúc nào.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f9fafb;padding:16px 28px;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-align:center;">
                            Shop Cosmetics · {{ $address }}<br>
                            Hotline hỗ trợ: <strong>{{ $hotline }}</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
