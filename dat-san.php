<?php require 'config.php';
/* ===== Trang đặt sân (v11) =====
 * Bố cục 2 cột: bên trái chọn ngày + giờ, bên phải bảng tóm tắt đơn (dính khi cuộn).
 * Logic phía server giữ nguyên nguyên tắc cũ: kiểm tra đầu vào, khóa dòng sân, chống trùng giờ. */
const BOOK_DAYS=60;   // cho phép đặt trước tối đa 60 ngày
const STRIP_DAYS=14;  // số ngày hiện trong dải chọn nhanh

function booking_code($id){return 'DS'.str_pad((string)(int)$id,4,'0',STR_PAD_LEFT);}

$id=(int)($_GET['id']??$_POST['id']??0);
$q=$pdo->prepare("SELECT * FROM fields WHERE id=? AND status='active'");$q->execute([$id]);$f=$q->fetch();
if(!$f){http_response_code(404);exit('Không tìm thấy sân');}
$today=date('Y-m-d');$maxDate=date('Y-m-d',strtotime('+'.BOOK_DAYS.' days'));$nowH=(int)date('G');
$date=$_GET['date']??$today;if(!valid_date($date)||$date<$today||$date>$maxDate)$date=$today;
if(isset($_GET['login']))need_login(); // khách chưa đăng nhập bấm "Đăng nhập để đặt" -> quay lại đúng trang này sau khi đăng nhập
$msg='';

/* ---------- Xử lý đặt sân ---------- */
if($_SERVER['REQUEST_METHOD']==='POST'){need_login();check_csrf();
 $date=$_POST['date']??'';$s=(int)($_POST['start']??0);$e=(int)($_POST['end']??0);
 $minStart=($date===$today)?max(OPEN_HOUR,$nowH+1):OPEN_HOUR;
 if(!valid_date($date)||$date<$today||$date>$maxDate||$s<$minStart||$e>CLOSE_HOUR||$e<=$s||$e-$s>MAX_HOURS){
  $msg='<div class="alert">Thời gian không hợp lệ: mỗi lần đặt tối đa '.MAX_HOURS.' giờ liên tục, trong khung '.OPEN_HOUR.'h–'.CLOSE_HOUR.'h, không đặt giờ đã qua hoặc xa quá '.BOOK_DAYS.' ngày.</div>';
  if(!valid_date($date)||$date<$today||$date>$maxDate)$date=$today;
 }else try{
  $pdo->beginTransaction();
  // Khóa dòng sân để các đơn đặt cùng sân được xử lý tuần tự -> không trùng giờ.
  $pdo->prepare("SELECT id FROM fields WHERE id=? FOR UPDATE")->execute([$id]);
  $c=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE field_id=? AND play_date=? AND status<>'cancelled' AND start_hour<? AND end_hour>?");
  $c->execute([$id,$date,$e,$s]);
  if($c->fetchColumn()>0){$pdo->rollBack();$msg='<div class="alert">Rất tiếc, khung giờ bạn chọn vừa có người đặt. Vui lòng chọn khung giờ khác bên dưới.</div>';}
  else{$total=calc_total($f,$s,$e);
   $pdo->prepare("INSERT INTO bookings(user_id,field_id,play_date,start_hour,end_hour,total) VALUES(?,?,?,?,?,?)")->execute([user()['id'],$id,$date,$s,$e,$total]);
   $bid=(int)$pdo->lastInsertId();booking_log_add($pdo,$bid,null,'pending',['id'=>user()['id'],'name'=>user()['name'],'role'=>'customer'],'Khách đặt sân trên website');$pdo->commit();
   header('Location: dat-san.php?id='.$id.'&date='.$date.'&done='.$bid);exit;}
 }catch(Throwable $x){if($pdo->inTransaction())$pdo->rollBack();$msg='<div class="alert">Lỗi hệ thống, vui lòng thử lại.</div>';}
}

