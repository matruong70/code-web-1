<?php require 'config.php'; head('Hỏi đáp',true);
echo ph('Câu hỏi thường gặp','Những điều cần biết trước khi đặt sân.');?>
<section class="s"><div class="c" style="max-width:820px"><p class="lead">Dưới đây là những thắc mắc thường gặp về giá, giờ mở cửa, đặt – hủy sân, hoạt động sự kiện và tài khoản. Bấm vào từng câu để xem trả lời.</p><details><summary>Giá sân tính như thế nào?</summary><p>Giờ thường tính theo giá thường; từ <?=PEAK_FROM?>h tính giá cao điểm. Tổng tiền hiển thị trước khi bạn xác nhận.</p></details>
 <details><summary>Có bị đặt trùng giờ không?</summary><p>Không. Hệ thống kiểm tra và khóa lịch khi có đơn mới nên một khung giờ chỉ có một đơn.</p></details>
 <details><summary>Làm sao tìm sân gần tôi?</summary><p>Bấm "Sân gần tôi" ở mục Tìm sân, cho phép trình duyệt truy cập vị trí. Danh sách sẽ sắp xếp theo khoảng cách và có nút chỉ đường qua Google Maps.</p></details>
 <details><summary>Tôi có thể hủy đơn không?</summary><p>Bạn tự hủy được đơn đang ở trạng thái "Chờ xác nhận" trong mục Tài khoản. Đơn đã xác nhận vui lòng liên hệ chủ sân.</p></details>
 <details><summary>Mỗi lần đặt được tối đa bao lâu?</summary><p>Tối đa <?=MAX_HOURS?> giờ liên tục mỗi lần, trong khung <?=OPEN_HOUR?>h–<?=CLOSE_HOUR?>h.</p></details>
<details><summary>Tôi quên mật khẩu thì làm sao?</summary><p>Hiện chưa có chức năng tự đặt lại mật khẩu. Bạn vui lòng <a href="lien-he.php" style="color:var(--g)">liên hệ chủ sân</a> để được hỗ trợ.</p></details>
<details><summary>Có tổ chức team building, concert, tennis được không?</summary><p>Được, theo hình thức tư vấn riêng: sân 7 người phù hợp team building và tennis, sân 11 người phù hợp concert. Xem <a href="hoat-dong.php" style="color:var(--g)">Hoạt động</a> rồi gửi yêu cầu qua mục Liên hệ để được báo giá.</p></details>
<details><summary>Nên mang giày loại nào?</summary><p>Nên chọn giày đế nhiều đinh thấp (TF) cho cỏ nhân tạo để bám sân tốt và giảm áp lực lên khớp.</p></details>
<details><summary>Sân mở cửa lúc mấy giờ?</summary><p>Mỗi ngày từ <?=OPEN_HOUR?>h đến <?=CLOSE_HOUR?>h. Khung giờ vàng buổi tối bắt đầu từ <?=PEAK_FROM?>h.</p></details>
<p style="margin-top:24px;color:var(--mu)">Chưa tìm thấy câu trả lời? <a href="lien-he.php" style="color:var(--g);font-weight:600">Gửi câu hỏi cho chúng tôi →</a></p></div></section>
<?php foot();
