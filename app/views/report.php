<div class="page">
  <div class="narrow" style="width:min(560px,100% - 32px)">
    <h1 style="font-size:2rem">Báo cáo link vi phạm</h1>
    <p class="muted">Nếu bạn gặp link rút gọn lừa đảo, phát tán mã độc, spam hoặc nội dung vi phạm pháp luật, hãy cho chúng tôi biết.</p>
    <form class="card" method="post" action="/report">
      <?= csrf_field() ?>
      <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="field"><label for="code">Link rút gọn cần báo cáo</label>
        <input id="code" name="code" type="text" placeholder="<?= e(base_url()) ?>/abc123" value="<?= e($old['code'] ?? '') ?>" required></div>
      <div class="field"><label for="reason">Lý do</label>
        <select id="reason" name="reason" required>
          <?php foreach (['' => '— Chọn lý do —', 'phishing' => 'Lừa đảo / giả mạo', 'malware' => 'Mã độc', 'spam' => 'Spam', 'illegal' => 'Nội dung vi phạm pháp luật', 'other' => 'Khác'] as $k => $v): ?>
            <option value="<?= e($k) ?>" <?= ($old['reason'] ?? '') === $k ? 'selected' : '' ?>><?= e($v) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div class="field"><label for="detail">Chi tiết (không bắt buộc)</label><textarea id="detail" name="detail" maxlength="2000"><?= e($old['detail'] ?? '') ?></textarea></div>
      <div class="field"><label for="email">Email của bạn (không bắt buộc)</label><input id="email" name="email" type="email" value="<?= e($old['email'] ?? '') ?>"></div>
      <button class="btn btn-primary" type="submit">Gửi báo cáo</button>
    </form>
  </div>
</div>
