<?php $me = current_user(); $site = cfg('site_name'); ?>
<section class="hero">
  <div class="container">
    <h1>Rút gọn link <em>miễn phí</em>,<br>đo lường từng lượt nhấp</h1>
    <p class="lead">Biến đường link dài thành link ngắn gọn dễ chia sẻ. Theo dõi quốc gia, thiết bị, nguồn truy cập và tạo QR Code chỉ trong vài giây.</p>

    <form id="shorten-form" class="shorten" action="/shorten" method="post" novalidate>
      <?= csrf_field() ?>
      <label class="sr" for="url">Dán link cần rút gọn</label>
      <input id="url" name="url" type="text" inputmode="url" autocomplete="off" placeholder="Dán đường link dài của bạn vào đây…" required>
      <button class="btn btn-primary" type="submit">Rút gọn link</button>
    </form>
    <p class="terms">Khi bấm “Rút gọn link”, bạn đồng ý với <a href="/page/dieu-khoan-su-dung">Điều khoản sử dụng</a>.
      <?php if ($me): ?>· <a href="/user/links/new">Tùy chọn nâng cao</a><?php endif; ?></p>

    <div id="shorten-error" class="alert alert-error err-box" role="alert" hidden></div>

    <div id="result" class="result" hidden>
      <div class="short">
        <a id="res-short" href="#" target="_blank" rel="noopener"></a>
        <span class="badge badge-ok">Đã rút gọn &amp; sao chép</span>
      </div>
      <div class="orig" id="res-orig"></div>
      <div class="actions">
        <button id="res-copy" type="button" class="btn btn-primary btn-sm" data-copy=""><?= icon('copy') ?> <span class="lbl">Sao chép</span></button>
        <button id="res-qr" type="button" class="btn btn-ghost btn-sm" data-qr=""><?= icon('qr') ?> QR Code</button>
        <a id="res-preview" class="btn btn-ghost btn-sm" href="#" target="_blank" rel="noopener"><?= icon('eye') ?> Xem trước</a>
        <a id="res-stats" class="btn btn-ghost btn-sm" href="#" hidden><?= icon('chart') ?> Xem thống kê</a>
      </div>
      <?php if (!$me): ?>
        <p id="res-hint" class="small muted" style="margin:14px 0 0"><a href="/user/register">Đăng ký tài khoản miễn phí</a> để xem thống kê lượt nhấp, đặt tên link tùy chỉnh, mật khẩu, ngày hết hạn và nhiều tính năng nâng cao khác.</p>
      <?php endif; ?>
    </div>

    <div id="recent" class="recent" hidden>
      <div style="display:flex;justify-content:space-between;align-items:center">
        <h3>Link gần đây trên thiết bị này</h3>
        <button id="recent-clear" type="button" class="linklike small muted" style="width:auto">Xóa lịch sử</button>
      </div>
      <div id="recent-list"></div>
    </div>

    <div class="stats-strip">
      <div class="stat"><b><?= fmt_num($stats['links']) ?></b><span>Link đã rút gọn</span></div>
      <div class="stat"><b><?= fmt_num($stats['clicks']) ?></b><span>Lượt truy cập</span></div>
      <div class="stat"><b><?= fmt_num($stats['users']) ?></b><span>Người dùng</span></div>
    </div>
  </div>
</section>

<section class="block">
  <div class="container">
    <div class="section-head">
      <h2>Không chỉ là một link ngắn</h2>
      <p>Mỗi link rút gọn là một điểm chạm để bạn hiểu khách hàng và tối ưu chiến dịch.</p>
    </div>
    <div class="grid grid-3">
      <div class="card feature"><div class="ico"><?= icon('chart') ?></div><h3>Thống kê chi tiết</h3><p>Lượt nhấp theo ngày, người truy cập duy nhất, quốc gia, thiết bị, hệ điều hành, trình duyệt và nguồn giới thiệu.</p></div>
      <div class="card feature"><div class="ico"><?= icon('lock') ?></div><h3>Kiểm soát truy cập</h3><p>Đặt mật khẩu, hẹn ngày hết hạn, giới hạn số lượt nhấp, tạm dừng hoặc xóa link bất cứ lúc nào.</p></div>
      <div class="card feature"><div class="ico"><?= icon('link') ?></div><h3>Tên link tùy chỉnh</h3><p>Chọn đuôi link dễ nhớ như <code><?= e(site_host()) ?>/khuyenmai</code> thay vì chuỗi ký tự ngẫu nhiên.</p></div>
      <div class="card feature"><div class="ico"><?= icon('shield') ?></div><h3>An toàn &amp; minh bạch</h3><p>Chặn tên miền độc hại, giới hạn lạm dụng, xem trước đích đến bằng cách thêm <code>+</code> vào cuối link.</p></div>
      <div class="card feature"><div class="ico"><?= icon('bolt') ?></div><h3>Chuyển hướng nhanh</h3><p>Hệ thống nhẹ, truy vấn tối ưu giúp người dùng đến đích gần như ngay lập tức.</p></div>
      <div class="card feature"><div class="ico"><?= icon('code') ?></div><h3>API cho nhà phát triển</h3><p>Tạo, sửa, xóa link và lấy thống kê bằng REST API với khóa riêng của tài khoản.</p></div>
    </div>
  </div>
