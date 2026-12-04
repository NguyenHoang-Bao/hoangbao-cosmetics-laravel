# Báo cáo chỉnh sửa project theo Lab 8 và Lab 9

Project: `hoangbao-cosmetics-laravel` (Laravel 13, PHP 8.3, MySQL, Blade + Bootstrap)
Ngày cập nhật: 04/12/2026

## 1. Tóm tắt

- Đã chỉnh project cho khớp Lab 8 (Eloquent, Migration, Seeder, Factory) và Lab 9 (Validation, Middleware, Authentication, Authorization).
- Test tự động: **47/47 pass, 308 assertions** (trước khi sửa: 12/12 pass, 101 assertions).
- Cài thêm 1 package: `laravel/socialite` (cho đăng nhập Google/Facebook). Không đổi schema, không phải sửa test cũ.
- Đăng nhập Google/Facebook **đã có code nhưng chưa chạy thử với mã thật**. Cần điền mã vào `.env`, xem mục 9.
- **Chưa test tay trên trình duyệt với MySQL thật.** Test tự động chạy trên SQLite trong bộ nhớ. Nhóm dùng checklist ở mục 6.
- Còn một số vấn đề chưa sửa, xem mục 7.

## 2. Cách chạy sau khi lấy code về

Dùng Terminal của Laragon (PHP 8.3, cần bật `mbstring`, `pdo_mysql`, `pdo_sqlite`, `gd`).

```bash
composer install
composer dump-autoload
php artisan optimize:clear
php artisan migrate:status   # nếu có migration "Pending" thì chạy: php artisan migrate
php artisan test
php artisan route:list --except-vendor -v
```

Trong file `.env` cần có `APP_LOCALE=vi`. Muốn dùng đăng nhập Google/Facebook thì thêm mã theo mục 9 (không có mã thì web vẫn chạy bình thường).

Tùy chọn: `php artisan db:seed --class=DemoFactorySeeder` sẽ **thêm dữ liệu giả vào database đang dùng**. Seeder này không được gọi mặc định.

## 3. Bảng tổng kết thay đổi

| Mục tài liệu | Trước | Sau | File thay đổi |
|---|---|---|---|
| Sửa lỗi `$fillable` | Công dụng, Thành phần không được lưu | Lưu được | `app/Models/Product.php` |
| Sửa lỗi giới hạn ảnh | Rule cho 5MB nhưng thông báo ghi 2MB | Thống nhất 2MB (cả dòng gợi ý trên form) | `StoreProductRequest.php`, `admin/products/_form.blade.php` |
| Lab 9 BT03: Throttle | Đăng nhập sai không giới hạn | Tối đa 5 lần/phút, lần thứ 6 trả 429 | `routes/web.php` |
| Lab 9 BT01: Form Request | Validate viết trong Controller | 4 Form Request có `messages()`, `attributes()` | `app/Http/Requests/*`, `Admin/CategoryController.php`, `Admin/ProductController.php` |
| Lab 9 BT02: Custom Rule | Chưa có | Rule `NoForbiddenWords` cho tên danh mục và sản phẩm | `app/Rules/NoForbiddenWords.php`, `app/Http/Requests/*` |
| Lab 9 BT02: Upload ảnh | Chưa có giải thích | Giữ cách cũ, thêm comment so sánh với `storage:link` | `app/Http/Controllers/Controller.php` |
| Lab 9 BT05: Policy | Dùng `abort_unless` | `OrderPolicy` áp dụng ở route, controller và Blade | `app/Policies/OrderPolicy.php`, `Controller.php`, `OrderHistoryController.php`, `routes/customer.php`, `customer/orders/show.blade.php` |
| Lab 9 BT09: Gate | Kiểm tra `isAdmin()` trong view | `Gate::define('admin')` và `@can('admin')` ở link Quản trị | `AppServiceProvider.php`, `layouts/partials/header.blade.php` |
| Lab 9 BT06: Localization | Chưa có bản dịch validation | Thông báo tiếng Việt cho các rule phổ biến | `lang/vi/validation.php` |
| Lab 8 BT02: Factory | Chỉ có `UserFactory`, model chưa dùng `HasFactory` | 4 model dùng `HasFactory`, thêm 3 factory và 1 seeder demo | `app/Models/{User,Category,Product,Brand}.php`, `database/factories/*`, `database/seeders/DemoFactorySeeder.php` |
| Đăng nhập Google/Facebook (tài liệu không yêu cầu) | Bấm không có tác dụng | OAuth bằng `laravel/socialite`; chưa điền mã thì hiện "Tính năng đang phát triển" | `SocialAuthController.php`, `AuthController.php`, `routes/web.php`, `config/services.php`, `auth/_social.blade.php`, `hb-blade.js`, `hb-blade.css`, `composer.json`, `composer.lock`, `.env.example` |

