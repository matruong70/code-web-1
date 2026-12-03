<?php require 'config.php';
if(($_GET['act']??'')==='out'){unset($_SESSION['u'],$_SESSION['next']);session_regenerate_id(true);flash('Bạn đã đăng xuất.');header('Location: tai-khoan.php');exit;} // chỉ đăng xuất khách, không đụng phiên quản trị
$msg='';$wait=0;$tab=($_GET['tab']??'login')==='reg'?'reg':'login';$old=['name'=>'','phone'=>(string)($_SESSION['pf']??'')];unset($_SESSION['pf']);
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(isset($_POST['reg'])){$tab='reg';$name=trim($_POST['name']??'');$p=norm_phone($_POST['phone']??'');$pw=(string)($_POST['pass']??'');$old=['name'=>$name,'phone'=>$p];
  if($name===''||mb_strlen($name)>100)$msg='Vui lòng nhập họ tên (tối đa 100 ký tự).';
  elseif(!preg_match('/^0\d{9}$/',$p))$msg='Số điện thoại gồm 10 chữ số, bắt đầu bằng số 0.';
  elseif(strlen($pw)<6)$msg='Mật khẩu tối thiểu 6 ký tự.';
  elseif($pw!==(string)($_POST['pass2']??''))$msg='Mật khẩu nhập lại không khớp.';
  else try{$pdo->prepare("INSERT INTO users(name,phone,password) VALUES(?,?,?)")->execute([$name,$p,password_hash($pw,PASSWORD_DEFAULT)]);
   $_SESSION['pf']=$p;flash('Đăng ký thành công! Hãy đăng nhập để đặt sân.');header('Location: tai-khoan.php?tab=login');exit;}
  catch(PDOException $e){$msg='Số điện thoại này đã được đăng ký. Hãy đăng nhập, hoặc gửi yêu cầu hỗ trợ nếu bạn quên mật khẩu.';}}
 elseif(isset($_POST['login'])){$tab='login';$raw=trim((string)($_POST['phone']??''));$old['phone']=$raw;$p=norm_phone($raw);$pw=(string)($_POST['pass']??'');
  if(strpos($raw,'@')!==false)$msg='Hệ thống đăng nhập bằng số điện thoại (10 số), không dùng email.';
  elseif(!preg_match('/^0\d{9}$/',$p))$msg='Số điện thoại gồm 10 chữ số, bắt đầu bằng số 0.';
  elseif(($w=throttle_wait('user',$p))>0){$wait=$w;$msg='Bạn nhập sai quá nhiều lần. Vui lòng thử lại sau '.fmt_wait($w).'.';}
  else{$s=$pdo->prepare("SELECT * FROM users WHERE phone=?");$s->execute([$p]);$u=$s->fetch();
   $ok=password_verify($pw,$u['password']??DUMMY_HASH); // luôn kiểm tra băm để không lộ số điện thoại có tồn tại hay không
   if($u&&$ok&&$u['role']==='admin'){$msg='Đây là tài khoản quản trị. Vui lòng đăng nhập tại trang quản trị (liên kết ở cuối khung đăng nhập).';}
   elseif($u&&$ok){login_record('user',$p,true);session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];
    $n=$_SESSION['next']??'';unset($_SESSION['next']);if(!preg_match('#^/(?!/)[\w\-./?=&%]*$#',$n))$n='';
    header('Location: '.($n?:'tai-khoan.php'));exit;}
   else{login_record('user',$p,false);usleep(250000);$msg=login_fail_msg('user',$p,$wait);}}}
 elseif(isset($_POST['chpw'])&&user()){$cur=(string)($_POST['cur']??'');$nw=(string)($_POST['new']??'');
  $s=$pdo->prepare("SELECT password FROM users WHERE id=?");$s->execute([user()['id']]);$hash=(string)$s->fetchColumn();
  if(!password_verify($cur,$hash))flash('Mật khẩu hiện tại không đúng.',false);
  elseif(strlen($nw)<6)flash('Mật khẩu mới tối thiểu 6 ký tự.',false);
  elseif($nw!==(string)($_POST['new2']??''))flash('Mật khẩu nhập lại không khớp.',false);
  elseif($nw===$cur)flash('Mật khẩu mới phải khác mật khẩu hiện tại.',false);
  else{$pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($nw,PASSWORD_DEFAULT),user()['id']]);session_regenerate_id(true);flash('Đã đổi mật khẩu thành công.');}
  header('Location: tai-khoan.php#doi-mk');exit;}
 elseif(isset($_POST['cancel'])&&user()){$cb=(int)$_POST['cancel'];$cs=$pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status='pending'");$cs->execute([$cb,user()['id']]);
  if($cs->rowCount()===1){booking_log_add($pdo,$cb,'pending','cancelled',['id'=>user()['id'],'name'=>user()['name'],'role'=>'customer'],'Khách tự hủy đơn trên website');flash('Đã hủy đơn đặt sân.');}
  else flash('Đơn này không còn ở trạng thái chờ xác nhận nên không thể tự hủy. Vui lòng liên hệ chủ sân.',false);
  header('Location: tai-khoan.php');exit;}}
