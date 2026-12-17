<?php
declare(strict_types=1);

function link_status_page(string $kind, int $status, ?array $link = null): void
{
    http_response_code($status);
    render('link_status', ['title' => 'Link không khả dụng', 'kind' => $kind, 'link' => $link]);
}

function redirect_go(array $m): void
{
    $code = strtolower($m[0]);
    $preview = !empty($m[1]);
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, max-age=0');

    $l = find_link($code);
    if (!$l) {
        link_status_page('notfound', 404);
        return;
    }
    if (!(int)$l['is_active']) {
        link_status_page('off', 404, $l);
        return;
    }
    $st = link_status($l);
    if ($st === 'expired' || $st === 'limit') {
        link_status_page($st, 410, $l);
        return;
    }
    $host = strtolower((string)parse_url($l['target_url'], PHP_URL_HOST));
    if ($host !== '' && is_blocked_host($host)) {
        link_status_page('blocked', 451, $l);
        return;
    }

    if ($preview) {
        render('preview', ['title' => 'Xem trước link /' . $l['code'], 'link' => $l, 'host' => $host]);
        return;
    }

    if ($l['password_hash'] && empty($_SESSION['unlocked'][$l['id']])) {
        render('link_password', ['title' => 'Link được bảo vệ', 'link' => $l]);
        return;
    }

    $ua = parse_ua($_SERVER['HTTP_USER_AGENT'] ?? '');
    $dest = $l['target_url'];
    if ($ua['os'] === 'iOS' && $l['ios_url']) {
        $dest = $l['ios_url'];
    } elseif ($ua['os'] === 'Android' && $l['android_url']) {
        $dest = $l['android_url'];
    }

    if (!$ua['bot']) {
        $upd = q('UPDATE links SET clicks=clicks+1 WHERE id=? AND (max_clicks IS NULL OR clicks<max_clicks)', [$l['id']]);
        if ($upd->rowCount() === 0) {
            link_status_page('limit', 410, $l);
            return;
        }
        $refHost = strtolower((string)parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_HOST));
        if ($refHost === site_host()) {
            $refHost = '';
        }
        q('INSERT INTO clicks (link_id, created_at, ip_hash, country, device, os, browser, referrer) VALUES (?,?,?,?,?,?,?,?)', [
            $l['id'], now(), ip_hash(), country_code(), $ua['device'], $ua['os'], $ua['browser'], mb_substr($refHost, 0, 190),
        ]);
    }
    $status = in_array((int)cfg('redirect_status'), [301, 302, 303, 307, 308], true) ? (int)cfg('redirect_status') : 302;
    redirect($dest, $status);
}

function redirect_unlock(array $m): void
{
    csrf_check();
    $l = find_link($m[0]);
    if (!$l || !$l['password_hash'] || !(int)$l['is_active']) {
        redirect('/' . $m[0]);
    }
    $k = 'unlock:' . $l['id'] . ':' . ip_hash();
    if (rate_limited($k, 10, 900)) {
        abort(429, 'Bạn nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.');
    }
    if (password_verify((string)($_POST['password'] ?? ''), $l['password_hash'])) {
        $_SESSION['unlocked'][$l['id']] = true;
        redirect('/' . $l['code']);
    }
    rate_hit($k);
    flash('error', 'Mật khẩu không đúng.');
    render('link_password', ['title' => 'Link được bảo vệ', 'link' => $l]);
}
