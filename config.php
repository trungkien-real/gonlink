<?php
// Cấu hình chính. Sao chép/chỉnh sửa trực tiếp trước khi triển khai.
return [
    'site_name'    => 'GọnLink',
    'tagline'      => 'Rút gọn link miễn phí, theo dõi mọi lượt nhấp',
    'base_url'     => '',            // Ví dụ: 'https://gon.example.com'. Để trống = tự nhận diện theo Host.
    'timezone'     => 'Asia/Ho_Chi_Minh',
    'trust_proxy'  => false,          // true nếu chạy sau Cloudflare/Nginx proxy (dùng X-Forwarded-For/Proto)
    'salt'         => 'doi-chuoi-ngau-nhien-dai-nay-truoc-khi-deploy',

    // CSDL: 'sqlite' (chạy ngay, không cần cài) hoặc 'mysql'
    'db' => [
        'driver'      => 'sqlite',
        'sqlite_path' => __DIR__ . '/storage/app.sqlite',
        'host'        => '127.0.0.1',
        'name'        => 'linkshort',
        'user'        => 'root',
        'pass'        => '',
        'charset'     => 'utf8mb4',
    ],

    'code_length'     => 6,           // độ dài mã rút gọn tự sinh
    'redirect_status' => 302,         // 301 (vĩnh viễn, ít thống kê chính xác) hoặc 302
    'free_link_limit' => 500,         // số link tối đa mỗi tài khoản (admin không giới hạn)
    'rate_anon_per_hour' => 20,       // khách chưa đăng nhập: số link/giờ/IP
    'rate_user_per_hour' => 300,      // thành viên: số link/giờ
    'rate_api_per_hour'  => 1000,     // API: số request/giờ/key

    // Nội dung trang bảng giá (chỉnh theo nhu cầu, chưa tích hợp thanh toán)
    'plans' => [
        ['name' => 'Miễn phí', 'price' => '0đ', 'note' => 'mãi mãi', 'cta' => 'Bắt đầu', 'url' => '/user/register', 'featured' => false,
         'features' => ['Rút gọn link không giới hạn lượt nhấp', 'Thống kê chi tiết từng link', 'QR Code tĩnh & động', 'Link đặt mật khẩu, hẹn ngày hết hạn', 'Bio Page', 'API cơ bản']],
        ['name' => 'Pro', 'price' => '99.000đ', 'note' => '/tháng', 'cta' => 'Liên hệ', 'url' => '/contact', 'featured' => true,
         'features' => ['Mọi tính năng gói Miễn phí', 'Tên miền riêng', 'Xuất báo cáo CSV nâng cao', 'Ưu tiên hỗ trợ']],
        ['name' => 'Doanh nghiệp', 'price' => 'Liên hệ', 'note' => '', 'cta' => 'Liên hệ', 'url' => '/contact', 'featured' => false,
         'features' => ['Mọi tính năng gói Pro', 'Làm việc nhóm & phân quyền', 'SLA & hỗ trợ riêng', 'Tích hợp theo yêu cầu']],
    ],
];
