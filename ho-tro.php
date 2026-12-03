<?php require 'config.php';
$cats=['Đặt sân & lịch','Hủy / đổi giờ','Giá & thanh toán','Tài khoản','Sự kiện & team building','Khác'];
$u=user();$msg='';$lookMsg='';$look=null;$old=['name'=>$u['name']??'','phone'=>'','category'=>'','subject'=>'','message'=>'','booking'=>0];
if($_SERVER['REQUEST_METHOD']!=='POST'){if(in_array($_GET['cd']??'',$cats,true))$old['category']=$_GET['cd'];if(!empty($_GET['td']))$old['subject']=mb_substr(trim((string)$_GET['td']),0,150);}
if($u){$p=$pdo->prepare("SELECT phone FROM users WHERE id=?");$p->execute([$u['id']]);$old['phone']=(string)$p->fetchColumn();}
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(isset($_POST['send'])){$old=['name'=>trim($_POST['name']??''),'phone'=>preg_replace('/[\s.\-]/','',(string)($_POST['phone']??'')),'category'=>$_POST['category']??'','subject'=>trim($_POST['subject']??''),'message'=>trim($_POST['message']??''),'booking'=>(int)($_POST['booking']??0)];
  if(($_SESSION['tk']??0)>time()-30)$msg='Bạn vừa gửi yêu cầu, vui lòng thử lại sau ít giây';
  elseif($old['name']===''||mb_strlen($old['name'])>100)$msg='Vui lòng nhập họ tên';
  elseif(!preg_match('/^0\d{9}$/',$old['phone']))$msg='Số điện thoại gồm 10 chữ số, bắt đầu bằng 0';
  elseif(!in_array($old['category'],$cats,true))$msg='Vui lòng chọn chủ đề cần hỗ trợ';
  elseif($old['subject']===''||mb_strlen($old['subject'])>150)$msg='Vui lòng nhập tiêu đề (tối đa 150 ký tự)';
  elseif(mb_strlen($old['message'])<10||mb_strlen($old['message'])>2000)$msg='Nội dung từ 10 đến 2000 ký tự';
  else{$bk=null;if($u&&$old['booking']){$c=$pdo->prepare("SELECT id FROM bookings WHERE id=? AND user_id=?");$c->execute([$old['booking'],$u['id']]);$bk=$c->fetchColumn()?:null;}
   $pdo->prepare("INSERT INTO tickets(user_id,name,phone,category,subject,message,booking_id) VALUES(?,?,?,?,?,?,?)")->execute([$u['id']??null,$old['name'],$old['phone'],$old['category'],$old['subject'],$old['message'],$bk]);
   $_SESSION['tk']=time();flash('Đã gửi yêu cầu! Mã phiếu của bạn: '.ticket_code($pdo->lastInsertId()).' – hãy lưu lại để tra cứu phản hồi.');header('Location: ho-tro.php#tra-cuu');exit;}}
 if(isset($_POST['lookup'])){$code=(int)preg_replace('/\D/','',(string)($_POST['code']??''));$ph=preg_replace('/[\s.\-]/','',(string)($_POST['phone']??''));
  $q=$pdo->prepare("SELECT * FROM tickets WHERE id=? AND phone=?");$q->execute([$code,$ph]);$look=$q->fetch();if(!$look)$lookMsg='Không tìm thấy phiếu. Hãy kiểm tra lại mã phiếu và số điện thoại đã dùng khi gửi.';}}
function ticket_card($t){$cl=['open'=>'b-pending','answered'=>'b-confirmed','closed'=>'b-cancelled'][$t['status']]??'';
 return '<div class="tk"><div class="tkh"><b>'.ticket_code($t['id']).'</b> · '.h($t['category']).'<span class="bdg '.$cl.'">'.ticket_status($t['status']).'</span></div><div class="tks">'.h($t['subject']).'</div><p>'.nl2br(h($t['message'])).'</p><small>Gửi lúc '.date('H:i d/m/Y',strtotime($t['created_at'])).'</small>'
 .($t['reply']?'<div class="rep"><b>Phản hồi từ '.h(SITE_NAME).'</b> <small>'.date('H:i d/m/Y',strtotime($t['replied_at'])).'</small><p>'.nl2br(h($t['reply'])).'</p></div>':'<div class="rep wait">Chúng tôi sẽ phản hồi sớm nhất trong giờ mở cửa ('.OPEN_HOUR.'h–'.CLOSE_HOUR.'h).</div>').'</div>';}