$ctx=!user()&&!empty($_SESSION['next']);$ctxMsg=preg_match('/dat-san/',(string)($_SESSION['next']??''))?'Đăng nhập để hoàn tất đặt sân – bạn sẽ được đưa về đúng trang sân vừa chọn.':'Vui lòng đăng nhập để tiếp tục.';
head(user()?'Tài khoản':($tab==='reg'?'Đăng ký':'Đăng nhập'),true);
if(!user()):?>
<section class="au cust"><aside class="au-side"><a class="au-logo" href="index.php"><?=logo_svg()?>Camp <b>Nou</b></a>
 <div class="au-copy"><span class="au-tag">Dành cho khách hàng</span><h1>Đặt sân nhanh hơn, theo dõi lịch gọn hơn</h1><p>Một tài khoản để đặt sân, xem lịch sử, đánh giá sau trận và nhận hỗ trợ.</p>
 <ul class="au-feat"><li><i>✓</i><div><b>Xem lịch trống theo giờ</b><span>Biết ngay sân nào còn trống, giá bao nhiêu</span></div></li><li><i>✓</i><div><b>Quản lý đơn dễ dàng</b><span>Theo dõi trạng thái, hủy đơn chờ xác nhận</span></div></li><li><i>✓</i><div><b>Đánh giá & hỗ trợ</b><span>Chấm sao sau trận, gửi yêu cầu và nhận phản hồi trên website</span></div></li></ul></div>
 <div class="au-foot">Bạn là chủ sân? <a href="admin/dang-nhap.php">Đăng nhập quản trị →</a></div></aside>
