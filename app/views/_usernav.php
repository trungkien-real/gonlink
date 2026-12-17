<?php
$cur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$tabs = [
    ['/user/dashboard', 'Link của tôi', 'link'],
    ['/user/links/new', 'Tạo link mới', 'plus'],
    ['/user/bio', 'Bio Page', 'bio'],
    ['/qr', 'QR Code', 'qr'],
    ['/developers', 'API', 'code'],
    ['/user/settings', 'Cài đặt', 'user'],
];
?>
<nav class="subnav" aria-label="Khu vực thành viên">
  <?php foreach ($tabs as [$href, $label, $ic]): ?>
    <a href="<?= e($href) ?>" class="<?= $cur === $href || ($href === '/user/dashboard' && preg_match('#^/user/links/\d+#', $cur)) ? 'on' : '' ?>"><?= icon($ic) ?> <?= e($label) ?></a>
  <?php endforeach; ?>
</nav>