head('Trung tâm hỗ trợ',true);echo ph('Trung tâm hỗ trợ','Giải đáp nhanh, gửi yêu cầu cho nhân viên và tra cứu phản hồi ngay trên website.');?>
<section class="s"><div class="c"><h2>Bạn cần giúp về việc gì?</h2><p class="sub">Xem nhanh các hướng dẫn thường dùng trước khi gửi yêu cầu</p>
<div class="help"><a href="huong-dan.php"><b>Đặt sân</b><span>Các bước chọn sân, chọn giờ và gửi đơn.</span></a><a href="hoi-dap.php"><b>Hủy & đổi giờ</b><span>Đơn chờ xác nhận tự hủy được; đơn đã xác nhận cần liên hệ.</span></a><a href="bang-gia.php"><b>Giá & thanh toán</b><span>Giá giờ thường, giờ cao điểm và cách tính tiền.</span></a><a href="hoat-dong.php"><b>Sự kiện & team building</b><span>Tư vấn sân và lịch cho đội nhóm, doanh nghiệp.</span></a></div></div></section>
<section class="s alt-bg"><div class="c"><div class="contact">
 <div id="gui"><h2>Gửi yêu cầu hỗ trợ</h2><p class="sub">Nhân viên sẽ trả lời trong mục Tra cứu bên cạnh</p>
 <form method="post" class="card frm" style="margin:0"><input type="hidden" name="t" value="<?=csrf()?>"><?=flash()?><?php if($msg)echo '<div class="alert">'.h($msg).'</div>';?>
 <label>Họ và tên</label><input name="name" value="<?=h($old['name'])?>" required><label>Số điện thoại</label><input name="phone" type="tel" value="<?=h($old['phone'])?>" required>
 <label>Chủ đề</label><select name="category" required style="width:100%"><option value="">— Chọn chủ đề —</option><?php foreach($cats as $c)echo '<option'.($old['category']===$c?' selected':'').'>'.h($c).'</option>';?></select>
 <?php if($u){$bq=$pdo->prepare("SELECT b.id,b.play_date,b.start_hour,b.end_hour,f.name FROM bookings b JOIN fields f ON f.id=b.field_id WHERE b.user_id=? ORDER BY b.id DESC LIMIT 10");$bq->execute([$u['id']]);$bs=$bq->fetchAll();if($bs){?>
 <label>Đơn liên quan (nếu có)</label><select name="booking" style="width:100%"><option value="0">— Không chọn —</option><?php foreach($bs as $x)echo '<option value="'.$x['id'].'"'.((int)$old['booking']===(int)$x['id']?' selected':'').'>'.h($x['name']).' · '.date('d/m/Y',strtotime($x['play_date'])).' · '.$x['start_hour'].'h–'.$x['end_hour'].'h</option>';?></select><?php }}?>
 <label>Tiêu đề</label><input name="subject" value="<?=h($old['subject'])?>" maxlength="150" required><label>Nội dung</label><textarea name="message" required placeholder="Mô tả vấn đề bạn gặp hoặc điều bạn cần hỗ trợ..."><?=h($old['message'])?></textarea>
 <button class="full-btn" name="send">Gửi yêu cầu</button></form></div>
 <div id="tra-cuu"><h2>Tra cứu yêu cầu</h2><p class="sub">Nhập mã phiếu (ví dụ HT0001) và số điện thoại đã dùng khi gửi</p>
 <form method="post" class="card frm" style="margin:0 0 14px"><input type="hidden" name="t" value="<?=csrf()?>"><label>Mã phiếu</label><input name="code" placeholder="HT0001" required><label>Số điện thoại</label><input name="phone" type="tel" required><button class="full-btn" name="lookup">Tra cứu</button></form>
 <?php if($lookMsg)echo '<div class="alert">'.h($lookMsg).'</div>';if($look)echo ticket_card($look);
 if($u){$tq=$pdo->prepare("SELECT * FROM tickets WHERE user_id=? ORDER BY id DESC LIMIT 5");$tq->execute([$u['id']]);$mine=$tq->fetchAll();if($mine){echo '<h3>Yêu cầu của bạn</h3>';foreach($mine as $t)echo ticket_card($t);}}
 else echo '<p class="hint">Đăng nhập để xem tất cả yêu cầu của bạn mà không cần nhập mã.</p>';?></div></div></div></section>
<?php foot();
