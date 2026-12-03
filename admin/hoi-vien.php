<?php require __DIR__.'/inc.php';need_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$i=(int)($_POST['id']??0);
 if(isset($_POST['activate']))$pdo->prepare("UPDATE user_memberships m JOIN membership_plans p ON p.id=m.plan_id SET m.status='active',m.start_date=CURDATE(),m.end_date=DATE_ADD(CURDATE(),INTERVAL p.months MONTH) WHERE m.id=? AND m.status='pending'")->execute([$i]);
 if(isset($_POST['cancelm']))$pdo->prepare("UPDATE user_memberships SET status='cancelled' WHERE id=?")->execute([$i]);
 if(isset($_POST['addplan'])){$n=trim($_POST['name']);$p=(int)$_POST['price'];$mo=(int)$_POST['months'];$d=(int)$_POST['disc'];
  if($n===''||$p<=0||$mo<1||$d<0||$d>50)flash('Dữ liệu gói không hợp lệ (giảm tối đa 50%)',false);
  else $pdo->prepare("INSERT INTO membership_plans(name,price,months,discount_pct,perks) VALUES(?,?,?,?,?)")->execute([$n,$p,$mo,$d,mb_substr(trim($_POST['perks']),0,255)]);}
 if(isset($_POST['hideplan']))$pdo->prepare("UPDATE membership_plans SET status=IF(status='active','hidden','active') WHERE id=?")->execute([$i]);
 if(isset($_POST['delmatch'])){$pdo->prepare("DELETE FROM match_requests WHERE match_id=?")->execute([$i]);$pdo->prepare("DELETE FROM matches WHERE id=?")->execute([$i]);}
 header('Location: hoi-vien.php');exit;}
admin_head('Hội viên & tìm đối thủ');echo admin_menu().flash();?>
<h2>Đăng ký hội viên</h2><p class="hint">Sau khi nhận tiền, bấm Kích hoạt: gói có hiệu lực từ hôm nay đến hết thời hạn.</p>
<div class="wrap"><table><tr><th>Khách</th><th>Gói</th><th>Trạng thái</th><th>Hiệu lực</th><th></th></tr>
<?php foreach($pdo->query("SELECT m.*,u.name un,u.phone,p.name pn FROM user_memberships m JOIN users u ON u.id=m.user_id JOIN membership_plans p ON p.id=m.plan_id ORDER BY m.id DESC LIMIT 50") as $r)echo '<tr><td>'.h($r['un']).'<br>'.h($r['phone']).'</td><td>'.h($r['pn']).'</td><td>'.h(['pending'=>'Chờ kích hoạt','active'=>'Đang hiệu lực','cancelled'=>'Đã hủy'][$r['status']]).'</td><td>'.($r['start_date']?h($r['start_date']).' → '.h($r['end_date']):'–').'</td><td>'.($r['status']==='pending'?fbtn('activate',$r['id'],'Kích hoạt'):'').($r['status']!=='cancelled'?fbtn('cancelm',$r['id'],'Hủy'):'').'</td></tr>';?></table></div>
<h2>Gói hội viên</h2><div class="wrap"><table><tr><th>Gói</th><th>Giá</th><th>Thời hạn</th><th>Giảm</th><th>Trạng thái</th><th></th></tr>
<?php foreach($pdo->query("SELECT * FROM membership_plans ORDER BY price") as $r)echo '<tr><td>'.h($r['name']).'</td><td>'.money($r['price']).'</td><td>'.(int)$r['months'].' tháng</td><td>'.(int)$r['discount_pct'].'%</td><td>'.($r['status']==='active'?'Hiển thị':'Đã ẩn').'</td><td>'.fbtn('hideplan',$r['id'],$r['status']==='active'?'Ẩn':'Hiện').'</td></tr>';?></table></div>
<form method="post" class="card"><h3>Thêm gói</h3><input type="hidden" name="t" value="<?=csrf()?>"><input name="name" placeholder="Tên gói" required> <input name="price" type="number" min="1" placeholder="Giá" required> <input name="months" type="number" min="1" placeholder="Số tháng" required> <input name="disc" type="number" min="0" max="50" placeholder="% giảm" required><br><input name="perks" placeholder="Mô tả ngắn" size="50"><br><button name="addplan">Thêm</button></form>
<h2>Kèo tìm đối thủ</h2><p class="hint">Xóa các kèo vi phạm hoặc sai thông tin.</p>
<div class="wrap"><table><tr><th>Đội</th><th>Người đăng</th><th>Sân/giờ</th><th>Trạng thái</th><th></th></tr>
<?php foreach($pdo->query("SELECT m.*,u.name un,u.phone FROM matches m JOIN users u ON u.id=m.user_id ORDER BY m.id DESC LIMIT 40") as $r)echo '<tr><td>'.h($r['team']).'</td><td>'.h($r['un']).'<br>'.h($r['phone']).'</td><td>Sân '.(int)$r['type'].' · '.h($r['play_date']).' '.(int)$r['hour'].'h</td><td>'.($r['status']==='open'?'Đang mở':'Đã đóng').'</td><td>'.fbtn('delmatch',$r['id'],'Xóa','',true).'</td></tr>';?></table></div>
<?php admin_foot();