<?php require 'config.php'; head('Dịch vụ',true);
$GLOBALS['ph_img']=sv_cover('tim-doi-thu');$GLOBALS['ph_ov']='linear-gradient(90deg,#0b1033eb 0%,#0b1033a6 45%,#0b103340 100%)';
echo ph('Dịch vụ tại '.SITE_NAME,'Đặt trước đồ uống, mua hoặc thuê dụng cụ, đăng ký hội viên và tìm đối thủ giao hữu.');?>
<section class="s"><div class="c"><?=sv_cards()?>
<div class="cta" style="margin-top:28px"><div><h2 style="margin:0">Chưa có sân?</h2><p style="margin:6px 0 0;opacity:.85">Chọn sân và khung giờ trống trước, rồi thêm dịch vụ vào đơn của bạn.</p></div><a class="btn y" href="tim-san.php#san">Tìm sân ngay</a></div></div></section>
<?php foot();