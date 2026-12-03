<?php require 'config.php'; head('Giới thiệu',true);
echo ph('Giới thiệu','Camp Nou – hệ thống cho thuê sân cỏ nhân tạo tại Sơn Dương, Tuyên Quang: đặt sân theo giờ, tổ chức hoạt động và sự kiện.');
$ty=[];foreach($pdo->query("SELECT type,COUNT(*) n,MIN(price_normal) p FROM fields WHERE status='active' GROUP BY type") as $r)$ty[(int)$r['type']]=$r;
$d=[5=>'Nhịp độ nhanh, hợp nhóm bạn và giải mini',7=>'Cân bằng vận động và chiến thuật, hợp team building',11=>'Sân tiêu chuẩn cho trận lớn và sự kiện quy mô lớn'];?>
<section class="s"><div class="c"><h2>Về Camp Nou</h2><p class="sub">Một nơi để đá bóng, tập luyện và tổ chức hoạt động tập thể</p>
<div class="feat"><div class="ft"><i>01</i><h3>Cỏ nhân tạo êm chân</h3><p>Mặt sân được bảo dưỡng định kỳ, chơi được cả ngày lẫn đêm.</p></div>
<div class="ft"><i>02</i><h3>Chiếu sáng buổi tối</h3><p>Mở cửa đến <?=CLOSE_HOUR?>h, phù hợp giờ vàng sau giờ làm.</p></div>
<div class="ft"><i>03</i><h3>Đặt sân trực tuyến</h3><p>Xem giờ trống, giá minh bạch, tổng tiền hiện trước khi đặt.</p></div>
<div class="ft"><i>04</i><h3>Hoạt động & sự kiện</h3><p>Team building, concert, tennis, giải đấu – tư vấn riêng theo nhu cầu.</p></div></div></div></section>
<section class="s alt-bg"><div class="c"><h2>Các loại sân</h2><p class="sub">Chọn loại sân theo số người và mục đích sử dụng</p>
<div class="wrap"><table><tr><th>Loại sân</th><th>Đặc điểm</th><th>Số sân</th><th>Giá từ</th><th>Hoạt động phù hợp</th></tr>
<?php foreach([5,7,11] as $t)echo '<tr><td><b>Sân '.$t.' người</b></td><td>'.h($d[$t]).'</td><td>'.($ty[$t]['n']??0).'</td><td>'.(isset($ty[$t])?money($ty[$t]['p']).'/giờ':'—').'</td><td>'.(use_chips($t)?:'—').'</td></tr>';?></table></div></div></section>
<section class="s"><div class="c"><div class="cta"><div><h2 style="margin:0">Sẵn sàng ra sân?</h2><p style="margin:6px 0 0;opacity:.85">Xem lịch trống hôm nay và đặt sân trong vài phút.</p></div><a class="btn y" href="tim-san.php#san">Tìm sân trống</a></div></div></section>
<?php foot();