<div class="au-main"><div class="au-box">
 <?=flash()?><?php if($ctx)echo '<div class="au-ctx"><span>ⓘ</span><span>'.h($ctxMsg).'</span></div>';?>
 <div class="au-head"><h2 id="auT"><?=$tab==='reg'?'Tạo tài khoản':'Đăng nhập'?></h2><p id="auS"><?=$tab==='reg'?'Chỉ mất một phút – dùng số điện thoại để đăng nhập sau này.':'Chào mừng trở lại! Nhập số điện thoại và mật khẩu của bạn.'?></p></div>
 <div class="au-card"><div class="tabs" role="tablist"><button type="button" role="tab" data-tab="login" class="<?=$tab==='login'?'on':''?>">Đăng nhập</button><button type="button" role="tab" data-tab="reg" class="<?=$tab==='reg'?'on':''?>">Đăng ký</button></div>
 <?php if($msg)echo '<div class="alert" role="alert">'.h($msg).'</div>';?>
 <form method="post" id="p-login" class="pane<?=$tab==='login'?' on':''?>"><input type="hidden" name="t" value="<?=csrf()?>">
  <label for="lph">Số điện thoại</label><input id="lph" name="phone" type="tel" inputmode="numeric" autocomplete="username" placeholder="VD: 0912345678" value="<?=$tab==='login'?h($old['phone']):h($_SESSION['pf']??'')?>" required>
  <label for="lpw">Mật khẩu</label><div class="pw"><input id="lpw" name="pass" type="password" autocomplete="current-password" placeholder="Nhập mật khẩu" required><button type="button" class="eye" tabindex="-1" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button></div><div class="caps">Caps Lock đang bật</div>
  <div class="au-row"><label class="chk"><input type="checkbox" id="rem"> Nhớ số điện thoại</label><a href="ho-tro.php?cd=Tài+khoản&td=Quên+mật+khẩu#gui">Quên mật khẩu?</a></div>
  <button class="full-btn" id="lgBtn" name="login">Đăng nhập</button><p class="alt">Chưa có tài khoản? <a href="?tab=reg" data-tab="reg">Đăng ký miễn phí</a></p></form>
 <form method="post" id="p-reg" class="pane<?=$tab==='reg'?' on':''?>"><input type="hidden" name="t" value="<?=csrf()?>">
  <label for="rn">Họ và tên</label><input id="rn" name="name" autocomplete="name" placeholder="Nguyễn Văn A" maxlength="100" value="<?=h($old['name'])?>" required>
  <label for="rph">Số điện thoại</label><input id="rph" name="phone" type="tel" inputmode="numeric" autocomplete="tel" placeholder="10 chữ số, bắt đầu bằng 0" value="<?=$tab==='reg'?h($old['phone']):''?>" required><div class="fh" id="phh">Dùng để đăng nhập và để chủ sân liên hệ khi cần.</div>
  <label for="rpw">Mật khẩu</label><div class="pw"><input id="rpw" name="pass" type="password" autocomplete="new-password" placeholder="Tối thiểu 6 ký tự" minlength="6" required><button type="button" class="eye" tabindex="-1" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button></div>
  <div class="pwm"><i id="pwb"></i></div><div class="fh" id="pwl">Nên dùng từ 8 ký tự gồm cả chữ và số.</div>
  <label for="rpw2">Nhập lại mật khẩu</label><div class="pw"><input id="rpw2" name="pass2" type="password" autocomplete="new-password" placeholder="Nhập lại mật khẩu" required><button type="button" class="eye" tabindex="-1" aria-label="Hiện hoặc ẩn mật khẩu">Hiện</button></div><div class="fh" id="mt"></div>
  <button class="full-btn" name="reg">Tạo tài khoản</button><p class="alt">Đã có tài khoản? <a href="?tab=login" data-tab="login">Đăng nhập</a></p></form>
 <div class="au-or">hoặc</div><div class="au-links"><a class="btn o" href="tim-san.php#san">Xem sân trống</a><a class="btn o" href="admin/dang-nhap.php">Dành cho chủ sân</a></div></div>
 <p class="au-note">Bằng việc đăng ký, bạn đồng ý để chủ sân dùng số điện thoại của bạn để liên hệ về đơn đặt sân.</p>
</div></div></section>
<script>
const WAIT=<?=(int)$wait?>,TXT={login:['Đăng nhập','Chào mừng trở lại! Nhập số điện thoại và mật khẩu của bạn.'],reg:['Tạo tài khoản','Chỉ mất một phút – dùng số điện thoại để đăng nhập sau này.']};
function show(t){document.querySelectorAll('.tabs button').forEach(b=>b.classList.toggle('on',b.dataset.tab===t));document.getElementById('p-login').classList.toggle('on',t==='login');document.getElementById('p-reg').classList.toggle('on',t==='reg');
 document.getElementById('auT').textContent=TXT[t][0];document.getElementById('auS').textContent=TXT[t][1];const a=document.querySelector('.alert');if(a)a.remove();history.replaceState(null,'','?tab='+t);
 (document.querySelector('#p-'+t+' input:not([type=hidden]):not([type=checkbox])')||{focus(){}}).focus();}
