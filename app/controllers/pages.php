<?php
declare(strict_types=1);

function page_home(): void
{
    $stats = [
        'links'  => (int)q('SELECT COUNT(*) FROM links')->fetchColumn(),
        'clicks' => (int)q('SELECT COALESCE(SUM(clicks),0) FROM links')->fetchColumn(),
        'users'  => (int)q('SELECT COUNT(*) FROM users')->fetchColumn(),
    ];
    render('home', [
        'title' => cfg('site_name') . ' – ' . cfg('tagline'),
        'desc'  => 'Rút gọn link miễn phí, tạo link ngắn, QR Code, Bio Page và theo dõi lượt nhấp chi tiết.',
        'stats' => $stats,
    ]);
}

function page_pricing(): void
{
    render('pricing', ['title' => 'Bảng giá', 'plans' => cfg('plans')]);
}

function page_developers(): void
{
    render('developers', ['title' => 'Tài liệu API', 'user' => current_user()]);
}

function page_help(): void
{
    render('help', ['title' => 'Trung tâm hỏi đáp']);
}

function page_qr(): void
{
    render('qr', ['title' => 'Tạo QR Code', 'user' => current_user()]);
}

function page_contact(): void
{
    render('contact', ['title' => 'Liên hệ', 'old' => []]);
}

function page_contact_post(): void
{
    csrf_check();
    $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 120);
    $email = trim((string)($_POST['email'] ?? ''));
    $body = mb_substr(trim((string)($_POST['body'] ?? '')), 0, 4000);
    $old = compact('name', 'email', 'body');
    if (!empty($_POST['website'])) { // honeypot
        redirect('/contact');
    }
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($body) < 10) {
        flash('error', 'Vui lòng nhập đủ họ tên, email hợp lệ và nội dung (ít nhất 10 ký tự).');
        render('contact', ['title' => 'Liên hệ', 'old' => $old]);
        return;
    }
    $k = 'contact:' . ip_hash();
    if (rate_limited($k, 5)) {
        flash('error', 'Bạn gửi quá nhiều tin nhắn, vui lòng thử lại sau.');
        render('contact', ['title' => 'Liên hệ', 'old' => $old]);
        return;
    }
    q('INSERT INTO messages (name, email, body, created_at) VALUES (?,?,?,?)', [$name, $email, $body, now()]);
    rate_hit($k);
    flash('success', 'Cảm ơn bạn! Chúng tôi đã nhận được tin nhắn và sẽ phản hồi sớm.');
    redirect('/contact');
}

function page_report(): void
{
    render('report', ['title' => 'Báo cáo link vi phạm', 'old' => ['code' => (string)($_GET['code'] ?? '')]]);
}

function page_report_post(): void
{
    csrf_check();
    $raw = trim((string)($_POST['code'] ?? ''));
    $reason = (string)($_POST['reason'] ?? '');
    $detail = mb_substr(trim((string)($_POST['detail'] ?? '')), 0, 2000);
    $email = trim((string)($_POST['email'] ?? ''));
    $old = ['code' => $raw, 'reason' => $reason, 'detail' => $detail, 'email' => $email];
    $reasons = ['phishing' => 'Lừa đảo / giả mạo', 'malware' => 'Mã độc', 'spam' => 'Spam', 'illegal' => 'Nội dung vi phạm pháp luật', 'other' => 'Khác'];

    // Chấp nhận link đầy đủ hoặc chỉ mã
    $code = strtolower($raw);
    if (preg_match('#^https?://#i', $raw)) {
        $code = strtolower(trim((string)parse_url($raw, PHP_URL_PATH), '/'));
    }
    $code = rtrim($code, '+');
    if (!empty($_POST['website'])) {
        redirect('/report');
    }
    if ($code === '' || !isset($reasons[$reason])) {
        flash('error', 'Vui lòng nhập link rút gọn cần báo cáo và chọn lý do.');
        render('report', ['title' => 'Báo cáo link vi phạm', 'old' => $old]);
        return;
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Email không hợp lệ.');
        render('report', ['title' => 'Báo cáo link vi phạm', 'old' => $old]);
        return;
    }
    $k = 'report:' . ip_hash();
    if (rate_limited($k, 10)) {
        flash('error', 'Bạn gửi quá nhiều báo cáo, vui lòng thử lại sau.');
        render('report', ['title' => 'Báo cáo link vi phạm', 'old' => $old]);
        return;
    }
    q('INSERT INTO reports (code, reason, detail, email, status, created_at) VALUES (?,?,?,?,?,?)',
        [mb_substr($code, 0, 64), $reason, $detail, $email, 'open', now()]);
    rate_hit($k);
    flash('success', 'Đã ghi nhận báo cáo. Cảm ơn bạn đã giúp giữ môi trường an toàn!');
    redirect('/report');
}

