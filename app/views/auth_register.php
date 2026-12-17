<div class="auth">
  <div class="card">
    <h1>Tạo tài khoản</h1>
    <p class="muted">Miễn phí. Mở khóa thống kê, QR động, Bio Page và API.</p>
    <form method="post" action="/user/register">
      <?= csrf_field() ?>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="field"><label for="name">Họ và tên</label><input id="name" name="name" type="text" maxlength="120" autocomplete="name" value="<?= e($old['name'] ?? '') ?>" required autofocus></div>
      <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($old['email'] ?? '') ?>" required></div>
      <div class="field"><label for="password">Mật khẩu</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><div class="hint">Ít nhất 8 ký tự.</div></div>
      <div class="field"><label for="password2">Nhập lại mật khẩu</label><input id="password2" name="password2" type="password" minlength="8" autocomplete="new-password" required></div>
      <button class="btn btn-primary" type="submit" style="width:100%">Đăng ký</button>
      <p class="small muted center" style="margin:14px 0 0">Bằng việc đăng ký, bạn đồng ý với <a href="/page/dieu-khoan-su-dung">Điều khoản sử dụng</a>.</p>
    </form>
    <p class="small muted center" style="margin:18px 0 0">Đã có tài khoản? <a href="/user/login">Đăng nhập</a></p>
  </div>
</div>
