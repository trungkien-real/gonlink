<div class="page">
  <div class="narrow" style="width:min(560px,100% - 32px)">
    <h1 style="font-size:2rem">Liên hệ</h1>
    <p class="muted">Đừng ngần ngại gửi câu hỏi, góp ý hoặc yêu cầu hợp tác. Chúng tôi sẽ phản hồi qua email.</p>
    <form class="card" method="post" action="/contact">
      <?= csrf_field() ?>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="field"><label for="name">Họ và tên</label><input id="name" name="name" type="text" maxlength="120" value="<?= e($old['name'] ?? '') ?>" required></div>
      <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="190" value="<?= e($old['email'] ?? '') ?>" required></div>
      <div class="field"><label for="body">Nội dung</label><textarea id="body" name="body" maxlength="4000" required><?= e($old['body'] ?? '') ?></textarea></div>
      <button class="btn btn-primary" type="submit">Gửi tin nhắn</button>
    </form>
  </div>
</div>