function page_robots(): void
{
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: /user/\nDisallow: /admin/\nDisallow: /api/\nAllow: /\n";
}

function page_static(array $m): void
{
    $name = cfg('site_name');
    $pages = [
        'dieu-khoan-su-dung' => ['Điều khoản sử dụng', "
            <p>Khi sử dụng $name, bạn đồng ý với các điều khoản dưới đây.</p>
            <h2>1. Mục đích sử dụng hợp pháp</h2>
            <p>Dịch vụ dùng để rút gọn và chia sẻ liên kết. Nghiêm cấm dùng dịch vụ cho lừa đảo, phát tán mã độc, spam, nội dung vi phạm pháp luật Việt Nam hoặc xâm phạm quyền sở hữu trí tuệ, quyền riêng tư của người khác.</p>
            <h2>2. Quyền của chúng tôi</h2>
            <p>Chúng tôi có thể vô hiệu hóa link, chặn tên miền hoặc khóa tài khoản vi phạm mà không cần báo trước. Link bị báo cáo sẽ được xem xét và xử lý.</p>
            <h2>3. Trách nhiệm của người dùng</h2>
            <p>Bạn chịu trách nhiệm về nội dung đích mà link của bạn trỏ tới và về việc bảo mật tài khoản, mật khẩu, khóa API của mình.</p>
            <h2>4. Giới hạn trách nhiệm</h2>
            <p>Dịch vụ được cung cấp 'nguyên trạng'. Chúng tôi nỗ lực duy trì hoạt động ổn định nhưng không đảm bảo dịch vụ không gián đoạn hay không có lỗi.</p>
            <h2>5. Thay đổi điều khoản</h2>
            <p>Điều khoản có thể được cập nhật. Việc tiếp tục sử dụng đồng nghĩa với việc bạn chấp nhận nội dung mới.</p>"],
        'privacy' => ['Chính sách bảo mật', "
            <p>Chúng tôi tôn trọng quyền riêng tư của bạn. Trang này mô tả dữ liệu được thu thập và cách sử dụng.</p>
            <h2>Dữ liệu chúng tôi thu thập</h2>
            <p><strong>Tài khoản:</strong> họ tên, email, mật khẩu (được băm, không lưu dạng gốc).</p>
            <p><strong>Lượt truy cập link:</strong> thời gian, quốc gia (nếu có), loại thiết bị, hệ điều hành, trình duyệt, nguồn giới thiệu. Địa chỉ IP chỉ được lưu dưới dạng mã băm một chiều để đếm người truy cập duy nhất.</p>
            <h2>Mục đích sử dụng</h2>
            <p>Cung cấp thống kê cho chủ link, ngăn chặn lạm dụng và cải thiện dịch vụ. Chúng tôi không bán dữ liệu cá nhân.</p>
            <h2>Cookie</h2>
            <p>Chúng tôi dùng cookie phiên cần thiết để đăng nhập và bảo vệ chống tấn công CSRF.</p>
            <h2>Quyền của bạn</h2>
            <p>Bạn có thể xóa link hoặc toàn bộ tài khoản trong trang Cài đặt. Liên hệ chúng tôi nếu cần hỗ trợ thêm.</p>"],
        'mien-tru-trach-nhiem' => ['Miễn trừ trách nhiệm', "
            <p>$name chỉ là công cụ chuyển hướng liên kết. Chúng tôi không kiểm soát và không chịu trách nhiệm về nội dung của các trang web đích mà link rút gọn trỏ tới.</p>
            <p>Hãy cẩn trọng khi nhấp vào link từ nguồn không đáng tin. Bạn có thể thêm <code>+</code> vào cuối link rút gọn để xem trước địa chỉ đích mà không bị chuyển hướng.</p>
            <p>Nếu phát hiện link vi phạm, vui lòng <a href=\"/report\">báo cáo tại đây</a>.</p>"],
        'gioi-thieu' => ['Giới thiệu', "
            <p>$name giúp bạn biến những đường link dài thành link ngắn gọn, dễ chia sẻ, kèm công cụ theo dõi hiệu quả: thống kê lượt nhấp, QR Code, Bio Page và API cho nhà phát triển.</p>
            <p>Mục tiêu của chúng tôi là một dịch vụ rút gọn link nhanh, an toàn và dễ sử dụng cho cá nhân lẫn doanh nghiệp.</p>"],
    ];
    if (!isset($pages[$m[0]])) {
        abort(404);
    }
    render('static', ['title' => $pages[$m[0]][0], 'heading' => $pages[$m[0]][0], 'html' => $pages[$m[0]][1]]);
}
