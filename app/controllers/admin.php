<?php
declare(strict_types=1);

function admin_index(): void
{
    require_admin();
    $c = fn(string $sql, array $p = []) => (int)q($sql, $p)->fetchColumn();
    $since = date('Y-m-d 00:00:00', strtotime('-6 days'));
    $totals = [
        'users'   => $c('SELECT COUNT(*) FROM users'),
        'links'   => $c('SELECT COUNT(*) FROM links'),
        'clicks'  => $c('SELECT COALESCE(SUM(clicks),0) FROM links'),
        'clicks7' => $c('SELECT COUNT(*) FROM clicks WHERE created_at>=?', [$since]),
        'reports' => $c("SELECT COUNT(*) FROM reports WHERE status='open'"),
        'blocked' => $c('SELECT COUNT(*) FROM blocked_domains'),
        'messages' => $c('SELECT COUNT(*) FROM messages'),
    ];
    $recentUsers = q('SELECT id, name, email, created_at FROM users ORDER BY id DESC LIMIT 5')->fetchAll();
    $recentLinks = q('SELECT code, target_url, clicks, created_at FROM links ORDER BY id DESC LIMIT 8')->fetchAll();
    render('admin/index', ['title' => 'Quản trị', 'totals' => $totals, 'recentUsers' => $recentUsers, 'recentLinks' => $recentLinks, 'nav' => 'index']);
}

