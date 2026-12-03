<?php require 'config.php';
$K=['drink'=>'Đồ uống','accessory'=>'Phụ kiện','equipment'=>'Dụng cụ mua & thuê'];
$kind=array_key_exists($_GET['kind']??'',$K)?$_GET['kind']:'drink';
if($_SERVER['REQUEST_METHOD']==='POST'){need_login();check_csrf();
 if(isset($_POST['cancel'])){cancel_order((int)$_POST['cancel'],user()['id']);flash('Đã hủy đơn và hoàn lại hàng vào kho.');}
 else{$l=parse_lines($_POST['q']??[],$_POST['m']??[]);
  if(!$l)flash('Bạn chưa chọn sản phẩm nào',false);
  else{[$ok,$msg]=create_order($l,user()['id'],(int)($_POST['booking']??0),'online',user()['name'],mb_substr(trim($_POST['note']??''),0,200));flash($msg.($ok?' Nhận và thanh toán tại quầy khi đến sân.':''),$ok);}}
 header('Location: cua-hang.php?kind='.$kind);exit;}
$disc=user()?member_discount(user()['id']):0;
$st=$pdo->prepare("SELECT * FROM items WHERE kind=? AND status='active' ORDER BY id");$st->execute([$kind]);
head('Cửa hàng tại sân',true);$GLOBALS['ph_img']=sv_img($kind==='equipment'?'dung-cu':'do-uong');echo ph('Cửa hàng tại sân','Đặt trước đồ uống, phụ kiện; mua hoặc thuê dụng cụ – nhận tại quầy khi đến sân.');?>
<section class="s"><div class="c"><?=flash()?>
<div class="subnav"><?php foreach($K as $k=>$t)echo '<a href="cua-hang.php?kind='.$k.'"'.($k===$kind?' class="on"':'').'>'.h($t).'</a>';?></div>
<?php if($disc)echo '<p class="ok">Bạn là hội viên: giảm '.$disc.'% cho đơn đặt trước.</p>';?>
<form method="post" data-cart data-disc="<?=$disc?>"><input type="hidden" name="t" value="<?=csrf()?>">
<div class="shop"><?php foreach($st as $r){$max=min(20,(int)$r['stock']);
 echo '<div class="it" data-price="'.(int)$r['price'].'" data-rent="'.(int)$r['rent_price'].'"><i>'.svg_ico($r['icon']).'</i><h3>'.h($r['name']).'</h3><p>'.h($r['note']).'</p><div class="pr">'
  .($r['price']!==null?'<b>'.money($r['price']).'</b> mua':'').($r['price']!==null&&$r['rent_price']!==null?' · ':'').($r['rent_price']!==null?'<b>'.money($r['rent_price']).'</b> thuê/lượt':'').'</div>';
 if($max<=0)echo '<span class="out">Hết hàng</span>';
 else{$id=(int)$r['id'];
  if($r['price']!==null&&$r['rent_price']!==null)echo '<select name="m['.$id.']"><option value="buy">Mua</option><option value="rent">Thuê</option></select>';
  elseif($r['price']===null)echo '<input type="hidden" name="m['.$id.']" value="rent">';
  echo '<div class="qty"><button type="button" data-d="-1">−</button><input type="number" name="q['.$id.']" min="0" max="'.$max.'" value="0"><button type="button" data-d="1">+</button></div><small>Còn '.(int)$r['stock'].'</small>';}
 echo '</div>';}?></div>
<div class="cart"><div class="ct"><span>Tạm tính</span><b id="ct">0đ</b><small id="cd"></small></div>
<?php if(user()){$bk=$pdo->prepare("SELECT b.id,b.play_date,b.start_hour,f.name FROM bookings b JOIN fields f ON f.id=b.field_id WHERE b.user_id=? AND b.status<>'cancelled' AND b.play_date>=CURDATE() ORDER BY b.play_date,b.start_hour LIMIT 10");$bk->execute([user()['id']]);$bk=$bk->fetchAll();
 if($bk){echo '<select name="booking"><option value="0">Nhận tại quầy (không gắn đơn sân)</option>';foreach($bk as $b)echo '<option value="'.$b['id'].'">Kèm đơn sân: '.h($b['name']).' · '.h($b['play_date']).' '.$b['start_hour'].'h</option>';echo '</select>';}}?>
<input name="note" maxlength="200" placeholder="Ghi chú (giờ nhận, cỡ giày...)"><?=user()?'<button>Đặt trước</button>':'<a class="btn" href="tai-khoan.php">Đăng nhập để đặt</a>'?></div></form>
<?php if(user()){$o=$pdo->prepare("SELECT o.*,GROUP_CONCAT(CONCAT(i.name,' ×',oi.qty,IF(oi.mode='rent',' (thuê)','')) SEPARATOR ', ') ls FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN items i ON i.id=oi.item_id WHERE o.user_id=? GROUP BY o.id ORDER BY o.id DESC LIMIT 8");$o->execute([user()['id']]);$o=$o->fetchAll();
 if($o){echo '<h2 style="margin-top:36px">Đơn dịch vụ của tôi</h2><div class="wrap"><table><tr><th>Mã</th><th>Sản phẩm</th><th>Tổng</th><th>Trạng thái</th><th></th></tr>';
  foreach($o as $r)echo '<tr><td>DV'.str_pad((string)$r['id'],4,'0',STR_PAD_LEFT).'</td><td>'.h($r['ls']).'</td><td>'.money($r['total']).'</td><td><span class="bdg b-'.($r['status']==='pending'?'pending':($r['status']==='cancelled'?'cancelled':'confirmed')).'">'.h(order_status_label($r['status'])).'</span></td><td>'.(in_array($r['status'],['pending','ready'],true)?'<form method="post"><input type="hidden" name="t" value="'.csrf().'"><button name="cancel" value="'.$r['id'].'">Hủy</button></form>':'').'</td></tr>';
  echo '</table></div>';}}?></div></section>
<?php foot();