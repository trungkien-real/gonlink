# GọnLink – Website rút gọn link

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![SQLite | MySQL](https://img.shields.io/badge/CSDL-SQLite%20%7C%20MySQL-336791)
![JavaScript](https://img.shields.io/badge/JavaScript-thu%E1%BA%A7n-F7DF1E?logo=javascript&logoColor=black)
![Không framework](https://img.shields.io/badge/framework-kh%C3%B4ng%20d%C3%B9ng-lightgrey)

GọnLink là ứng dụng web rút gọn đường link, viết bằng **PHP thuần** (không framework, không cần Composer) và **JavaScript thuần**. Người dùng dán một link dài, nhận về link ngắn, rồi theo dõi số lượt nhấp, thiết bị, quốc gia và nguồn truy cập. Ngoài rút gọn link còn có tạo QR Code, trang Bio Page, Deep Link theo iOS/Android, REST API và trang quản trị.

Đây là dự án cá nhân dùng để học và thực hành xây dựng một sản phẩm web hoàn chỉnh: thiết kế CSDL, xác thực, phân quyền, chống lạm dụng, thống kê và API. Chức năng lấy cảm hứng từ các dịch vụ rút gọn link phổ biến như by.com.vn; mã nguồn và giao diện được viết riêng, dự án không liên kết với trang đó.

## Giao diện

**Trang chủ** – rút gọn không cần đăng ký, link tự được sao chép, có nút QR và xem trước.

![Trang chủ](docs/screenshots/01-trang-chu.png)

**Quản lý link** – tìm kiếm, sao chép, QR, thống kê, sửa, tạm dừng, xóa, xuất CSV.

![Quản lý link](docs/screenshots/02-quan-ly-link.png)

**Thống kê chi tiết** từng link theo 7/30/90 ngày.

![Thống kê](docs/screenshots/03-thong-ke.png)

**Tùy chọn nâng cao** – tên tùy chỉnh, mật khẩu, ngày hết hạn, giới hạn lượt nhấp, Deep Link.

![Tạo link nâng cao](docs/screenshots/04-tao-link-nang-cao.png)

**QR Code** – tùy chỉnh màu sắc, tải PNG/SVG, tạo QR động có thống kê.

![QR Code](docs/screenshots/05-qr-code.png)

**Trang quản trị** – người dùng, link, báo cáo vi phạm, tên miền bị chặn.

![Quản trị](docs/screenshots/07-quan-tri.png)

**Bio Page** (trên điện thoại) – một trang gom nhiều liên kết, mỗi nút đều có thống kê.

<img src="docs/screenshots/06-bio-page-mobile.png" alt="Bio Page" width="280">

## Chức năng

### Rút gọn link
- Rút gọn ngay trên trang chủ bằng AJAX, **không cần đăng ký**; link kết quả được tự sao chép.
- Tự thêm `https://` nếu thiếu, hỗ trợ đường dẫn có tiếng Việt, tối đa 2048 ký tự.
- Lưu lịch sử các link vừa rút gọn trên thiết bị (localStorage).
- **Xem trước** đích đến mà không bị chuyển hướng: thêm dấu `+` cuối link (`/abc123+`).
- Chặn `javascript:`/`data:`, địa chỉ nội bộ, `localhost`, link chứa thông tin đăng nhập, tên miền trong danh sách chặn và link trỏ về chính website.

### Tài khoản thành viên
- Đăng ký, đăng nhập, đổi mật khẩu, xóa tài khoản, tạo lại khóa API.
- **Tên link tùy chỉnh** (3–40 ký tự `a-z 0-9 - _`), có danh sách từ khóa dành riêng.
- **Mật khẩu bảo vệ** link, **ngày hết hạn**, **giới hạn số lượt nhấp**, tạm dừng/bật lại.
- Quản lý link: tìm kiếm, phân trang, sửa, xóa, **xuất CSV** (tương thích Excel tiếng Việt).

### Thống kê
- Tổng lượt nhấp, người truy cập duy nhất, lượt nhấp hôm nay.
- Biểu đồ cột theo ngày (SVG tự vẽ, không dùng thư viện biểu đồ).
- Phân tích theo quốc gia, loại thiết bị, hệ điều hành, trình duyệt (nhận diện cả Zalo, Facebook, TikTok, Cốc Cốc) và nguồn giới thiệu.
- Loại trừ lượt truy cập của bot và trình thu thập; địa chỉ IP chỉ lưu dạng mã băm một chiều.

### QR Code
- Sinh QR ngay trên trình duyệt: chọn màu, kích thước, viền, mức sửa lỗi; tải **PNG hoặc SVG**.
- **QR động**: QR chứa link rút gọn nên đếm được lượt quét và đổi được đích đến mà không phải in lại.

### Bio Page
- Trang công khai `/@ten-ban` gom tối đa 20 liên kết, tùy chỉnh tiêu đề, giới thiệu, màu nền.
- Mỗi nút tự được rút gọn, nên xem được số lượt nhấp từng nút trong mục “Link của tôi”.

### Deep Link
- Một link, nhiều đích: người dùng iOS được đưa tới App Store, Android tới Google Play, thiết bị khác tới link chính.

### REST API
- Tạo, xem, sửa, xóa link và lấy thống kê bằng khóa API riêng của tài khoản (xem [mục API](#rest-api-1)).

### Quản trị
- Tổng quan hệ thống; khóa/mở khóa, cấp/gỡ quyền, xóa người dùng.
- Vô hiệu hóa hoặc xóa link; xử lý báo cáo vi phạm; **chặn tên miền** (áp dụng cả với link đã tạo trước đó); đọc tin nhắn liên hệ.

### Trang khác
Bảng giá, trung tâm hỏi đáp, liên hệ, báo cáo link vi phạm, điều khoản sử dụng, chính sách bảo mật, miễn trừ trách nhiệm. Giao diện responsive cho điện thoại.

## Cách một lượt chuyển hướng được xử lý

```mermaid
flowchart TD
    A["Mở /abc123"] --> B{"Link tồn tại?"}
    B -- "Không" --> X1["404: link không tồn tại"]
    B -- "Có" --> C{"Đang bật, chưa hết hạn, còn lượt?"}
    C -- "Không" --> X2["404 / 410: trang thông báo"]
    C -- "Có" --> D{"Tên miền đích bị chặn?"}
    D -- "Có" --> X3["451: link bị chặn"]
    D -- "Không" --> E{"Có mật khẩu?"}
    E -- "Có, chưa mở khóa" --> F["Form nhập mật khẩu"]
    E -- "Không hoặc đã mở" --> G["Chọn đích: iOS, Android hoặc mặc định"]
    G --> H{"Là bot?"}
    H -- "Không" --> I["Tăng bộ đếm, ghi lượt nhấp"]
    H -- "Có" --> J["Bỏ qua thống kê"]
    I --> K["Chuyển hướng 302"]
    J --> K
```

## Công nghệ

| Thành phần | Sử dụng |
|---|---|
| Ngôn ngữ | PHP 8.1+ (đã chạy thử trên 8.3), JavaScript ES6 |
| CSDL | SQLite (mặc định, không cần cài) hoặc MySQL, truy cập qua PDO |
| Giao diện | HTML + CSS thuần, SVG, font Be Vietnam Pro (Google Fonts, có font dự phòng) |
| QR Code | [qrcode-generator](https://github.com/kazuhikoarase/qrcode-generator) (MIT), đã đính kèm trong `public/assets/js/` |
| Kiến trúc | Front controller + bảng định tuyến regex, controller theo nhóm chức năng, view PHP thuần; bảng CSDL tự tạo ở lần chạy đầu |

Yêu cầu: PHP với extension `pdo_sqlite` (hoặc `pdo_mysql`) và `mbstring`. Extension `intl` là tùy chọn (hiển thị tên quốc gia bằng tiếng Việt).

## Cài đặt và chạy

```bash
git clone <địa-chỉ-repo-của-bạn>
cd gonlink            # thư mục có chứa config.php và public/
php -S localhost:8000 -t public public/router.php
```

Mở http://localhost:8000. CSDL SQLite được tạo tự động tại `storage/app.sqlite`. **Tài khoản đăng ký đầu tiên tự động trở thành quản trị viên** (trang `/admin`).

**Dùng XAMPP trên Windows:** mở terminal trong thư mục dự án và chạy bằng PHP của XAMPP:

```powershell
C:\xampp\php\php.exe -S localhost:8000 -t public public/router.php
```

Không đặt dự án trong thư mục con của `htdocs` rồi truy cập `localhost/ten-thu-muc`, vì website dùng đường dẫn tính từ gốc. Muốn chạy bằng Apache, hãy tạo VirtualHost trỏ vào thư mục `public/`.

### Dùng MySQL

Tạo sẵn một database rỗng (ví dụ `linkshort`, bảng mã `utf8mb4`), rồi tạo file `config.local.php`:

```php
<?php
return [
    'db' => [
        'driver' => 'mysql',
        'host'   => '127.0.0.1',
        'name'   => 'linkshort',
        'user'   => 'root',
        'pass'   => '',
    ],
];
```

Các bảng tự được tạo ở lần chạy đầu tiên.

### Triển khai lên máy chủ

1. Đặt **document root** là thư mục `public/` (để `config.php`, `app/` và `storage/` không bị truy cập từ web).
2. Tạo `config.local.php` (đã nằm trong `.gitignore`) để đặt giá trị thật, tối thiểu:
   ```php
   <?php
   return [
       'base_url'    => 'https://ten-mien-cua-ban.com',
       'salt'        => 'chuoi-ngau-nhien-dai-va-bi-mat',
       'trust_proxy' => false, // true nếu chạy sau Cloudflare / reverse proxy
   ];
   ```
3. Cấp quyền ghi cho thư mục `storage/`, bật HTTPS.

Apache (đã có `public/.htaccess`, cần `mod_rewrite` và `AllowOverride All`). Nginx:

```nginx
location / { try_files $uri /index.php?$query_string; }
location ~ \.php$ {
    include fastcgi_params;
    fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
}
```

## Cấu hình

Giá trị mặc định nằm trong `config.php`; mọi khóa có thể được ghi đè trong `config.local.php`.

| Khóa | Mặc định | Ý nghĩa |
|---|---|---|
| `site_name`, `tagline` | GọnLink | Tên và khẩu hiệu hiển thị |
| `base_url` | *(tự nhận)* | Tên miền đầy đủ, nên đặt cố định khi triển khai |
| `salt` | *(đổi trước khi dùng)* | Chuỗi bí mật để băm IP |
| `trust_proxy` | `false` | Tin header `X-Forwarded-*`/`CF-Connecting-IP` khi chạy sau proxy |
| `db.driver` | `sqlite` | `sqlite` hoặc `mysql` |
| `code_length` | `6` | Độ dài mã link ngẫu nhiên |
| `redirect_status` | `302` | Mã chuyển hướng (`301` sẽ bị trình duyệt cache, thống kê kém chính xác) |
| `free_link_limit` | `500` | Số link tối đa mỗi tài khoản (quản trị viên không giới hạn) |
| `rate_anon_per_hour` | `20` | Số link khách được tạo mỗi giờ trên mỗi IP |
| `rate_user_per_hour` | `300` | Số link thành viên được tạo mỗi giờ |
| `rate_api_per_hour` | `1000` | Số request API mỗi giờ trên mỗi khóa |
| `plans` | 3 gói | Nội dung trang bảng giá |

## REST API

Xác thực bằng khóa API trong trang **Cài đặt** (hoặc `/developers` khi đã đăng nhập):

```
Authorization: Bearer <API_KEY>
```

| Method | Đường dẫn | Mô tả |
|---|---|---|
| `GET` | `/api/v1/me` | Thông tin tài khoản |
| `GET` | `/api/v1/links?page=1&per_page=20` | Danh sách link |
| `POST` | `/api/v1/links` | Tạo link |
| `GET` | `/api/v1/links/{code}` | Chi tiết link |
| `PUT` / `PATCH` | `/api/v1/links/{code}` | Cập nhật link |
| `DELETE` | `/api/v1/links/{code}` | Xóa link |
| `GET` | `/api/v1/links/{code}/stats?days=30` | Thống kê (tối đa 365 ngày) |

Tạo link:

```bash
curl -X POST https://ten-mien-cua-ban.com/api/v1/links \
  -H "Authorization: Bearer API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "url": "https://example.com/trang-dich-rat-dai",
    "alias": "khuyenmai",
    "title": "Chiến dịch tháng 12",
    "password": "matkhau",
    "expires_at": "2027-01-31 23:59:00",
    "max_clicks": 1000,
    "ios_url": "https://apps.apple.com/app/id000000000",
    "android_url": "https://play.google.com/store/apps/details?id=com.example"
  }'
```

Chỉ `url` là bắt buộc. Phản hồi thành công có dạng `{"ok": true, "data": {...}}`; lỗi có dạng `{"ok": false, "error": "..."}` kèm mã HTTP `401` (sai/thiếu khóa), `404`, `409` (tên đã tồn tại), `422` (dữ liệu sai), `429` (vượt giới hạn tần suất).

## Bảo mật

- Mật khẩu tài khoản và mật khẩu link được băm bằng `password_hash`; mọi câu lệnh SQL dùng tham số hóa (PDO).
- CSRF token cho toàn bộ form và request AJAX; cookie phiên `HttpOnly`, `SameSite=Lax`, tự thêm `Secure` khi chạy HTTPS; đổi ID phiên khi đăng nhập.
- Giới hạn tần suất theo IP, tài khoản và khóa API cho tạo link, đăng nhập, đăng ký, mở khóa link, liên hệ, báo cáo; trường honeypot chống spam.
- Mọi thao tác trên link đều kiểm tra quyền sở hữu; dữ liệu xuất ra giao diện được escape.
- IP người truy cập chỉ lưu dạng `sha256(ip + salt)`.

## Cấu trúc thư mục

```
config.php               Cấu hình mặc định (ghi đè bằng config.local.php)
app/
  bootstrap.php          Khởi tạo, phiên, nạp controller
  db.php                 Kết nối PDO và tự tạo bảng
  helpers.php            Kiểm tra URL, tạo/sửa link, thống kê, giới hạn tần suất
  view_helpers.php       Icon SVG, biểu đồ cột, phân trang
  controllers/           pages, auth, links, redirect, bio, api, admin
  views/                 Giao diện PHP (kèm admin/)
public/
  index.php              Front controller và bảng định tuyến
  router.php             Dùng cho máy chủ tích hợp của PHP
  assets/                CSS, JS, thư viện QR
storage/                 CSDL SQLite (không đưa lên Git)
docs/screenshots/        Ảnh minh họa cho README
```

Các bảng CSDL: `users`, `links`, `clicks`, `bios`, `reports`, `messages`, `blocked_domains`, `rate_log`.

## Hạn chế và hướng phát triển

- **Quốc gia** lấy từ header của CDN (ví dụ `CF-IPCountry` của Cloudflare); chạy trực tiếp sẽ hiển thị “Không xác định”. Có thể tích hợp GeoIP (MaxMind) trong hàm `country_code()`.
- Trang **bảng giá** mới chỉ là nội dung hiển thị, chưa có thanh toán.
- Chưa có: xác minh email và quên mật khẩu, tên miền riêng, làm việc nhóm, xác thực hai lớp, đa ngôn ngữ.
- Chưa có bộ kiểm thử tự động; các luồng chính đã được kiểm tra thủ công từ đầu đến cuối.
- Phù hợp quy mô nhỏ đến vừa: SQLite và bảng giới hạn tần suất lưu trong CSDL chưa tối ưu cho lưu lượng rất lớn.

## Ghi chú

Dự án phục vụ mục đích học tập. Nghiêm cấm dùng dịch vụ rút gọn link cho lừa đảo, mã độc, spam hoặc nội dung vi phạm pháp luật.
