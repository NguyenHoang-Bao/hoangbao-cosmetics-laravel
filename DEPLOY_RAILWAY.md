# Deploy Laravel lên Railway bằng Docker + HTTPS qua Cloudflare + chạy SQL trên Laragon

> Ghi chú nhanh cho project `hoangbao-cosmetics-laravel`.
> File SQL mới: `hoangbao_cosmetics_laravel.sql` (24 bảng, 20 migration, 127 sản phẩm, 17 users...).

---

## 1. Chạy lại SQL mới trên MySQL Laragon (local)

Database đích: `hoangbao_cosmetics_laravel` (MySQL 8.4 của Laragon, user `root`, mật khẩu rỗng).

> ⚠️ File SQL có `DROP TABLE IF EXISTS` cho từng bảng nên **sẽ ghi đè dữ liệu cũ** trong database `hoangbao_cosmetics_laravel`. Luôn backup trước.

### Cách A — Dùng PowerShell / Laragon Terminal (khuyến nghị)

Mở **Laragon Terminal** hoặc PowerShell tại thư mục project:

```powershell
# 1) Backup database cũ (nếu muốn giữ)
& 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe' `
  -u root -h 127.0.0.1 --default-character-set=utf8mb4 `
  --single-transaction --routines --triggers `
  --databases hoangbao_cosmetics_laravel `
  --result-file="backup_hoangbao_$(Get-Date -Format 'yyyyMMdd_HHmmss').sql"

# 2) Import SQL mới (SQL tự CREATE DATABASE + USE)
& 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe' `
  -u root -h 127.0.0.1 --default-character-set=utf8mb4 `
  -e "source C:/laragon/www/hoangbao-cosmetics-laravel/hoangbao-cosmetics-laravel/hoangbao_cosmetics_laravel.sql"

# 3) Kiểm tra nhanh
& 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe' `
  -u root -h 127.0.0.1 --default-character-set=utf8mb4 -e `
  "SELECT COUNT(*) AS tables_cnt FROM information_schema.tables WHERE table_schema='hoangbao_cosmetics_laravel';
   SELECT COUNT(*) AS products FROM hoangbao_cosmetics_laravel.products;
   SELECT COUNT(*) AS migrations FROM hoangbao_cosmetics_laravel.migrations;"
```

Kết quả đúng: `tables_cnt = 24`, `products = 127`, `migrations = 20`.

### Cách B — Dùng giao diện Laragon / phpMyAdmin

1. Laragon → **Database** (hoặc mở phpMyAdmin/HeidiSQL).
2. Chọn database `hoangbao_cosmetics_laravel` (nếu chưa có thì tạo mới, collation `utf8mb4_unicode_ci`).
3. **Import** → chọn file `hoangbao_cosmetics_laravel.sql` → **Go/Exec**.

### Sau khi import

Kiểm tra `.env` local đang trỏ đúng DB:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hoangbao_cosmetics_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Xóa cache cấu hình (dùng Terminal của Laragon để có sẵn `php` + extension):

