<div class="page"><div class="container">
  <?php require __DIR__ . '/_nav.php'; ?>
  <?php if (!$rows): ?>
    <div class="card empty">Chưa có tin nhắn nào.</div>
  <?php else: foreach ($rows as $r): ?>
    <div class="card" style="margin-bottom:14px">
      <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:8px">
        <b><?= e($r['name']) ?> · <a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></b>
        <span class="muted small"><?= e(fmt_date($r['created_at'])) ?></span>
      </div>
      <div style="white-space:pre-wrap;word-break:break-word"><?= e($r['body']) ?></div>
    </div>
  <?php endforeach; endif; ?>
</div></div>