document.querySelectorAll('[data-tab]').forEach(e=>e.addEventListener('click',ev=>{ev.preventDefault();show(e.dataset.tab)}));
document.querySelectorAll('.eye').forEach(b=>b.onclick=()=>{const i=b.previousElementSibling;i.type=i.type==='password'?'text':'password';b.textContent=i.type==='password'?'Hiện':'Ẩn'});
document.querySelectorAll('input[type=password]').forEach(i=>{const c=i.closest('.pw').nextElementSibling;i.addEventListener('keyup',e=>{if(c&&c.classList.contains('caps'))c.classList.toggle('on',!!(e.getModifierState&&e.getModifierState('CapsLock')))})});
// nhớ số điện thoại trên thiết bị này (chỉ lưu SĐT, không lưu mật khẩu)
const lph=document.getElementById('lph'),rem=document.getElementById('rem');try{const s=localStorage.getItem('cn_phone');if(s){rem.checked=true;if(!lph.value)lph.value=s}}catch(e){}
document.getElementById('p-login').addEventListener('submit',()=>{try{rem.checked?localStorage.setItem('cn_phone',lph.value):localStorage.removeItem('cn_phone')}catch(e){}const b=document.getElementById('lgBtn');setTimeout(()=>{b.disabled=true;b.textContent='Đang đăng nhập...'},0)});
// kiểm tra nhanh ở form đăng ký
const rph=document.getElementById('rph'),phh=document.getElementById('phh'),rpw=document.getElementById('rpw'),rpw2=document.getElementById('rpw2'),pwb=document.getElementById('pwb'),pwl=document.getElementById('pwl'),mt=document.getElementById('mt');
const np=v=>{v=v.replace(/[\s.\-()]/g,'');const m=v.match(/^\+?84(\d{9})$/);return m?'0'+m[1]:v};
rph.addEventListener('input',()=>{const v=np(rph.value);if(!v){phh.textContent='Dùng để đăng nhập và để chủ sân liên hệ khi cần.';phh.className='fh';return}const ok=/^0\d{9}$/.test(v);phh.textContent=ok?'Số điện thoại hợp lệ.':'Cần 10 chữ số và bắt đầu bằng số 0 (hiện có '+v.replace(/\D/g,'').length+').';phh.className='fh '+(ok?'good':'bad')});
rpw.addEventListener('input',()=>{const v=rpw.value;let s=0;if(v.length>=6)s++;if(v.length>=8&&/[a-zA-Z]/.test(v)&&/\d/.test(v))s++;if(v.length>=10&&/[^a-zA-Z0-9]/.test(v)||v.length>=12)s++;
 pwb.className='s'+s;pwl.textContent=!v?'Nên dùng từ 8 ký tự gồm cả chữ và số.':['Quá ngắn – cần tối thiểu 6 ký tự.','Yếu – thêm chữ, số hoặc kéo dài hơn.','Khá tốt','Mạnh'][s];chk()});
function chk(){if(!rpw2.value){mt.textContent='';return}const ok=rpw.value===rpw2.value;mt.textContent=ok?'Mật khẩu khớp.':'Mật khẩu nhập lại chưa khớp.';mt.className='fh '+(ok?'good':'bad')}rpw2.addEventListener('input',chk);
if(WAIT>0){const b=document.getElementById('lgBtn');let s=WAIT;const f=()=>'Thử lại sau '+Math.floor(s/60)+':'+String(s%60).padStart(2,'0');b.disabled=true;b.textContent=f();const t=setInterval(()=>{s--;if(s<=0){clearInterval(t);b.disabled=false;b.textContent='Đăng nhập';return}b.textContent=f()},1000)}
else{const a=document.querySelector('.alert');if(a&&document.getElementById('p-login').classList.contains('on'))document.getElementById('lpw').focus();}
</script>
<?php else:
 $q=$pdo->prepare("SELECT b.*,f.name fname,f.type ftype,(SELECT rating FROM reviews WHERE booking_id=b.id) rv FROM bookings b JOIN fields f ON f.id=b.field_id WHERE user_id=? ORDER BY play_date DESC,start_hour");$q->execute([user()['id']]);$rows=$q->fetchAll();
 $cnt=['pending'=>0,'confirmed'=>0,'cancelled'=>0];$spent=0;foreach($rows as $r){$cnt[$r['status']]++;if($r['status']==='confirmed')$spent+=$r['total'];}
 $u=$pdo->prepare("SELECT phone,created_at FROM users WHERE id=?");$u->execute([user()['id']]);$info=$u->fetch();?>
