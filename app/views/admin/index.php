<div class="page"><div class="container">
  <?php require __DIR__ . '/_nav.php'; ?>
  <div class="kpis">
    <div class="kpi"><span>Người dùng</span><b><?= fmt_num($totals['users']) ?></b></div>
    <div class="kpi"><span>Tổng số link</span><b><?= fmt_num($totals['links']) ?></b></div>
    <div class="kpi"><span>Tổng lượt nhấp</span><b><?= fmt_num($totals['clicks']) ?></b></div>
    <div class="kpi"><span>Lượt nhấp 7 ngày</span><b><?= fmt_num($totals['clicks7']) ?></b></div>
  </div>
  <div class="kpis">
    <div class="kpi"><span>Báo cáo đang chờ</span><b><a href="/admin/reports"><?= fmt_num($totals['reports']) ?></a></b></div>
    <div class="kpi"><span>Tên miền bị chặn</span><b><a href="/admin/blocked"><?= fmt_num($totals['blocked']) ?></a></b></div>
    <div class="kpi"><span>Tin nhắn liên hệ</span><b><a href="/admin/messages"><?= fmt_num($totals['messages']) ?></a></b></div>
  </div>
  <div class="grid grid-2" style="align-items:start">
    <div class="card">
      <h3>Người dùng mới</h3>
      <?php foreach ($recentUsers as $r): ?>
        <div style="display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid var(--line)">
          <span><b><?= e($r['name']) ?></b> <span class="muted small"><?= e($r['email']) ?></span></span>
          <span class="muted small"><?= e(time_ago($r['created_at'])) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="card">
      <h3>Link mới nhất</h3>
      <?php foreach ($recentLinks as $r): ?>
        <div style="display:flex;justify-content:space-between;gap:12px;padding:8px 0;border-bottom:1px solid var(--line)">
          <span style="min-width:0"><b>/<?= e($r['code']) ?></b> <span class="muted small" style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($r['target_url']) ?></span></span>
          <span class="muted small" style="white-space:nowrap"><?= fmt_num($r['clicks']) ?> lượt</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div></div>
