<?php
$u = current_user();
$siteName = cfg('site_name');
$flashes = flashes();
$fullTitle = isset($title) && $title !== '' && !str_contains((string)$title, (string)$siteName) ? $title . ' · ' . $siteName : ($title ?? $siteName);
$desc = $desc ?? cfg('tagline');
?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<meta name="theme-color" content="#5b5bf0">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='9' fill='%235b5bf0'/%3E%3Cpath d='M13 17a4 4 0 0 0 5.6 0l2.4-2.4a4 4 0 0 0-5.6-5.6l-1 1M19 15a4 4 0 0 0-5.6 0L11 17.4a4 4 0 0 0 5.6 5.6l1-1' fill='none' stroke='white' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="logo" href="/"><span class="logo-mark"><?= icon('link') ?></span><?= e($siteName) ?></a>
    <button class="burger" type="button" aria-label="Mở menu"><?= icon('menu') ?></button>
    <nav class="nav-links" aria-label="Điều hướng chính">
      <a href="/pricing">Bảng giá</a>
      <details class="dd">
        <summary>Giải pháp ▾</summary>
        <div class="dd-menu">
          <a href="/qr"><?= icon('qr') ?><span><b>QR Code</b><small>Tạo QR tĩnh và động, tải PNG/SVG</small></span></a>
          <a href="/user/bio"><?= icon('bio') ?><span><b>Bio Pages</b><small>Trang tổng hợp liên kết đẹp mắt</small></span></a>
          <a href="/#deeplink"><?= icon('phone') ?><span><b>Deep Link</b><small>Điều hướng theo iOS / Android</small></span></a>
        </div>
      </details>
      <details class="dd">
        <summary>Tài nguyên ▾</summary>
        <div class="dd-menu">
          <a href="/developers"><?= icon('code') ?><span><b>Tài liệu API</b><small>Tích hợp vào ứng dụng của bạn</small></span></a>
          <a href="/help"><?= icon('shield') ?><span><b>Trung tâm hỏi đáp</b><small>Câu trả lời cho hầu hết thắc mắc</small></span></a>
          <a href="/report"><?= icon('flag') ?><span><b>Báo cáo link vi phạm</b><small>Giúp chúng tôi giữ môi trường an toàn</small></span></a>
        </div>
      </details>
      <a href="/contact">Liên hệ</a>
    </nav>
    <div class="nav-right">
      <?php if ($u): ?>
        <?php if ($u['role'] === 'admin'): ?><a class="btn btn-ghost btn-sm" href="/admin">Quản trị</a><?php endif; ?>
        <a class="btn btn-ghost btn-sm" href="/user/dashboard"><?= icon('user') ?> <?= e(trunc($u['name'] ?: $u['email'], 18)) ?></a>
        <form class="inline-form" method="post" action="/user/logout"><?= csrf_field() ?><button class="btn btn-ghost btn-sm" type="submit">Đăng xuất</button></form>
      <?php else: ?>
        <a class="btn btn-ghost btn-sm" href="/user/login">Đăng nhập</a>
        <a class="btn btn-primary btn-sm" href="/user/register">Bắt đầu</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main>
<?php if ($flashes): ?>
  <div class="container">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['msg']) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?= $content ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="foot-grid">
      <div>
        <a class="logo" href="/"><span class="logo-mark"><?= icon('link') ?></span><?= e($siteName) ?></a>
        <p style="margin-top:14px;max-width:320px"><?= e($siteName) ?> là dịch vụ rút gọn link giúp bạn chia sẻ gọn gàng và đo lường hiệu quả. Nghiêm cấm sử dụng cho mục đích vi phạm pháp luật.</p>
      </div>
      <div>
        <h4>Giải pháp</h4>
        <ul>
          <li><a href="/qr">QR Code</a></li>
          <li><a href="/user/bio">Bio Pages</a></li>
          <li><a href="/#deeplink">Deep Link</a></li>
          <li><a href="/pricing">Bảng giá</a></li>
        </ul>
      </div>
      <div>
        <h4>Hỗ trợ</h4>
        <ul>
          <li><a href="/developers">Developer API</a></li>
          <li><a href="/help">Trung tâm hỏi đáp</a></li>
          <li><a href="/contact">Liên hệ</a></li>
          <li><a href="/report">Báo cáo link</a></li>
        </ul>
      </div>
      <div>
        <h4>Pháp lý</h4>
        <ul>
          <li><a href="/page/gioi-thieu">Giới thiệu</a></li>
          <li><a href="/page/dieu-khoan-su-dung">Điều khoản sử dụng</a></li>
          <li><a href="/page/privacy">Chính sách bảo mật</a></li>
          <li><a href="/page/mien-tru-trach-nhiem">Miễn trừ trách nhiệm</a></li>
        </ul>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© <?= date('Y') ?> <?= e($siteName) ?>. Bảo lưu mọi quyền.</span>
      <span>Mẹo: thêm <code style="background:#26264a;color:#fff">+</code> vào cuối link rút gọn để xem trước đích đến.</span>
    </div>
  </div>
</footer>

<dialog id="qr-dialog">
  <div class="dlg">
    <h3>QR Code</h3>
    <canvas width="240" height="240"></canvas>
    <div class="u"></div>
    <div class="acts">
      <button type="button" class="btn btn-primary btn-sm" data-dl-png><?= icon('download') ?> PNG</button>
      <button type="button" class="btn btn-ghost btn-sm" data-dl-svg><?= icon('download') ?> SVG</button>
      <button type="button" class="btn btn-ghost btn-sm" data-close>Đóng</button>
    </div>
  </div>
</dialog>

<script>window.GL_ICON_COPY=<?= json_encode(icon('copy')) ?>;window.GL_ICON_QR=<?= json_encode(icon('qr')) ?>;</script>
<script src="<?= e(asset('js/qrcode.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
