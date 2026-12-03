<?php require 'config.php';
$LV=['vui'=>'Giao lưu vui vẻ','kha'=>'Trình khá','manh'=>'Trình mạnh'];
if($_SERVER['REQUEST_METHOD']==='POST'){need_login();check_csrf();$u=user()['id'];$i=(int)($_POST['id']??0);
 if(isset($_POST['post'])){$tm=trim($_POST['team']??'');$ty=(int)($_POST['type']??0);$d=$_POST['date']??'';$hr=(int)($_POST['hour']??0);$lv=$_POST['level']??'vui';
  $n=$pdo->prepare("SELECT COUNT(*) FROM matches WHERE user_id=? AND status='open' AND play_date>=CURDATE()");$n->execute([$u]);
  if($tm===''||mb_strlen($tm)>80||!in_array($ty,[5,7,11],true)||!valid_date($d)||$d<date('Y-m-d')||$hr<OPEN_HOUR||$hr>=CLOSE_HOUR||!isset($LV[$lv]))flash('Thông tin kèo không hợp lệ',false);
  elseif($n->fetchColumn()>=5)flash('Bạn đang có tối đa 5 kèo mở',false);
  else{$pdo->prepare("INSERT INTO matches(user_id,team,type,play_date,hour,level,note) VALUES(?,?,?,?,?,?,?)")->execute([$u,$tm,$ty,$d,$hr,$lv,mb_substr(trim($_POST['note']??''),0,200)]);flash('Đã đăng kèo. Khi có đội nhận, thông tin liên hệ hiện ở mục "Kèo của tôi".');}}
 if(isset($_POST['join'])){$m=$pdo->prepare("SELECT user_id FROM matches WHERE id=? AND status='open' AND play_date>=CURDATE()");$m->execute([$i]);$o=$m->fetchColumn();
  if(!$o||(int)$o===$u)flash('Không thể nhận kèo này',false);
  else{$pdo->prepare("INSERT IGNORE INTO match_requests(match_id,user_id,message) VALUES(?,?,?)")->execute([$i,$u,mb_substr(trim($_POST['msg']??''),0,200)]);flash('Đã gửi lời nhận kèo. Đội đăng kèo sẽ liên hệ qua số điện thoại của bạn.');}}
 if(isset($_POST['close']))$pdo->prepare("UPDATE matches SET status='closed' WHERE id=? AND user_id=?")->execute([$i,$u]);
 if(isset($_POST['del'])){$c=$pdo->prepare("SELECT 1 FROM matches WHERE id=? AND user_id=?");$c->execute([$i,$u]);if($c->fetchColumn()){$pdo->prepare("DELETE FROM match_requests WHERE match_id=?")->execute([$i]);$pdo->prepare("DELETE FROM matches WHERE id=?")->execute([$i]);}}
 header('Location: tim-doi-thu.php');exit;}