</section>

<section class="block alt">
  <div class="container">
    <div class="section-head">
      <h2>Bộ công cụ cho chiến dịch của bạn</h2>
      <p>Từ QR Code đến trang liên kết cá nhân, tất cả dùng chung một hệ thống thống kê.</p>
    </div>
    <div class="grid grid-3">
      <div class="card solution"><div class="ico feature"><span class="ico"><?= icon('qr') ?></span></div><h3>QR Code</h3><p class="muted">Tạo QR tùy chỉnh màu sắc, tải PNG hoặc SVG. QR động trỏ vào link rút gọn nên theo dõi được số lần quét.</p><a class="btn btn-ghost btn-sm" href="/qr">Tạo QR Code</a></div>
      <div class="card solution"><div class="ico feature"><span class="ico"><?= icon('bio') ?></span></div><h3>Bio Pages</h3><p class="muted">Gom mọi liên kết của bạn vào một trang đẹp mắt để đặt trên Facebook, TikTok, Instagram. Mỗi nút đều có thống kê.</p><a class="btn btn-ghost btn-sm" href="/user/bio">Tạo Bio Page</a></div>
      <div class="card solution" id="deeplink"><div class="ico feature"><span class="ico"><?= icon('phone') ?></span></div><h3>Deep Link</h3><p class="muted">Một link, nhiều đích đến: người dùng iOS được đưa tới App Store, Android tới Google Play, máy tính tới trang web.</p><a class="btn btn-ghost btn-sm" href="/user/links/new">Tạo link thông minh</a></div>
    </div>
  </div>
</section>

<section class="block">
  <div class="container">
    <div class="section-head"><h2>Bắt đầu trong 3 bước</h2></div>
    <div class="grid grid-3 steps">
      <div class="step"><h3>Dán link</h3><p>Dán đường link dài vào ô phía trên, không cần đăng ký.</p></div>
      <div class="step"><h3>Rút gọn</h3><p>Nhận link ngắn và QR Code ngay lập tức, tự động sao chép.</p></div>
      <div class="step"><h3>Theo dõi</h3><p>Đăng ký miễn phí để xem lượt nhấp và hành vi người truy cập.</p></div>
    </div>
  </div>
</section>

<section class="block alt">
  <div class="container grid grid-2" style="align-items:center;gap:40px">
    <div>
      <h2>Tích hợp bằng vài dòng lệnh</h2>
      <p class="muted">Tự động hóa việc rút gọn link trong website, hệ thống CRM hay bot của bạn với REST API đơn giản.</p>
      <a class="btn btn-primary" href="/developers">Xem tài liệu API</a>
    </div>
    <pre class="code"><span class="c"># Tạo link rút gọn</span>
curl -X POST <?= e(base_url()) ?>/api/v1/links \
  -H "Authorization: Bearer API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"url":"https://example.com/bai-viet-dai","alias":"khuyenmai"}'</pre>
  </div>
</section>

<section class="block">
  <div class="narrow">
    <div class="section-head"><h2>Câu hỏi thường gặp</h2></div>
    <details class="faq"><summary>Dịch vụ có miễn phí không?</summary><p>Có. Bạn có thể rút gọn link không cần đăng ký. Tài khoản miễn phí mở khóa thống kê, tên tùy chỉnh, mật khẩu, QR động, Bio Page và API.</p></details>
    <details class="faq"><summary>Link rút gọn có hết hạn không?</summary><p>Mặc định link tồn tại vĩnh viễn. Bạn có thể tự đặt ngày hết hạn hoặc giới hạn số lượt nhấp cho từng link khi đăng nhập.</p></details>
    <details class="faq"><summary>Làm sao biết link rút gọn dẫn đến đâu?</summary><p>Thêm dấu <code>+</code> vào cuối link rút gọn (ví dụ <code><?= e(site_host()) ?>/abc123+</code>) để xem trang đích mà không bị chuyển hướng.</p></details>
    <details class="faq"><summary>Tôi phát hiện link lừa đảo, phải làm gì?</summary><p>Vui lòng <a href="/report">báo cáo link</a>. Quản trị viên sẽ kiểm tra và vô hiệu hóa hoặc chặn tên miền vi phạm.</p></details>
  </div>
</section>

<section class="block" style="padding-top:0">
  <div class="container">
    <div class="cta">
      <h2>Tăng hiệu quả cho chiến lược tiếp thị</h2>
      <p>Tạo tài khoản miễn phí và bắt đầu đo lường mọi liên kết của bạn ngay hôm nay.</p>
      <a class="btn btn-primary btn-lg" href="<?= $me ? '/user/dashboard' : '/user/register' ?>"><?= $me ? 'Vào trang quản lý' : 'Bắt đầu miễn phí' ?></a>
    </div>
  </div>
</section>
