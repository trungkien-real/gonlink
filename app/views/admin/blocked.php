<div class="page"><div class="container">
  <?php require __DIR__ . '/_nav.php'; ?>
  <form class="card" method="post" action="/admin/blocked" style="margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
    <?= csrf_field() ?>
    <div class="field" style="flex:1;min-width:240px;margin:0">
      <label for="domain">Chặn tên miền</label>
      <input id="domain" name="domain" type="text" placeholder="vi-du-doc-hai.com" required>
      <div class="hint">Chặn luôn cả các tên miền con. Áp dụng ngay cả với link đã tạo trước đó.</div>
    </div>
    <button class="btn btn-primary" type="submit"><?= icon('ban') ?> Chặn</button>
  </form>
  <?php if (!$rows): ?>
    <div class="card empty">Chưa có tên miền nào bị chặn.</div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Tên miền</th><th>Ngày chặn</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><b><?= e($r['domain']) ?></b></td>
          <td class="muted"><?= e(fmt_date($r['created_at'])) ?></td>
          <td><div class="acts"><form class="inline-form" method="post" action="/admin/blocked/<?= (int)$r['id'] ?>/delete" data-confirm="Gỡ chặn <?= e($r['domain']) ?>?"><?= csrf_field() ?><button class="btn btn-sm btn-ghost" type="submit">Gỡ chặn</button></form></div></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div></div>
