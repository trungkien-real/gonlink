<div class="status-box">
  <div class="err-code"><?= (int)$code ?></div>
  <h1 style="font-size:1.6rem;margin-top:12px"><?= e($title) ?></h1>
  <p class="muted"><?= e($msg !== '' ? $msg : 'Đã có lỗi xảy ra. Vui lòng thử lại sau.') ?></p>
  <a class="btn btn-primary" href="/">Về trang chủ</a>
</div>