<main class="c"><?=flash()?>
 <div class="prof"><div class="av"><?=h(mb_strtoupper(mb_substr(user()['name'],0,1)))?></div><div style="flex:1"><h2 style="margin:0"><?=h(user()['name'])?></h2><small style="color:var(--mu)">SĐT: <?=h($info['phone']??'')?> · Thành viên từ <?=h(date('d/m/Y',strtotime($info['created_at']??'now')))?></small></div><a class="btn" href="tim-san.php#san">+ Đặt sân mới</a></div>
 <div class="stats" style="margin-top:14px"><div class="stat"><b><?=count($rows)?></b><span>Tổng số đơn</span></div><div class="stat"><b><?=$cnt['pending']?></b><span>Chờ xác nhận</span></div><div class="stat"><b><?=$cnt['confirmed']?></b><span>Đã xác nhận</span></div><div class="stat"><b style="font-size:20px;line-height:36px"><?=money($spent)?></b><span>Tổng chi (đơn đã xác nhận)</span></div></div>
 <h3 style="margin:24px 0 8px">Lịch sử đặt sân</h3><p class="hint"><b>Chờ xác nhận</b>: đơn mới gửi, bạn có thể tự hủy. <b>Đã xác nhận</b>: chủ sân đã giữ sân cho bạn. <b>Đã hủy</b>: đơn không còn hiệu lực. Tổng chi chỉ tính các đơn đã xác nhận.</p>
 <?php if(!$rows):?><div class="card" style="text-align:center;padding:36px"><p>Bạn chưa có đơn đặt sân nào.</p><a class="btn" href="tim-san.php#san">Tìm sân ngay</a></div>
 <?php else:?><div class="wrap"><table><tr><th>Sân</th><th>Ngày</th><th>Giờ</th><th>Tiền</th><th>Trạng thái</th><th></th></tr>
 <?php foreach($rows as $r)echo '<tr><td><b>'.h($r['fname']).'</b><br><small style="color:var(--mu)">Sân '.$r['ftype'].' người</small></td><td>'.h(date('d/m/Y',strtotime($r['play_date']))).'</td><td>'.$r['start_hour'].'h–'.$r['end_hour'].'h</td><td>'.money($r['total']).'</td><td><span class="bdg b-'.$r['status'].'">'.status_label($r['status']).'</span></td><td>'.($r['status']==='pending'?'<form method="post" onsubmit="return confirm(\'Hủy đơn này?\')"><input type="hidden" name="t" value="'.csrf().'"><button class="btn o" name="cancel" value="'.$r['id'].'">Hủy</button></form>':review_cell($r)).'</td></tr>';?></table></div><?php endif;?>
<details class="card" id="doi-mk" style="margin-top:22px"><summary style="font-weight:700;cursor:pointer">Đổi mật khẩu</summary>
 <form method="post" class="frm" style="max-width:420px;margin-top:12px"><input type="hidden" name="t" value="<?=csrf()?>">
 <label>Mật khẩu hiện tại</label><input name="cur" type="password" autocomplete="current-password" required>
 <label>Mật khẩu mới (tối thiểu 6 ký tự)</label><input name="new" type="password" autocomplete="new-password" minlength="6" required>
 <label>Nhập lại mật khẩu mới</label><input name="new2" type="password" autocomplete="new-password" minlength="6" required>
 <button class="full-btn" name="chpw">Cập nhật mật khẩu</button></form></details>
</main>
<?php endif;foot();