```bash
cd C:\laragon\www\hoangbao-cosmetics-laravel\hoangbao-cosmetics-laravel
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

Sau đó vào Laragon bấm **Start All** rồi mở site (hoặc `php artisan serve`).
Tài khoản admin trong SQL mới: `admin@hoangbaocosmetics.vn` / `123456`
(nhân viên: `kho@hoangbaocosmetics.vn`, khách: `nguyenvanan@gmail.com` — cùng mật khẩu `123456`).

---

## 2. Chuẩn bị code trước khi deploy

Đảm bảo code mới (SQL mới, chatbot, mail, reset mật khẩu...) đã được commit & push lên GitHub `main`:

```bash
git add -A
git commit -m "feat: update chat, mail, SQL and deploy config"
git push origin main
```

- File `.env` **không** được đẩy lên (đã nằm trong `.gitignore`/`.dockerignore`).
- `.dockerignore` đã bỏ `*.sql` để không nhét database dump vào Docker image.
- `Dockerfile` tự chạy `php artisan migrate --force` khi container khởi động; SQL đã có đủ 20 migration nên sẽ báo *Nothing to migrate*.

### Hai cách đưa image lên Railway

**Cách 1 (khuyên dùng) — Railway build trực tiếp từ GitHub bằng `Dockerfile`**
- Railway → **New Project** → **Deploy from GitHub repo** → chọn repo.
- Railway tự nhận `Dockerfile` và build. Mỗi lần push `main` sẽ tự deploy lại.

**Cách 2 — Dùng image đã build sẵn trên Docker Hub (qua GitHub Actions)**
- Trên GitHub: **Settings → Secrets and variables → Actions**, thêm:
  - `DOCKERHUB_USERNAME`
  - `DOCKERHUB_TOKEN` (Access Token của Docker Hub, quyền Read & Write)
- Push lên `main` → workflow `Laravel CI` xanh → `Laravel CD` tự build & push:
  - `<DOCKERHUB_USERNAME>/hoangbao-cosmetics-laravel:latest`
  - `<DOCKERHUB_USERNAME>/hoangbao-cosmetics-laravel:<commit-sha>`
- Trên Railway: **New Project → Deploy from Docker Image** → nhập:
  ```
  docker.io/<DOCKERHUB_USERNAME>/hoangbao-cosmetics-laravel:latest
  ```
  (Nếu repo Docker Hub private thì thêm Registry Credentials.)
- Lưu ý: Railway không tự pull lại tag `latest` mỗi khi Actions push; sau mỗi lần build xong bấm **Redeploy** trong Railway (hoặc dùng Cách 1 để tự động hoàn toàn).

---

## 3. Tạo MySQL trên Railway và import SQL mới

### 3.1 Tạo database

1. Trong project Railway: **+ New** → **Database** → **MySQL**.
2. Mở service MySQL vừa tạo → tab **Variables**, ghi lại:
   `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`.
3. Để import từ máy local: vào service MySQL → **Settings → Networking → TCP Proxy** (hoặc Public Networking) → tạo proxy, nhận `HOST` và `PORT` dạng `xxxx.proxy.rlwy.net:12345`.

### 3.2 Import SQL lên MySQL Railway

File SQL có sẵn `CREATE DATABASE IF NOT EXISTS hoangbao_cosmetics_laravel; USE hoangbao_cosmetics_laravel;` nên nó sẽ tạo database riêng tên `hoangbao_cosmetics_laravel` trên server MySQL Railway (user mặc định của Railway MySQL là `root` nên có quyền tạo).

Chạy trên PowerShell (thay `HOST`, `PORT`, `USER`, `PASSWORD` từ TCP Proxy/Railway Variables):

```powershell
& 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe' `
  -h <HOST> -P <PORT> -u <USER> -p<PASSWORD> `
  --default-character-set=utf8mb4 `
  -e "source C:/laragon/www/hoangbao-cosmetics-laravel/hoangbao-cosmetics-laravel/hoangbao_cosmetics_laravel.sql"
```

Kiểm tra:

```powershell
& 'C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe' `
  -h <HOST> -P <PORT> -u <USER> -p<PASSWORD> -e `
  "SELECT COUNT(*) AS tables_cnt FROM information_schema.tables WHERE table_schema='hoangbao_cosmetics_laravel';"
```

Phải ra `24`.

> Nếu tài khoản Railway không có quyền `CREATE DATABASE`: xóa 2 dòng đầu (`CREATE DATABASE...` và `USE ...`) trong một bản copy của file SQL rồi import vào database `railway` có sẵn, sau đó đặt `DB_DATABASE=railway` trên app. (Hoặc dùng Railway CLI: `railway link` → `railway connect MySQL` rồi chạy `SOURCE C:/.../hoangbao_cosmetics_laravel.sql;`.)
>
> Nếu không muốn mở TCP Proxy, có thể cài **Adminer** dạng service trên Railway rồi import file SQL qua trình duyệt.

---

## 4. Cấu hình Web Service (app) trên Railway

Trong app service (service build từ Dockerfile/Docker Image) → tab **Variables**, thêm các biến sau.

> Với biến tham chiếu MySQL: nếu service MySQL của bạn đặt tên là `MySQL` thì dùng `${{MySQL.MYSQLHOST}}`... Nếu đặt tên khác thì sửa đúng tên service.

```env
APP_NAME="Shop Cosmetics"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...        # giữ APP_KEY trong .env local hoặc tạo mới: php artisan key:generate --show
APP_URL=https://shop.domain-cua-ban.com
APP_TIMEZONE=Asia/Ho_Chi_Minh

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=hoangbao_cosmetics_laravel
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

