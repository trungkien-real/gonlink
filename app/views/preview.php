<div class="status-box">
  <div class="big"><?= icon('eye') ?></div>
  <h1 style="font-size:1.6rem">Xem trước link</h1>
  <p class="muted">Link rút gọn <b><?= e(short_url($link['code'])) ?></b> sẽ chuyển bạn đến:</p>
  <div class="dest"><?= e($link['target_url']) ?></div>
  <p class="small muted">Tên miền: <b><?= e($host) ?></b>
    <?php if ($link['password_hash']): ?> · <?= icon('lock') ?> link có mật khẩu<?php endif; ?></p>
  <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
    <a class="btn btn-primary" href="/<?= e($link['code']) ?>" rel="nofollow">Tiếp tục đến trang đích</a>
    <a class="btn btn-ghost" href="/report?code=<?= e(urlencode($link['code'])) ?>"><?= icon('flag') ?> Báo cáo</a>
  </div>
</div>
