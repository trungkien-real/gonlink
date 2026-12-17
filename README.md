# GọnLink – Website rút gọn link (PHP)

Website rút gọn link mô phỏng các chức năng chính của by.com.vn: rút gọn không cần đăng ký, tài khoản thành viên, thống kê chi tiết, QR Code, Bio Page, Deep Link, REST API, trang quản trị.

## Chạy thử nhanh (không cần cài CSDL)

Yêu cầu: PHP 8.1+ với `pdo_sqlite` (hoặc `pdo_mysql`), `mbstring`.

```bash
cd linkshort
php -S localhost:8000 -t public public/router.php
```

Mở http://localhost:8000. **Tài khoản đăng ký đầu tiên tự động là quản trị viên.**
CSDL SQLite và các bảng được tạo tự động ở lần chạy đầu tiên (`storage/app.sqlite`).

## Triển khai thật

1. Trỏ document root của Apache/Nginx vào thư mục `public/`.
   - Apache: đã có `.htaccess` (cần `mod_rewrite`).
   - Nginx: `location / { try_files $uri /index.php?$query_string; }`
2. Sửa `config.php`:
   - `base_url`: tên miền thật, ví dụ `https://gon.example.com` (nên đặt cố định).
   - `salt`: đổi thành chuỗi ngẫu nhiên dài (dùng để băm IP).
   - `trust_proxy`: đặt `true` nếu chạy sau Cloudflare/Nginx proxy.
   - `db.driver`: `'mysql'` rồi điền host/name/user/pass (tạo trước database rỗng, bảng tự tạo).
3. Cho phép PHP ghi vào thư mục `storage/`.
4. Bật HTTPS. Cookie phiên tự thêm cờ `Secure` khi phát hiện HTTPS.

## Chức năng

| Nhóm | Nội dung |
|---|---|
| Công khai | Rút gọn bằng AJAX, tự sao chép, QR ngay, lịch sử link trên thiết bị, xem trước link bằng dấu `+` |
| Thành viên | Đăng ký/đăng nhập, tên tùy chỉnh, tiêu đề, mật khẩu link, ngày hết hạn, giới hạn lượt nhấp, tạm dừng, sửa, xóa, tìm kiếm, xuất CSV |
| Thống kê | Lượt nhấp/ngày (7/30/90 ngày), người truy cập duy nhất, quốc gia, thiết bị, hệ điều hành, trình duyệt, nguồn giới thiệu; loại trừ bot |
| QR Code | Tùy chỉnh màu, kích thước, mức sửa lỗi; tải PNG/SVG; QR động (qua link rút gọn) |
| Bio Page | Trang `/@ten-ban` gom nhiều liên kết, mỗi nút tự rút gọn để thống kê |
| Deep Link | Chuyển hướng riêng cho iOS/Android |
| API | REST: tạo/xem/sửa/xóa link, thống kê, khóa API riêng (xem `/developers`) |
| Quản trị | Tổng quan, người dùng (khóa/cấp quyền/xóa), link, báo cáo vi phạm, chặn tên miền, tin nhắn liên hệ |
| Trang khác | Bảng giá, hỏi đáp, liên hệ, báo cáo link, điều khoản, bảo mật, miễn trừ trách nhiệm |

## Bảo mật đã áp dụng

- Mật khẩu băm bằng `password_hash`; câu lệnh SQL dùng tham số hóa (PDO).
- CSRF token cho mọi form và AJAX; honeypot chống spam; giới hạn tần suất theo IP/tài khoản/API key.
- Chặn `javascript:`, `data:`, địa chỉ nội bộ/localhost (chống SSRF/lạm dụng), tên miền trong danh sách chặn, và việc tự rút gọn link của chính site.
- Địa chỉ IP chỉ lưu dạng băm một chiều.
- Kiểm tra quyền sở hữu ở mọi thao tác trên link; mã chuyển hướng không bao giờ lấy từ dữ liệu người dùng chưa kiểm tra.

## Lưu ý & giới hạn

- **Quốc gia** lấy từ header của CDN (`CF-IPCountry`, …). Chạy trực tiếp không qua CDN sẽ hiển thị “Không xác định”; muốn chính xác hãy chạy sau Cloudflare hoặc tích hợp GeoIP (MaxMind) trong hàm `country_code()` ở `app/helpers.php`.
- **Bảng giá** chỉ là nội dung hiển thị (sửa trong `config.php`), chưa tích hợp thanh toán.
- Chưa có: xác minh email/quên mật khẩu (cần cấu hình gửi mail), tên miền riêng theo tài khoản, làm việc nhóm, đa ngôn ngữ, MFA. Có thể bổ sung sau.
- Font chữ tải từ Google Fonts; nếu không truy cập được sẽ tự dùng font hệ thống.
- Máy chủ `php -S` chỉ để phát triển; môi trường thật nên dùng Apache/Nginx + PHP-FPM.

## Cấu trúc

```
config.php            Cấu hình
app/bootstrap.php     Khởi tạo, phiên, nạp controller
app/db.php            Kết nối + tự tạo bảng (SQLite/MySQL)
app/helpers.php       Hàm dùng chung: kiểm tra URL, tạo link, thống kê, giới hạn tần suất
app/controllers/      pages, auth, links, redirect, bio, api, admin
app/views/            Giao diện (PHP thuần)
public/index.php      Bộ định tuyến
public/assets/        CSS, JS, thư viện QR (MIT)
```