## 4. Thay đổi hành vi cần biết

| Tình huống | Trước | Sau |
|---|---|---|
| Khách xem/hủy đơn của người khác | 404 | **403** |
| Khách hủy đơn không còn "Chờ xác nhận" | Quay lại trang, hiện thông báo đỏ | **Trang 403**, vẫn hiện câu "Đơn hàng đã được cửa hàng xử lý..." |
| Đăng nhập quá 5 lần trong 1 phút (tính cả lần đúng) | Không giới hạn | Trang **429** |
| Tên danh mục/sản phẩm chứa từ cấm | Lưu được | Báo lỗi |

Từ cấm: `hàng giả`, `hàng nhái`, `fake`, `lừa đảo`, `cờ bạc`, `ma túy`, `ma tuý`. Rule so khớp nguyên từ, nên "Hàng giảm giá" vẫn hợp lệ.

Tên sản phẩm vẫn được phép trùng như trước (slug tự thêm hậu tố `-2`, `-3`).

## 5. Giải thích ngắn (ôn để trả lời giảng viên)

**Mass Assignment và `$fillable`**
`create()` và `update()` gán nhiều cột cùng lúc. Chỉ cột nằm trong `$fillable` được ghi, cột khác bị bỏ qua. Mục đích là chặn người dùng tự chèn thêm field như `role=admin`.

**Throttle và HTTP 429**
`throttle:5,1` nghĩa là tối đa 5 request trong 1 phút, với khách chưa đăng nhập thì tính theo IP. Vượt giới hạn, Laravel trả **429 Too Many Requests** và không chạy vào Controller.

**Form Request**
Laravel chạy `authorize()` rồi `rules()` trước khi vào Controller. Nếu lỗi thì tự quay lại form kèm `$errors` và dữ liệu cũ `old()`. `$request->validated()` chỉ trả dữ liệu đã kiểm tra. `authorize()` trả `true` vì route đã có middleware `auth` và `role:admin`.

**`Rule::unique()->ignore()`**
Khi sửa, bỏ qua chính bản ghi đang sửa để giữ nguyên tên cũ không bị báo trùng.

**Custom Rule**
Class implements `ValidationRule`. Gọi `$fail()` nghĩa là dữ liệu không hợp lệ. Dùng `mb_strtolower` để xử lý đúng chữ tiếng Việt có dấu.

**Upload ảnh**
Project dùng `move()` vào `public/uploads` nên không cần `php artisan storage:link`. Tài liệu dùng `store(..., 'public')`, file nằm trong `storage/app/public` và cần tạo symlink.

**Middleware, Policy, Gate**
- Middleware `role:admin`: chặn theo vai trò trên cả nhóm route.
- Policy: quyền trên một bản ghi cụ thể (đơn hàng này có phải của bạn không).
- Gate: quyền chung, không gắn model (bạn có phải admin không).

**Ba lớp phân quyền**
`can:` ở route chặn sớm, `$this->authorize()` ở controller chặn lần nữa, `@can` ở Blade chỉ để ẩn nút. Ẩn nút không thay được kiểm tra ở server.

**Factory và Seeder**
Factory định nghĩa cách tạo một bản ghi giả, Seeder quyết định tạo những dữ liệu gì. `Category::factory()->hasProducts(3)` dựa vào quan hệ `products()`.

**Localization**
Laravel lấy câu lỗi từ `lang/{locale}/validation.php`, thiếu thì dùng tiếng Anh. Thông báo khai báo trong Form Request được ưu tiên hơn.

**Đăng nhập Google/Facebook (OAuth)**
Web chuyển người dùng sang Google/Facebook, người dùng đồng ý, họ gọi ngược về địa chỉ callback kèm một mã. Server đổi mã đó (cùng Client Secret) lấy tên và email. Web không bao giờ thấy mật khẩu Google/Facebook.

