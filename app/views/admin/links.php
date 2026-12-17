<div class="page"><div class="container">
  <?php require __DIR__ . '/_nav.php'; ?>
  <div class="toolbar">
    <form method="get" action="/admin/links" role="search">
      <input type="search" name="q" value="<?= e($search) ?>" placeholder="Tìm theo mã, link gốc hoặc tiêu đề…">
      <button class="btn btn-ghost" type="submit"><?= icon('search') ?> Tìm</button>
    </form>
    <span class="muted" style="align-self:center"><?= fmt_num($total) ?> link</span>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Link</th><th class="hide-sm">Chủ sở hữu</th><th class="num">Lượt nhấp</th><th>Trạng thái</th><th class="hide-sm">Ngày tạo</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $l): ?>
        <tr>
          <td class="lk"><b><a href="<?= e(short_url($l['code'])) ?>+" target="_blank" rel="noopener">/<?= e($l['code']) ?></a></b><span title="<?= e($l['target_url']) ?>">→ <?= e($l['target_url']) ?></span></td>
          <td class="hide-sm muted small"><?= $l['owner'] ? e($l['owner']) : 'Khách' ?></td>
          <td class="num"><?= fmt_num($l['clicks']) ?></td>
          <td><?= status_badge(link_status($l)) ?></td>
          <td class="hide-sm muted"><?= e(time_ago($l['created_at'])) ?></td>
          <td><div class="acts">
            <form class="inline-form" method="post" action="/admin/links/<?= (int)$l['id'] ?>/toggle"><?= csrf_field() ?>
              <button class="btn btn-sm btn-ghost" type="submit"><?= (int)$l['is_active'] ? 'Vô hiệu hóa' : 'Bật lại' ?></button></form>
            <form class="inline-form" method="post" action="/admin/links/<?= (int)$l['id'] ?>/delete" data-confirm="Xóa link /<?= e($l['code']) ?>?"><?= csrf_field() ?>
              <button class="btn btn-sm btn-danger" type="submit">Xóa</button></form>
          </div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pager($page, $pages) ?>
</div></div>
