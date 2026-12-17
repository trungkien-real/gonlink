<?php
$tabs = [
    'index'    => ['/admin', 'Tổng quan'],
    'users'    => ['/admin/users', 'Người dùng'],
    'links'    => ['/admin/links', 'Link'],
    'reports'  => ['/admin/reports', 'Báo cáo'],
    'blocked'  => ['/admin/blocked', 'Tên miền bị chặn'],
    'messages' => ['/admin/messages', 'Tin nhắn'],
];
?>
<div class="page-head"><h1>Quản trị</h1></div>
<nav class="subnav" aria-label="Quản trị">
  <?php foreach ($tabs as $k => [$href, $label]): ?>
    <a href="<?= e($href) ?>" class="<?= ($nav ?? '') === $k ? 'on' : '' ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>
