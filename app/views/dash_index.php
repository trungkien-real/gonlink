<div class="page">
  <div class="container">
    <div class="page-head">
      <h1>Xin chào, <?= e($user['name'] ?: 'bạn') ?></h1>
      <a class="btn btn-primary" href="/user/links/new"><?= icon('plus') ?> Tạo link mới</a>
    </div>
    <?php require APP . '/views/_usernav.php'; ?>

    <div class="kpis">
      <div class="kpi"><span>Tổng số link</span><b><?= fmt_num($sum['links']) ?></b></div>
      <div class="kpi"><span>Tổng lượt nhấp</span><b><?= fmt_num($sum['clicks']) ?></b></div>
      <div class="kpi"><span>Lượt nhấp hôm nay</span><b><?= fmt_num($sum['today']) ?></b></div>
      <div class="kpi"><span>Giới hạn tài khoản</span><b><?= $user['role'] === 'admin' ? '∞' : fmt_num(cfg('free_link_limit')) ?></b></div>
    </div>

    <div class="toolbar">
      <form method="get" action="/user/dashboard" role="search">
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Tìm theo tên, mã hoặc link gốc…" aria-label="Tìm link">
        <button class="btn btn-ghost" type="submit"><?= icon('search') ?> Tìm</button>
        <?php if ($search !== ''): ?><a class="btn btn-ghost" href="/user/dashboard">Xóa lọc</a><?php endif; ?>
      </form>
      <a class="btn btn-ghost" href="/user/links/export"><?= icon('download') ?> Xuất CSV</a>
    </div>

    <?php if (!$links): ?>
      <div class="card empty">
        <?php if ($search !== ''): ?>
          Không tìm thấy link nào khớp với “<?= e($search) ?>”.
        <?php else: ?>
          <p style="font-size:1.1rem;color:var(--ink);font-weight:600">Bạn chưa có link nào</p>
          <p>Tạo link đầu tiên để bắt đầu theo dõi lượt nhấp.</p>
          <a class="btn btn-primary" href="/user/links/new"><?= icon('plus') ?> Tạo link mới</a>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Link</th><th class="num">Lượt nhấp</th><th>Trạng thái</th><th class="hide-sm">Ngày tạo</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($links as $l): $su = short_url($l['code']); $st = link_status($l); ?>
            <tr>
              <td class="lk">
                <b>
                  <a href="/user/links/<?= (int)$l['id'] ?>/stats"><?= e($l['title'] !== '' ? trunc($l['title'], 40) : '/' . $l['code']) ?></a>
                  <?php if ($l['password_hash']): ?><span title="Có mật khẩu" class="muted"><?= icon('lock') ?></span><?php endif; ?>
                  <?php if ($l['expires_at'] || $l['max_clicks'] !== null): ?><span title="Có hạn hoặc giới hạn lượt nhấp" class="muted"><?= icon('clock') ?></span><?php endif; ?>
                  <?php if ($l['ios_url'] || $l['android_url']): ?><span title="Deep link iOS/Android" class="muted"><?= icon('phone') ?></span><?php endif; ?>
                </b>
                <span><a href="<?= e($su) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://#', '', $su)) ?></a></span>
                <span title="<?= e($l['target_url']) ?>">→ <?= e($l['target_url']) ?></span>
              </td>
              <td class="num"><b><?= fmt_num($l['clicks']) ?></b></td>
              <td><?= status_badge($st) ?></td>
              <td class="hide-sm muted"><?= e(time_ago($l['created_at'])) ?></td>
              <td>
                <div class="acts">
                  <button type="button" class="btn-icon" title="Sao chép link" data-copy="<?= e($su) ?>"><?= icon('copy') ?></button>
                  <button type="button" class="btn-icon" title="QR Code" data-qr="<?= e($su) ?>"><?= icon('qr') ?></button>
                  <a class="btn-icon" title="Thống kê" href="/user/links/<?= (int)$l['id'] ?>/stats"><?= icon('chart') ?></a>
                  <a class="btn-icon" title="Chỉnh sửa" href="/user/links/<?= (int)$l['id'] ?>"><?= icon('edit') ?></a>
                  <form class="inline-form" method="post" action="/user/links/<?= (int)$l['id'] ?>/toggle"><?= csrf_field() ?>
                    <button class="btn-icon" type="submit" title="<?= $l['is_active'] ? 'Tạm dừng' : 'Bật lại' ?>"><?= icon($l['is_active'] ? 'pause' : 'play') ?></button></form>
                  <form class="inline-form" method="post" action="/user/links/<?= (int)$l['id'] ?>/delete" data-confirm="Xóa link /<?= e($l['code']) ?> và toàn bộ thống kê?"><?= csrf_field() ?>
                    <button class="btn-icon danger" type="submit" title="Xóa"><?= icon('trash') ?></button></form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?= pager($page, $pages) ?>
    <?php endif; ?>
  </div>
</div>
