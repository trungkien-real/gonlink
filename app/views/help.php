<?php
$faqs = [
    ['Rút gọn link là gì?', 'Là việc chuyển một đường link dài thành địa chỉ ngắn hơn nhưng vẫn dẫn đến cùng một trang đích. Link ngắn dễ chia sẻ trên tin nhắn, mạng xã hội, in ấn hay QR Code.'],
    ['Tôi có cần đăng ký để rút gọn link không?', 'Không. Bạn có thể rút gọn ngay trên trang chủ. Tuy nhiên chỉ tài khoản đăng ký mới xem được thống kê và dùng các tùy chọn nâng cao.'],
    ['Làm sao đặt tên link theo ý mình?', 'Đăng nhập, vào “Tạo link mới” và nhập “Tên tùy chỉnh” (3–40 ký tự gồm chữ thường, số, gạch ngang hoặc gạch dưới). Tên chưa ai sử dụng mới được chấp nhận.'],
    ['Thống kê gồm những gì?', 'Tổng lượt nhấp, người truy cập duy nhất, lượt nhấp theo ngày, quốc gia, loại thiết bị, hệ điều hành, trình duyệt và nguồn giới thiệu. Lượt truy cập của bot/trình thu thập không được tính.'],
    ['Thống kê quốc gia hiển thị “Không xác định”?', 'Quốc gia được lấy từ header của CDN/proxy (ví dụ Cloudflare gửi CF-IPCountry). Nếu website không chạy sau dịch vụ như vậy, quản trị viên cần tích hợp thêm cơ sở dữ liệu GeoIP.'],
    ['Đặt mật khẩu cho link như thế nào?', 'Trong form tạo hoặc chỉnh sửa link, mở “Tùy chọn nâng cao” và nhập mật khẩu (từ 4 ký tự). Người truy cập phải nhập đúng mật khẩu mới được chuyển hướng.'],
    ['Deep Link hoạt động ra sao?', 'Bạn khai báo link riêng cho iOS và Android. Khi người dùng mở link rút gọn trên thiết bị tương ứng, họ sẽ được đưa tới đích đó; các thiết bị khác đến link chính.'],
    ['QR động khác QR tĩnh thế nào?', 'QR tĩnh chứa trực tiếp nội dung và không đổi. QR động chứa link rút gọn nên bạn có thể thống kê lượt quét và đổi đích đến mà không cần in lại mã.'],
    ['Làm sao xem link rút gọn dẫn đến đâu mà không bị chuyển hướng?', 'Thêm dấu + vào cuối link rút gọn để mở trang xem trước.'],
    ['Báo cáo link lừa đảo/vi phạm ở đâu?', 'Tại trang <a href="/report">Báo cáo link</a>. Chúng tôi sẽ xem xét và xử lý nhanh nhất có thể.'],
];
?>
<div class="page">
  <div class="narrow">
    <div class="section-head" style="margin-bottom:28px">
      <h1 style="font-size:2.2rem">Trung tâm hỏi đáp</h1>
      <p>Hầu hết câu trả lời bạn cần đều ở đây. Không thấy? <a href="/contact">Liên hệ chúng tôi</a>.</p>
    </div>
    <?php foreach ($faqs as [$qq, $aa]): ?>
      <details class="faq"><summary><?= e($qq) ?></summary><p><?= $aa /* nội dung tĩnh */ ?></p></details>
    <?php endforeach; ?>
  </div>
</div>
