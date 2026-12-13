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
