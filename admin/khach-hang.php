<?php require __DIR__.'/inc.php';need_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$i=(int)($_POST['id']??0);
 if(isset($_POST['resetpw'])){$s=$pdo->prepare("SELECT name,phone FROM users WHERE id=? AND role='customer'");$s->execute([$i]);$u=$s->fetch();
  if($u){$al='abcdefghjkmnpqrstuvwxyz23456789';$pw='';for($k=0;$k<8;$k++)$pw.=$al[random_int(0,strlen($al)-1)];
   $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($pw,PASSWORD_DEFAULT),$i]);
   $pdo->prepare("DELETE FROM login_log WHERE scope='user' AND phone=?")->execute([$u['phone']]); // mở khóa luôn nếu khách đang bị tạm khóa
   flash('Mật khẩu tạm của '.$u['name'].' ('.$u['phone'].'): '.$pw.' — hãy gửi riêng cho khách qua điện thoại/Zalo và nhắc khách đổi mật khẩu trong mục Tài khoản. Mật khẩu này chỉ hiện một lần.');}}
 header('Location: khach-hang.php'.(!empty($_POST['q'])?'?q='.urlencode((string)$_POST['q']):''));exit;}
$q=trim((string)($_GET['q']??''));
$st=$pdo->prepare("SELECT u.*,(SELECT COUNT(*) FROM bookings b WHERE b.user_id=u.id) nb FROM users u WHERE u.role='customer' AND (?='' OR u.name LIKE ? OR u.phone LIKE ?) ORDER BY u.id DESC LIMIT 100");$st->execute([$q,"%$q%","%$q%"]);$rows=$st->fetchAll();
admin_head('Khách hàng');echo admin_menu().flash();?>
<h2>Khách hàng & mật khẩu</h2><p class="hint">Dùng khi khách quên mật khẩu (khách gửi yêu cầu ở Trung tâm hỗ trợ với chủ đề Tài khoản). Hệ thống tạo mật khẩu tạm, hiển thị một lần cho bạn gửi riêng cho khách; mật khẩu cũ không xem được vì được mã hóa một chiều.</p>
<form method="get" class="card" style="display:flex;gap:10px;flex-wrap:wrap"><input name="q" value="<?=h($q)?>" placeholder="Tìm theo tên hoặc số điện thoại" style="flex:1;min-width:220px"><button>Tìm</button></form>
<div class="wrap"><table><tr><th>Khách hàng</th><th>Số điện thoại</th><th>Ngày đăng ký</th><th>Số đơn</th><th></th></tr>
<?php foreach($rows as $r)echo '<tr><td><b>'.h($r['name']).'</b></td><td>'.h($r['phone']).'</td><td>'.date('d/m/Y',strtotime($r['created_at'])).'</td><td>'.(int)$r['nb'].'</td><td><form method="post" onsubmit="return confirm(\'Đặt lại mật khẩu cho khách này?\')"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.(int)$r['id'].'"><input type="hidden" name="q" value="'.h($q).'"><button name="resetpw" class="btn o" style="padding:5px 10px">Đặt lại mật khẩu</button></form></td></tr>';
if(!$rows)echo '<tr><td colspan="5">Không có khách hàng phù hợp.</td></tr>';?></table></div>
<?php admin_foot();
