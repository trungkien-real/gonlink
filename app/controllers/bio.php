<?php
declare(strict_types=1);

function bio_for_user(int $uid): ?array
{
    $r = q('SELECT * FROM bios WHERE user_id=? LIMIT 1', [$uid])->fetch();
    return $r ?: null;
}

function bio_items(?array $bio): array
{
    $items = $bio ? json_decode((string)$bio['items'], true) : [];
    return is_array($items) ? $items : [];
}

function bio_edit(): void
{
    $u = require_login();
    $bio = bio_for_user((int)$u['id']);
    render('bio_edit', ['title' => 'Bio Page', 'user' => $u, 'bio' => $bio, 'items' => bio_items($bio), 'old' => []]);
}

function bio_save(): void
{
    $u = require_login();
    csrf_check();
    $bio = bio_for_user((int)$u['id']);
    $slug = strtolower(trim((string)($_POST['slug'] ?? '')));
    $title = mb_substr(trim((string)($_POST['title'] ?? '')), 0, 120);
    $desc = mb_substr(trim((string)($_POST['description'] ?? '')), 0, 300);
    $color = (string)($_POST['color'] ?? '#5b5bf0');
    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
        $color = '#5b5bf0';
    }
    $labels = (array)($_POST['label'] ?? []);
    $urls = (array)($_POST['url'] ?? []);

    $rawItems = [];
    for ($i = 0; $i < min(count($urls), 30); $i++) {
        $url = trim((string)($urls[$i] ?? ''));
        $label = mb_substr(trim((string)($labels[$i] ?? '')), 0, 80);
        if ($url === '' && $label === '') {
            continue;
        }
        $rawItems[] = ['label' => $label, 'url' => $url];
    }
    $oldForm = ['slug' => $slug, 'title' => $title, 'description' => $desc, 'color' => $color, 'items' => $rawItems];
    $fail = function (string $msg) use ($u, $bio, $oldForm) {
        flash('error', $msg);
        render('bio_edit', ['title' => 'Bio Page', 'user' => $u, 'bio' => $bio, 'items' => $oldForm['items'], 'old' => $oldForm]);
    };

    if (!preg_match('/^[a-z0-9_-]{3,40}$/', $slug)) {
        $fail('Địa chỉ trang chỉ gồm chữ thường, số, gạch ngang/gạch dưới (3–40 ký tự).');
        return;
    }
    $taken = q('SELECT user_id FROM bios WHERE slug=?', [$slug])->fetch();
    if ($taken && (int)$taken['user_id'] !== (int)$u['id']) {
        $fail('Địa chỉ này đã có người sử dụng.');
        return;
    }
    if ($title === '') {
        $fail('Vui lòng nhập tiêu đề trang.');
        return;
    }
    if (count($rawItems) > 20) {
        $fail('Mỗi Bio Page tối đa 20 liên kết.');
        return;
    }

    // Tái sử dụng link rút gọn cũ nếu URL không đổi để giữ thống kê
    $oldItems = bio_items($bio);
    $byUrl = [];
    foreach ($oldItems as $it) {
        if (!empty($it['url']) && !empty($it['code'])) {
            $byUrl[$it['url']][] = $it['code'];
        }
    }
    $newItems = [];
    $keepCodes = [];
    foreach ($rawItems as $it) {
        if ($it['label'] === '' || $it['url'] === '') {
            $fail('Mỗi dòng liên kết cần có cả tên hiển thị và địa chỉ URL.');
            return;
        }
        $t = validate_target($it['url']);
        if (!$t['ok']) {
            $fail('Liên kết "' . $it['label'] . '": ' . $t['error']);
            return;
        }
        $code = null;
        if (!empty($byUrl[$t['url']])) {
            $code = array_shift($byUrl[$t['url']]);
            q('UPDATE links SET title=? WHERE code=? AND user_id=?', ['Bio: ' . $it['label'], $code, $u['id']]);
        } else {
            $r = create_link(['url' => $t['url']], $u, true);
            if (!$r['ok']) {
                $fail($r['error']);
                return;
            }
            $code = $r['link']['code'];
            q('UPDATE links SET title=? WHERE id=?', ['Bio: ' . $it['label'], $r['link']['id']]);
        }
        $keepCodes[] = $code;
        $newItems[] = ['label' => $it['label'], 'url' => $t['url'], 'code' => $code];
    }
    // Xóa link rút gọn của các dòng đã bị gỡ khỏi Bio Page
    foreach ($oldItems as $it) {
        if (!empty($it['code']) && !in_array($it['code'], $keepCodes, true)) {
            $l = find_link($it['code']);
            if ($l && (int)$l['user_id'] === (int)$u['id']) {
                delete_link((int)$l['id']);
            }
        }
    }

    $json = json_encode($newItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($bio) {
        q('UPDATE bios SET slug=?, title=?, description=?, color=?, items=?, updated_at=? WHERE id=?', [$slug, $title, $desc, $color, $json, now(), $bio['id']]);
    } else {
        q('INSERT INTO bios (user_id, slug, title, description, color, items, views, created_at, updated_at) VALUES (?,?,?,?,?,?,0,?,?)',
            [$u['id'], $slug, $title, $desc, $color, $json, now(), now()]);
    }
    flash('success', 'Đã lưu Bio Page: ' . base_url() . '/@' . $slug);
    redirect('/user/bio');
}

function bio_public(array $m): void
{
    $bio = q('SELECT * FROM bios WHERE slug=?', [strtolower($m[0])])->fetch();
    if (!$bio) {
        abort(404, 'Bio Page không tồn tại.');
    }
    $owner = q('SELECT is_banned FROM users WHERE id=?', [$bio['user_id']])->fetch();
    if (!$owner || (int)$owner['is_banned']) {
        abort(404, 'Bio Page không tồn tại.');
    }
    q('UPDATE bios SET views=views+1 WHERE id=?', [$bio['id']]);
    render('bio_public', ['title' => $bio['title'], 'bio' => $bio, 'items' => bio_items($bio)], '');
}
