<?php
declare(strict_types=1);

/* ---------- Cơ bản ---------- */

function cfg(string $key, $default = null)
{
    $c = $GLOBALS['cfg'];
    foreach (explode('.', $key) as $p) {
        if (!is_array($c) || !array_key_exists($p, $c)) {
            return $default;
        }
        $c = $c[$p];
    }
    return $c;
}

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    return (bool)cfg('trust_proxy') && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function base_url(): string
{
    $b = (string)cfg('base_url', '');
    if ($b !== '') {
        return rtrim($b, '/');
    }
    return (is_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}

function site_host(): string
{
    return strtolower((string)parse_url(base_url(), PHP_URL_HOST));
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $f = ROOT . '/public/assets/' . $path;
    $v = is_file($f) ? filemtime($f) : 1;
    return url('assets/' . $path) . '?v=' . $v;
}

function short_url(string $code): string
{
    return base_url() . '/' . $code;
}

function redirect(string $to, int $status = 302): void
{
    if (!preg_match('#^https?://#i', $to)) {
        $to = url($to);
    }
    header('Location: ' . $to, true, $status);
    exit;
}

function safe_next(?string $next): string
{
    if ($next && $next[0] === '/' && !str_starts_with($next, '//') && !str_contains($next, '\\')) {
        return $next;
    }
    return '/user/dashboard';
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(bool $json = false): void
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        if ($json) {
            json_out(['ok' => false, 'error' => 'Phiên làm việc hết hạn, vui lòng tải lại trang.'], 419);
        }
        abort(419, 'Phiên làm việc đã hết hạn. Vui lòng quay lại và thử lại.');
    }
}

function json_out(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_data(): array
{
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($ct, 'application/json') !== false) {
        $d = json_decode(file_get_contents('php://input') ?: '', true);
        return is_array($d) ? $d : [];
    }
    if (in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'PATCH', 'DELETE'], true)) {
        parse_str(file_get_contents('php://input') ?: '', $d);
        return is_array($d) ? $d : [];
    }
    return $_POST;
}

function render(string $view, array $vars = [], string $layout = 'layout'): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP . '/views/' . $view . '.php';
    $content = ob_get_clean();
    if ($layout !== '') {
        require APP . '/views/' . $layout . '.php';
    } else {
        echo $content;
    }
}

function abort(int $code, string $msg = ''): void
{
    http_response_code($code);
    $titles = [403 => 'Không có quyền truy cập', 404 => 'Không tìm thấy trang', 419 => 'Phiên hết hạn', 429 => 'Quá nhiều yêu cầu'];
    render('error', ['code' => $code, 'msg' => $msg, 'title' => $titles[$code] ?? 'Đã có lỗi xảy ra']);
    exit;
}

/* ---------- Người dùng ---------- */

function current_user(): ?array
{
    static $u = false;
    if ($u !== false) {
        return $u;
    }
    $u = null;
    if (!empty($_SESSION['uid'])) {
        $row = q('SELECT * FROM users WHERE id=?', [$_SESSION['uid']])->fetch();
        if ($row && !(int)$row['is_banned']) {
            $u = $row;
        } else {
            unset($_SESSION['uid']);
        }
    }
    return $u;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        $_SESSION['next'] = $_SERVER['REQUEST_URI'] ?? '/user/dashboard';
        flash('warn', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('/user/login');
    }
    return $u;
}

function require_admin(): array
{
    $u = require_login();
    if ($u['role'] !== 'admin') {
        abort(403, 'Bạn không có quyền truy cập khu vực quản trị.');
    }
    return $u;
}

