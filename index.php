<?php require 'config.php'; head('Trang chủ',true);
$type=0;$q='';$slot=0;
$busy=[];foreach($pdo->query("SELECT field_id,start_hour,end_hour FROM bookings WHERE play_date=CURDATE() AND status<>'cancelled'") as $r)for($h=$r['start_hour'];$h<$r['end_hour'];$h++)$busy[$r['field_id']][$h]=1;
function has_free($fid,$busy,$from,$to){for($h=max($from,OPEN_HOUR,(int)date('G')+1);$h<min($to,CLOSE_HOUR);$h++)if(empty($busy[$fid][$h]))return true;return false;}
$nf=(int)$pdo->query("SELECT COUNT(*) FROM fields WHERE status='active'")->fetchColumn();
$nb=(int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='confirmed'")->fetchColumn();
$nu=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$minp=[];foreach($pdo->query("SELECT type,MIN(price_normal) p,COUNT(*) n FROM fields WHERE status='active' GROUP BY type") as $r)$minp[$r['type']]=$r;
$feat=$pdo->query("SELECT * FROM fields WHERE status='active' ORDER BY id LIMIT 6")->fetchAll();
$promos=$pdo->query("SELECT * FROM promos WHERE status='active' ORDER BY sort_order,id LIMIT 3")->fetchAll();
$news=$pdo->query("SELECT * FROM news WHERE status='published' ORDER BY id DESC LIMIT 3")->fetchAll();
$imgs=glob(__DIR__.'/assets/banner/*.{jpg,jpeg,png,webp}',GLOB_BRACE)?:[];sort($imgs);$n=$imgs?count($imgs):3;
$caps=[['Sân cỏ nhân tạo · Đèn chiếu sáng ban đêm','Tìm & đặt sân cỏ nhân tạo chỉ trong 30 giây','Xem lịch sân trống theo giờ, giá niêm yết minh bạch, xác nhận nhanh – không lo trùng lịch.','Tìm sân ngay','tim-san.php#san'],
 ['Giờ vàng buổi tối','Đèn sáng, cỏ êm – đá cùng anh em mỗi tối','Xem ngay khung giờ 17h–22h còn trống hôm nay và đặt trước để giữ sân.','Xem giờ vàng tối nay','tim-san.php?slot=3#san'],
 ['Mở cửa '.OPEN_HOUR.'h – '.CLOSE_HOUR.'h mỗi ngày','Sân 5, 7, 11 người ngay gần bạn','Xem vị trí sân trên bản đồ, tìm sân gần nhất và chỉ đường chỉ với một chạm.','Xem bản đồ sân','tim-san.php#san']];
?>
<section class="hero"><div class="slides">
<?php if($imgs)foreach($imgs as $im)echo '<div class="sl" style="background-image:url(assets/banner/'.h(basename($im)).')"></div>';
else foreach(['sc1','sc2','sc3'] as $k)echo '<div class="sl sc '.$k.'"></div>';?></div>
<button class="arw prev" type="button" aria-label="Trước">‹</button><button class="arw next" type="button" aria-label="Sau">›</button>
<div class="dots"><?php for($i=0;$i<$n;$i++)echo '<i'.($i?'':' class="on"').'></i>';?></div>
<div class="c hc"><div class="caps"><?php for($i=0;$i<$n;$i++){$k=$caps[$i%3];?>
 <div class="cap<?=$i?'':' on'?>"><small><?=h($k[0])?></small><h1><?=h($k[1])?></h1><p><?=h($k[2])?></p><a class="btn y" href="<?=h($k[4])?>"><?=h($k[3])?></a></div><?php }?></div>
 <?=search_form('',0,0)?>
 <div class="quick">Gợi ý: <a href="tim-san.php?type=5#san">Sân 5 người</a><a href="tim-san.php?type=7#san">Sân 7 người</a><a href="tim-san.php?slot=3#san">Giờ vàng tối nay</a></div>
</div>
<script>
(function(){const h=document.querySelector('.hero'),t=h.querySelector('.slides'),n=t.children.length,dots=[...h.querySelectorAll('.dots i')],caps=[...h.querySelectorAll('.cap')];let i=0,tm,x0=null;
function go(k){i=(k+n)%n;t.style.transform='translateX(-'+i*100+'%)';dots.forEach((d,j)=>d.classList.toggle('on',j===i));caps.forEach((c,j)=>c.classList.toggle('on',j===i));}
function auto(){clearInterval(tm);tm=setInterval(()=>go(i+1),5500);}
h.querySelector('.prev').onclick=()=>{go(i-1);auto()};h.querySelector('.next').onclick=()=>{go(i+1);auto()};
dots.forEach((d,j)=>d.onclick=()=>{go(j);auto()});
h.addEventListener('touchstart',e=>{x0=e.touches[0].clientX},{passive:true});
h.addEventListener('touchend',e=>{if(x0===null)return;const d=e.changedTouches[0].clientX-x0;if(Math.abs(d)>50){go(i+(d<0?1:-1));auto()}x0=null});
h.querySelector('.search').addEventListener('focusin',()=>clearInterval(tm));h.querySelector('.search').addEventListener('focusout',auto);auto();})();
</script></section>
<div class="c"><div class="stats">
 <div class="stat"><b><?=$nf?></b><span>Sân đang hoạt động</span></div><div class="stat"><b><?=$nb?></b><span>Lượt đặt đã xác nhận</span></div>
 <div class="stat"><b><?=$nu?></b><span>Khách hàng đăng ký</span></div><div class="stat"><b><?=OPEN_HOUR?>h–<?=CLOSE_HOUR?>h</b><span>Giờ mở cửa mỗi ngày</span></div></div></div>

<section class="s alt-bg"><div class="c"><h2>Chọn loại sân</h2><p class="sub">Cỏ nhân tạo cho đội hình 5, 7 và 11 người</p><p class="lead">Mỗi loại sân có kích thước và nhịp độ thi đấu khác nhau, và mỗi loại hiện có nhiều sân để bạn chọn theo mức giá, vị trí và tiện ích. Bấm vào một loại để xem danh sách sân kèm lịch trống và vị trí trên bản đồ vệ tinh.</p>
 <div class="cats"><?php foreach([5=>'Sân mini nhỏ gọn, nhịp độ nhanh – hợp nhóm bạn, họp lớp và tập thể dục nhóm',7=>'Phổ biến nhất cho đội phong trào, giải nội bộ và team building',11=>'Sân tiêu chuẩn cho trận đủ đội hình, giải cộng đồng và sự kiện ngoài trời'] as $t=>$d):?>
 <a class="cat" href="tim-san.php?type=<?=$t?>#san"><div class="em"><?=$t?>v<?=$t?></div><h3>Sân <?=$t?> người</h3><small><?=$d?></small><small><?=isset($minp[$t])?$minp[$t]['n'].' sân · từ '.money($minp[$t]['p']).'/giờ':'Sắp có'?></small></a><?php endforeach;?></div></div></section>

<section class="s"><div class="c"><h2>Sân nổi bật</h2><p class="sub">Một số sân đang hoạt động – <a href="tim-san.php#san" style="color:var(--g);font-weight:600">xem tất cả trên bản đồ →</a></p><div class="grid">
<?php foreach($feat as $f){$free=has_free($f['id'],$busy,OPEN_HOUR,CLOSE_HOUR);?>
 <div class="fc"><div class="img"><i>Sân <?=$f['type']?> người</i></div><div class="bd"><h3><?=h($f['name'])?></h3><?=rating_badge($f['id'])?><div class="d"><?=h($f['description'])?></div><?=use_chips($f['type'])?>
 <div class="<?=$free?'free':'full'?>"><?=$free?'Còn giờ trống hôm nay':'Hôm nay đã kín'?></div>
 <div class="price">Giá chỉ từ <b><?=money($f['price_normal'])?></b>/giờ<br><small>Từ <?=PEAK_FROM?>h: <?=money($f['price_peak'])?>/giờ</small></div>
 <a class="btn" href="dat-san.php?id=<?=$f['id']?>">Xem lịch & Đặt</a></div></div><?php }?></div></div></section>

<section class="s alt-bg"><div class="c"><h2>Hoạt động trên sân cỏ nhân tạo</h2><p class="sub">Không chỉ đá bóng: sân còn phù hợp team building, sự kiện và thể thao nhóm – <a href="hoat-dong.php" style="color:var(--g);font-weight:600">xem tất cả →</a></p><div class="acts"><?php foreach(array_slice(activities(),0,3,true) as $k=>$a)echo act_card($k,$a);?></div></div></section>
<?php if($promos):?><section class="s"><div class="c"><h2>Ưu đãi & quảng cáo</h2><p class="sub">Gợi ý khung giờ và dịch vụ dành cho bạn</p><div class="promos">
<?php foreach($promos as $i=>$p)echo '<a class="pm pm'.($i%3).'" href="'.h($p['link']).'"><span>'.h($p['tag']).'</span><h3>'.h($p['title']).'</h3><p>'.h($p['body']).'</p><b>Xem ngay →</b></a>';?></div></div></section><?php endif;?>
<?php if($news):?><section class="s alt-bg"><div class="c"><h2>Tin tức mới</h2><p class="sub">Thông báo, kinh nghiệm chơi bóng và hướng dẫn đặt sân – <a href="tin-tuc.php" style="color:var(--g);font-weight:600">xem tất cả →</a></p><div class="news">
<?php foreach($news as $x)echo news_card($x);?></div></div></section><?php endif;?>

<section class="s"><div class="c"><div class="pbs"><?=pb_banner('nike')?></div></div></section>
<?php $revs=$pdo->query("SELECT r.*,u.name un,f.name fn FROM reviews r JOIN users u ON u.id=r.user_id JOIN fields f ON f.id=r.field_id WHERE r.status='visible' AND r.rating>=4 AND r.comment<>'' ORDER BY r.created_at DESC LIMIT 3")->fetchAll();if($revs):?>
<section class="s alt-bg"><div class="c"><h2>Khách hàng nói gì</h2><p class="sub">Đánh giá thật từ những khách đã đặt và chơi tại sân – bấm vào từng đánh giá để xem chi tiết</p><div class="rvs">
<?php foreach($revs as $r)echo review_card($r);?></div></div></section><?php endif;?>
<section class="s"><div class="c"><h2>Dịch vụ tại <?=SITE_NAME?></h2><p class="sub">Không chỉ đặt sân – mọi thứ cho trận đấu ở cùng một nơi</p><?=sv_cards()?></div></section>
<section class="s"><div class="c"><h2>Vì sao chọn <?=SITE_NAME?></h2><p class="sub">Trải nghiệm đặt sân gọn gàng cho cả người chơi và chủ sân</p><div class="feat">
 <div class="ft"><i>01</i><h3>Mặt cỏ nhân tạo êm chân</h3><p>Sân cỏ nhân tạo được bảo dưỡng định kỳ, hạn chế chấn thương khi thi đấu.</p></div>
 <div class="ft"><i>02</i><h3>Đèn chiếu sáng ban đêm</h3><p>Hệ thống đèn cho phép thi đấu đến <?=CLOSE_HOUR?>h, phù hợp giờ vàng sau giờ làm.</p></div>
 <div class="ft"><i>03</i><h3>Lịch trống theo thời gian thực</h3><p>Xem từng khung giờ còn trống, không cần gọi điện hỏi từng sân.</p></div>
 <div class="ft"><i>04</i><h3>Giá niêm yết minh bạch</h3><p>Biết rõ giá giờ thường và giờ cao điểm, tổng tiền hiển thị trước khi đặt.</p></div></div></div></section>


<section class="s"><div class="c"><div class="cta"><div><span class="axb-tag">Quảng cáo</span><h2 style="margin:10px 0 0">Đưa thương hiệu của bạn đến người chơi Camp Nou</h2><p style="margin:6px 0 0;opacity:.85">Banner hai bên trang, thẻ ưu đãi, bài tin tức và trang đối tác riêng – tiếp cận đúng đội bóng đang tìm sân.</p></div><a class="btn y" href="quang-cao.php">Xem trang quảng cáo</a></div></div></section>
<section class="s"><div class="c"><?=pb_banner('adidas')?></div></section>
<?php foot();