/* ---------- Đơn vừa đặt (hiện thẻ xác nhận) ---------- */
$done=null;
if(isset($_GET['done'])&&user()){$d=$pdo->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? AND field_id=?");$d->execute([(int)$_GET['done'],user()['id'],$id]);$done=$d->fetch()?:null;}

/* ---------- Dữ liệu lịch: dải 14 ngày + ngày đang xem ---------- */
$uid=(int)(user()['id']??0);
$stripFrom=($date<=date('Y-m-d',strtotime('+'.(STRIP_DAYS-1).' days')))?$today:$date;
$stripTo=date('Y-m-d',strtotime($stripFrom.' +'.(STRIP_DAYS-1).' days'));if($stripTo>$maxDate)$stripTo=$maxDate;
$bq=$pdo->prepare("SELECT play_date,start_hour,end_hour,user_id FROM bookings WHERE field_id=? AND play_date BETWEEN ? AND ? AND status<>'cancelled'");
$bq->execute([$id,$stripFrom,$stripTo]);$map=[];
foreach($bq as $r)for($h=(int)$r['start_hour'];$h<(int)$r['end_hour'];$h++)$map[$r['play_date']][$h]=((int)$r['user_id']===$uid&&$uid)?'mine':'busy';
function free_hours($d,$map,$today,$nowH){$n=0;for($h=OPEN_HOUR;$h<CLOSE_HOUR;$h++){if(isset($map[$d][$h]))continue;if($d===$today&&$h<=$nowH)continue;$n++;}return $n;}
$busy=$map[$date]??[];$pastTo=($date===$today)?$nowH:-1;$prices=[];$freeNow=0;
for($h=OPEN_HOUR;$h<CLOSE_HOUR;$h++){$prices[$h]=$h>=PEAK_FROM?(int)$f['price_peak']:(int)$f['price_normal'];if(!isset($busy[$h])&&$h>$pastTo)$freeNow++;}
$periods=[['Buổi sáng',OPEN_HOUR,min(11,CLOSE_HOUR)],['Trưa & chiều',11,min(PEAK_FROM,CLOSE_HOUR)],['Tối – giờ cao điểm',PEAK_FROM,CLOSE_HOUR]];
$hasGeo=$f['lat']!==null&&$f['lng']!==null;
$tbl=[5=>'nhỏ gọn, nhịp độ nhanh, dễ gom nhóm',7=>'cân bằng giữa vận động và chiến thuật',11=>'quy mô đủ đội hình, hợp trận lớn và sự kiện'];
$dateLabel=vn_dow($date,true).', '.date('d/m/Y',strtotime($date));

head($f['name']);
$rd=rating_data($id);
?>
<nav class="crumb2" aria-label="Điều hướng"><a href="index.php">Trang chủ</a> / <a href="tim-san.php#san">Tìm sân</a> / <span><?=h($f['name'])?></span></nav>
<div class="bkh">
 <div>
  <h1><?=h($f['name'])?> <span class="tpb">Sân <?=(int)$f['type']?> người</span></h1>
  <div class="bkm"><?php if($rd)echo stars($rd['a']).' <b>'.number_format($rd['a'],1).'</b> <small>('.$rd['n'].' đánh giá)</small>';else echo '<small>Chưa có đánh giá</small>';?><span class="dot">•</span><span><?=h($f['address']?:'Chưa cập nhật địa chỉ')?></span></div>
  <?=use_chips($f['type'])?>
 </div>
 <div class="bkp"><small>Giá thuê</small><b><?=money($f['price_normal'])?></b><span>/giờ · từ <?=PEAK_FROM?>h: <?=money($f['price_peak'])?></span></div>
</div>
<?=flash()?><?=$msg?>
<?php if($done):?>
<div class="done" role="status"><div class="dk">✓</div><div><h3>Đã gửi đơn đặt sân <?=booking_code($done['id'])?></h3>
 <p><b><?=h($f['name'])?></b> · <?=h(vn_dow($done['play_date'],true).', '.date('d/m/Y',strtotime($done['play_date'])))?> · <b><?=(int)$done['start_hour']?>h – <?=(int)$done['end_hour']?>h</b> · Tổng <b><?=money($done['total'])?></b></p>
 <p class="hint">Trạng thái: <span class="bdg b-<?=h($done['status'])?>"><?=h(status_label($done['status']))?></span> Chủ sân sẽ xác nhận sớm. Bạn theo dõi và có thể tự hủy đơn đang chờ trong mục Tài khoản.</p>
 <div class="ac"><a class="btn" href="tai-khoan.php">Xem đơn của tôi</a><a class="btn o" href="dat-san.php?id=<?=$id?>">Đặt thêm khung giờ</a></div></div></div>
<?php endif;?>

<div class="bk">
 <div class="bk-main">
  <!-- Bước 1: chọn ngày -->
  <section class="card stc"><div class="stp"><span class="n">1</span><div><h3>Chọn ngày</h3><p>Chọn nhanh trong <?=STRIP_DAYS?> ngày tới hoặc mở lịch để chọn ngày xa hơn (tối đa <?=BOOK_DAYS?> ngày).</p></div>
   <form method="get" class="dpick"><input type="hidden" name="id" value="<?=$id?>"><label class="sr" for="dd">Chọn ngày</label><input id="dd" type="date" name="date" value="<?=h($date)?>" min="<?=$today?>" max="<?=$maxDate?>" onchange="this.form.submit()"></form></div>
   <div class="dstrip" id="dstrip" role="list"><?php for($d=$stripFrom;$d<=$stripTo;$d=date('Y-m-d',strtotime($d.' +1 day'))){$fr=free_hours($d,$map,$today,$nowH);
     $cls='dc'.($d===$date?' on':'').($fr===0?' full':'');
     echo '<a role="listitem" class="'.$cls.'" href="dat-san.php?id='.$id.'&amp;date='.$d.'"'.($d===$date?' aria-current="date"':'').'><small>'.($d===$today?'Hôm nay':vn_dow($d)).'</small><b>'.date('j',strtotime($d)).'</b><em>Th'.date('n',strtotime($d)).'</em><span>'.($fr===0?'Kín':'Còn '.$fr.'h').'</span></a>';}?></div>
  </section>

  <!-- Bước 2: chọn giờ -->
  <section class="card stc"><div class="stp"><span class="n">2</span><div><h3>Chọn khung giờ <small class="dl"><?=h($dateLabel)?></small></h3><p>Bấm một ô để bắt đầu, bấm tiếp ô liền kề (hoặc ô xa hơn) để kéo dài. Tối đa <?=MAX_HOURS?> giờ liên tục.</p></div></div>
   <div class="legend2"><span><i class="lg-free"></i>Còn trống</span><span><i class="lg-peak"></i>Cao điểm (từ <?=PEAK_FROM?>h)</span><span><i class="lg-sel"></i>Đang chọn</span><?php if($uid)echo '<span><i class="lg-mine"></i>Bạn đã đặt</span>';?><span><i class="lg-busy"></i>Đã kín / đã qua</span></div>
   <?php if($freeNow===0):
     $next=null;for($d=date('Y-m-d',strtotime($date.' +1 day'));$d<=$stripTo;$d=date('Y-m-d',strtotime($d.' +1 day')))if(free_hours($d,$map,$today,$nowH)>0){$next=$d;break;}?>
   <div class="empty"><b>Ngày này đã hết giờ trống.</b><span><?php if($next)echo 'Ngày gần nhất còn giờ: <a href="dat-san.php?id='.$id.'&amp;date='.$next.'">'.h(vn_dow($next,true).', '.date('d/m',strtotime($next))).'</a>.';else echo 'Hãy thử chọn ngày khác.';?></span></div>
   <?php endif;?>
   <?php foreach($periods as [$pn,$p1,$p2]){if($p1>=$p2)continue;$pf=0;for($h=$p1;$h<$p2;$h++)if(!isset($busy[$h])&&$h>$pastTo)$pf++;?>
   <div class="pgrp"><div class="pgh"><b><?=h($pn)?></b><small><?=$p1?>h – <?=$p2?>h · <?=$pf?'còn '.$pf.' giờ':'hết giờ'?></small></div><div class="slots">
    <?php for($h=$p1;$h<$p2;$h++){$st=$busy[$h]??'';$past=$h<=$pastTo;$peak=$h>=PEAK_FROM;
      $cls='slot'.($peak?' peak':'').($st==='mine'?' is-mine':($st==='busy'?' is-busy':($past?' is-past':'')));
      $lab=$st==='mine'?'Của bạn':($st==='busy'?'Đã kín':($past?'Đã qua':number_format($prices[$h]/1000).'k'));
      $ok=!$st&&!$past;
      echo '<div class="'.$cls.'" '.($ok?'role="button" tabindex="0" aria-pressed="false" data-h="'.$h.'"':'aria-disabled="true"').' aria-label="'.$h.'h đến '.($h+1).'h, '.h($lab).'"><span class="t">'.$h.'h – '.($h+1).'h</span><small>'.h($lab).'</small></div>';}?>
   </div></div>
   <?php }?>
  </section>
 </div>

 <!-- Cột phải: tóm tắt đơn -->
 <aside class="bk-side" id="tom-tat"><div class="card sum">
  <h3>Tóm tắt đặt sân</h3>
  <div class="sf"><b><?=h($f['name'])?></b><span>Sân <?=(int)$f['type']?> người · <?=h($f['address']?:SITE_ADDR)?></span></div>
  <dl class="sl">
   <div><dt>Ngày</dt><dd><?=h($dateLabel)?></dd></div>
   <div><dt>Giờ chơi</dt><dd id="sTime" class="muted">Chưa chọn</dd></div>
   <div><dt>Thời lượng</dt><dd id="sDur" class="muted">—</dd></div>
  </dl>
  <div class="meter" aria-hidden="true"><i id="mt"></i></div>
  <p class="mnote" id="mnote" aria-live="polite">Chọn các ô giờ trống liền nhau ở bên trái.</p>
  <div class="brk" id="brk" hidden></div>
  <div class="tot"><span>Tổng tiền</span><b id="sTotal">0đ</b></div>
  <?php if(user()):?>
  <form method="post" id="bform"><input type="hidden" name="t" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$id?>"><input type="hidden" name="date" value="<?=h($date)?>"><input type="hidden" name="start" id="fS" value=""><input type="hidden" name="end" id="fE" value="">
   <button class="full-btn" id="bsub" disabled>Chọn giờ để đặt sân</button></form>
  <?php else:?>
  <a class="btn full-btn" href="dat-san.php?id=<?=$id?>&amp;date=<?=h($date)?>&amp;login=1">Đăng nhập để đặt sân</a>
  <p class="hint ctr">Bạn vẫn xem được lịch trống mà không cần đăng nhập.</p>
  <?php endif;?>
  <ul class="pol"><li>Đơn mới ở trạng thái <b>Chờ xác nhận</b> cho đến khi chủ sân duyệt.</li><li>Bạn tự hủy được đơn đang chờ trong mục <a href="tai-khoan.php">Tài khoản</a>.</li><li>Cần hỗ trợ? Gọi <a href="tel:<?=preg_replace('/\D/','',SITE_PHONE)?>"><?=h(SITE_PHONE)?></a>.</li></ul>
 </div></aside>
</div>

<!-- Thông tin sân + vị trí -->
<?php $fa=trim((string)$f['address']);$dirUrl=$hasGeo?'https://www.google.com/maps/dir/?api=1&destination='.(float)$f['lat'].','.(float)$f['lng']:'https://www.google.com/maps/search/?api=1&query='.rawurlencode($fa?:SITE_ADDR);?>
<section class="finfo" aria-label="Thông tin sân và vị trí">
 <div class="card fi-main"><h3>Thông tin sân</h3>
  <p class="lead"><?=h($f['description']?:'Sân cỏ nhân tạo '.$f['type'].' người, '.($tbl[(int)$f['type']]??'').'.')?></p>
  <ul class="fspec">
   <li><i><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M12 5v14"/><circle cx="12" cy="12" r="2.5"/></svg></i><div><small>Loại sân</small><b>Sân <?=(int)$f['type']?> người (<?=(int)$f['type']?>v<?=(int)$f['type']?>)</b><span><?=h($tbl[(int)$f['type']]??'')?></span></div></li>
   <li><i><svg viewBox="0 0 24 24"><path d="M20 12l-8 8-9-9V4h7z"/><circle cx="7.5" cy="7.5" r="1.2"/></svg></i><div><small>Giá thuê</small><b><?=money($f['price_normal'])?>/giờ</b><span>Trước <?=PEAK_FROM?>h · <?=money($f['price_peak'])?>/giờ từ <?=PEAK_FROM?>h</span></div></li>
   <li><i><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></i><div><small>Giờ hoạt động</small><b><?=OPEN_HOUR?>h – <?=CLOSE_HOUR?>h mỗi ngày</b><span>Đặt tối đa <?=MAX_HOURS?> giờ liên tục</span></div></li>
  </ul></div>
 <div class="card fi-map"><div class="fi-mapbox"><?php if($hasGeo):?><div id="mini"></div><?php else:?><div class="fi-nomap"><div><b>Chưa có tọa độ trên bản đồ</b><br>Bấm “Chỉ đường” để tìm theo địa chỉ.</div></div><?php endif;?></div>
  <div class="fi-body"><div class="fi-addr"><i><svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></i><div><small>Địa chỉ</small><b><?=h($fa?:'Chưa cập nhật địa chỉ')?></b></div></div>
   <div class="fi-act"><a class="btn" target="_blank" rel="noopener" href="<?=h($dirUrl)?>">Chỉ đường</a><?php if($fa!==''):?><button type="button" class="btn o" id="cpaddr" data-addr="<?=h($fa)?>">Sao chép địa chỉ</button><?php endif;?></div>
   <?php if($hasGeo):?><p class="fi-hint">Ảnh vệ tinh giúp nhận ra mặt sân, lối vào và bãi giữ xe. Kéo hoặc dùng nút +/− để xem rõ hơn.</p><?php endif;?></div></div>
</section>
<script>(function(){var b=document.getElementById('cpaddr');if(!b)return;b.addEventListener('click',function(){var t=b.getAttribute('data-addr'),ok=function(){var o=b.textContent;b.textContent='Đã sao chép ✓';setTimeout(function(){b.textContent=o},1800)};if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t).then(ok,function(){})}else{var a=document.createElement('textarea');a.value=t;document.body.appendChild(a);a.select();try{document.execCommand('copy');ok()}catch(e){}document.body.removeChild(a)}})})();</script>

