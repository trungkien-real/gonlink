<div class="auth">
  <div class="card">
    <h1>Đăng nhập</h1>
    <p class="muted">Chào mừng trở lại! Quản lý link và xem thống kê của bạn.</p>
    <form method="post" action="/user/login">
      <?= csrf_field() ?>
      <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($old['email'] ?? '') ?>" required autofocus></div>
      <div class="field"><label for="password">Mật khẩu</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
      <button class="btn btn-primary" type="submit" style="width:100%">Đăng nhập</button>
    </form>
    <p class="small muted center" style="margin:18px 0 0">Chưa có tài khoản? <a href="/user/register">Đăng ký miễn phí</a></p>
  </div>
</div>
