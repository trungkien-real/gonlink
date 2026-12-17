<?php
$f = fn(string $k, string $d = '') => $old[$k] ?? ($bio[$k] ?? $d);
$rowsData = $items ?: [];
$rowHtml = function (string $label, string $url) {
    ob_start(); ?>
    <div class="bio-row">
      <input type="text" name="label[]" maxlength="80" placeholder="Tên hiển thị (vd: Facebook)" value="<?= e($label) ?>" aria-label="Tên hiển thị">
      <input type="text" name="url[]" inputmode="url" placeholder="https://…" value="<?= e($url) ?>" aria-label="Địa chỉ URL">
      <div class="mv">
        <button type="button" class="btn-icon" data-up title="Lên">↑</button>
        <button type="button" class="btn-icon" data-down title="Xuống">↓</button>
        <button type="button" class="btn-icon danger" data-rm title="Xóa dòng"><?= icon('x') ?></button>
      </div>
    </div>
    <?php return ob_get_clean();
};
?>
<div class="page">
  <div class="container" style="max-width:820px">
    <div class="page-head">
      <h1>Bio Page</h1>
      <?php if ($bio): ?><a class="btn btn-ghost" href="/@<?= e($bio['slug']) ?>" target="_blank" rel="noopener"><?= icon('external') ?> Xem trang của tôi</a><?php endif; ?>
    </div>
    <?php require APP . '/views/_usernav.php'; ?>

    <?php if ($bio): ?>
      <div class="card card-flat" style="margin-bottom:20px;display:flex;gap:16px;flex-wrap:wrap;align-items:center">
        <code style="padding:8px 12px"><?= e(base_url() . '/@' . $bio['slug']) ?></code>
        <button type="button" class="btn btn-ghost btn-sm" data-copy="<?= e(base_url() . '/@' . $bio['slug']) ?>"><?= icon('copy') ?> <span class="lbl">Sao chép</span></button>
        <button type="button" class="btn btn-ghost btn-sm" data-qr="<?= e(base_url() . '/@' . $bio['slug']) ?>"><?= icon('qr') ?> QR</button>
        <span class="muted small"><?= fmt_num($bio['views']) ?> lượt xem trang</span>
      </div>
    <?php endif; ?>

    <form class="card" method="post" action="/user/bio">
      <?= csrf_field() ?>
      <div class="row">
        <div class="field">
          <label for="slug">Địa chỉ trang</label>
          <div style="display:flex;align-items:center;gap:6px"><span class="muted">/@</span>
            <input id="slug" name="slug" type="text" maxlength="40" pattern="[A-Za-z0-9_\-]{3,40}" value="<?= e($f('slug')) ?>" placeholder="ten-cua-ban" required></div>
        </div>
        <div class="field">
          <label for="color">Màu nền trang</label>
          <input id="color" name="color" type="color" value="<?= e($f('color', '#5b5bf0')) ?>">
        </div>
      </div>
      <div class="field"><label for="title">Tiêu đề</label><input id="title" name="title" type="text" maxlength="120" value="<?= e($f('title')) ?>" placeholder="Tên của bạn hoặc thương hiệu" required></div>
      <div class="field"><label for="description">Giới thiệu ngắn</label><textarea id="description" name="description" maxlength="300" style="min-height:80px" placeholder="Một vài dòng giới thiệu…"><?= e($f('description')) ?></textarea></div>

      <h3 style="font-size:1rem">Danh sách liên kết</h3>
      <p class="muted small">Mỗi liên kết được tự động rút gọn để bạn xem thống kê lượt nhấp ở mục “Link của tôi”. Tối đa 20 liên kết.</p>
      <div id="bio-rows" class="bio-rows">
        <?php foreach ($rowsData as $it) { echo $rowHtml((string)($it['label'] ?? ''), (string)($it['url'] ?? '')); } ?>
      </div>
      <template id="bio-row-tpl"><?= $rowHtml('', '') ?></template>
      <button type="button" id="bio-add" class="btn btn-ghost btn-sm" style="margin-bottom:20px"><?= icon('plus') ?> Thêm liên kết</button>

      <div><button class="btn btn-primary" type="submit">Lưu Bio Page</button></div>
    </form>
  </div>
</div>