function client_ip(): string
{
    if (cfg('trust_proxy')) {
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR'] as $h) {
            if (!empty($_SERVER[$h])) {
                $ip = trim(explode(',', $_SERVER[$h])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function ip_hash(): string
{
    return hash('sha256', client_ip() . '|' . cfg('salt'));
}

/* ---------- Giới hạn tần suất ---------- */

function rate_limited(string $key, int $max, int $window = 3600): bool
{
    $since = date('Y-m-d H:i:s', time() - $window);
    $n = (int)q('SELECT COUNT(*) FROM rate_log WHERE k=? AND created_at>=?', [$key, $since])->fetchColumn();
    return $n >= $max;
}

function rate_hit(string $key): void
{
    q('INSERT INTO rate_log (k, created_at) VALUES (?,?)', [$key, now()]);
    if (random_int(1, 100) === 1) {
        q('DELETE FROM rate_log WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    }
}

/* ---------- Phân tích User-Agent / quốc gia ---------- */

function parse_ua(string $ua): array
{
    $l = strtolower($ua);
    $bot = $ua === '' || (bool)preg_match('/bot|crawl|spider|slurp|facebookexternalhit|facebot|preview|fetch|monitor|curl|wget|python|java\/|headless|scanner|checker|zalo.*preview/', $l);

    if (preg_match('/iphone|ipad|ipod/', $l)) {
        $os = 'iOS';
    } elseif (str_contains($l, 'android')) {
        $os = 'Android';
    } elseif (str_contains($l, 'windows')) {
        $os = 'Windows';
    } elseif (preg_match('/mac os x|macintosh/', $l)) {
        $os = 'macOS';
    } elseif (str_contains($l, 'cros')) {
        $os = 'ChromeOS';
    } elseif (str_contains($l, 'linux')) {
        $os = 'Linux';
    } else {
        $os = 'Khác';
    }

    if (str_contains($l, 'ipad') || (str_contains($l, 'android') && !str_contains($l, 'mobile'))) {
        $device = 'tablet';
    } elseif (preg_match('/iphone|ipod|mobile|android/', $l)) {
        $device = 'mobile';
    } else {
        $device = 'desktop';
    }

    if (preg_match('/zalo/', $l)) {
        $browser = 'Zalo';
    } elseif (preg_match('/fban|fbav|fb_iab/', $l)) {
        $browser = 'Facebook';
    } elseif (str_contains($l, 'tiktok') || str_contains($l, 'musical_ly')) {
        $browser = 'TikTok';
    } elseif (str_contains($l, 'edg/') || str_contains($l, 'edga/') || str_contains($l, 'edgios/')) {
        $browser = 'Edge';
    } elseif (str_contains($l, 'opr/') || str_contains($l, 'opera')) {
        $browser = 'Opera';
    } elseif (str_contains($l, 'coc_coc')) {
        $browser = 'Cốc Cốc';
    } elseif (str_contains($l, 'firefox') || str_contains($l, 'fxios')) {
        $browser = 'Firefox';
    } elseif (str_contains($l, 'chrome') || str_contains($l, 'crios')) {
        $browser = 'Chrome';
    } elseif (str_contains($l, 'safari')) {
        $browser = 'Safari';
    } else {
        $browser = 'Khác';
    }
    return ['bot' => $bot, 'os' => $os, 'device' => $device, 'browser' => $browser];
}

function country_code(): string
{
    foreach (['HTTP_CF_IPCOUNTRY', 'HTTP_X_COUNTRY_CODE', 'HTTP_X_VERCEL_IP_COUNTRY', 'HTTP_CLOUDFRONT_VIEWER_COUNTRY'] as $h) {
        if (!empty($_SERVER[$h]) && preg_match('/^[A-Za-z]{2}$/', $_SERVER[$h])) {
            return strtoupper($_SERVER[$h]);
        }
    }
    return 'XX';
}

function country_name(string $cc): string
{
    if ($cc === 'XX' || $cc === '') {
        return 'Không xác định';
    }
    if (class_exists('Locale')) {
        $n = Locale::getDisplayRegion('-' . $cc, 'vi');
        if ($n && $n !== $cc) {
            return $n;
        }
    }
    static $map = ['VN' => 'Việt Nam', 'US' => 'Hoa Kỳ', 'JP' => 'Nhật Bản', 'KR' => 'Hàn Quốc', 'SG' => 'Singapore',
        'TH' => 'Thái Lan', 'CN' => 'Trung Quốc', 'FR' => 'Pháp', 'DE' => 'Đức', 'GB' => 'Anh', 'AU' => 'Úc', 'CA' => 'Canada', 'IN' => 'Ấn Độ'];
    return $map[$cc] ?? $cc;
}

/* ---------- Kiểm tra URL ---------- */

function err(string $msg, int $status = 422): array
{
    return ['ok' => false, 'error' => $msg, 'status' => $status];
}

function is_blocked_host(string $host): bool
{
    $host = strtolower($host);
    $parts = explode('.', $host);
    $cands = [];
    for ($i = 0; $i < count($parts) - 1; $i++) {
        $cands[] = implode('.', array_slice($parts, $i));
    }
    if (!$cands) {
        return false;
    }
    $in = implode(',', array_fill(0, count($cands), '?'));
    return (bool)q("SELECT 1 FROM blocked_domains WHERE domain IN ($in) LIMIT 1", $cands)->fetchColumn();
}

function validate_target(string $u): array
{
    $u = trim($u);
    if ($u === '') {
        return err('Vui lòng nhập liên kết cần rút gọn.');
    }
    if (preg_match('/[\x00-\x1f\x7f\s]/', $u)) {
        return err('Liên kết không được chứa khoảng trắng hoặc ký tự điều khiển.');
    }
    if (!preg_match('#^[a-z][a-z0-9+.\-]*://#i', $u)) {
        if (preg_match('#^(javascript|data|vbscript|file|mailto|tel|sms|ftp|blob):#i', $u)) {
            return err('Chỉ hỗ trợ liên kết http:// hoặc https://');
        }
        $u = 'https://' . $u;
    }
    // Mã hóa các ký tự không phải ASCII (tiếng Việt trong đường dẫn)
    $u = preg_replace_callback('/[^\x21-\x7e]/u', fn($m) => rawurlencode($m[0]), $u);
    if (strlen($u) > 2048) {
        return err('Liên kết quá dài (tối đa 2048 ký tự).');
    }
    $p = parse_url($u);
    if (!$p || empty($p['host']) || !in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true)) {
        return err('Liên kết không hợp lệ. Hãy kiểm tra lại.');
    }
    if (isset($p['user']) || isset($p['pass'])) {
        return err('Liên kết có chứa thông tin đăng nhập nên không được chấp nhận.');
    }
    $host = strtolower(rtrim($p['host'], '.'));
    if (filter_var(trim($host, '[]'), FILTER_VALIDATE_IP)) {
        if (!filter_var(trim($host, '[]'), FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return err('Không thể rút gọn địa chỉ mạng nội bộ.');
        }
    } else {
        if (!str_contains($host, '.') || preg_match('/(^localhost$|\.local$|\.internal$|\.localhost$)/', $host)) {
            return err('Tên miền không hợp lệ.');
        }
        if (!preg_match('/^[a-z0-9\-._]+$/', $host) && !preg_match('/^xn--/', $host)) {
            // Cho phép IDN dạng unicode: chuyển sang punycode nếu có intl
            if (function_exists('idn_to_ascii')) {
                $ascii = idn_to_ascii($host);
                if ($ascii === false) {
                    return err('Tên miền không hợp lệ.');
                }
                $host = $ascii;
            } else {
                return err('Tên miền không hợp lệ.');
            }
        }
    }
    $sh = site_host();
    if ($host === $sh || str_ends_with($host, '.' . $sh)) {
        return err('Không thể rút gọn liên kết của chính ' . cfg('site_name') . '.');
    }
    if (is_blocked_host($host)) {
        return err('Tên miền này đã bị chặn do vi phạm chính sách sử dụng.');
    }
    return ['ok' => true, 'url' => $u, 'host' => $host];
}

/* ---------- Link ---------- */

const RESERVED_CODES = ['user', 'api', 'admin', 'login', 'register', 'logout', 'qr', 'bio', 'pricing', 'developers', 'help',
    'contact', 'report', 'page', 'assets', 'static', 'shorten', 'dashboard', 'blog', 'deeplink', 'extension', 'affiliate',
    'robots', 'favicon', 'sitemap', 'index', 'storage', 'app', 'public', 'preview', 'unlock', 'settings', 'terms', 'privacy'];

function gen_code(): string
{
    $chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
    $len = max(4, (int)cfg('code_length', 6));
    for ($try = 0; $try < 20; $try++) {
        $c = '';
        for ($i = 0; $i < $len; $i++) {
            $c .= $chars[random_int(0, 35)];
        }
        if (!in_array($c, RESERVED_CODES, true) && !find_link($c)) {
            return $c;
        }
        if ($try > 5) {
            $len++;
        }
    }
    return bin2hex(random_bytes(5));
}

function find_link(string $code): ?array
{
    $r = q('SELECT * FROM links WHERE code=? LIMIT 1', [strtolower($code)])->fetch();
    return $r ?: null;
}

function find_user_link(int $id, int $userId): ?array
{
    $r = q('SELECT * FROM links WHERE id=? AND user_id=? LIMIT 1', [$id, $userId])->fetch();
    return $r ?: null;
}

function parse_date_input(string $v): ?string
{
    $v = trim(str_replace('T', ' ', $v));
    if ($v === '') {
        return null;
    }
    $ts = strtotime($v);
    return $ts ? date('Y-m-d H:i:s', $ts) : null;
}

/** Đọc các tuỳ chọn nâng cao. $update = true thì chỉ đổi khoá có mặt trong $in. */
function parse_link_options(array $in, bool $update = false): array
{
    $f = [];
    if (!$update || array_key_exists('title', $in)) {
        $f['title'] = mb_substr(trim((string)($in['title'] ?? '')), 0, 200);
    }
    if (!empty($in['remove_password'])) {
        $f['password_hash'] = null;
    } elseif (isset($in['password']) && $in['password'] !== '') {
        if (mb_strlen((string)$in['password']) < 4) {
            return err('Mật khẩu của link cần ít nhất 4 ký tự.');
        }
        $f['password_hash'] = password_hash((string)$in['password'], PASSWORD_DEFAULT);
    }
    if (!$update || array_key_exists('expires_at', $in)) {
        $raw = trim((string)($in['expires_at'] ?? ''));
        if ($raw === '') {
            $f['expires_at'] = null;
        } else {
            $d = parse_date_input($raw);
            if (!$d) {
                return err('Ngày hết hạn không hợp lệ.');
            }
            if ($d <= now()) {
                return err('Ngày hết hạn phải ở tương lai.');
            }
            $f['expires_at'] = $d;
        }
    }
    if (!$update || array_key_exists('max_clicks', $in)) {
        $raw = trim((string)($in['max_clicks'] ?? ''));
        if ($raw === '') {
            $f['max_clicks'] = null;
        } elseif (!ctype_digit($raw) || (int)$raw < 1 || (int)$raw > 100000000) {
            return err('Giới hạn lượt nhấp phải là số nguyên dương.');
        } else {
            $f['max_clicks'] = (int)$raw;
        }
    }
    foreach (['ios_url' => 'iOS', 'android_url' => 'Android'] as $k => $label) {
        if (!$update || array_key_exists($k, $in)) {
            $raw = trim((string)($in[$k] ?? ''));
            if ($raw === '') {
                $f[$k] = null;
            } else {
                $t = validate_target($raw);
                if (!$t['ok']) {
                    return err("Link $label: " . $t['error']);
                }
                $f[$k] = $t['url'];
            }
        }
    }
    if (isset($in['is_active']) && $update) {
        $f['is_active'] = (int)(bool)$in['is_active'];
    }
    return ['ok' => true, 'fields' => $f];
}

function create_link(array $in, ?array $user, bool $skipRate = false): array
{
    $t = validate_target((string)($in['url'] ?? ''));
    if (!$t['ok']) {
        return $t;
    }
    $key = $user ? 'u:' . $user['id'] : 'ip:' . ip_hash();
    if (!$skipRate) {
        $max = (int)($user ? cfg('rate_user_per_hour') : cfg('rate_anon_per_hour'));
        if (rate_limited($key, $max)) {
            return err('Bạn thao tác quá nhanh, vui lòng thử lại sau ít phút.', 429);
        }
    }
    if ($user && $user['role'] !== 'admin') {
        $n = (int)q('SELECT COUNT(*) FROM links WHERE user_id=?', [$user['id']])->fetchColumn();
        if ($n >= (int)cfg('free_link_limit')) {
            return err('Bạn đã đạt giới hạn ' . cfg('free_link_limit') . ' link của tài khoản.', 403);
        }
    }

    $fields = ['title' => '', 'password_hash' => null, 'expires_at' => null, 'max_clicks' => null, 'ios_url' => null, 'android_url' => null];
    $alias = '';
    if ($user) {
        $o = parse_link_options($in, false);
        if (!$o['ok']) {
            return $o;
        }
        $fields = array_merge($fields, $o['fields']);
        $alias = strtolower(trim((string)($in['alias'] ?? '')));
        if ($alias !== '') {
            if (!preg_match('/^[a-z0-9_-]{3,40}$/', $alias)) {
                return err('Tên tùy chỉnh chỉ gồm chữ thường, số, gạch ngang/gạch dưới (3–40 ký tự).');
            }
            if (in_array($alias, RESERVED_CODES, true) || find_link($alias)) {
                return err('Tên tùy chỉnh này đã được sử dụng, hãy chọn tên khác.', 409);
            }
        }
    }

    for ($try = 0; $try < 3; $try++) {
        $code = $alias !== '' ? $alias : gen_code();
        try {
            q('INSERT INTO links (user_id, code, target_url, title, password_hash, expires_at, max_clicks, ios_url, android_url, is_active, clicks, created_at)
               VALUES (?,?,?,?,?,?,?,?,?,1,0,?)', [
                $user['id'] ?? null, $code, $t['url'], $fields['title'], $fields['password_hash'], $fields['expires_at'],
                $fields['max_clicks'], $fields['ios_url'], $fields['android_url'], now(),
            ]);
            if (!$skipRate) {
                rate_hit($key);
            }
            return ['ok' => true, 'link' => find_link($code)];
        } catch (PDOException $ex) {
            if ($alias !== '') {
                return err('Tên tùy chỉnh này đã được sử dụng, hãy chọn tên khác.', 409);
            }
        }
    }
    return err('Không thể tạo link lúc này, vui lòng thử lại.', 500);
}

function update_link(array $link, array $in): array
{
    $fields = [];
    if (array_key_exists('url', $in) && trim((string)$in['url']) !== '') {
        $t = validate_target((string)$in['url']);
        if (!$t['ok']) {
            return $t;
        }
        $fields['target_url'] = $t['url'];
    }
    $o = parse_link_options($in, true);
    if (!$o['ok']) {
        return $o;
    }
    $fields = array_merge($fields, $o['fields']);
    if ($fields) {
        $set = implode(',', array_map(fn($k) => "$k=?", array_keys($fields)));
        q("UPDATE links SET $set WHERE id=?", [...array_values($fields), $link['id']]);
    }
    return ['ok' => true, 'link' => q('SELECT * FROM links WHERE id=?', [$link['id']])->fetch()];
}

function delete_link(int $id): void
{
    q('DELETE FROM clicks WHERE link_id=?', [$id]);
    q('DELETE FROM links WHERE id=?', [$id]);
}

function link_payload(array $l): array
{
    return [
        'code'         => $l['code'],
        'short_url'    => short_url($l['code']),
        'url'          => $l['target_url'],
        'title'        => $l['title'],
        'clicks'       => (int)$l['clicks'],
        'has_password' => !empty($l['password_hash']),
        'expires_at'   => $l['expires_at'],
        'max_clicks'   => $l['max_clicks'] !== null ? (int)$l['max_clicks'] : null,
        'ios_url'      => $l['ios_url'],
        'android_url'  => $l['android_url'],
        'is_active'    => (bool)$l['is_active'],
        'created_at'   => $l['created_at'],
    ];
}

function link_status(array $l): string
{
    if (!(int)$l['is_active']) {
        return 'off';
    }
    if ($l['expires_at'] && $l['expires_at'] <= now()) {
        return 'expired';
    }
    if ($l['max_clicks'] !== null && (int)$l['clicks'] >= (int)$l['max_clicks']) {
        return 'limit';
    }
    return 'on';
}

/* ---------- Thống kê ---------- */

function stats_for(int $linkId, int $days): array
{
    $days = max(1, min(365, $days));
    $since = date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days'));
    $row = q('SELECT COUNT(*) c, COUNT(DISTINCT ip_hash) u FROM clicks WHERE link_id=? AND created_at>=?', [$linkId, $since])->fetch();

    $byDay = [];
    foreach (q('SELECT SUBSTR(created_at,1,10) d, COUNT(*) c FROM clicks WHERE link_id=? AND created_at>=? GROUP BY SUBSTR(created_at,1,10)', [$linkId, $since]) as $r) {
        $byDay[$r['d']] = (int)$r['c'];
    }
    $daily = [];
    for ($i = $days - 1; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $daily[] = ['d' => $d, 'c' => $byDay[$d] ?? 0];
    }

    $groups = [];
    foreach (['country', 'device', 'os', 'browser', 'referrer'] as $col) {
        $rows = q("SELECT $col k, COUNT(*) c FROM clicks WHERE link_id=? AND created_at>=? GROUP BY $col ORDER BY c DESC LIMIT 10", [$linkId, $since])->fetchAll();
        $groups[$col] = array_map(function ($r) use ($col) {
            $k = (string)$r['k'];
            if ($col === 'country') {
                $k = country_name($k);
            } elseif ($col === 'referrer' && $k === '') {
                $k = 'Trực tiếp / không rõ';
            } elseif ($col === 'device') {
                $k = ['mobile' => 'Điện thoại', 'tablet' => 'Máy tính bảng', 'desktop' => 'Máy tính'][$k] ?? $k;
            }
            return ['k' => $k, 'c' => (int)$r['c']];
        }, $rows);
    }
    $today = (int)q('SELECT COUNT(*) FROM clicks WHERE link_id=? AND created_at>=?', [$linkId, date('Y-m-d 00:00:00')])->fetchColumn();
    return ['total' => (int)$row['c'], 'unique' => (int)$row['u'], 'today' => $today, 'daily' => $daily, 'groups' => $groups, 'days' => $days];
}

/* ---------- Hiển thị ---------- */

function time_ago(?string $dt): string
{
    if (!$dt) {
        return '—';
    }
    $s = time() - strtotime($dt);
    if ($s < 60) return 'vừa xong';
    if ($s < 3600) return floor($s / 60) . ' phút trước';
    if ($s < 86400) return floor($s / 3600) . ' giờ trước';
    if ($s < 86400 * 30) return floor($s / 86400) . ' ngày trước';
    return date('d/m/Y', strtotime($dt));
}

function fmt_num($n): string
{
    return number_format((float)$n, 0, ',', '.');
}

function fmt_date(?string $dt): string
{
    return $dt ? date('d/m/Y H:i', strtotime($dt)) : '—';
}

function trunc(string $s, int $n = 60): string
{
    return mb_strlen($s) > $n ? mb_substr($s, 0, $n - 1) . '…' : $s;
}
