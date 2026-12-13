# 💄 Shop Cosmetics

Website bán mỹ phẩm xây dựng bằng Laravel, gồm 3 phân hệ **Khách hàng / Nhân viên / Quản trị (Admin)** với giao diện và phân quyền riêng.
Điểm nhấn của dự án là **quy trình xử lý đơn hàng gắn chặt với tồn kho**: duyệt đơn thì trừ kho, hủy đơn đã duyệt thì hoàn kho, tất cả chạy trong transaction để không bị âm kho hay trừ trùng.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)
![Tests](https://img.shields.io/badge/tests-63%20passing-brightgreen)

## 📸 Ảnh chụp màn hình

<!--
Bỏ comment và thay bằng ảnh thật sau khi chụp (đặt trong docs/screenshots/):

| Trang chủ | Giỏ hàng & thanh toán |
|---|---|
| ![Trang chủ](docs/screenshots/home.png) | ![Thanh toán](docs/screenshots/checkout.png) |

| Xử lý đơn (Nhân viên) | Dashboard (Admin) |
|---|---|
| ![Xử lý đơn](docs/screenshots/staff-order.png) | ![Dashboard Admin](docs/screenshots/admin-dashboard.png) |
-->

_Đang cập nhật — ảnh sẽ được thêm vào thư mục `docs/screenshots/`._

## ✨ Tính năng

### 🛍️ Khách hàng (`routes/customer.php`)
- Trang chủ, danh sách sản phẩm với **tìm kiếm, lọc theo danh mục / thương hiệu / mức giá / khuyến mãi, sắp xếp**; trang chi tiết sản phẩm.
- **Giỏ hàng lưu trong Session** (thêm / sửa số lượng / xóa / xóa hết), không bắt buộc đăng nhập.
- **Đặt hàng** (cả khách vãng lai): kiểm tra tồn kho tại thời điểm đặt, thanh toán COD hoặc chuyển khoản; trang đặt hàng thành công.
- **Tra cứu đơn**: đã đăng nhập xem lịch sử đơn; chưa đăng nhập tra theo mã đơn + SĐT.
- **Tự hủy đơn** khi đơn còn "Chờ xác nhận" (chưa bị trừ kho).
- Đăng ký / đăng nhập, quản lý hồ sơ cá nhân & đổi mật khẩu.
- Trang giới thiệu và form liên hệ (gửi vào hòm thư Admin).

### 🧑‍💼 Nhân viên (`routes/staff.php`)
- **Dashboard**: số đơn theo trạng thái, đơn hôm nay, đơn chờ xác nhận, cảnh báo hàng sắp hết / hết hàng, phiếu nhập gần đây.
- **Xử lý đơn hàng**: lọc theo trạng thái, tìm theo mã đơn / tên / SĐT, lọc theo ngày; duyệt đơn (trừ kho), chuyển trạng thái, hủy kèm lý do (hoàn kho nếu đã duyệt).
- **In hóa đơn PDF** (dompdf) cho đơn đã duyệt, có thể xem trực tiếp hoặc tải về.
- **Theo dõi tồn kho**: tìm kiếm, lọc hàng sắp hết (< 5) / hết hàng, sắp xếp theo tồn.
- **Phiếu nhập kho**: chọn nhà cung cấp, nhập nhiều sản phẩm một phiếu, tự cộng tồn kho trong transaction.

### 🛠️ Quản trị – Admin (`routes/admin.php`)
- **Dashboard**: doanh thu (đơn hoàn thành), thống kê đơn / sản phẩm / tồn kho / khách hàng / nhân viên / liên hệ chưa đọc, đơn mới và sản phẩm sắp hết.
- **CRUD Danh mục, Thương hiệu** (có upload logo), **Sản phẩm** (upload ảnh, tự sinh slug không trùng, không xóa được sản phẩm đã có đơn).
- **Quản lý đơn hàng**: xem chi tiết, lọc / tìm kiếm, cập nhật trạng thái theo đúng quy trình và **dùng chung logic trừ / hoàn kho với Nhân viên**.
- **Quản lý người dùng**: CRUD tài khoản, **tạo tài khoản Nhân viên**, khóa / mở khóa tài khoản (không khóa / xóa được admin, không xóa khách đã có đơn).
- **Hòm thư liên hệ**: xem, đánh dấu đã đọc / đã trả lời, xóa.

## 🔧 Điểm kỹ thuật

| Chủ đề | Cách triển khai |
|---|---|
| Transaction + khóa dòng | `OrderService::changeStatus()` chạy trong `DB::transaction`, dùng `lockForUpdate()` trên dòng đơn hàng và từng sản phẩm để tránh 2 người cùng xử lý 1 đơn / cùng trừ 1 sản phẩm. |
| Chống trừ kho âm | Khi duyệt đơn, kiểm tra `stock >= quantity` **sau khi khóa**; thiếu hàng thì ném `RuntimeException` (rollback toàn bộ), controller hiển thị thông báo lỗi. |
| Kiểm tra lại sau khi khóa | Transition được kiểm tra lần 2 bên trong transaction, tránh ghi đè khi trạng thái vừa bị người khác đổi. |
| Logic dùng chung | `App\Services\OrderService` là nơi **duy nhất** trừ / hoàn kho, được cả `Admin\OrderController` và `Staff\OrderController` gọi. `Order::nextStatuses()` cũng lấy từ service. |
| Bảng chuyển trạng thái | Hằng `OrderService::TRANSITIONS` (bên dưới) vừa dùng để validate (`Rule::in`) vừa để vẽ nút trên giao diện. |
| Eager loading | `with(['details.product.brand', 'user'])`, `withCount('details')`, `withSum(...)` để tránh N+1 ở danh sách / chi tiết / dashboard. |
| Phân quyền | Middleware `CheckRole` (`role:admin`, `role:staff,admin`, `role:customer`): chưa đăng nhập → trang login; sai quyền → về trang chủ của role kèm thông báo; tài khoản bị khóa → đăng xuất ngay. |
| Validation | Thông báo lỗi tiếng Việt, kiểm tra riêng cho SĐT (`^0\d{9}$`), email / SĐT duy nhất, upload ảnh. |

Bảng `TRANSITIONS`:

| Trạng thái hiện tại | Được chuyển tới |
|---|---|
| `pending` (Chờ xác nhận) | `processing`, `cancelled` |
| `processing` (Đang xử lý) | `shipping`, `cancelled` |
| `shipping` (Đang giao) | `completed`, `cancelled` |
| `completed` (Hoàn thành) | — |
| `cancelled` (Đã hủy) | — |

## 🔄 Quy trình đơn hàng & tồn kho

```mermaid
stateDiagram-v2
    [*] --> pending: Khách đặt hàng (chưa trừ kho)
    pending --> processing: Duyệt đơn (kiểm tra & TRỪ kho)
    pending --> cancelled: Hủy (chưa trừ kho nên không hoàn)
    processing --> shipping: Giao cho vận chuyển
    processing --> cancelled: Hủy (HOÀN kho)
    shipping --> completed: Giao thành công
    shipping --> cancelled: Hủy (HOÀN kho)
    completed --> [*]
    cancelled --> [*]
```

## 🚀 Cài đặt

Yêu cầu: PHP 8.3+, Composer, MySQL.

```bash
git clone https://github.com/hongp8002-dot/hongphuc-cosmetics-laravel.git
cd hongphuc-cosmetics-laravel
composer install
cp .env.example .env
php artisan key:generate
```

Tạo database MySQL (`hoangbao_cosmetics_laravel`) — các dòng dưới đây đã có sẵn trong `.env.example`, chỉ cần sửa mật khẩu nếu MySQL của bạn có mật khẩu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hoangbao_cosmetics_laravel
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan serve
```

Mở http://127.0.0.1:8000.

### Tài khoản demo

Seeder (`database/seeders/DatabaseSeeder.php`) tạo sẵn 3 tài khoản (khớp với các nút đăng nhập nhanh trên trang `/login` và file SQL):

| Vai trò | Tên đăng nhập | Email | Mật khẩu |
|---|---|---|---|
| Admin | `hoangbao_admin` | `admin@shopcosmetics.vn` | `123456` |
| Nhân viên | `kho_hoangbao` | `kho@shopcosmetics.vn` | `123456` |
| Khách hàng | `khach_an` | `nguyenvanan@gmail.com` | `123456` |

## ✅ Chạy test

```bash
php artisan test
```

Test dùng SQLite trong bộ nhớ (theo `phpunit.xml`) nên **không ảnh hưởng database MySQL thật**. Hiện có **63 test** (456 assertions), bao phủ:

- Phân quyền: khách / người sai quyền bị chuyển hướng khỏi `/admin`.
- Toàn bộ trang Admin render được (dashboard, danh mục, thương hiệu, sản phẩm, đơn, người dùng, liên hệ).
- CRUD sản phẩm: validation, upload ảnh, slug trùng, giá gốc < giá bán, không xóa sản phẩm đã có đơn.
- CRUD danh mục / thương hiệu và các ràng buộc xóa.
- Quản lý người dùng: tạo staff, khóa / mở khóa, bảo vệ tài khoản admin, giữ mật khẩu cũ khi sửa.
- Quản lý liên hệ.
- Luồng trạng thái đơn hàng hợp lệ / không hợp lệ.
- **Kho**: duyệt đơn trừ kho; hủy sau khi duyệt hoàn kho và ghi lý do vào ghi chú; không duyệt được khi thiếu hàng (đơn giữ nguyên `pending`); phân hệ Staff dùng cùng logic kho với Admin.

## 👥 Thành viên

| Thành viên | Phân hệ phụ trách |
|---|---|
| Nguyệt & Bảo | Khách hàng |
| Đức | Nhân viên |
| Phúc | Quản trị (Admin) |

<!-- TODO: tự in đậm tên của bạn trong bảng trên, ví dụ **Phúc** -->

## 🗺️ Hướng phát triển

- REST API với Laravel Sanctum cho ứng dụng mobile / SPA.
- Thanh toán online qua VNPay / MoMo.
- Gửi email xác nhận / cập nhật trạng thái đơn qua queue.
