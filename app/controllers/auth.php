<?php
declare(strict_types=1);

function auth_login(): void
{
    if (current_user()) {
        redirect('/user/dashboard');
    }
    render('auth_login', ['title' => 'Đăng nhập', 'old' => []]);
}

function auth_login_post(): void
{
    csrf_check();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');
    $kIp = 'login:' . ip_hash();
    $kUser = 'loginu:' . sha1($email);
    if (rate_limited($kIp, 15, 900) || rate_limited($kUser, 8, 900)) {
        flash('error', 'Bạn đăng nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.');
        render('auth_login', ['title' => 'Đăng nhập', 'old' => ['email' => $email]]);
        return;
    }
    $u = q('SELECT * FROM users WHERE email=?', [$email])->fetch();
    if (!$u || !password_verify($pass, $u['password_hash'])) {
        rate_hit($kIp);
        rate_hit($kUser);
        flash('error', 'Email hoặc mật khẩu không đúng.');
        render('auth_login', ['title' => 'Đăng nhập', 'old' => ['email' => $email]]);
        return;
    }
    if ((int)$u['is_banned']) {
        flash('error', 'Tài khoản của bạn đã bị khóa.');
        render('auth_login', ['title' => 'Đăng nhập', 'old' => ['email' => $email]]);
        return;
    }
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$u['id'];
    q('UPDATE users SET last_login=? WHERE id=?', [now(), $u['id']]);
    $next = $_SESSION['next'] ?? null;
    unset($_SESSION['next']);
    redirect(safe_next($next));
}

function auth_register(): void
{
    if (current_user()) {
        redirect('/user/dashboard');
    }
    render('auth_register', ['title' => 'Đăng ký tài khoản', 'old' => []]);
}

function auth_register_post(): void
{
    csrf_check();
    $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 120);
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');
    $old = ['name' => $name, 'email' => $email];
    $fail = function (string $m) use ($old) {
        flash('error', $m);
        render('auth_register', ['title' => 'Đăng ký tài khoản', 'old' => $old]);
    };
    if (!empty($_POST['website'])) { // honeypot
        redirect('/');
    }
    if ($name === '') {
        $fail('Vui lòng nhập họ tên.');
        return;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $fail('Email không hợp lệ.');
        return;
    }
    if (strlen($pass) < 8) {
        $fail('Mật khẩu cần ít nhất 8 ký tự.');
        return;
    }
    if ($pass !== $pass2) {
        $fail('Mật khẩu nhập lại không khớp.');
        return;
    }
    $k = 'register:' . ip_hash();
    if (rate_limited($k, 5)) {
        $fail('Bạn tạo tài khoản quá nhiều lần. Vui lòng thử lại sau.');
        return;
    }
    if (q('SELECT 1 FROM users WHERE email=?', [$email])->fetchColumn()) {
        $fail('Email này đã được đăng ký.');
        return;
    }
    $isFirst = !(int)q('SELECT COUNT(*) FROM users')->fetchColumn();
    q('INSERT INTO users (email, name, password_hash, api_key, role, is_banned, created_at, last_login) VALUES (?,?,?,?,?,0,?,?)', [
        $email, $name, password_hash($pass, PASSWORD_DEFAULT), bin2hex(random_bytes(24)),
        $isFirst ? 'admin' : 'user', now(), now(),
    ]);
    $id = (int)db()->lastInsertId(); // phải lấy ngay sau INSERT users, trước mọi INSERT khác
    rate_hit($k);
    session_regenerate_id(true);
    $_SESSION['uid'] = $id;
    flash('success', 'Chào mừng bạn đến với ' . cfg('site_name') . '!' . ($isFirst ? ' Bạn là tài khoản đầu tiên nên được cấp quyền quản trị.' : ''));
    redirect('/user/dashboard');
}

function auth_logout(): void
{
    csrf_check();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', $p['secure'], $p['httponly']);
    }
    session_destroy();
    session_start();
    flash('success', 'Bạn đã đăng xuất.');
    redirect('/');
}

function user_settings(): void
{
    $u = require_login();
    render('settings', ['title' => 'Cài đặt tài khoản', 'user' => $u]);
}

function user_settings_post(): void
{
    $u = require_login();
    csrf_check();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'profile') {
        $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 120);
        if ($name === '') {
            flash('error', 'Họ tên không được để trống.');
        } else {
            q('UPDATE users SET name=? WHERE id=?', [$name, $u['id']]);
            flash('success', 'Đã cập nhật thông tin.');
        }
    } elseif ($action === 'password') {
        $cur = (string)($_POST['current'] ?? '');
        $new = (string)($_POST['new'] ?? '');
        $new2 = (string)($_POST['new2'] ?? '');
        if (!password_verify($cur, $u['password_hash'])) {
            flash('error', 'Mật khẩu hiện tại không đúng.');
        } elseif (strlen($new) < 8) {
            flash('error', 'Mật khẩu mới cần ít nhất 8 ký tự.');
        } elseif ($new !== $new2) {
            flash('error', 'Mật khẩu nhập lại không khớp.');
        } else {
            q('UPDATE users SET password_hash=? WHERE id=?', [password_hash($new, PASSWORD_DEFAULT), $u['id']]);
            session_regenerate_id(true);
            flash('success', 'Đã đổi mật khẩu.');
        }
    } elseif ($action === 'api_key') {
        q('UPDATE users SET api_key=? WHERE id=?', [bin2hex(random_bytes(24)), $u['id']]);
        flash('success', 'Đã tạo khóa API mới. Khóa cũ không còn hiệu lực.');
    } elseif ($action === 'delete') {
        if (!password_verify((string)($_POST['current'] ?? ''), $u['password_hash'])) {
            flash('error', 'Mật khẩu không đúng, chưa thể xóa tài khoản.');
        } else {
            foreach (q('SELECT id FROM links WHERE user_id=?', [$u['id']])->fetchAll() as $r) {
                delete_link((int)$r['id']);
            }
            q('DELETE FROM bios WHERE user_id=?', [$u['id']]);
            q('DELETE FROM users WHERE id=?', [$u['id']]);
            $_SESSION = [];
            session_regenerate_id(true);
            flash('success', 'Tài khoản và toàn bộ dữ liệu đã được xóa.');
            redirect('/');
        }
    }
    redirect('/user/settings');
}
