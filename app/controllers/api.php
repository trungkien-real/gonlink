<?php
declare(strict_types=1);

function api_user(): array
{
    header('Access-Control-Allow-Origin: *');
    $key = '';
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    if (preg_match('/^Bearer\s+(\S+)/i', $h, $mm)) {
        $key = $mm[1];
    } elseif (!empty($_SERVER['HTTP_X_API_KEY'])) {
        $key = (string)$_SERVER['HTTP_X_API_KEY'];
    }
    if ($key === '') {
        json_out(['ok' => false, 'error' => 'Thiếu API key. Gửi header Authorization: Bearer <API_KEY>.'], 401);
    }
    $u = q('SELECT * FROM users WHERE api_key=?', [$key])->fetch();
    if (!$u || (int)$u['is_banned']) {
        json_out(['ok' => false, 'error' => 'API key không hợp lệ.'], 401);
    }
    $k = 'api:' . $u['id'];
    if (rate_limited($k, (int)cfg('rate_api_per_hour'))) {
        json_out(['ok' => false, 'error' => 'Vượt giới hạn số request/giờ.'], 429);
    }
    rate_hit($k);
    return $u;
}

function api_find(array $u, string $code): array
{
    $l = find_link($code);
    if (!$l || (int)$l['user_id'] !== (int)$u['id']) {
        json_out(['ok' => false, 'error' => 'Không tìm thấy link.'], 404);
    }
    return $l;
}

function api_me(): void
{
    $u = api_user();
    json_out(['ok' => true, 'data' => [
        'name'  => $u['name'],
        'email' => $u['email'],
        'links' => (int)q('SELECT COUNT(*) FROM links WHERE user_id=?', [$u['id']])->fetchColumn(),
        'clicks' => (int)q('SELECT COALESCE(SUM(clicks),0) FROM links WHERE user_id=?', [$u['id']])->fetchColumn(),
    ]]);
}

function api_links_list(): void
{
    $u = api_user();
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per = max(1, min(100, (int)($_GET['per_page'] ?? 20)));
    $total = (int)q('SELECT COUNT(*) FROM links WHERE user_id=?', [$u['id']])->fetchColumn();
    $rows = q("SELECT * FROM links WHERE user_id=? ORDER BY id DESC LIMIT $per OFFSET " . (($page - 1) * $per), [$u['id']])->fetchAll();
    json_out(['ok' => true, 'data' => array_map('link_payload', $rows), 'meta' => ['page' => $page, 'per_page' => $per, 'total' => $total]]);
}

function api_links_create(): void
{
    $u = api_user();
    $r = create_link(request_data(), $u);
    if (!$r['ok']) {
        json_out(['ok' => false, 'error' => $r['error']], $r['status'] ?? 422);
    }
    json_out(['ok' => true, 'data' => link_payload($r['link'])], 201);
}

function api_links_get(array $m): void
{
    $u = api_user();
    json_out(['ok' => true, 'data' => link_payload(api_find($u, $m[0]))]);
}

function api_links_update(array $m): void
{
    $u = api_user();
    $l = api_find($u, $m[0]);
    $r = update_link($l, request_data());
    if (!$r['ok']) {
        json_out(['ok' => false, 'error' => $r['error']], $r['status'] ?? 422);
    }
    json_out(['ok' => true, 'data' => link_payload($r['link'])]);
}

function api_links_delete(array $m): void
{
    $u = api_user();
    $l = api_find($u, $m[0]);
    delete_link((int)$l['id']);
    json_out(['ok' => true]);
}

function api_links_stats(array $m): void
{
    $u = api_user();
    $l = api_find($u, $m[0]);
    $days = max(1, min(365, (int)($_GET['days'] ?? 30)));
    json_out(['ok' => true, 'data' => stats_for((int)$l['id'], $days)]);
}