Quy tắc an toàn:
- Email chưa có trong hệ thống: tạo tài khoản khách mới.
- Tài khoản do chính Google/Facebook đó tạo: đăng nhập lại được.
- Email đã đăng ký bằng mật khẩu: không tự gộp, yêu cầu đăng nhập bằng mật khẩu (vì trang đăng ký không xác minh email).
- Admin, nhân viên, tài khoản bị khóa: không đăng nhập được bằng nút này.

Không thêm cột vào bảng `users`: mật khẩu của tài khoản mạng xã hội được sinh bằng `hash_hmac` từ `APP_KEY` và ID Google/Facebook, nên hệ thống nhận ra đúng chủ tài khoản.

## 6. Checklist test tay trên trình duyệt

Tài khoản tùy theo database đang dùng:

| Database tạo từ | Admin | Khách | Mật khẩu |
|---|---|---|---|
| File SQL của nhóm | `hoangbao_admin` | `khach_an` | `123456` |
| `DatabaseSeeder` | `admin@hoangbao.com` | `customer@hoangbao.com` | `password` |

Lưu ý: giới hạn 5 lần/phút tính cả lần đăng nhập đúng, nên đổi tài khoản liên tục cũng sẽ gặp trang 429.

- [ ] Đăng nhập sai 6 lần liên tiếp: lần 6 ra trang 429. Đợi 1 phút rồi thử tiếp.
- [ ] Admin, danh mục: thêm, sửa, xóa. Thử tên trống, tên trùng, tên "Hàng giả".
- [ ] Sửa danh mục mà giữ nguyên tên: lưu được.
- [ ] Admin, sản phẩm: thêm, sửa, xóa. Thử bỏ trống trường bắt buộc, giá gốc nhỏ hơn giá bán, tên có "fake".
- [ ] Nhập Công dụng và Thành phần, lưu, mở lại thấy còn dữ liệu.
- [ ] Upload file PDF hoặc GIF: báo lỗi. Upload ảnh trên 2MB: báo "Ảnh tối đa 2MB."
- [ ] Đăng ký thêm một khách và đặt một đơn. Đăng nhập tài khoản khách ở bảng trên, mở `/orders/<mã đơn đó>`: ra 403.
- [ ] Đơn "Chờ xác nhận" của mình: có nút Hủy và hủy được. Đơn đã duyệt: không có nút.
- [ ] Chưa đăng nhập mà mở `/orders/<mã đơn>`: chuyển về `/login`.
- [ ] Menu tài khoản trên desktop: chỉ admin thấy "Trang Quản Trị (Admin)".
- [ ] Chưa điền mã trong `.env`: bấm Google, Facebook thấy "Tính năng đang phát triển" (nhấn Ctrl+F5 nếu còn JS cũ).
- [ ] Đã điền mã: đăng nhập bằng email chưa đăng ký thì vào được trang chủ; đăng xuất rồi đăng nhập lại vẫn được.
- [ ] Đã điền mã: bấm Hủy ở trang Google/Facebook thì quay về /login kèm thông báo.

## 7. Vấn đề còn lại, nhóm cần quyết định

Các mục này **chưa được sửa**.

### 7.1. Tên khác nhau nhưng trùng slug gây lỗi 500

Đã tái hiện bằng test: có danh mục "Son môi", thêm tiếp "Son-môi" thì bị lỗi 500 (`UNIQUE constraint failed: categories.slug`). Thương hiệu cũng vậy ("La Roche" và "La-Roche"). Nguyên nhân: validate chỉ kiểm tra trùng `name`, còn cột `slug` cũng là unique. Lỗi này có từ trước đợt chỉnh sửa.

Hướng sửa: sinh slug không trùng cho danh mục và thương hiệu, giống hàm `makeUniqueSlug()` của sản phẩm.

### 7.2. Dữ liệu seed là quần áo, giao diện là mỹ phẩm

- `CategorySeeder`: `ao-thun`, `ao-so-mi`, `ao-khoac`, `quan-jeans`, `quan-tay`, `vay-dam`, `do-the-thao`, `phu-kien`. Không slug nào khớp `Category::BANNERS`, nên không có ảnh banner.
- `BrandSeeder`: `hoang-bao`, `local-brand`, `urban-style`, `basic-co`, `trendy`, `minimal`.
- `ProductSeeder`: 20 sản phẩm quần áo, không có ảnh.

### 7.3. Tài khoản mẫu ở trang đăng nhập không khớp seeder