function admin_users(): void
{
    require_admin();
    $s = trim((string)($_GET['q'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per = 20;
    $where = '1=1';
    $p = [];
    if ($s !== '') {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $s) . '%';
        $where = "(email LIKE ? ESCAPE '!' OR name LIKE ? ESCAPE '!')";
        $p = [$like, $like];
    }
    $total = (int)q("SELECT COUNT(*) FROM users WHERE $where", $p)->fetchColumn();
    $pages = max(1, (int)ceil($total / $per));
    $page = min($page, $pages);
    $rows = q("SELECT u.*, (SELECT COUNT(*) FROM links l WHERE l.user_id=u.id) AS link_count FROM users u WHERE $where ORDER BY u.id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $p)->fetchAll();
    render('admin/users', ['title' => 'Người dùng', 'rows' => $rows, 'search' => $s, 'page' => $page, 'pages' => $pages, 'total' => $total, 'nav' => 'users']);
}

function admin_user_action(array $m): void
{
    $me = require_admin();
    csrf_check();
    $id = (int)$m[0];
    $act = $m[1];
    $u = q('SELECT * FROM users WHERE id=?', [$id])->fetch();
    if (!$u) {
        abort(404);
    }
    if ($id === (int)$me['id']) {
        flash('error', 'Bạn không thể thực hiện thao tác này với chính mình.');
        redirect('/admin/users');
    }
    switch ($act) {
        case 'ban':
            q('UPDATE users SET is_banned=1 WHERE id=?', [$id]);
            flash('success', 'Đã khóa tài khoản ' . $u['email']);
            break;
        case 'unban':
            q('UPDATE users SET is_banned=0 WHERE id=?', [$id]);
            flash('success', 'Đã mở khóa tài khoản ' . $u['email']);
            break;
        case 'promote':
            q("UPDATE users SET role='admin' WHERE id=?", [$id]);
            flash('success', 'Đã cấp quyền quản trị cho ' . $u['email']);
            break;
        case 'demote':
            q("UPDATE users SET role='user' WHERE id=?", [$id]);
            flash('success', 'Đã gỡ quyền quản trị của ' . $u['email']);
            break;
        case 'delete':
            foreach (q('SELECT id FROM links WHERE user_id=?', [$id])->fetchAll() as $r) {
                delete_link((int)$r['id']);
            }
            q('DELETE FROM bios WHERE user_id=?', [$id]);
            q('DELETE FROM users WHERE id=?', [$id]);
            flash('success', 'Đã xóa tài khoản và dữ liệu của ' . $u['email']);
            break;
    }
    redirect('/admin/users');
}

function admin_links(): void
{
    require_admin();
    $s = trim((string)($_GET['q'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per = 20;
    $where = '1=1';
    $p = [];
    if ($s !== '') {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $s) . '%';
        $where = "(l.code LIKE ? ESCAPE '!' OR l.target_url LIKE ? ESCAPE '!' OR l.title LIKE ? ESCAPE '!')";
        $p = [$like, $like, $like];
    }
    $total = (int)q("SELECT COUNT(*) FROM links l WHERE $where", $p)->fetchColumn();
    $pages = max(1, (int)ceil($total / $per));
    $page = min($page, $pages);
    $rows = q("SELECT l.*, u.email AS owner FROM links l LEFT JOIN users u ON u.id=l.user_id WHERE $where ORDER BY l.id DESC LIMIT $per OFFSET " . (($page - 1) * $per), $p)->fetchAll();
    render('admin/links', ['title' => 'Quản lý link', 'rows' => $rows, 'search' => $s, 'page' => $page, 'pages' => $pages, 'total' => $total, 'nav' => 'links']);
}

function admin_link_action(array $m): void
{
    require_admin();
    csrf_check();
    $l = q('SELECT * FROM links WHERE id=?', [(int)$m[0]])->fetch();
    if ($l) {
        if ($m[1] === 'toggle') {
            q('UPDATE links SET is_active=? WHERE id=?', [(int)!$l['is_active'], $l['id']]);
            flash('success', $l['is_active'] ? 'Đã vô hiệu hóa /' . $l['code'] : 'Đã bật lại /' . $l['code']);
        } else {
            delete_link((int)$l['id']);
            flash('success', 'Đã xóa /' . $l['code']);
        }
    }
    redirect('/admin/links');
}

function admin_reports(): void
{
    require_admin();
    $status = (string)($_GET['status'] ?? 'open');
    if (!in_array($status, ['open', 'resolved', 'dismissed', 'all'], true)) {
        $status = 'open';
    }
    $where = $status === 'all' ? '1=1' : 'status=?';
    $rows = q("SELECT r.*, l.id AS link_id, l.target_url, l.is_active FROM reports r LEFT JOIN links l ON l.code=r.code WHERE " . ($status === 'all' ? '1=1' : 'r.status=?') . ' ORDER BY r.id DESC LIMIT 200', $status === 'all' ? [] : [$status])->fetchAll();
    render('admin/reports', ['title' => 'Báo cáo vi phạm', 'rows' => $rows, 'status' => $status, 'nav' => 'reports']);
}

function admin_report_action(array $m): void
{
    require_admin();
    csrf_check();
    $r = q('SELECT * FROM reports WHERE id=?', [(int)$m[0]])->fetch();
    if ($r) {
        if ($m[1] === 'disable') {
            q('UPDATE links SET is_active=0 WHERE code=?', [$r['code']]);
            q("UPDATE reports SET status='resolved' WHERE id=?", [$r['id']]);
            flash('success', 'Đã vô hiệu hóa link /' . $r['code'] . ' và đóng báo cáo.');
        } elseif ($m[1] === 'resolve') {
            q("UPDATE reports SET status='resolved' WHERE id=?", [$r['id']]);
            flash('success', 'Đã đánh dấu đã xử lý.');
        } else {
            q("UPDATE reports SET status='dismissed' WHERE id=?", [$r['id']]);
            flash('success', 'Đã bỏ qua báo cáo.');
        }
    }
    redirect('/admin/reports');
}

function admin_blocked(): void
{
    require_admin();
    $rows = q('SELECT * FROM blocked_domains ORDER BY id DESC')->fetchAll();
    render('admin/blocked', ['title' => 'Tên miền bị chặn', 'rows' => $rows, 'nav' => 'blocked']);
}

function admin_blocked_add(): void
{
    require_admin();
    csrf_check();
    $d = strtolower(trim((string)($_POST['domain'] ?? '')));
    $d = preg_replace('#^https?://#', '', $d);
    $d = explode('/', $d)[0];
    $d = preg_replace('/^www\./', '', $d);
    if (!preg_match('/^[a-z0-9.\-]+\.[a-z0-9\-]{2,}$/', $d)) {
        flash('error', 'Tên miền không hợp lệ.');
    } elseif (q('SELECT 1 FROM blocked_domains WHERE domain=?', [$d])->fetchColumn()) {
        flash('error', 'Tên miền này đã nằm trong danh sách chặn.');
    } else {
        q('INSERT INTO blocked_domains (domain, created_at) VALUES (?,?)', [$d, now()]);
        flash('success', 'Đã chặn ' . $d . ' (áp dụng cả với các link đã tạo).');
    }
    redirect('/admin/blocked');
}

function admin_blocked_delete(array $m): void
{
    require_admin();
    csrf_check();
    q('DELETE FROM blocked_domains WHERE id=?', [(int)$m[0]]);
    flash('success', 'Đã gỡ chặn.');
    redirect('/admin/blocked');
}

function admin_messages(): void
{
    require_admin();
    $rows = q('SELECT * FROM messages ORDER BY id DESC LIMIT 200')->fetchAll();
    render('admin/messages', ['title' => 'Tin nhắn liên hệ', 'rows' => $rows, 'nav' => 'messages']);
}
