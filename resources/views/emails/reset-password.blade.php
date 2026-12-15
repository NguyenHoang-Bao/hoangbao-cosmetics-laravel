<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu - Shop Cosmetics</title>
</head>
<body style="margin:0;padding:0;background-color:#f8f9fa;font-family:'Segoe UI',Roboto,Arial,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:580px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#111827;padding:20px 28px;text-align:center;">
                            <div style="font-size:20px;font-weight:700;letter-spacing:1px;color:#ffffff;text-transform:uppercase;">
                                Shop Cosmetics
                            </div>
                            <div style="font-size:12px;color:#fda4af;margin-top:4px;">
                                Khôi phục mật khẩu tài khoản
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px;font-size:15px;">Xin chào <strong>{{ $user->name }}</strong>,</p>
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#4b5563;">
                                Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản <strong>{{ $user->email }}</strong> tại Shop Cosmetics.
                                Nhấn vào nút bên dưới để tạo mật khẩu mới:
                            </p>

                            <p style="text-align:center;margin:24px 0;">
                                <a href="{{ $resetUrl }}"
                                   style="display:inline-block;background:#e11d48;color:#ffffff;text-decoration:none;font-weight:600;font-size:14px;padding:12px 28px;border-radius:8px;">
                                    Đặt lại mật khẩu
                                </a>
                            </p>

                            <p style="margin:0 0 12px;font-size:13px;line-height:1.6;color:#6b7280;">
                                Liên kết này có hiệu lực trong <strong>{{ $expireMinutes }} phút</strong>.
                                Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này — tài khoản của bạn vẫn an toàn.
                            </p>

                            <div style="margin-top:20px;padding:12px;background:#f9fafb;border-radius:8px;border:1px solid #e5e7eb;font-size:12px;color:#6b7280;word-break:break-all;">
                                Nếu nút trên không bấm được, hãy sao chép liên kết sau vào trình duyệt:<br>
                                <a href="{{ $resetUrl }}" style="color:#e11d48;">{{ $resetUrl }}</a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f9fafb;padding:16px 28px;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;text-align:center;">
                            Cần hỗ trợ? Liên hệ Hotline: <strong>{{ $hotline }}</strong>
                            @if($shopEmail !== '')
                                · Email: {{ $shopEmail }}
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