IMAGE_BASE_URL=https://res.cloudinary.com/hb22fnuq/image/upload

# Mail (copy giá trị thật từ .env local)
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=...
MAIL_FROM_NAME="${APP_NAME}"

# Google / Facebook OAuth (copy từ .env local)
GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
FACEBOOK_CLIENT_ID=...
FACEBOOK_CLIENT_SECRET=...

# SePay / VietQR (copy từ .env local)
SEPAY_API_KEY=...
SEPAY_BANK_CODE=MBBank
SEPAY_BANK_NAME="MB Bank"
SEPAY_ACCOUNT_NO=...
SEPAY_ACCOUNT_NAME=...
SEPAY_QR_TEMPLATE=compact
SEPAY_ORDER_EXPIRE_MINUTES=15
SEPAY_AUTO_APPROVE=true
SEPAY_ORDER_PREFIX=HBC

# Chatbot AI (copy từ .env local)
AI_PROVIDER=gemini
AI_API_KEY=...
AI_MODEL=gemini-3.5-flash-lite

# Tùy chọn
LOG_LEVEL=warning
PORT=80
```

Lưu ý:
- **Không** đổi `APP_KEY` sau mỗi lần deploy (đổi sẽ làm mất session/đăng nhập hiện tại).
- `QUEUE_CONNECTION=sync` để không cần chạy worker riêng.
- `DB_DATABASE=hoangbao_cosmetics_laravel` (không dùng `${{MySQL.MYSQLDATABASE}}` vì mặc định Railway là `railway`), khớp với database đã import ở bước 3.2.
- Bỏ `DB_URL` nếu có (tránh ghi đè các biến `DB_*`).

### 4.1 Port / Public Domain

- App service → **Settings → Networking → Public Networking → Generate Domain**.
- Nếu Railway hỏi **target port**, nhập `80` (Dockerfile mặc định Apache cổng 80; nếu bạn đặt biến `PORT=80` thì cũng là 80).
- Mở `https://<ten-service>.up.railway.app/up` — phải trả về HTTP 200. Railway đã tự cấp HTTPS cho domain `*.up.railway.app`.

### 4.2 Volume lưu ảnh upload (quan trọng)

Ảnh sản phẩm/thương hiệu trong SQL hiện là ảnh Cloudinary (`IMAGE_BASE_URL`), nhưng ảnh **Admin upload mới** được lưu vào `public/uploads/...`. Filesystem container Railway là tạm thời — redeploy sẽ mất ảnh mới upload nếu không gắn volume.

- App service → **Volumes → Add Volume** → Mount path:
  ```
  /var/www/html/public/uploads
  ```
- `Dockerfile` đã được sửa để `chown -R www-data:www-data public/uploads storage bootstrap/cache` lúc container khởi động, nên volume gắn vào vẫn ghi được ảnh.

### 4.3 Kiểm tra sau deploy

- **Deployments → Logs**: thấy `Nothing to migrate` (hoặc migrate chạy OK), Apache `Listening at: http://0.0.0.0:80`.
- Vào domain Railway: trang chủ hiển thị sản phẩm/ảnh, đăng nhập admin `admin@hoangbaocosmetics.vn / 123456`.
- Thử gửi form liên hệ / quên mật khẩu (kiểm tra mail), chatbot, trang `/admin/transactions`.

---

## 5. Gắn domain riêng + HTTPS qua Cloudflare

### 5.1 Thêm custom domain trên Railway

1. App service → **Settings → Networking → Custom Domain** → nhập ví dụ `shop.domain-cua-ban.com`.
2. Railway hiển thị một bản ghi **CNAME** dạng `xxxx.up.railway.app` — copy giá trị này.

