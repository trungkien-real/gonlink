<?php
$su = short_url($link['code']);
$st = link_status($link);
$breakdown = function (array $items, string $empty = 'Chưa có dữ liệu') {
    if (!$items) {
        echo '<p class="muted small" style="margin:0">' . e($empty) . '</p>';
        return;
    }
    $sum = max(1, array_sum(array_column($items, 'c')));
    echo '<ul class="breakdown">';
    foreach ($items as $it) {
        $pct = round($it['c'] * 100 / $sum);
        echo '<li><div class="l"><span title="' . e($it['k']) . '">' . e($it['k']) . '</span><b>' . fmt_num($it['c']) . ' <span class="muted" style="font-weight:500">(' . $pct . '%)</span></b></div>';
        echo '<div class="meter"><i style="width:' . $pct . '%"></i></div></li>';
    }
    echo '</ul>';
};
?>
<div class="page">
  <div class="container">
    <div class="page-head">
      <div style="min-width:0">
        <h1 style="word-break:break-all"><?= e($link['title'] !== '' ? $link['title'] : '/' . $link['code']) ?> <?= status_badge($st) ?></h1>
        <p class="muted" style="margin:6px 0 0;word-break:break-all">→ <a href="<?= e($link['target_url']) ?>" target="_blank" rel="noopener nofollow"><?= e($link['target_url']) ?></a></p>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a class="btn btn-ghost btn-sm" href="/user/links/<?= (int)$link['id'] ?>"><?= icon('edit') ?> Chỉnh sửa</a>
        <button class="btn btn-ghost btn-sm" type="button" data-qr="<?= e($su) ?>"><?= icon('qr') ?> QR Code</button>
      </div>
    </div>
    <?php require APP . '/views/_usernav.php'; ?>

    <div class="card card-flat" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:20px">
      <a href="<?= e($su) ?>" target="_blank" rel="noopener" style="font-weight:700;font-size:1.15rem;word-break:break-all"><?= e($su) ?></a>
      <button type="button" class="btn btn-primary btn-sm" data-copy="<?= e($su) ?>"><?= icon('copy') ?> <span class="lbl">Sao chép</span></button>
      <span class="muted small">Tạo <?= e(fmt_date($link['created_at'])) ?></span>
      <?php if ($link['expires_at']): ?><span class="badge badge-warn">Hết hạn <?= e(fmt_date($link['expires_at'])) ?></span><?php endif; ?>
      <?php if ($link['max_clicks'] !== null): ?><span class="badge badge-mute">Giới hạn <?= fmt_num($link['max_clicks']) ?> lượt</span><?php endif; ?>
      <?php if ($link['password_hash']): ?><span class="badge badge-mute"><?= icon('lock') ?> Có mật khẩu</span><?php endif; ?>
    </div>

    <div class="chip-row" style="margin-bottom:16px">
      <?php foreach ([7 => '7 ngày', 30 => '30 ngày', 90 => '90 ngày'] as $d => $label): ?>
        <a class="chip <?= $days === $d ? 'on' : '' ?>" href="?days=<?= $d ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>

    <div class="kpis">
      <div class="kpi"><span>Lượt nhấp (<?= $days ?> ngày)</span><b><?= fmt_num($stats['total']) ?></b></div>
      <div class="kpi"><span>Người truy cập duy nhất</span><b><?= fmt_num($stats['unique']) ?></b></div>
      <div class="kpi"><span>Hôm nay</span><b><?= fmt_num($stats['today']) ?></b></div>
      <div class="kpi"><span>Tổng từ trước đến nay</span><b><?= fmt_num($link['clicks']) ?></b></div>
    </div>

    <div class="card" style="margin-bottom:20px">
      <h3>Lượt nhấp theo ngày</h3>
      <?= svg_bars($stats['daily']) ?>
    </div>

    <div class="grid grid-3" style="margin-bottom:20px">
      <div class="card"><h3>Quốc gia</h3><?php $breakdown($stats['groups']['country']); ?></div>
      <div class="card"><h3>Thiết bị</h3><?php $breakdown($stats['groups']['device']); ?></div>
      <div class="card"><h3>Hệ điều hành</h3><?php $breakdown($stats['groups']['os']); ?></div>
    </div>
    <div class="grid grid-2">
      <div class="card"><h3>Trình duyệt</h3><?php $breakdown($stats['groups']['browser']); ?></div>
      <div class="card"><h3>Nguồn giới thiệu</h3><?php $breakdown($stats['groups']['referrer']); ?></div>
    </div>
  </div>
</div>
