# Hướng dẫn Deploy & Cấu hình SePay Webhook (VietQR tự động)

## 1. Biến môi trường bắt buộc trên Server Production (Render / Railway / VPS)

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ten-mien-cua-ban.com
APP_TIMEZONE=Asia/Ho_Chi_Minh
APP_KEY=base64:...

DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

# Cấu hình SePay & VietQR
SEPAY_API_KEY=chuoi_bi_mat_tu_tao_dai_32_ky_tu
SEPAY_BANK_CODE=VCB
SEPAY_BANK_NAME=Vietcombank
SEPAY_ACCOUNT_NO=0359490221
SEPAY_ACCOUNT_NAME="SHOP COSMETICS"
SEPAY_QR_TEMPLATE=compact
SEPAY_ORDER_EXPIRE_MINUTES=15
SEPAY_AUTO_APPROVE=true
SEPAY_ORDER_PREFIX=HBC
```

> Lưu ý: Nếu dùng chung 1 tài khoản ngân hàng với project Cosmetic Java, hãy đặt `SEPAY_ORDER_PREFIX` khác với prefix bên Java (mặc định bên này là `HBC`).

## 2. Chạy Migration

Khi deploy bằng `Dockerfile` có sẵn, container sẽ tự chạy `php artisan migrate --force`.
Nếu deploy thủ công trên VPS/Hosting:

```bash
php artisan migrate --force
```

## 3. Cấu hình Webhook trên Dashboard SePay (my.sepay.vn)

1. Vào mục **Tích hợp Webhooks** → **Thêm Webhooks**.
2. Điền thông tin:
   - **URL Webhook**: `https://ten-mien-cua-ban.com/api/webhooks/sepay`
   - **Sự kiện**: `Có tiền vào` (`transferType = in`).
   - **Kiểu chứng thực**: `API Key`
   - **API Key**: nhập đúng giá trị `SEPAY_API_KEY` đã cấu hình ở `.env` (SePay sẽ gửi header `Authorization: Apikey <SEPAY_API_KEY>`).
   - **Tài khoản ngân hàng**: chọn tài khoản `0359490221` (khớp `SEPAY_ACCOUNT_NO`).
   - **Bỏ qua nếu nội dung thanh toán không có code**: tắt hoặc cấu hình nhận diện tiền tố `HBC`.
3. Lưu lại và bấm **Gửi thử Webhook** hoặc chuyển thử 2.000đ–10.000đ cho 1 đơn hàng để kiểm tra luồng end-to-end.

## 4. (Tùy chọn) Cron tự động hủy đơn quá hạn thanh toán

Hệ thống đã có cơ chế tự hủy lười (lazy-expire) khi có người kiểm tra trạng thái/đặt hàng/xem danh sách đơn. Nếu muốn hủy chính xác từng phút bằng Cron trên VPS:

```bash
* * * * * cd /duong-dan-project && php artisan schedule:run >> /dev/null 2>&1
```

## 5. Đối soát trên trang Admin

- Xem toàn bộ lịch sử giao dịch Webhook (thành công, chuyển thiếu tiền, chuyển muộn sau khi hết hạn, không khớp đơn) tại: `/admin/transactions`.
- Khi hủy đơn đã thanh toán online, đơn tự động chuyển sang trạng thái **Chờ hoàn tiền** (`refund_pending`); sau khi chuyển trả tiền cho khách, Admin bấm **Xác nhận đã hoàn tiền** trên trang chi tiết đơn.

## 5.1 Khắc phục lỗi Webhook SePay khi deploy HTTPS (Railway / Cloudflare / VPS)

Nếu SePay báo lỗi khi gọi webhook hoặc chuyển khoản xong trang QR không tự đổi trạng thái, kiểm tra nhanh 5 mục sau:

