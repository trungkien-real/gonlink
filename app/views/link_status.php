<?php
$m = [
    'notfound' => ['bad',  '?', 'Link không tồn tại', 'Link này không tồn tại hoặc đã bị xóa. Hãy kiểm tra lại đường link bạn nhận được.'],
    'off'      => ['warn', '⏸', 'Link đang tạm dừng', 'Chủ sở hữu đã tạm dừng hoặc quản trị viên đã vô hiệu hóa link này.'],
    'expired'  => ['warn', '⏳', 'Link đã hết hạn', 'Link này đã quá thời gian hiệu lực mà chủ sở hữu thiết lập.'],
    'limit'    => ['warn', '🚫', 'Link đã hết lượt truy cập', 'Link này đã đạt số lượt nhấp tối đa mà chủ sở hữu cho phép.'],
    'blocked'  => ['bad',  '!', 'Link bị chặn', 'Địa chỉ đích của link này đã bị chặn vì vi phạm chính sách sử dụng, nên chúng tôi không chuyển hướng.'],
];
[$cls, $ico, $head, $text] = $m[$kind] ?? $m['notfound'];
?>
<div class="status-box">
  <div class="big <?= e($cls) ?>"><?= e($ico) ?></div>
  <h1 style="font-size:1.6rem"><?= e($head) ?></h1>
  <p class="muted"><?= e($text) ?></p>
  <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
    <a class="btn btn-primary" href="/">Rút gọn link của bạn</a>
    <?php if ($link): ?><a class="btn btn-ghost" href="/report?code=<?= e(urlencode($link['code'])) ?>"><?= icon('flag') ?> Báo cáo link</a><?php endif; ?>
  </div>
</div>
