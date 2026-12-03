<?php require 'config.php'; head('Quảng cáo cùng '.SITE_NAME,true);
$nf=(int)$pdo->query("SELECT COUNT(*) FROM fields WHERE status='active'")->fetchColumn();
$nb=(int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed'")->fetchColumn();
$nu=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$tel=preg_replace('/\D/','',SITE_PHONE);
echo ph('Quảng cáo cùng '.SITE_NAME,'Tiếp cận người chơi bóng đá phong trào ngay lúc họ đang tìm và đặt sân.');?>
<section class="s"><div class="c"><h2>Vì sao quảng cáo tại <?=h(SITE_NAME)?></h2><p class="sub">Khách truy cập là đội bóng, người tổ chức sự kiện và doanh nghiệp đang cần sân – nhu cầu liên quan trực tiếp đến sản phẩm thể thao, đồ uống, dịch vụ và địa điểm.</p>
<div class="feat">
<div class="ft"><i><?=$nf?></i><h3>Sân đang hoạt động</h3><p>Hệ thống đang cho thuê sân 5, 7 và 11 người tại <?=h(SITE_ADDR)?>.</p></div>
<div class="ft"><i><?=$nb?></i><h3>Đơn đã xác nhận</h3><p>Lượt đặt sân thật, tập trung vào giờ tối và cuối tuần.</p></div>
<div class="ft"><i><?=$nu?></i><h3>Tài khoản khách</h3><p>Người chơi đã đăng ký, quay lại đặt sân thường xuyên.</p></div>
<div class="ft"><i>✓</i><h3>Đúng ngữ cảnh</h3><p>Quảng cáo xuất hiện cạnh lịch sân, bảng giá và tin tức thể thao.</p></div></div></div></section>
<section class="s" style="background:#f4f6fb"><div class="c"><h2>Vị trí quảng cáo</h2><p class="sub">Các vị trí đang có trên website; nội dung do chủ sân duyệt trước khi đăng.</p>
<div class="feat">
<div class="ft"><i>1</i><h3>Banner hai bên trang</h3><p>Hai cột banner (ảnh 400×500 px) hiện ở màn hình rộng, bấm vào mở trang liên hệ hoặc liên kết của bạn.</p></div>
<div class="ft"><i>2</i><h3>Thẻ ưu đãi trang chủ</h3><p>Ba thẻ nổi bật ngay dưới phần tìm sân: nhãn, tiêu đề, mô tả ngắn và nút liên kết.</p></div>
<div class="ft"><i>3</i><h3>Bài viết tài trợ</h3><p>Bài trong mục Tin tức giới thiệu sản phẩm, giải đấu hoặc chương trình của bạn.</p></div>
<div class="ft"><i>4</i><h3>Trang đối tác riêng</h3><p>Một trang giới thiệu thương hiệu đầy đủ, như trang <a href="adidas.php" style="color:var(--g)">sản phẩm adidas</a>.</p></div></div></div></section>
<section class="s"><div class="c"><h2>Quy trình hợp tác</h2><p class="sub">Giá và thời gian đăng được thống nhất trực tiếp theo vị trí và thời lượng.</p>
<ol class="tl"><li><b>Liên hệ</b><p>Gửi nhu cầu và vị trí mong muốn qua trang Liên hệ hoặc gọi hotline.</p></li><li><b>Báo giá</b><p>Chủ sân đề xuất vị trí phù hợp, thời gian đăng và chi phí.</p></li><li><b>Gửi nội dung</b><p>Bạn gửi hình ảnh, tiêu đề, mô tả và liên kết đích.</p></li><li><b>Đăng &amp; theo dõi</b><p>Quảng cáo lên trang trong thời gian đã chốt, có thể gỡ hoặc thay nội dung.</p></li></ol></div></section>
<section class="s"><div class="c"><div class="cta"><div><h2 style="margin:0">Muốn đặt quảng cáo?</h2><p style="margin:6px 0 0;opacity:.85">Gọi <?=h(SITE_PHONE)?> hoặc gửi thông tin qua trang Liên hệ.</p></div><div class="phb"><a class="btn y" href="lien-he.php">Gửi yêu cầu</a><a class="btn o2" href="tel:<?=$tel?>">Gọi <?=h(SITE_PHONE)?></a></div></div>
<p class="ax-legal" style="margin-top:14px">Số liệu trên được lấy trực tiếp từ hệ thống tại thời điểm xem trang.</p></div></section>
<?php foot();