1. **URL Webhook phải khớp đúng domain cuối cùng (không bị 301/302 redirect)**:
   - Dùng thẳng `https://<domain-chinh>/api/webhooks/sepay` (không dùng `http://`, không dư dấu `/` ở cuối, khớp `www` hoặc non-`www`). Nếu server redirect 301, request `POST` sẽ mất body/header `Authorization`.
   - Nếu deploy trên Railway và chưa gắn domain riêng, có thể dùng trực tiếp domain HTTPS miễn phí của Railway: `https://<ten-service>.up.railway.app/api/webhooks/sepay`.
2. **Cloudflare chặn Webhook (403 / 522 / Challenge)**:
   - Cloudflare → **SSL/TLS → Overview**: chọn **Full (strict)** (không dùng *Flexible*).
   - Nếu bật proxy (mây cam), tạo **Security → WAF → Custom Rules** (hoặc Skip rule) cho phép bỏ qua Bot Fight Mode / Managed Challenge với `URI Path equals /api/webhooks/sepay` — hoặc tạm để DNS **DNS only** (mây xám) cho subdomain chạy trên Railway (Railway đã tự cấp SSL).
3. **Lỗi `401 Unauthorized`**:
   - Xem log container (`storage/logs/laravel.log` / Railway Deploy Logs) sẽ có trường `reason`:
     - `missing_server_api_key`: chưa khai báo `SEPAY_API_KEY` trong Variables.
     - `missing_authorization_header`: SePay chưa chọn kiểu chứng thực **API Key** hoặc reverse proxy cắt header `Authorization`.
     - `api_key_mismatch`: `SEPAY_API_KEY` trên server không khớp API Key trong SePay Dashboard.
4. **Lỗi Timeout / 524 do SMTP bị chặn (hay gặp trên Railway Free/Trial)**:
   - Nếu host chặn outbound SMTP port 587, đặt `SEPAY_SEND_CONFIRMATION_MAIL=false` (hoặc `MAIL_MAILER=log`) trong Variables để webhook trả HTTP 200 tức thì cho SePay.
5. **Kiểm tra nhanh endpoint Webhook từ PowerShell**:
   ```powershell
   Invoke-RestMethod -Method Post `
     -Uri "https://ten-mien-cua-ban.com/api/webhooks/sepay" `
     -Headers @{ Authorization = "Apikey <SEPAY_API_KEY>" } `
     -ContentType "application/json" `
     -Body '{"id":1,"transferType":"out","transferAmount":0}'
   ```
   Trả về `{"success":true,...,"status":"ignored"}` (HTTP 200) là HTTPS + xác thực Webhook đã thông hoàn toàn.


## 6. CI/CD tự động Build Docker Image & Deploy AWS EC2 (giống `hoangbao-cosmetics-backend`)

Repo đã tích hợp sẵn 2 GitHub Actions workflows:
- `.github/workflows/ci.yml`: Tự động cài PHP 8.3, kiểm chứng cache Laravel & chạy toàn bộ PHPUnit tests khi push/PR.
- `.github/workflows/cd.yml`: Khi CI xanh trên `main`, tự build Docker Image từ `Dockerfile`, push lên Docker Hub và SSH vào AWS EC2 chạy `docker compose -f docker-compose.prod.yml pull app && up -d`.

### Khai báo 5 GitHub Secrets (Settings → Secrets and variables → Actions)
- `DOCKERHUB_USERNAME`
- `DOCKERHUB_TOKEN`
- `EC2_HOST`
- `EC2_USERNAME` (VD: `ubuntu`)
- `EC2_SSH_KEY` (private key `.pem`)

### Khởi chạy lần đầu trên AWS EC2
```bash
mkdir -p /home/ubuntu/hoangbao-cosmetics-laravel/data/uploads /home/ubuntu/hoangbao-cosmetics-laravel/data/storage_logs
cd /home/ubuntu/hoangbao-cosmetics-laravel
# Copy docker-compose.prod.yml và tạo file .env (nhớ đặt DB_HOST=mysql, SEPAY_API_KEY=...)
docker compose -f docker-compose.prod.yml up -d
```