<?php $rv=$pdo->prepare("SELECT r.rating,r.comment,r.created_at,r.field_id,u.name un FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.field_id=? AND r.status='visible' ORDER BY r.id DESC LIMIT 10");$rv->execute([$id]);$rvs=$rv->fetchAll();
$dist=[1=>0,2=>0,3=>0,4=>0,5=>0];foreach($pdo->query("SELECT rating,COUNT(*) n FROM reviews WHERE field_id=".(int)$id." AND status='visible' GROUP BY rating") as $x)$dist[(int)$x['rating']]=(int)$x['n'];?>
<div class="card" id="danh-gia"><h3 style="margin-top:0">Đánh giá của khách hàng</h3>
<?php if($rd):?><div class="rsum"><div class="big"><?=number_format($rd['a'],1)?></div><div><?=stars($rd['a'])?><br><small><?=$rd['n']?> đánh giá</small></div><div class="bars">
<?php for($i=5;$i>=1;$i--)echo '<div class="bar"><span>'.$i.' sao</span><i><b style="width:'.round($dist[$i]/$rd['n']*100).'%"></b></i><span>'.$dist[$i].'</span></div>';?></div></div>
<?php foreach($rvs as $x){$x['fn']=$f['name'];echo review_row($x);}?>
<?php else:?><p class="hint">Chưa có đánh giá cho sân này. Sau khi buổi chơi kết thúc, khách đã đặt sân (đơn đã xác nhận) có thể đánh giá trong mục <a href="tai-khoan.php" style="color:var(--g)">Tài khoản</a>.</p><?php endif;?></div>

