<?php $reasons = ['phishing' => 'Lừa đảo / giả mạo', 'malware' => 'Mã độc', 'spam' => 'Spam', 'illegal' => 'Vi phạm pháp luật', 'other' => 'Khác']; ?>
<div class="page"><div class="container">
  <?php require __DIR__ . '/_nav.php'; ?>
  <div class="chip-row" style="margin-bottom:16px">
    <?php foreach (['open' => 'Đang chờ', 'resolved' => 'Đã xử lý', 'dismissed' => 'Đã bỏ qua', 'all' => 'Tất cả'] as $k => $label): ?>
      <a class="chip <?= $status === $k ? 'on' : '' ?>" href="/admin/reports?status=<?= $k ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <?php if (!$rows): ?>
    <div class="card empty">Không có báo cáo nào.</div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Link bị báo cáo</th><th>Lý do</th><th class="hide-sm">Chi tiết</th><th class="hide-sm">Thời gian</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="lk"><b>/<?= e($r['code']) ?> <?= $r['link_id'] ? ((int)$r['is_active'] ? '' : '<span class="badge badge-mute">đã tắt</span>') : '<span class="badge badge-mute">không tồn tại</span>' ?></b>
            <span><?= $r['target_url'] ? '→ ' . e($r['target_url']) : '' ?></span></td>
          <td><?= e($reasons[$r['reason']] ?? $r['reason']) ?></td>
          <td class="hide-sm small" style="max-width:260px"><?= e(trunc((string)$r['detail'], 140)) ?><?= $r['email'] ? '<br><span class="muted">' . e($r['email']) . '</span>' : '' ?></td>
          <td class="hide-sm muted"><?= e(time_ago($r['created_at'])) ?></td>
          <td>
            <?php if ($r['status'] === 'open'): ?>
            <div class="acts">
              <?php if ($r['link_id']): ?>
              <form class="inline-form" method="post" action="/admin/reports/<?= (int)$r['id'] ?>/disable"><?= csrf_field() ?><button class="btn btn-sm btn-danger" type="submit">Vô hiệu hóa link</button></form>
              <?php endif; ?>
              <form class="inline-form" method="post" action="/admin/reports/<?= (int)$r['id'] ?>/resolve"><?= csrf_field() ?><button class="btn btn-sm btn-ghost" type="submit">Đã xử lý</button></form>
              <form class="inline-form" method="post" action="/admin/reports/<?= (int)$r['id'] ?>/dismiss"><?= csrf_field() ?><button class="btn btn-sm btn-ghost" type="submit">Bỏ qua</button></form>
            </div>
            <?php else: ?><span class="badge badge-mute"><?= $r['status'] === 'resolved' ? 'Đã xử lý' : 'Đã bỏ qua' ?></span><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div></div>
