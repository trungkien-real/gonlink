<section class="block">
  <div class="container">
    <div class="section-head">
      <h1 style="font-size:2.4rem">Bảng giá đơn giản</h1>
      <p>Bắt đầu miễn phí, nâng cấp khi bạn cần thêm.</p>
    </div>
    <div class="grid grid-3">
      <?php foreach ($plans as $p): ?>
        <div class="card plan <?= !empty($p['featured']) ? 'featured' : '' ?>">
          <h3><?= e($p['name']) ?> <?php if (!empty($p['featured'])): ?><span class="badge badge-brand">Phổ biến</span><?php endif; ?></h3>
          <div class="price"><?= e($p['price']) ?> <small><?= e($p['note']) ?></small></div>
          <ul>
            <?php foreach ($p['features'] as $f): ?>
              <li><?= icon('check') ?> <span><?= e($f) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn <?= !empty($p['featured']) ? 'btn-primary' : 'btn-ghost' ?>" href="<?= e($p['url']) ?>"><?= e($p['cta']) ?></a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
