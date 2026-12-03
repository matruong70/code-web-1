<?php require 'config.php';
$fs=$pdo->query("SELECT id,name,type,price_normal FROM fields WHERE status='active' ORDER BY type,id")->fetchAll();
$by=[5=>[],7=>[],11=>[]];foreach($fs as $f)$by[(int)$f['type']][]=$f;
$acts=activities();
$ico=['team-building'=>'users','concert'=>'music','tennis'=>'tennis','giai-dau'=>'trophy','the-duc'=>'pulse','tiec'=>'party'];
$size=[5=>['5v5','Nhỏ gọn, nhịp độ nhanh, dễ gom nhóm'],7=>['7v7','Cân bằng giữa vận động và chiến thuật'],11=>['11v11','Quy mô đủ đội hình, hợp trận lớn và sự kiện']];
$nAct=[];foreach([5,7,11] as $t){$nAct[$t]=0;foreach($acts as $a)if(in_array($t,$a[4],true))$nAct[$t]++;}
head('Hoạt động & sự kiện',true);
echo ph('Hoạt động & sự kiện','Sân cỏ nhân tạo cho team building, concert, tennis, giải đấu và nhiều hoạt động tập thể khác.','<div class="phb"><a class="btn y" href="lien-he.php">Nhận tư vấn sự kiện</a><a class="btn o2" href="tim-san.php#san">Xem sân trống</a></div>');?>

<section class="s"><div class="c">
 <div class="hv-head"><div><h2>Chọn hoạt động phù hợp</h2><p class="sub" style="margin:0">Lọc theo loại sân bạn dự định thuê; mỗi hoạt động có sân gợi ý và nút nhận tư vấn riêng.</p></div>
 <div class="hvf" role="group" aria-label="Lọc theo loại sân"><button type="button" class="chip on" data-f="all" aria-pressed="true">Tất cả <small><?=count($acts)?></small></button><?php foreach([5,7,11] as $t)echo '<button type="button" class="chip" data-f="'.$t.'" aria-pressed="false">Sân '.$t.' người <small>'.$nAct[$t].'</small></button>';?></div></div>
 <div class="hv-grid" id="hvg"><?php foreach($acts as $k=>$a){$types=implode(',',$a[4]);
  echo '<article class="hv" id="'.h($k).'" data-t="'.$types.'"><div class="hv-top"><span class="hv-ic">'.svg_ico($ico[$k]??'ball').'</span><span class="tag">'.h($a[1]).'</span></div><h3>'.h($a[0]).'</h3><p>'.h($a[2]).'</p><div class="hv-fit"><small>Sân phù hợp</small>';
  foreach($a[4] as $t)echo '<a href="tim-san.php?type='.$t.'#san">Sân '.$t.' người'.($by[$t]?' · '.count($by[$t]).' sân':'').'</a>';
  echo '</div><div class="hv-ac"><a class="btn" href="lien-he.php?hd='.h($k).'">Nhận tư vấn</a><a class="btn o" href="tim-san.php?type='.(int)$a[4][0].'#san">Xem sân</a></div></article>';}?></div>
</div></section>

<section class="s alt-bg"><div class="c"><h2>Chọn quy mô sân</h2><p class="sub">Mỗi loại sân gắn với những hoạt động phù hợp nhất về diện tích và số người tham gia</p>
<div class="sz-grid"><?php foreach([5,7,11] as $t){$n=count($by[$t]);$min=$n?min(array_column($by[$t],'price_normal')):0;
 echo '<div class="sz"><div class="sz-h"><span class="sz-b">'.$size[$t][0].'</span><div><h3>Sân '.$t.' người</h3><small>'.h($size[$t][1]).'</small></div></div><div class="sz-m"><b>'.$n.' sân</b>'.($n?'<span>từ '.money($min).'/giờ</span>':'<span>sắp có</span>').'</div><div class="sz-u">';
 foreach($acts as $k=>$a)if(in_array($t,$a[4],true))echo '<a href="#'.h($k).'">'.h($a[5]).'</a>';
 echo '</div><a class="btn" href="tim-san.php?type='.$t.'#san">Xem sân '.$t.' người</a></div>';}?></div></div></section>

<section class="s"><div class="c"><h2>Quy trình tổ chức sự kiện</h2><p class="sub">Đặt sân theo giờ làm trực tuyến; sự kiện nhiều người đi qua 4 bước dưới đây</p>
<ol class="tl"><li><b>Gửi yêu cầu</b><p>Chọn hoạt động, nêu số người và thời gian mong muốn qua mục Nhận tư vấn.</p></li><li><b>Khảo sát & báo giá</b><p>Chủ sân trao đổi nhu cầu, đề xuất sân phù hợp và báo giá theo giờ.</p></li><li><b>Chốt lịch</b><p>Thống nhất ngày giờ, sân và các hạng mục đi kèm như đèn, âm thanh, bố trí khu vực.</p></li><li><b>Tổ chức</b><p>Đến đúng giờ đã chốt; sân được chuẩn bị sẵn mặt cỏ và chiếu sáng.</p></li></ol></div></section>

<section class="s"><div class="c"><div class="cta"><div><h2 style="margin:0">Cần tư vấn sự kiện lớn?</h2><p style="margin:6px 0 0;opacity:.85">Nhắn Zalo hoặc gọi <?=h(SITE_PHONE)?> để trao đổi nhanh. Chỉ cần đặt sân theo giờ? Xem lịch trống và đặt trực tuyến ngay.</p></div>
<div class="phb"><a class="btn y" href="https://zalo.me/<?=h(SITE_ZALO)?>" target="_blank" rel="noopener">Nhắn Zalo</a><a class="btn o2" href="tel:<?=h(SITE_ZALO)?>">Gọi <?=h(SITE_PHONE)?></a><a class="btn o2" href="tim-san.php#san">Tìm sân trống</a></div></div></div></section>
<script>
(function(){var cs=document.querySelectorAll('.hvf .chip'),cards=document.querySelectorAll('#hvg .hv');
cs.forEach(function(c){c.addEventListener('click',function(){var f=c.dataset.f;cs.forEach(function(x){var on=x===c;x.classList.toggle('on',on);x.setAttribute('aria-pressed',on)});
cards.forEach(function(d){d.hidden=!(f==='all'||d.dataset.t.split(',').indexOf(f)>-1)})})});})();
</script>
<?php foot();
