<?php $me = current_user(); ?>
<div class="page"><div class="container">
  <?php require __DIR__ . '/_nav.php'; ?>
  <div class="toolbar">
    <form method="get" action="/admin/users" role="search">
      <input type="search" name="q" value="<?= e($search) ?>" placeholder="Tìm theo email hoặc tên…">
      <button class="btn btn-ghost" type="submit"><?= icon('search') ?> Tìm</button>
    </form>
    <span class="muted" style="align-self:center"><?= fmt_num($total) ?> tài khoản</span>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Người dùng</th><th>Vai trò</th><th class="num">Link</th><th class="hide-sm">Đăng ký</th><th class="hide-sm">Đăng nhập gần nhất</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): $self = (int)$r['id'] === (int)$me['id']; ?>
        <tr>
          <td><b><?= e($r['name']) ?></b><br><span class="muted small"><?= e($r['email']) ?></span></td>
          <td><?= $r['role'] === 'admin' ? '<span class="badge badge-brand">Quản trị</span>' : '<span class="badge badge-mute">Thành viên</span>' ?>
              <?php if ((int)$r['is_banned']): ?> <span class="badge badge-warn">Đã khóa</span><?php endif; ?></td>
          <td class="num"><?= fmt_num($r['link_count']) ?></td>
          <td class="hide-sm muted"><?= e(fmt_date($r['created_at'])) ?></td>
          <td class="hide-sm muted"><?= e(time_ago($r['last_login'])) ?></td>
          <td>
            <?php if (!$self): ?>
            <div class="acts">
              <?php foreach ([
                  (int)$r['is_banned'] ? ['unban', 'Mở khóa', 'btn-ghost', ''] : ['ban', 'Khóa', 'btn-ghost', 'Khóa tài khoản này?'],
                  $r['role'] === 'admin' ? ['demote', 'Gỡ quyền', 'btn-ghost', 'Gỡ quyền quản trị?'] : ['promote', 'Cấp quyền', 'btn-ghost', 'Cấp quyền quản trị cho tài khoản này?'],
                  ['delete', 'Xóa', 'btn-danger', 'Xóa tài khoản và toàn bộ link của họ? Không thể hoàn tác.'],
              ] as [$act, $label, $cls, $conf]): ?>
                <form class="inline-form" method="post" action="/admin/users/<?= (int)$r['id'] ?>/<?= $act ?>" <?= $conf ? 'data-confirm="' . e($conf) . '"' : '' ?>><?= csrf_field() ?>
                  <button class="btn btn-sm <?= $cls ?>" type="submit"><?= $label ?></button></form>
              <?php endforeach; ?>
            </div>
            <?php else: ?><span class="muted small">(bạn)</span><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pager($page, $pages) ?>
</div></div>
