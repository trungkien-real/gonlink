<?php
$me = current_user();
$key = $me ? $me['api_key'] : 'YOUR_API_KEY';
$base = base_url() . '/api/v1';
?>
<div class="page">
  <div class="narrow" style="width:min(860px,100% - 32px)">
    <h1 style="font-size:2.2rem">Tài liệu API</h1>
    <p class="muted">REST API trả về JSON. Mọi request cần khóa API của tài khoản.</p>

    <div class="card" style="margin-bottom:24px">
      <h3>Xác thực</h3>
      <p>Gửi khóa API trong header <code>Authorization: Bearer &lt;API_KEY&gt;</code> (hoặc <code>X-API-Key</code>).</p>
      <?php if ($me): ?>
        <p style="margin-bottom:8px"><b>Khóa API của bạn:</b></p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
          <code style="padding:8px 12px;word-break:break-all"><?= e($me['api_key']) ?></code>
          <button type="button" class="btn btn-ghost btn-sm" data-copy="<?= e($me['api_key']) ?>"><?= icon('copy') ?> <span class="lbl">Sao chép</span></button>
        </div>
        <p class="small muted" style="margin:10px 0 0">Giữ bí mật khóa này. Bạn có thể tạo khóa mới trong <a href="/user/settings">Cài đặt</a>.</p>
      <?php else: ?>
        <p class="muted" style="margin:0"><a href="/user/login">Đăng nhập</a> để xem khóa API của bạn.</p>
      <?php endif; ?>
    </div>

    <h2>Tạo link</h2>
    <p><code>POST <?= e($base) ?>/links</code></p>
    <pre class="code">curl -X POST <?= e($base) ?>/links \
  -H "Authorization: Bearer <?= e($key) ?>" \
  -H "Content-Type: application/json" \
  -d '{
    "url": "https://example.com/trang-dich-rat-dai",
    "alias": "khuyenmai",
    "title": "Chiến dịch tháng 12",
    "password": "matkhau",
    "expires_at": "2027-01-31 23:59:00",
    "max_clicks": 1000,
    "ios_url": "https://apps.apple.com/app/id000000000",
    "android_url": "https://play.google.com/store/apps/details?id=com.example"
  }'</pre>
    <p class="muted small">Chỉ <code>url</code> là bắt buộc. Các trường còn lại tùy chọn.</p>
    <pre class="code"><span class="c">// 201 Created</span>
{
  "ok": true,
  "data": {
    "code": "khuyenmai",
    "short_url": "<?= e(base_url()) ?>/khuyenmai",
    "url": "https://example.com/trang-dich-rat-dai",
    "title": "Chiến dịch tháng 12",
    "clicks": 0,
    "has_password": true,
    "expires_at": "2027-01-31 23:59:00",
    "max_clicks": 1000,
    "is_active": true,
    "created_at": "2026-12-15 18:40:00"
  }
}</pre>

    <h2>Các endpoint khác</h2>
    <div class="table-wrap" style="margin-bottom:24px">
      <table class="table">
        <thead><tr><th>Method</th><th>Đường dẫn</th><th>Mô tả</th></tr></thead>
        <tbody>
          <tr><td><code>GET</code></td><td><code>/me</code></td><td>Thông tin tài khoản, tổng link và lượt nhấp</td></tr>
          <tr><td><code>GET</code></td><td><code>/links?page=1&amp;per_page=20</code></td><td>Danh sách link (tối đa 100/trang)</td></tr>
          <tr><td><code>GET</code></td><td><code>/links/{code}</code></td><td>Chi tiết một link</td></tr>
          <tr><td><code>PUT</code>/<code>PATCH</code></td><td><code>/links/{code}</code></td><td>Cập nhật link (chỉ gửi các trường cần đổi; <code>is_active</code> để bật/tắt)</td></tr>
          <tr><td><code>DELETE</code></td><td><code>/links/{code}</code></td><td>Xóa link và dữ liệu thống kê</td></tr>
          <tr><td><code>GET</code></td><td><code>/links/{code}/stats?days=30</code></td><td>Thống kê: tổng, duy nhất, theo ngày, quốc gia, thiết bị, OS, trình duyệt, nguồn</td></tr>
        </tbody>
      </table>
    </div>

    <h2>Mã lỗi</h2>
    <p class="muted">Lỗi trả về dạng <code>{"ok": false, "error": "..."}</code> kèm mã HTTP: <code>401</code> khóa API sai/thiếu, <code>404</code> không tìm thấy, <code>409</code> tên tùy chỉnh đã tồn tại, <code>422</code> dữ liệu không hợp lệ, <code>429</code> vượt giới hạn tần suất.</p>
  </div>
</div>
