<?php $me = current_user(); ?>
<div class="page">
  <div class="container">
    <div class="section-head" style="margin-bottom:28px">
      <h1 style="font-size:2.2rem">Tạo QR Code</h1>
      <p>Tùy chỉnh màu sắc, kích thước và tải về dạng PNG hoặc SVG. Tạo QR động để theo dõi số lần quét.</p>
    </div>
    <div class="qr-tool">
      <form id="qr-tool" class="card" onsubmit="return false">
        <div class="field">
          <label for="qr-text">Nội dung hoặc đường link</label>
          <textarea id="qr-text" name="text" placeholder="https://example.com hoặc văn bản bất kỳ">https://</textarea>
        </div>
        <div class="row">
          <div class="field"><label for="fg">Màu mã QR</label><input id="fg" name="fg" type="color" value="#14142b"></div>
          <div class="field"><label for="bg">Màu nền</label><input id="bg" name="bg" type="color" value="#ffffff"></div>
        </div>
        <div class="row">
          <div class="field"><label for="size">Kích thước tải về</label>
            <select id="size" name="size"><option value="256">256 px</option><option value="512" selected>512 px</option><option value="1024">1024 px</option><option value="2048">2048 px</option></select></div>
          <div class="field"><label for="margin">Viền trắng</label>
            <select id="margin" name="margin"><?php foreach ([0, 1, 2, 4, 6] as $m): ?><option value="<?= $m ?>" <?= $m === 2 ? 'selected' : '' ?>><?= $m ?> ô</option><?php endforeach; ?></select></div>
        </div>
        <div class="field"><label for="level">Mức sửa lỗi</label>
          <select id="level" name="level"><option value="L">L – Thấp (mã gọn nhất)</option><option value="M" selected>M – Trung bình</option><option value="Q">Q – Cao</option><option value="H">H – Rất cao</option></select>
          <div class="hint">Mức cao giúp quét được ngay cả khi mã bị xước hoặc in nhỏ, nhưng mã sẽ dày đặc hơn.</div></div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button type="button" id="qr-png" class="btn btn-primary"><?= icon('download') ?> Tải PNG</button>
          <button type="button" id="qr-svg" class="btn btn-ghost"><?= icon('download') ?> Tải SVG</button>
          <?php if ($me): ?><button type="button" id="qr-dynamic" class="btn btn-ghost"><?= icon('chart') ?> Tạo QR động (có thống kê)</button><?php endif; ?>
        </div>
        <?php if (!$me): ?><p class="small muted" style="margin:14px 0 0"><a href="/user/register">Đăng ký</a> hoặc <a href="/user/login">đăng nhập</a> để tạo QR động có thống kê lượt quét.</p><?php endif; ?>
        <p id="qr-msg" class="small" style="margin:12px 0 0;color:var(--brand-d)"></p>
      </form>
      <div class="qr-preview card">
        <canvas id="qr-canvas" width="10" height="10"></canvas>
        <p class="small muted" style="margin:12px 0 0">Xem trước cập nhật tức thì</p>
      </div>
    </div>
  </div>
</div>