$type=(int)($_GET['type']??0);
$q=$pdo->prepare("SELECT m.*,u.name un,(SELECT COUNT(*) FROM match_requests r WHERE r.match_id=m.id) nr FROM matches m JOIN users u ON u.id=m.user_id WHERE m.status='open' AND m.play_date>=CURDATE() AND (?=0 OR m.type=?) ORDER BY m.play_date,m.hour");$q->execute([$type,$type]);$ms=$q->fetchAll();
$sent=[];if(user()){$s=$pdo->prepare("SELECT match_id FROM match_requests WHERE user_id=?");$s->execute([user()['id']]);$sent=$s->fetchAll(PDO::FETCH_COLUMN);}
head('Tìm đối thủ',true);$GLOBALS['ph_img']=sv_cover('tim-doi-thu');$GLOBALS['ph_ov']='linear-gradient(90deg,#0b1033eb 0%,#0b1033a6 45%,#0b103340 100%)';echo ph('Tìm đối thủ','Đăng kèo giao hữu hoặc nhận kèo của đội khác – chốt đối rồi đặt sân.');?>
<section class="s"><div class="c"><?=flash()?>
<div class="subnav"><a href="tim-doi-thu.php"<?=$type?'':' class="on"'?>>Tất cả</a><?php foreach([5,7,11] as $t)echo '<a href="tim-doi-thu.php?type='.$t.'"'.($type===$t?' class="on"':'').'>Sân '.$t.' người</a>';?></div>
<div class="mt-grid"><?php foreach($ms as $m)echo '<div class="mt"><div class="mh"><b>'.h($m['team']).'</b><span class="bdg b-confirmed">Sân '.(int)$m['type'].'</span></div><p class="when">'.date('d/m/Y',strtotime($m['play_date'])).' · '.(int)$m['hour'].'h</p><p>'.h($LV[$m['level']]).($m['note']?' – '.h($m['note']):'').'</p><small>Đăng bởi '.h($m['un']).' · '.(int)$m['nr'].' đội đã nhận</small>'
 .(!user()?'<a class="btn" href="tai-khoan.php">Đăng nhập để nhận kèo</a>':((int)$m['user_id']===user()['id']?'<span class="out">Kèo của bạn</span>':(in_array($m['id'],$sent)?'<span class="out">Đã gửi lời nhận</span>':'<form method="post"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.$m['id'].'"><input name="msg" maxlength="200" placeholder="Lời nhắn (tùy chọn)"><button name="join">Nhận kèo</button></form>'))).'</div>';
 if(!$ms)echo '<div class="card">Chưa có kèo nào. Hãy là đội đăng kèo đầu tiên!</div>';?></div>
<?php if(user()):?>
<form method="post" class="card" style="margin-top:28px"><h3 style="margin-top:0">Đăng kèo tìm đối</h3><input type="hidden" name="t" value="<?=csrf()?>">
<div class="frow"><input name="team" placeholder="Tên đội" maxlength="80" required><select name="type"><?php foreach([5,7,11] as $t)echo "<option value=$t>Sân $t người</option>";?></select><input type="date" name="date" min="<?=date('Y-m-d')?>" required><select name="hour"><?php for($h=OPEN_HOUR;$h<CLOSE_HOUR;$h++)echo "<option value=$h>{$h}h</option>";?></select><select name="level"><?php foreach($LV as $k=>$v)echo '<option value="'.$k.'">'.h($v).'</option>';?></select></div>
<input name="note" maxlength="200" placeholder="Ghi chú (tuổi, số người, sân đã đặt...)" style="width:100%;margin:10px 0"><button name="post">Đăng kèo</button></form>
<?php $my=$pdo->prepare("SELECT * FROM matches WHERE user_id=? ORDER BY play_date DESC LIMIT 10");$my->execute([user()['id']]);$my=$my->fetchAll();
if($my){echo '<h2 style="margin-top:34px">Kèo của tôi</h2>';$rq=$pdo->prepare("SELECT r.message,u.name,u.phone FROM match_requests r JOIN users u ON u.id=r.user_id WHERE r.match_id=? ORDER BY r.id");
 foreach($my as $m){$rq->execute([$m['id']]);$rs=$rq->fetchAll();echo '<div class="card"><b>'.h($m['team']).'</b> · Sân '.(int)$m['type'].' · '.date('d/m/Y',strtotime($m['play_date'])).' '.(int)$m['hour'].'h · '.($m['status']==='open'?'<span class="bdg b-pending">Đang mở</span>':'<span class="bdg b-cancelled">Đã đóng</span>');
  foreach($rs as $r)echo '<p style="margin:8px 0 0">• <b>'.h($r['name']).'</b> – <a href="tel:'.h($r['phone']).'">'.h($r['phone']).'</a>'.($r['message']?' – '.h($r['message']):'').'</p>';
  if(!$rs)echo '<p class="hint">Chưa có đội nào nhận.</p>';
  echo '<form method="post" style="margin-top:10px"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.$m['id'].'">'.($m['status']==='open'?'<button name="close">Đã có đối</button> ':'').'<button name="del" class="btn o" onclick="return confirm(\'Xóa kèo này?\')">Xóa</button></form></div>';}}
endif;?></div></section>
<?php foot();