### 5.2 Trỏ DNS trên Cloudflare

Vào Cloudflare → chọn domain → **DNS → Records → Add record**:

- **Type**: `CNAME`
- **Name**: `shop` (hoặc `@` nếu dùng domain gốc, Cloudflare hỗ trợ CNAME flattening)
- **Target**: giá trị `xxxx.up.railway.app` vừa copy
- **Proxy status**: ban đầu chọn **DNS only** (mây xám) → **Save**
- Chờ Railway xác minh domain và cấp chứng chỉ SSL (vài phút). Trạng thái trong Railway chuyển sang **Valid/Active**.

Sau khi Railway đã cấp cert, muốn bật proxy Cloudflare (mây cam) thì làm thêm:

1. Sửa bản ghi CNAME → bật **Proxied** (mây cam).
2. Cloudflare → **SSL/TLS → Overview** → chọn **Full (strict)**.
   - Không chọn **Flexible** (gây lỗi redirect loop / mixed content).
3. Cloudflare → **SSL/TLS → Edge Certificates** → bật **Always Use HTTPS**.

> Nếu gặp lỗi 502/522 khi bật mây cam: kiểm tra target port Railway đang là `80` và domain trong Railway vẫn ở trạng thái Active. Có thể giữ mây xám (DNS only) — Railway vẫn tự cấp HTTPS cho domain riêng.

### 5.3 Cập nhật cấu hình sau khi có domain HTTPS

1. Railway Variables: đổi `APP_URL=https://shop.domain-cua-ban.com` → Redeploy.
2. Google Cloud Console → OAuth Client → thêm **Authorized redirect URI**:
   ```
   https://shop.domain-cua-ban.com/auth/google/callback
   ```
3. Facebook Developers → Facebook Login → Settings → Valid OAuth Redirect URIs:
   ```
   https://shop.domain-cua-ban.com/auth/facebook/callback
   ```
4. SePay Dashboard (`my.sepay.vn`) → Webhooks → sửa URL webhook thành:
   ```
   https://shop.domain-cua-ban.com/api/webhooks/sepay
   ```
   (giữ nguyên API Key khớp `SEPAY_API_KEY` trên Railway).
5. Kiểm tra `https://shop.domain-cua-ban.com/up` trả 200 và khóa HTTPS hợp lệ.

---

## 6. Lỗi thường gặp & cách xử lý

| Lỗi | Nguyên nhân / Cách xử lý |
|---|---|
| `No application encryption key has been specified` | Chưa có `APP_KEY` trên Railway Variables → thêm `php artisan key:generate --show` rồi Redeploy. |
| `SQLSTATE[HY000] [2002] Connection refused` | Sai `DB_HOST/DB_PORT` hoặc chưa dùng biến tham chiếu `${{MySQL.MYSQLHOST}}`; hoặc chưa import DB đúng tên `hoangbao_cosmetics_laravel`. |
| Container exits ngay khi khởi động | Xem **Deploy Logs**; thường do thiếu biến môi trường bắt buộc hoặc DB chưa sẵn sàng. |
| `No such table: sessions/cache` | Chưa import SQL hoặc `DB_DATABASE` sai tên → import lại / sửa `DB_DATABASE`. |
| Upload ảnh lỗi 500 / permission denied | Đảm bảo đang deploy Dockerfile mới (có `chown` runtime) và volume mount đúng `/var/www/html/public/uploads`. |
| Ảnh upload mới bị mất sau redeploy | Chưa gắn Railway Volume vào `/var/www/html/public/uploads`. |
| Redirect loop / mixed content sau khi bật Cloudflare | Cloudflare SSL để **Full (strict)** (không dùng Flexible) + `APP_URL=https://...` + `SESSION_SECURE_COOKIE=true` (tùy chọn). |
| OAuth báo `redirect_uri_mismatch` | Chưa thêm callback domain mới vào Google/Facebook Console, hoặc `APP_URL` chưa phải domain HTTPS. |
| Ảnh Docker Hub mới push nhưng web không đổi | Railway không auto pull tag `latest` → bấm **Redeploy**, hoặc chuyển sang deploy từ GitHub để tự động. |
