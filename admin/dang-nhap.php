<?php require __DIR__.'/inc.php';
if(admin_user()){header('Location: index.php');exit;}
$msg='';$wait=0;$old='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$old=trim((string)($_POST['phone']??''));$p=norm_phone($old);$pw=(string)($_POST['pass']??'');
 if(!preg_match('/^0\d{9}$/',$p))$msg='Số điện thoại gồm 10 chữ số, bắt đầu bằng số 0.';
 elseif(($w=throttle_wait('admin',$p))>0){$wait=$w;$msg='Bạn nhập sai quá nhiều lần. Vui lòng thử lại sau '.fmt_wait($w).'.';}
 else{$s=$pdo->prepare("SELECT * FROM users WHERE phone=? AND role='admin'");$s->execute([$p]);$u=$s->fetch();
  $ok=password_verify($pw,$u['password']??DUMMY_HASH); // luôn kiểm tra băm để thời gian phản hồi không lộ tài khoản có tồn tại hay không
  if($u&&$ok){login_record('admin',$p,true);session_regenerate_id(true);$_SESSION['adm']=['id'=>$u['id'],'name'=>$u['name']];$_SESSION['adm_t']=time();
   $nx=(string)($_SESSION['anext']??'');unset($_SESSION['anext']);$go=(preg_match('/^[a-z0-9\-]+\.php$/',$nx)&&is_file(__DIR__.'/'.$nx))?$nx:'index.php';header('Location: '.$go);exit;}
  login_record('admin',$p,false);usleep(300000);$msg=login_fail_msg('admin',$p,$wait);}}
$noadmin=!(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
admin_head('Đăng nhập quản trị',true,true);?>
<section class="au adm"><aside class="au-side"><a class="au-logo" href="../index.php"><?=logo_svg()?>Camp <b>Nou</b></a>
 <div class="au-copy"><span class="au-tag">Khu vực quản trị</span><h1>Quản lý sân, đơn đặt và khách hàng tại một nơi</h1><p>Dành riêng cho chủ sân và nhân viên được cấp quyền.</p>
 <ul class="au-feat"><li><i>✓</i><div><b>Duyệt đơn nhanh</b><span>Xác nhận hoặc hủy đơn, theo dõi doanh thu theo tháng</span></div></li><li><i>✓</i><div><b>Hỗ trợ & đánh giá</b><span>Trả lời phiếu hỗ trợ, kiểm duyệt đánh giá của khách</span></div></li><li><i>✓</i><div><b>Phiên làm việc an toàn</b><span>Tự đăng xuất sau 2 giờ không hoạt động, khóa tạm khi nhập sai nhiều lần</span></div></li></ul></div>
 <div class="au-foot">Bạn là khách hàng? <a href="../tai-khoan.php">Đăng nhập tài khoản khách →</a></div></aside>
<div class="au-main"><div class="au-box">
 <div class="au-head"><h2>Đăng nhập quản trị</h2><p>Dùng số điện thoại và mật khẩu của tài khoản quản trị.</p></div>
 <div class="au-card"><?=flash()?>
 <?php if($noadmin)echo '<div class="au-ctx"><span>ⓘ</span><span>Chưa có tài khoản quản trị. Mở <a href="../cai-dat.php"><b>cai-dat.php</b></a> để tạo (chỉ làm một lần).</span></div>';?>
 <?php if($msg)echo '<div class="alert" role="alert">'.h($msg).'</div>';?>
 <form method="post" class="pane on" id="af"><input type="hidden" name="t" value="<?=csrf()?>">
  <label for="ph">Số điện thoại quản trị</label><input id="ph" name="phone" type="tel" inputmode="numeric" autocomplete="username" placeholder="VD: 0912345678" value="<?=h($old)?>" required autofocus>
  <label for="pw">Mật khẩu</label><div class="pw"><input id="pw" name="pass" type="password" autocomplete="current-password" placeholder="Nhập mật khẩu" required><button type="button" class="eye" tabindex="-1" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button></div>
  <div class="caps" id="caps">Caps Lock đang bật</div>
  <button class="full-btn" id="sb">Đăng nhập</button></form></div>
 <p class="au-note">Khu vực này được ghi nhận nhật ký đăng nhập. Nếu bạn không phải quản trị viên, hãy <a href="../index.php">quay lại website</a>.</p>
</div></div></section>
<script>
const WAIT=<?=(int)$wait?>,sb=document.getElementById('sb'),pw=document.getElementById('pw');
document.querySelector('.eye').onclick=function(){pw.type=pw.type==='password'?'text':'password';this.textContent=pw.type==='password'?'Hiện':'Ẩn'};
pw.addEventListener('keyup',e=>document.getElementById('caps').classList.toggle('on',e.getModifierState&&e.getModifierState('CapsLock')));
document.getElementById('af').addEventListener('submit',()=>{sb.disabled=true;sb.textContent='Đang kiểm tra...'});
if(WAIT>0){let s=WAIT;sb.disabled=true;const t=setInterval(()=>{s--;if(s<=0){clearInterval(t);sb.disabled=false;sb.textContent='Đăng nhập';return}sb.textContent='Thử lại sau '+Math.floor(s/60)+':'+String(s%60).padStart(2,'0')},1000);sb.textContent='Thử lại sau '+Math.floor(s/60)+':'+String(s%60).padStart(2,'0')}
</script>
<?php admin_foot(true);
