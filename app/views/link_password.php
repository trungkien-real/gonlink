<div class="auth">
  <div class="card">
    <div class="status-box" style="margin:0 0 16px"><div class="big" style="margin-bottom:12px"><?= icon('lock') ?></div></div>
    <h1 class="center">Link được bảo vệ</h1>
    <p class="muted center">Nhập mật khẩu để tiếp tục đến <b>/<?= e($link['code']) ?></b>.</p>
    <form method="post" action="/<?= e($link['code']) ?>">
      <?= csrf_field() ?>
      <div class="field"><label class="sr" for="password">Mật khẩu</label>
        <input id="password" name="password" type="password" placeholder="Mật khẩu" autocomplete="off" required autofocus></div>
      <button class="btn btn-primary" type="submit" style="width:100%">Tiếp tục</button>
    </form>
  </div>
</div>