<!-- Thanh tổng tiền cố định trên điện thoại -->
<div class="mbar" id="mbar"><div><small id="mbh">—</small><b id="mbt">0đ</b></div><a class="btn" href="#tom-tat">Xem &amp; đặt</a></div>

<script>
(function(){
const P=<?=json_encode($prices)?>,MAX=<?=MAX_HOURS?>,PEAK=<?=PEAK_FROM?>,PN=<?=(int)$f['price_normal']?>,PP=<?=(int)$f['price_peak']?>;
const $=id=>document.getElementById(id),slots=[...document.querySelectorAll('.slot[data-h]')],free={};slots.forEach(e=>free[+e.dataset.h]=e);
let a=null,b=null;const vnd=n=>n.toLocaleString('vi-VN')+'đ';
function note(t,warn){const n=$('mnote');n.textContent=t;n.classList.toggle('warn',!!warn)}
function allFree(x,y){for(let h=x;h<=y;h++)if(!free[h])return false;return true}
function pick(h){
 if(a===null){a=b=h}
 else if(h>=a&&h<=b){ if(a===b)a=b=null; else if(h===a)a++; else if(h===b)b--; else a=b=h; }
 else if(h>b){ if(h-a+1>MAX){a=b=h;note('Tối đa '+MAX+' giờ mỗi lần đặt – đã chọn lại từ ô bạn vừa bấm.',1);return draw(true)} if(allFree(b+1,h))b=h; else a=b=h; }
 else { if(b-h+1>MAX){a=b=h;note('Tối đa '+MAX+' giờ mỗi lần đặt – đã chọn lại từ ô bạn vừa bấm.',1);return draw(true)} if(allFree(h,a-1))a=h; else a=b=h; }
 draw();
}
function draw(keepNote){
 slots.forEach(e=>{const h=+e.dataset.h,on=a!==null&&h>=a&&h<=b;e.classList.toggle('is-sel',on);e.setAttribute('aria-pressed',on)});
 const n=a===null?0:b-a+1;let np=0,pp=0,t=0;
 if(n){for(let h=a;h<=b;h++){t+=P[h];h>=PEAK?pp++:np++}}
 $('mt').style.width=(n/MAX*100)+'%';
 const tm=$('sTime'),du=$('sDur'),br=$('brk');
 if(n){tm.textContent=a+'h – '+(b+1)+'h';du.textContent=n+' giờ';tm.classList.remove('muted');du.classList.remove('muted');
  let r='';if(np)r+='<div><span>'+np+' giờ thường × '+vnd(PN)+'</span><b>'+vnd(np*PN)+'</b></div>';if(pp)r+='<div><span>'+pp+' giờ cao điểm × '+vnd(PP)+'</span><b>'+vnd(pp*PP)+'</b></div>';br.innerHTML=r;br.hidden=false;
  if(!keepNote)note(n>=MAX?'Đã đạt tối đa '+MAX+' giờ. Bấm ô ở đầu/cuối khung để rút ngắn.':'Đã chọn '+n+'/'+MAX+' giờ. Có thể bấm thêm ô liền kề để kéo dài.');
 }else{tm.textContent='Chưa chọn';du.textContent='—';tm.classList.add('muted');du.classList.add('muted');br.hidden=true;br.innerHTML='';if(!keepNote)note('Chọn các ô giờ trống liền nhau ở bên trái.')}
 $('sTotal').textContent=vnd(t);
 const fs=$('fS');if(fs){fs.value=n?a:'';$('fE').value=n?b+1:'';const s=$('bsub');s.disabled=!n;s.textContent=n?'Xác nhận đặt sân · '+vnd(t):'Chọn giờ để đặt sân'}
 $('mbh').textContent=n?a+'h – '+(b+1)+'h · '+n+' giờ':'—';$('mbt').textContent=vnd(t);
 $('mbar').classList.toggle('show',!!n);document.body.classList.toggle('has-mbar',!!n);
}
slots.forEach(e=>{e.addEventListener('click',()=>pick(+e.dataset.h));e.addEventListener('keydown',k=>{if(k.key==='Enter'||k.key===' '){k.preventDefault();pick(+e.dataset.h)}})});
const bf=$('bform');if(bf)bf.addEventListener('submit',()=>{const s=$('bsub');setTimeout(()=>{s.disabled=true;s.textContent='Đang gửi đơn…'},0)});
const on=document.querySelector('#dstrip .dc.on');if(on&&on.scrollIntoView)on.scrollIntoView({inline:'center',block:'nearest'});
draw();
})();
</script>
<?php if($hasGeo):?><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="assets/bando.js"></script>
<script>if(typeof L!=='undefined'){const ll=[<?=(float)$f['lat']?>,<?=(float)$f['lng']?>],m=L.map('mini',{scrollWheelZoom:false}).setView(ll,17);addBaseLayers(m,true);
L.marker(ll,{icon:L.divIcon({className:'',html:'<div class="pin on"><?=h($f['name'])?></div>',iconSize:[0,0]})}).addTo(m);}else{document.getElementById('mini').innerHTML='<p class="hint" style="padding:12px">Không tải được bản đồ (cần Internet).</p>';}</script><?php endif;?>
<?php foot();
