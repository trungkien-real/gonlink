<?php
declare(strict_types=1);

function link_shorten_ajax(): void
{
    csrf_check(true);
    $r = create_link(request_data(), current_user());
    if (!$r['ok']) {
        json_out(['ok' => false, 'error' => $r['error']], $r['status'] ?? 422);
    }
    $u = current_user();
    json_out([
        'ok'        => true,
        'link'      => link_payload($r['link']),
        'stats_url' => $u ? url('/user/links/' . $r['link']['id'] . '/stats') : null,
    ]);
}

function dash_index(): void
{
    $u = require_login();
    $search = trim((string)($_GET['q'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per = 15;

    $where = 'user_id=?';
    $p = [$u['id']];
    if ($search !== '') {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
        $where .= " AND (code LIKE ? ESCAPE '!' OR title LIKE ? ESCAPE '!' OR target_url LIKE ? ESCAPE '!')";
        array_push($p, $like, $like, $like);
    }
    $total = (int)q("SELECT COUNT(*) FROM links WHERE $where", $p)->fetchColumn();
    $pages = max(1, (int)ceil($total / $per));
    $page = min($page, $pages);
    $links = q("SELECT * FROM links WHERE $where ORDER BY id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $p)->fetchAll();

    $sum = [
        'links'  => (int)q('SELECT COUNT(*) FROM links WHERE user_id=?', [$u['id']])->fetchColumn(),
        'clicks' => (int)q('SELECT COALESCE(SUM(clicks),0) FROM links WHERE user_id=?', [$u['id']])->fetchColumn(),
        'today'  => (int)q('SELECT COUNT(*) FROM clicks c JOIN links l ON l.id=c.link_id WHERE l.user_id=? AND c.created_at>=?', [$u['id'], date('Y-m-d 00:00:00')])->fetchColumn(),
    ];
    render('dash_index', ['title' => 'Quản lý link', 'user' => $u, 'links' => $links, 'sum' => $sum,
        'search' => $search, 'page' => $page, 'pages' => $pages, 'total' => $total]);
}

function dash_new(): void
{
    $u = require_login();
    render('dash_form', ['title' => 'Tạo link mới', 'user' => $u, 'link' => null, 'old' => []]);
}

function dash_create(): void
{
    $u = require_login();
    csrf_check();
    $r = create_link($_POST, $u);
    if (!$r['ok']) {
        flash('error', $r['error']);
        render('dash_form', ['title' => 'Tạo link mới', 'user' => $u, 'link' => null, 'old' => $_POST]);
        return;
    }
    flash('success', 'Đã tạo link: ' . short_url($r['link']['code']));
    redirect('/user/links/' . $r['link']['id'] . '/stats');
}

function dash_edit(array $m): void
{
    $u = require_login();
    $l = find_user_link((int)$m[0], (int)$u['id']);
    if (!$l) {
        abort(404, 'Không tìm thấy link.');
    }
    render('dash_form', ['title' => 'Chỉnh sửa link', 'user' => $u, 'link' => $l, 'old' => []]);
}

function dash_update(array $m): void
{
    $u = require_login();
    csrf_check();
    $l = find_user_link((int)$m[0], (int)$u['id']);
    if (!$l) {
        abort(404, 'Không tìm thấy link.');
    }
    $r = update_link($l, $_POST);
    if (!$r['ok']) {
        flash('error', $r['error']);
        render('dash_form', ['title' => 'Chỉnh sửa link', 'user' => $u, 'link' => $l, 'old' => $_POST]);
        return;
    }
    flash('success', 'Đã lưu thay đổi.');
    redirect('/user/links/' . $l['id'] . '/stats');
}

function dash_delete(array $m): void
{
    $u = require_login();
    csrf_check();
    $l = find_user_link((int)$m[0], (int)$u['id']);
    if ($l) {
        delete_link((int)$l['id']);
        flash('success', 'Đã xóa link /' . $l['code']);
    }
    redirect('/user/dashboard');
}

function dash_toggle(array $m): void
{
    $u = require_login();
    csrf_check();
    $l = find_user_link((int)$m[0], (int)$u['id']);
    if ($l) {
        q('UPDATE links SET is_active=? WHERE id=?', [(int)!$l['is_active'], $l['id']]);
        flash('success', $l['is_active'] ? 'Đã tạm dừng link.' : 'Đã bật lại link.');
    }
    redirect('/user/dashboard');
}

function dash_stats(array $m): void
{
    $u = require_login();
    $l = find_user_link((int)$m[0], (int)$u['id']);
    if (!$l) {
        abort(404, 'Không tìm thấy link.');
    }
    $days = (int)($_GET['days'] ?? 30);
    if (!in_array($days, [7, 30, 90], true)) {
        $days = 30;
    }
    render('dash_stats', ['title' => 'Thống kê /' . $l['code'], 'user' => $u, 'link' => $l, 'stats' => stats_for((int)$l['id'], $days), 'days' => $days]);
}

function dash_export(): void
{
    $u = require_login();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="links-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM để Excel đọc đúng tiếng Việt
    fputcsv($out, ['Link rút gọn', 'Link gốc', 'Tiêu đề', 'Lượt nhấp', 'Trạng thái', 'Ngày tạo', 'Hết hạn']);
    $labels = ['on' => 'Hoạt động', 'off' => 'Tạm dừng', 'expired' => 'Hết hạn', 'limit' => 'Hết lượt'];
    foreach (q('SELECT * FROM links WHERE user_id=? ORDER BY id DESC', [$u['id']]) as $l) {
        fputcsv($out, [short_url($l['code']), $l['target_url'], $l['title'], $l['clicks'], $labels[link_status($l)], $l['created_at'], $l['expires_at'] ?? '']);
    }
    fclose($out);
}