Các nút trong `auth/login.blade.php` dùng `khach_an`, `kho_hoangbao`, `hoangbao_admin` (mật khẩu `123456`), đúng với database tạo từ file SQL. `DatabaseSeeder` chỉ tạo `admin@hoangbao.com` và `customer@hoangbao.com` (mật khẩu `password`), không có tài khoản nhân viên. Thành viên nào tạo database bằng seeder thì các nút này không đăng nhập được.

### 7.4. Cấu hình

- Trước khi demo hoặc nộp bài: đặt `APP_DEBUG=false` trong `.env`, rồi chạy `php artisan optimize:clear`.
- Nếu gặp lỗi `Access denied for user 'root'@'localhost'`: kiểm tra xem cổng 3306 đang do MySQL nào chạy (MySQL của Laragon hay MySQL Server cài riêng) và `DB_PASSWORD` trong `.env` có đúng với MySQL đó không.

### 7.5. Khác

- Công dụng và Thành phần mới chỉ hiện ở trang chi tiết sản phẩm bên admin.
- Trang 403 và 429 là trang mặc định của Laravel.
- Tài khoản tạo từ Google/Facebook chưa có số điện thoại và không đổi được mật khẩu. Nếu đổi `APP_KEY`, các tài khoản này không đăng nhập lại được. Nếu đổi email trong hồ sơ, lần đăng nhập mạng xã hội sau sẽ tạo tài khoản mới.
- `composer audit` báo cảnh báo bảo mật ở `laravel/framework` và vài gói `symfony/*` có sẵn (không phải gói mới cài). Nhóm cân nhắc cập nhật.

## 8. Danh sách test mới

| File | Số test | Nội dung |
|---|---|---|
| `tests/Feature/Lab8FactoryTest.php` | 4 | Factory và seeder demo |
| `tests/Feature/Lab9ValidationTest.php` | 11 | Công dụng/Thành phần, ảnh quá 2MB, Form Request, từ cấm, tiếng Việt |
| `tests/Feature/Lab9AuthenticationTest.php` | 2 | Throttle 429, nút Google/Facebook |
| `tests/Feature/Lab9AuthorizationTest.php` | 7 | OrderPolicy, nút Hủy đơn, Gate admin |
| `tests/Feature/Lab9SocialLoginTest.php` | 11 | Đăng nhập Google/Facebook (giả lập, không gọi ra mạng) |

12 test còn lại là test có sẵn của project.

## 9. Lấy mã đăng nhập Google và Facebook

Tên menu trên trang của Google và Meta có thể thay đổi theo thời gian.

Chạy web bằng `php artisan serve` và mở **http://localhost:8000** (không dùng tên miền `.test`).

### 9.1. Google

1. Vào https://console.cloud.google.com, tạo project mới.
2. Mở **Google Auth Platform** (OAuth consent screen), chọn **External**, điền tên app và email. Ở phần **Test users**, thêm các Gmail sẽ dùng để thử.
3. Vào **Clients** (Credentials), **Create client**, loại **Web application**.
4. Ở **Authorized redirect URIs** thêm: `http://localhost:8000/auth/google/callback`
5. Chép **Client ID** và **Client secret**.

### 9.2. Facebook

1. Vào https://developers.facebook.com, **My Apps**, **Create App**.
2. Chọn use case đăng nhập bằng Facebook Login, thêm quyền `email`.
3. Vào **App settings > Basic**, chép **App ID** và **App secret**.
4. Giữ app ở chế độ **Development**: địa chỉ `localhost` dùng được ngay, nhưng chỉ tài khoản có vai trò trong app (App roles) mới đăng nhập được.

### 9.3. Điền vào `.env`

```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
```

Facebook: App ID điền vào `FACEBOOK_CLIENT_ID`, App secret vào `FACEBOOK_CLIENT_SECRET`.

Sau đó chạy `php artisan optimize:clear`. **Không gửi Secret vào nhóm chat công khai và không commit file `.env`.**

### 9.4. Lỗi thường gặp

| Lỗi | Cách xử lý |
|---|---|
| `redirect_uri_mismatch` | Địa chỉ khai báo trên Google phải giống hệt địa chỉ đang mở, kể cả `localhost` hay `127.0.0.1` và cổng |
| "Đăng nhập bằng ... không thành công" | Xem chi tiết trong `storage/logs/laravel.log`; thường do Secret sai |
| Bấm nút vẫn hiện "Tính năng đang phát triển" | Chưa điền đủ cả ID lẫn Secret, hoặc chưa chạy `php artisan optimize:clear` |
