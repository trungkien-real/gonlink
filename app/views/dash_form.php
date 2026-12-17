<?php
$edit = $link !== null;
$val = function (string $k) use ($old, $link) {
    if (array_key_exists($k, $old)) {
        return (string)$old[$k];
    }
    if (!$link) {
        return '';
    }
    if ($k === 'url') {
        return (string)$link['target_url'];
    }
    if ($k === 'expires_at') {
        return $link['expires_at'] ? date('Y-m-d\TH:i', strtotime($link['expires_at'])) : '';
    }
    return (string)($link[$k] ?? '');
};
$advOpen = $edit && ($link['title'] !== '' || $link['password_hash'] || $link['expires_at'] || $link['max_clicks'] !== null || $link['ios_url'] || $link['android_url']) || !empty($old);
?>
<div class="page">
  <div class="container" style="max-width:820px">
    <div class="page-head"><h1><?= $edit ? 'Chỉnh sửa link' : 'Tạo link mới' ?></h1></div>
    <?php require APP . '/views/_usernav.php'; ?>

    <form class="card" method="post" action="<?= $edit ? '/user/links/' . (int)$link['id'] : '/user/links' ?>">
      <?= csrf_field() ?>
      <div class="field">
        <label for="url">Link đích</label>
        <input id="url" name="url" type="text" inputmode="url" placeholder="https://example.com/duong-dan-dai" value="<?= e($val('url')) ?>" required>
      </div>

      <?php if ($edit): ?>
        <div class="field">
          <label>Link rút gọn</label>
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <code style="padding:8px 12px"><?= e(short_url($link['code'])) ?></code>
            <button type="button" class="btn btn-ghost btn-sm" data-copy="<?= e(short_url($link['code'])) ?>"><?= icon('copy') ?> <span class="lbl">Sao chép</span></button>
            <button type="button" class="btn btn-ghost btn-sm" data-qr="<?= e(short_url($link['code'])) ?>"><?= icon('qr') ?> QR</button>
          </div>
          <div class="hint">Tên link không thể đổi để tránh làm hỏng các liên kết đã chia sẻ.</div>
        </div>
      <?php else: ?>
        <div class="field">
          <label for="alias">Tên tùy chỉnh <span class="muted">(không bắt buộc)</span></label>
          <div style="display:flex;align-items:center;gap:8px">
            <span class="muted" style="white-space:nowrap"><?= e(site_host()) ?>/</span>
            <input id="alias" name="alias" type="text" maxlength="40" pattern="[A-Za-z0-9_\-]{3,40}" placeholder="khuyenmai-thang-12" value="<?= e($val('alias')) ?>">
          </div>
          <div class="hint">3–40 ký tự: chữ, số, gạch ngang hoặc gạch dưới. Bỏ trống để tạo mã ngẫu nhiên.</div>
        </div>
      <?php endif; ?>

      <details class="adv" <?= $advOpen ? 'open' : '' ?>>
        <summary><?= icon('bolt') ?> Tùy chọn nâng cao</summary>
        <div>
          <div class="field">
            <label for="title">Tiêu đề / ghi chú</label>
            <input id="title" name="title" type="text" maxlength="200" placeholder="Ví dụ: Chiến dịch Black Friday" value="<?= e($val('title')) ?>">
          </div>
          <div class="row">
            <div class="field">
              <label for="password"><?= icon('lock') ?> Mật khẩu bảo vệ</label>
              <input id="password" name="password" type="password" autocomplete="new-password" minlength="4" placeholder="<?= $edit && $link['password_hash'] ? 'Để trống để giữ mật khẩu hiện tại' : 'Để trống nếu không cần' ?>">
              <?php if ($edit && $link['password_hash']): ?>
                <div class="checks" style="margin-top:6px"><label><input type="checkbox" name="remove_password" value="1"> Gỡ mật khẩu</label></div>
              <?php endif; ?>
            </div>
            <div class="field">
              <label for="max_clicks">Giới hạn lượt nhấp</label>
              <input id="max_clicks" name="max_clicks" type="number" min="1" placeholder="Không giới hạn" value="<?= e($val('max_clicks')) ?>">
            </div>
          </div>
          <div class="field">
            <label for="expires_at"><?= icon('clock') ?> Ngày hết hạn</label>
            <input id="expires_at" name="expires_at" type="datetime-local" value="<?= e($val('expires_at')) ?>">
            <div class="hint">Giờ theo múi giờ <?= e(cfg('timezone')) ?>. Bỏ trống nếu link không hết hạn.</div>
          </div>
          <h3 style="font-size:1rem;margin:20px 0 4px"><?= icon('phone') ?> Deep Link theo thiết bị</h3>
          <p class="muted small">Người dùng iOS/Android sẽ được chuyển tới link riêng (ví dụ App Store / Google Play). Thiết bị khác dùng link đích ở trên.</p>
          <div class="row">
            <div class="field"><label for="ios_url">Link cho iOS</label><input id="ios_url" name="ios_url" type="text" inputmode="url" placeholder="https://apps.apple.com/…" value="<?= e($val('ios_url')) ?>"></div>
            <div class="field"><label for="android_url">Link cho Android</label><input id="android_url" name="android_url" type="text" inputmode="url" placeholder="https://play.google.com/…" value="<?= e($val('android_url')) ?>"></div>
          </div>
        </div>
      </details>

      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn btn-primary" type="submit"><?= $edit ? 'Lưu thay đổi' : 'Tạo link' ?></button>
        <a class="btn btn-ghost" href="<?= $edit ? '/user/links/' . (int)$link['id'] . '/stats' : '/user/dashboard' ?>">Hủy</a>
      </div>
    </form>
  </div>
</div>
