<?php require 'config.php'; head('Hướng dẫn',true);
echo ph('Hướng dẫn đặt sân','Các bước đặt sân, theo dõi và hủy đơn trên '.SITE_NAME);?>
<section class="s"><div class="c"><h2>Đặt sân trong 3 bước</h2><p class="sub">Thao tác nhanh trên điện thoại hoặc máy tính</p><div class="steps">
 <div class="step"><div class="n">1</div><h3>Tìm sân & xem lịch</h3><p>Lọc theo loại sân, khung giờ hoặc tìm sân gần bạn trên bản đồ; xem giờ trống và giá từng khung.</p></div>
 <div class="step"><div class="n">2</div><h3>Chọn giờ & đặt</h3><p>Bấm vào các ô giờ trống, hệ thống tính tiền và giữ chỗ, không ai đặt trùng được.</p></div>
 <div class="step"><div class="n">3</div><h3>Chờ xác nhận</h3><p>Chủ sân xác nhận đơn; bạn theo dõi hoặc hủy đơn trong mục Tài khoản.</p></div></div></div></section>
<section class="s alt-bg"><div class="c"><h2>Chi tiết từng việc</h2><p class="sub">Những điều bạn thường làm trên website</p>
<details open><summary>Đăng ký và đăng nhập</summary><p>Vào mục Đăng nhập → tab Đăng ký, nhập họ tên, số điện thoại 10 số (bắt đầu bằng 0) và mật khẩu từ 6 ký tự. Sau đó đăng nhập bằng số điện thoại.</p></details>
<details><summary>Chọn giờ trên lịch sân</summary><p>Ở trang sân, chọn ngày rồi bấm vào các ô giờ trống liền nhau. Ô màu xám là giờ đã kín hoặc đã qua, ô vàng là giờ cao điểm. Tổng tiền hiện ngay bên dưới lưới giờ.</p></details>
<details><summary>Theo dõi và hủy đơn</summary><p>Vào Tài khoản để xem lịch sử đặt sân. Đơn ở trạng thái "Chờ xác nhận" có thể tự hủy; đơn đã xác nhận vui lòng <a href="lien-he.php" style="color:var(--g)">liên hệ chủ sân</a>.</p></details>
<details><summary>Tìm sân gần bạn</summary><p>Ở mục <a href="tim-san.php#san" style="color:var(--g)">Tìm sân</a>, bấm "Sân gần tôi" và cho phép trình duyệt truy cập vị trí. Danh sách sắp xếp theo khoảng cách và có nút chỉ đường qua Google Maps.</p></details></div></section>
<section class="s"><div class="c"><h2>Quy định khi đặt sân</h2><p class="sub">Những điều hệ thống áp dụng cho mọi đơn đặt</p><div class="feat">
<div class="ft"><i>6–23</i><h3>Khung giờ</h3><p>Sân mở cửa <?=OPEN_HOUR?>h–<?=CLOSE_HOUR?>h mỗi ngày; không đặt được giờ đã qua.</p></div>
<div class="ft"><i><?=MAX_HOURS?>h</i><h3>Thời lượng</h3><p>Mỗi lần đặt tối đa <?=MAX_HOURS?> giờ liên tục. Cần nhiều hơn, hãy đặt thêm hoặc liên hệ.</p></div>
<div class="ft"><i>✓</i><h3>Xác nhận đơn</h3><p>Đơn mới ở trạng thái Chờ xác nhận; chủ sân duyệt rồi mới có hiệu lực.</p></div>
<div class="ft"><i>✕</i><h3>Hủy đơn</h3><p>Tự hủy được đơn đang chờ xác nhận; đơn đã xác nhận cần liên hệ chủ sân.</p></div></div>
<p style="margin-top:18px;color:var(--mu)">Gợi ý khi chơi: mang giày đế đinh thấp (TF), đến sớm vài phút để khởi động. Tổ chức sự kiện nhiều người? Xem <a href="hoat-dong.php" style="color:var(--g);font-weight:600">Hoạt động & sự kiện</a>.</p></div></section>
<?php foot();
