<?php require __DIR__.'/inc.php';need_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$i=(int)($_POST['id']??0);
 if(isset($_POST['reply'])){$t=trim($_POST['text']??'');if($t==='')flash('Cần nhập nội dung phản hồi',false);else{$pdo->prepare("UPDATE tickets SET reply=?,replied_at=NOW(),status='answered' WHERE id=?")->execute([mb_substr($t,0,2000),$i]);flash('Đã gửi phản hồi cho phiếu '.ticket_code($i).'.');}}
 if(isset($_POST['closetk']))$pdo->prepare("UPDATE tickets SET status='closed' WHERE id=?")->execute([$i]);
 if(isset($_POST['deltk']))$pdo->prepare("DELETE FROM tickets WHERE id=?")->execute([$i]);
 if(isset($_POST['hiderv']))$pdo->prepare("UPDATE reviews SET status=IF(status='visible','hidden','visible') WHERE id=?")->execute([$i]);
 if(isset($_POST['delrv']))$pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([$i]);
 header('Location: ho-tro.php');exit;}
admin_head('Hỗ trợ & đánh giá');echo admin_menu().flash();
$no=(int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status='open'")->fetchColumn();
$rs=$pdo->query("SELECT COUNT(*) n,AVG(rating) a FROM reviews WHERE status='visible'")->fetch();
function btn($name,$id,$label,$danger=false){return '<form method="post" style="display:inline"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.$id.'"><button name="'.$name.'" class="btn o" style="padding:5px 10px'.($danger?';color:#b91c1c;border-color:#fca5a5':'').'"'.($danger?' onclick="return confirm(\'Xóa?\')"':'').'>'.$label.'</button></form> ';}?>
<div class="stats" style="margin-top:0;grid-template-columns:repeat(3,1fr)"><div class="stat"><b><?=$no?></b><span>Phiếu chờ phản hồi</span></div><div class="stat"><b><?=(int)$rs['n']?></b><span>Đánh giá đang hiển thị</span></div><div class="stat"><b><?=$rs['n']?number_format((float)$rs['a'],1):'–'?></b><span>Điểm trung bình</span></div></div>
<h2>Phiếu hỗ trợ</h2><p class="hint">Phiếu chờ phản hồi hiện lên đầu. Khách xem câu trả lời ở trang Trung tâm hỗ trợ bằng mã phiếu và số điện thoại.</p>
<?php $tks=$pdo->query("SELECT * FROM tickets ORDER BY FIELD(status,'open','answered','closed'),id DESC LIMIT 50")->fetchAll();
foreach($tks as $t){$cl=['open'=>'b-pending','answered'=>'b-confirmed','closed'=>'b-cancelled'][$t['status']];
 echo '<div class="card tk"><div class="tkh"><b>'.ticket_code($t['id']).'</b> · '.h($t['category']).' · '.h($t['name']).' ('.h($t['phone']).')<span class="bdg '.$cl.'">'.ticket_status($t['status']).'</span></div><div class="tks">'.h($t['subject']).'</div><p>'.nl2br(h($t['message'])).'</p><small>'.date('H:i d/m/Y',strtotime($t['created_at'])).($t['booking_id']?' · Đơn #'.(int)$t['booking_id']:'').'</small>';
 if($t['reply'])echo '<div class="rep"><b>Đã phản hồi</b><p>'.nl2br(h($t['reply'])).'</p></div>';
 echo '<form method="post" class="tkf"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.$t['id'].'"><textarea name="text" rows="2" placeholder="Nhập phản hồi cho khách..." style="width:100%;padding:8px;border:1px solid #cbd5e1;border-radius:10px"></textarea><button name="reply">'.($t['reply']?'Cập nhật phản hồi':'Gửi phản hồi').'</button></form>'
 .($t['status']!=='closed'?btn('closetk',$t['id'],'Đóng phiếu'):'').btn('deltk',$t['id'],'Xóa',true).'</div>';}
if(!$tks)echo '<div class="card">Chưa có phiếu hỗ trợ nào.</div>';?>
<h2>Đánh giá của khách</h2><p class="hint">Ẩn đánh giá để gỡ khỏi website mà vẫn giữ lại; xóa để bỏ hẳn. Điểm trung bình chỉ tính các đánh giá đang hiển thị.</p>
<div class="wrap"><table><tr><th>Ngày</th><th>Khách</th><th>Sân</th><th>Điểm</th><th>Nhận xét</th><th>Trạng thái</th><th></th></tr>
<?php foreach($pdo->query("SELECT r.*,u.name un,f.name fn FROM reviews r JOIN users u ON u.id=r.user_id JOIN fields f ON f.id=r.field_id ORDER BY r.id DESC LIMIT 100") as $r)echo '<tr><td>'.date('d/m/Y',strtotime($r['created_at'])).'</td><td>'.h($r['un']).'</td><td>'.h($r['fn']).'</td><td>'.stars($r['rating']).'</td><td>'.nl2br(h($r['comment'])).'</td><td>'.($r['status']==='visible'?'Hiển thị':'Đã ẩn').'</td><td>'.btn('hiderv',$r['id'],$r['status']==='visible'?'Ẩn':'Hiện').btn('delrv',$r['id'],'Xóa',true).'</td></tr>';?></table></div>
<?php admin_foot();
