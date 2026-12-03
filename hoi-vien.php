<?php require 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){need_login();check_csrf();$pid=(int)($_POST['plan']??0);
 $ex=$pdo->prepare("SELECT COUNT(*) FROM user_memberships WHERE user_id=? AND (status='pending' OR (status='active' AND end_date>=CURDATE()))");$ex->execute([user()['id']]);
 $pl=$pdo->prepare("SELECT id FROM membership_plans WHERE id=? AND status='active'");$pl->execute([$pid]);
 if($ex->fetchColumn())flash('Bạn đang có gói hội viên còn hiệu lực hoặc đang chờ kích hoạt',false);
 elseif(!$pl->fetchColumn())flash('Gói không hợp lệ',false);
 else{$pdo->prepare("INSERT INTO user_memberships(user_id,plan_id) VALUES(?,?)")->execute([user()['id'],$pid]);flash('Đã gửi đăng ký. Thanh toán tại quầy hoặc chuyển khoản; chủ sân sẽ kích hoạt gói cho bạn.');}
 header('Location: hoi-vien.php');exit;}
$plans=$pdo->query("SELECT * FROM membership_plans WHERE status='active' ORDER BY price")->fetchAll();
$mine=null;if(user()){$s=$pdo->prepare("SELECT m.*,p.name pn,p.discount_pct FROM user_memberships m JOIN membership_plans p ON p.id=m.plan_id WHERE m.user_id=? AND m.status<>'cancelled' ORDER BY m.id DESC LIMIT 1");$s->execute([user()['id']]);$mine=$s->fetch();}
head('Gói hội viên',true);$GLOBALS['ph_img']=sv_img('hoi-vien');echo ph('Gói hội viên','Đăng ký một lần, giảm giá đồ uống, phụ kiện và thuê dụng cụ trong suốt thời hạn gói.');?>
<section class="s"><div class="c"><?=flash()?>
<?php if($mine){echo '<div class="card"><b>'.h($mine['pn']).'</b> – '.($mine['status']==='pending'?'<span class="bdg b-pending">Chờ kích hoạt</span>':'<span class="bdg b-confirmed">Đang hiệu lực</span> đến '.date('d/m/Y',strtotime($mine['end_date'])).' · giảm '.(int)$mine['discount_pct'].'%').'</div>';}?>
<div class="plans"><?php foreach($plans as $i=>$p)echo '<div class="plan'.($i===1?' hot':'').'">'.($i===1?'<span class="hotb">Phổ biến</span>':'').'<h3>'.h($p['name']).'</h3><div class="big">'.money($p['price']).'</div><small>'.(int)$p['months'].' tháng</small><ul><li>Giảm <b>'.(int)$p['discount_pct'].'%</b> đồ uống, phụ kiện, thuê dụng cụ</li><li>Áp dụng khi đặt online và mua tại quầy (báo SĐT)</li><li>'.h($p['perks']).'</li></ul>'
 .(user()?'<form method="post"><input type="hidden" name="t" value="'.csrf().'"><button name="plan" value="'.$p['id'].'">Đăng ký gói</button></form>':'<a class="btn" href="tai-khoan.php">Đăng nhập để đăng ký</a>').'</div>';?></div>
<p class="hint" style="margin-top:18px">Giảm giá áp dụng cho dịch vụ tại cửa hàng; giá thuê sân giữ nguyên theo bảng giá. Mỗi tài khoản có một gói tại một thời điểm.</p></div></section>
<?php foot();