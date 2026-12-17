<div class="page">
  <div class="container">
    <div class="page-head"><h1>Cài đặt tài khoản</h1></div>
    <?php require APP . '/views/_usernav.php'; ?>
    <div class="grid grid-2" style="align-items:start">
      <div class="grid">
        <form class="card" method="post" action="/user/settings">
          <?= csrf_field() ?><input type="hidden" name="action" value="profile">
          <h3>Thông tin cá nhân</h3>
          <div class="field"><label>Email</label><input type="email" value="<?= e($user['email']) ?>" disabled></div>
          <div class="field"><label for="name">Họ và tên</label><input id="name" name="name" type="text" maxlength="120" value="<?= e($user['name']) ?>" required></div>
          <button class="btn btn-primary btn-sm" type="submit">Lưu thay đổi</button>
        </form>
        <form class="card" method="post" action="/user/settings">
          <?= csrf_field() ?><input type="hidden" name="action" value="password">
          <h3>Đổi mật khẩu</h3>
          <div class="field"><label for="current">Mật khẩu hiện tại</label><input id="current" name="current" type="password" autocomplete="current-password" required></div>
          <div class="field"><label for="new">Mật khẩu mới</label><input id="new" name="new" type="password" minlength="8" autocomplete="new-password" required></div>
          <div class="field"><label for="new2">Nhập lại mật khẩu mới</label><input id="new2" name="new2" type="password" minlength="8" autocomplete="new-password" required></div>
          <button class="btn btn-primary btn-sm" type="submit">Đổi mật khẩu</button>
        </form>
      </div>
      <div class="grid">
        <div class="card">
          <h3>Khóa API</h3>
          <p class="muted small">Dùng để tích hợp qua <a href="/developers">REST API</a>. Giữ bí mật khóa này.</p>
          <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:14px">
            <code style="padding:8px 12px;word-break:break-all"><?= e($user['api_key']) ?></code>
            <button type="button" class="btn btn-ghost btn-sm" data-copy="<?= e($user['api_key']) ?>"><?= icon('copy') ?> <span class="lbl">Sao chép</span></button>
          </div>
          <form method="post" action="/user/settings" data-confirm="Khóa cũ sẽ ngừng hoạt động ngay lập tức. Tiếp tục?">
            <?= csrf_field() ?><input type="hidden" name="action" value="api_key">
            <button class="btn btn-ghost btn-sm" type="submit">Tạo khóa mới</button>
          </form>
        </div>
        <form class="card" method="post" action="/user/settings" data-confirm="Xóa vĩnh viễn tài khoản cùng toàn bộ link và thống kê? Không thể hoàn tác.">
          <?= csrf_field() ?><input type="hidden" name="action" value="delete">
          <h3 style="color:var(--danger)">Xóa tài khoản</h3>
          <p class="muted small">Toàn bộ link, thống kê và Bio Page của bạn sẽ bị xóa vĩnh viễn.</p>
          <div class="field"><label for="dcur">Nhập mật khẩu để xác nhận</label><input id="dcur" name="current" type="password" autocomplete="current-password" required></div>
          <button class="btn btn-danger btn-sm" type="submit">Xóa tài khoản</button>
        </form>
      </div>
    </div>
  </div>
</div>
