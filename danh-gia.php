<?php require 'config.php';need_login();
$bid=(int)($_GET['booking']??$_POST['booking']??0);
$s=$pdo->prepare("SELECT b.*,f.name fname,f.type ftype FROM bookings b JOIN fields f ON f.id=b.field_id WHERE b.id=? AND b.user_id=? AND b.status='confirmed'");$s->execute([$bid,user()['id']]);$b=$s->fetch();
if(!$b){flash('Không tìm thấy đơn hợp lệ để đánh giá.',false);header('Location: tai-khoan.php');exit;}
$done=$b['play_date']<date('Y-m-d')||($b['play_date']===date('Y-m-d')&&(int)$b['end_hour']<=(int)date('G'));
if(!$done){flash('Bạn có thể đánh giá sau khi buổi chơi kết thúc.',false);header('Location: tai-khoan.php');exit;}
$ex=$pdo->prepare("SELECT id FROM reviews WHERE booking_id=?");$ex->execute([$bid]);
if($ex->fetch()){flash('Bạn đã đánh giá đơn này rồi.',false);header('Location: tai-khoan.php');exit;}
$msg='';$old=['rating'=>5,'comment'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$r=(int)($_POST['rating']??0);$c=trim($_POST['comment']??'');$old=['rating'=>$r,'comment'=>$c];
 if($r<1||$r>5)$msg='Vui lòng chọn số sao từ 1 đến 5';
 elseif(mb_strlen($c)>500)$msg='Nhận xét tối đa 500 ký tự';
 else try{$pdo->prepare("INSERT INTO reviews(user_id,field_id,booking_id,rating,comment) VALUES(?,?,?,?,?)")->execute([user()['id'],$b['field_id'],$bid,$r,$c]);
  flash('Cảm ơn bạn đã đánh giá!');header('Location: dat-san.php?id='.(int)$b['field_id'].'#danh-gia');exit;}
 catch(PDOException $e){$msg='Không lưu được đánh giá (có thể bạn đã đánh giá đơn này)';}}
head('Đánh giá sân',true);echo ph('Đánh giá sân','Chia sẻ trải nghiệm của bạn để giúp khách khác chọn sân phù hợp.');?>
<section class="s"><div class="c" style="max-width:640px"><form method="post" class="card frm"><input type="hidden" name="t" value="<?=csrf()?>"><input type="hidden" name="booking" value="<?=$bid?>">
<h3 style="margin-top:0"><?=h($b['fname'])?> · Sân <?=$b['ftype']?> người</h3><p class="hint">Buổi chơi: <?=date('d/m/Y',strtotime($b['play_date']))?>, <?=$b['start_hour']?>h–<?=$b['end_hour']?>h</p>
<?php if($msg)echo '<div class="alert">'.h($msg).'</div>';?>
<label>Bạn chấm sân mấy sao?</label><div class="starpick"><?php for($i=5;$i>=1;$i--)echo '<input type="radio" id="st'.$i.'" name="rating" value="'.$i.'"'.((int)$old['rating']===$i?' checked':'').'><label for="st'.$i.'" title="'.$i.' sao">★</label>';?></div>
<label>Nhận xét (không bắt buộc)</label><textarea name="comment" maxlength="500" placeholder="Mặt cỏ, đèn chiếu sáng, tiện ích, thái độ phục vụ..."><?=h($old['comment'])?></textarea>
<p class="hint">Đánh giá hiển thị công khai kèm tên rút gọn của bạn (ví dụ: Nguyễn A.). Mỗi đơn chỉ đánh giá một lần.</p>
<button class="full-btn">Gửi đánh giá</button></form></div></section>
<?php foot();
