<?php
// Cấu hình chung: kết nối CSDL, phiên làm việc, hàm tiện ích, giao diện.
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh'); // đúng giờ Việt Nam: giờ đã qua / giờ trực CSKH tính chính xác

const OPEN_HOUR=6, CLOSE_HOUR=23, PEAK_FROM=17, MAX_HOURS=4;
const SITE_NAME='Camp Nou', SITE_PHONE='0349 110 733', SITE_ZALO='0349110733', SITE_MAIL='lienhe@campnou.vn', SITE_ADDR='Sơn Dương, Tuyên Quang';

$__f = is_file(__DIR__.'/db-config.local.php') ? '/db-config.local.php' : '/db-config.php'; $__c = require __DIR__.$__f;
try{$pdo = new PDO('mysql:host='.$__c['host'].';port='.($__c['port']??3306).';dbname='.$__c['name'].';charset=utf8mb4',$__c['user'],$__c['pass'],[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES=>false,
]);}catch(PDOException $e){http_response_code(500);exit('<meta charset="utf-8"><h3>Chưa kết nối được cơ sở dữ liệu</h3><p>Hãy bật MySQL, import <code>database.sql</code> trong phpMyAdmin (xem HUONG-DAN-NAP-DU-LIEU.md) và kiểm tra thông tin kết nối trong db-config.php.</p>');}

// Tự nâng cấp CSDL cũ: thêm cột địa chỉ + toạ độ nếu chưa có (chạy một lần, sau đó bỏ qua).
try{$pdo->query("SELECT address,lat,lng FROM fields LIMIT 0");}
catch(PDOException $e){
 $pdo->exec("ALTER TABLE fields ADD COLUMN address VARCHAR(255) NULL AFTER description, ADD COLUMN lat DECIMAL(10,7) NULL AFTER address, ADD COLUMN lng DECIMAL(10,7) NULL AFTER lat");
 // Toạ độ MẪU quanh Sơn Dương – hãy sửa trong trang Quản trị
 $pdo->exec("UPDATE fields SET address='Sơn Dương, Tuyên Quang',lat=21.6905,lng=105.3920 WHERE name='S5.1 Camp Nou' AND lat IS NULL");
 $pdo->exec("UPDATE fields SET address='Sơn Dương, Tuyên Quang',lat=21.6821,lng=105.3768 WHERE name='S5.2 Camp Nou' AND lat IS NULL");
 $pdo->exec("UPDATE fields SET address='Sơn Dương, Tuyên Quang',lat=21.6959,lng=105.4012 WHERE name='S7.1 Camp Nou' AND lat IS NULL");
}


require __DIR__.'/lib-header.php'; // thanh đầu trang
require __DIR__.'/lib-dich-vu.php'; // dịch vụ mở rộng (tự tạo bảng)
require __DIR__.'/lib-lich-su.php'; // lịch sử xác nhận đơn đặt sân (v27)

// Tạo bảng nội dung (tin tức, quảng cáo, liên hệ) nếu chưa có + nội dung mẫu
if(empty($_SESSION['mig2'])){
 $pdo->exec("CREATE TABLE IF NOT EXISTS news(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NOT NULL,category VARCHAR(50) NOT NULL DEFAULT 'Tin tức',summary VARCHAR(300),content TEXT,status ENUM('published','hidden') DEFAULT 'published',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
 $pdo->exec("CREATE TABLE IF NOT EXISTS promos(id INT AUTO_INCREMENT PRIMARY KEY,tag VARCHAR(40) NOT NULL,title VARCHAR(120) NOT NULL,body VARCHAR(300),link VARCHAR(200) DEFAULT 'tim-san.php',sort_order INT DEFAULT 0,status ENUM('active','hidden') DEFAULT 'active')");
 $pdo->exec("CREATE TABLE IF NOT EXISTS contacts(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,phone VARCHAR(20) NOT NULL,message TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
 if(!(int)$pdo->query("SELECT COUNT(*) FROM news")->fetchColumn()){
  $ins=$pdo->prepare("INSERT INTO news(title,category,summary,content) VALUES(?,?,?,?)");
  foreach([
   ['Hướng dẫn đặt sân online trong 3 bước','Hướng dẫn','Tìm sân, chọn khung giờ trống và gửi đơn – chỉ mất vài phút trên điện thoại hoặc máy tính.',"Bước 1: vào mục Tìm sân, lọc theo loại sân hoặc khung giờ, hoặc xem vị trí các sân trên bản đồ.\n\nBước 2: mở lịch của sân, chọn ngày rồi bấm vào các ô giờ trống liền nhau. Hệ thống hiển thị tổng tiền ngay.\n\nBước 3: bấm Xác nhận đặt. Đơn ở trạng thái Chờ xác nhận cho đến khi chủ sân duyệt; bạn theo dõi trong mục Tài khoản."],
   ['Sân 5, 7 hay 11 người: chọn loại nào cho đội bạn?','Kinh nghiệm','Mỗi loại sân phù hợp một quy mô và mục đích chơi khác nhau. Cùng so sánh nhanh trước khi đặt.',"Sân 5 người nhỏ gọn, nhịp độ nhanh, chi phí mỗi giờ thấp – hợp nhóm bạn đá giải trí.\n\nSân 7 người cân bằng giữa vận động và chiến thuật, là lựa chọn phổ biến của các đội phong trào.\n\nSân 11 người dành cho trận đủ đội hình hoặc giải đấu, cần số người đông và chi phí cao hơn."],
   ['Chọn giày đá bóng cho sân cỏ nhân tạo','Kinh nghiệm','Giày đế đinh thấp giúp bám sân tốt và giảm áp lực lên khớp gối, mắt cá.',"Trên cỏ nhân tạo, nên chọn giày có đế nhiều đinh thấp (thường gọi là giày TF) thay vì giày đinh dài dùng cho cỏ tự nhiên.\n\nKhởi động kỹ, chọn giày vừa chân và thay giày khi đế đã mòn để hạn chế trơn trượt và chấn thương."],
   ['Thông báo giờ mở cửa và giờ cao điểm','Thông báo','Sân mở cửa từ 6h đến 23h mỗi ngày; từ 17h áp dụng giá giờ cao điểm.',"Giờ mở cửa: 6h – 23h mỗi ngày. Mỗi lần đặt tối đa 4 giờ liên tục.\n\nGiá giờ thường áp dụng trước 17h, từ 17h trở đi áp dụng giá giờ cao điểm. Bảng giá chi tiết xem tại mục Bảng giá."]
  ] as $r)$ins->execute($r);}
 if(!(int)$pdo->query("SELECT COUNT(*) FROM promos")->fetchColumn()){
  $ins=$pdo->prepare("INSERT INTO promos(tag,title,body,link,sort_order) VALUES(?,?,?,?,?)");
  foreach([['Giờ sáng','Đặt sớm – chọn giờ đẹp','Khung 6h–11h tính giá giờ thường và còn nhiều giờ trống. Đặt trước để giữ sân cho cả đội.','tim-san.php?slot=1',1],
   ['Giờ vàng','Tối nay đá sân nào?','Xem nhanh các sân còn trống trong khung 17h–22h hôm nay.','tim-san.php?slot=3',2],
   ['Đội cố định','Đá cố định hàng tuần?','Liên hệ chủ sân để được tư vấn lịch đặt cố định cho đội của bạn.','lien-he.php',3]] as $r)$ins->execute($r);}
 $_SESSION['mig2']=1;
}

// Bảng đánh giá + phiếu hỗ trợ (tự tạo nếu chưa có)
if(empty($_SESSION['mig3'])){
 $pdo->exec("CREATE TABLE IF NOT EXISTS reviews(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,field_id INT NOT NULL,booking_id INT NOT NULL UNIQUE,rating TINYINT NOT NULL,comment VARCHAR(500),status ENUM('visible','hidden') DEFAULT 'visible',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(field_id),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(field_id) REFERENCES fields(id) ON DELETE CASCADE,FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE,CHECK(rating BETWEEN 1 AND 5))");
 $pdo->exec("CREATE TABLE IF NOT EXISTS tickets(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,name VARCHAR(100) NOT NULL,phone VARCHAR(20) NOT NULL,category VARCHAR(40) NOT NULL,subject VARCHAR(150) NOT NULL,message TEXT NOT NULL,booking_id INT NULL,reply TEXT NULL,replied_at DATETIME NULL,status ENUM('open','answered','closed') DEFAULT 'open',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(phone))");
 $_SESSION['mig3']=1;
}

// Nhật ký đăng nhập: chống dò mật khẩu theo số điện thoại VÀ theo địa chỉ IP (không phụ thuộc cookie phiên)
if(empty($_SESSION['mig5'])){
 $pdo->exec("CREATE TABLE IF NOT EXISTS login_log(id INT AUTO_INCREMENT PRIMARY KEY,scope VARCHAR(10) NOT NULL,phone VARCHAR(20) NOT NULL,ip VARCHAR(45) NOT NULL,ok TINYINT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(scope,phone,created_at),INDEX(scope,ip,created_at))");
 $_SESSION['mig5']=1;
}
// Lịch sử xác nhận đơn (v27): tự tạo bảng booking_logs nếu chưa có
if(empty($_SESSION['mig6'])){ensure_booking_logs($pdo);$_SESSION['mig6']=1;}
const LOGIN_MAX=5,LOGIN_WINDOW=600,DUMMY_HASH='$2b$10$Q6HCBwjTRzNn8WCAUByYauSiGWOu8eameFoFhiXi0plMLcEDM90Oa';
function client_ip(){return substr((string)($_SERVER['REMOTE_ADDR']??'0'),0,45);}
/** Chuẩn hóa SĐT: bỏ khoảng trắng/dấu chấm, đổi +84 / 84 thành 0 */
function norm_phone($s){$s=preg_replace('/[\s.\-()]/','',(string)$s);if(preg_match('/^\+?84(\d{9})$/',$s,$m))return '0'.$m[1];return $s;}
/** Số giây còn phải chờ nếu đang bị tạm khóa (0 = được thử). 5 lần sai/10 phút theo SĐT hoặc 25 lần/10 phút theo IP */
function throttle_wait($scope,$phone){global $pdo;$wait=0;
 foreach([['phone',$phone,LOGIN_MAX],['ip',client_ip(),25]] as [$col,$val,$max]){
  $s=$pdo->prepare("SELECT UNIX_TIMESTAMP(created_at) FROM login_log WHERE scope=? AND ok=0 AND $col=? AND created_at>DATE_SUB(NOW(),INTERVAL ".LOGIN_WINDOW." SECOND) ORDER BY id DESC LIMIT $max");$s->execute([$scope,$val]);$r=$s->fetchAll(PDO::FETCH_COLUMN);
  if(count($r)>=$max)$wait=max($wait,(int)end($r)+LOGIN_WINDOW-time());}
 return max(0,$wait);}
function login_fails($scope,$phone){global $pdo;$s=$pdo->prepare("SELECT COUNT(*) FROM login_log WHERE scope=? AND ok=0 AND phone=? AND created_at>DATE_SUB(NOW(),INTERVAL ".LOGIN_WINDOW." SECOND)");$s->execute([$scope,$phone]);return (int)$s->fetchColumn();}
function login_record($scope,$phone,$ok){global $pdo;$pdo->prepare("INSERT INTO login_log(scope,phone,ip,ok) VALUES(?,?,?,?)")->execute([$scope,substr($phone,0,20),client_ip(),$ok?1:0]);
 if($ok)$pdo->prepare("DELETE FROM login_log WHERE scope=? AND phone=? AND ok=0")->execute([$scope,$phone]);
 if(mt_rand(1,40)===1)$pdo->exec("DELETE FROM login_log WHERE created_at<DATE_SUB(NOW(),INTERVAL 2 DAY)");}
function fmt_wait($s){$m=intdiv($s,60);$r=$s%60;return ($m?$m.' phút ':'').($r||!$m?$r.' giây':'');}
/** Thông báo sai mật khẩu + số lần thử còn lại / thời gian khóa */
function login_fail_msg($scope,$phone,&$wait){$w=throttle_wait($scope,$phone);if($w>0){$wait=$w;return 'Bạn nhập sai quá nhiều lần. Vui lòng thử lại sau '.fmt_wait($w).'.';}
 $left=LOGIN_MAX-login_fails($scope,$phone);return 'Số điện thoại hoặc mật khẩu không đúng.'.($left<=2&&$left>0?' Bạn còn '.$left.' lần thử trước khi bị tạm khóa.':'');}

function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function money($n){return number_format((int)$n,0,',','.').'đ';}
function user(){return $_SESSION['u'] ?? null;}
function need_login(){if(!user()){$_SESSION['next']=$_SERVER['REQUEST_URI']??'';header('Location: tai-khoan.php');exit;}}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function check_csrf(){if(!hash_equals(csrf(),(string)($_POST['t']??''))){http_response_code(400);exit('Phiên không hợp lệ (CSRF)');}}
function valid_date($d){$x=DateTime::createFromFormat('Y-m-d',(string)$d);return $x&&$x->format('Y-m-d')===$d;}
function geo($la,$ln){$la=trim((string)$la);$ln=trim((string)$ln);if($la===''&&$ln==='')return [null,null];if(!is_numeric($la)||!is_numeric($ln)||abs($la)>90||abs($ln)>180)return false;return [(float)$la,(float)$ln];}
function status_label($s){return ['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','cancelled'=>'Đã hủy'][$s]??$s;}
function flash($m=null,$ok=true){ if($m!==null){$_SESSION['f']=[$m,$ok];return;}
  if(!empty($_SESSION['f'])){[$t,$o]=$_SESSION['f'];unset($_SESSION['f']);return '<p class="'.($o?'ok':'err').'">'.h($t).'</p>';} return '';}
/** Tính tiền: giờ từ PEAK_FROM trở đi tính giá cao điểm. */
function calc_total(array $f,int $s,int $e):int{$t=0;for($h=$s;$h<$e;$h++)$t+=$h>=PEAK_FROM?(int)$f['price_peak']:(int)$f['price_normal'];return $t;}


/** Đánh giá: sao, điểm trung bình, che tên khách */
function stars($r){$r=(float)$r;$o='<span class="stars" title="'.number_format($r,1).'/5">';for($i=1;$i<=5;$i++)$o.='<i class="'.($r>=$i-0.25?'f':($r>=$i-0.75?'h':'')).'">★</i>';return $o.'</span>';}
function rating_data($id=null){static $d=null;global $pdo;if($d===null){$d=[];foreach($pdo->query("SELECT field_id,AVG(rating) a,COUNT(*) n FROM reviews WHERE status='visible' GROUP BY field_id") as $r)$d[(int)$r['field_id']]=['a'=>(float)$r['a'],'n'=>(int)$r['n']];}return $id===null?$d:($d[(int)$id]??null);}
function rating_badge($id){$r=rating_data($id);return $r?'<div class="rt">'.stars($r['a']).' <b>'.number_format($r['a'],1).'</b> <small>('.$r['n'].' đánh giá)</small></div>':'<div class="rt none"><small>Chưa có đánh giá</small></div>';}
/** Hiển thị họ tên đầy đủ của khách (muốn che bớt tên: trả về $p[0].' '.mb_substr(end($p),0,1).'.' khi có >= 2 từ) */
function mask_name($n){return trim(preg_replace('/\s+/u',' ',(string)$n));}
function review_cell($r){if($r['status']!=='confirmed')return '';if(!empty($r['rv']))return stars($r['rv']).'<br><small>Đã đánh giá</small>';
 $done=$r['play_date']<date('Y-m-d')||($r['play_date']===date('Y-m-d')&&(int)$r['end_hour']<=(int)date('G'));
 return $done?'<a class="btn o" href="danh-gia.php?booking='.(int)$r['id'].'">Đánh giá</a>':'<small>Đánh giá sau khi chơi</small>';}
function ticket_code($id){return 'HT'.str_pad((string)(int)$id,4,'0',STR_PAD_LEFT);}
function ticket_status($s){return ['open'=>'Đang chờ phản hồi','answered'=>'Đã phản hồi','closed'=>'Đã đóng'][$s]??$s;}
/** Nút CSKH nổi ở góc phải mọi trang khách: Zalo, gọi điện, gửi yêu cầu, tra cứu phiếu */
function support_widget(){if(strpos(basename($_SERVER['SCRIPT_NAME']),'admin')===0)return '';
 $tel=preg_replace('/\D/','',SITE_PHONE);$zalo='https://zalo.me/'.SITE_ZALO;$H=(int)date('G');$on=$H>=OPEN_HOUR&&$H<CLOSE_HOUR;
 $st=$on?'<span class="on">● Đang trực</span> · phản hồi trong vài phút':'<span class="off">● Ngoài giờ</span> · phản hồi từ '.OPEN_HOUR.'h sáng';
 return '<div class="sw"><div class="sw-panel" id="swp" hidden><div class="sw-h"><b>Chăm sóc khách hàng</b><small>'.$st.'</small></div>'
 .'<div class="sw-q"><a class="zl" href="'.$zalo.'" target="_blank" rel="noopener"><i>Z</i><b>Chat Zalo</b><small>'.h(SITE_PHONE).'</small></a><a class="cl" href="tel:'.$tel.'"><i>☎</i><b>Gọi ngay</b><small>'.h(SITE_PHONE).'</small></a></div>'
 .'<a href="ho-tro.php#gui"><b>Gửi yêu cầu hỗ trợ</b><small>Nhân viên sẽ trả lời trên website</small></a><a href="ho-tro.php#tra-cuu"><b>Tra cứu yêu cầu đã gửi</b><small>Nhập mã phiếu và số điện thoại</small></a><a href="huong-dan.php"><b>Hướng dẫn đặt sân</b><small>Từng bước, kèm cách hủy đơn</small></a><a href="hoi-dap.php"><b>Câu hỏi thường gặp</b><small>Giá, giờ mở cửa, đặt và hủy</small></a></div>'
 .'<button type="button" class="sw-b" id="swb" aria-expanded="false" aria-controls="swp">CSKH</button></div>'
 .'<script>(function(){var b=document.getElementById("swb"),p=document.getElementById("swp");b.onclick=function(){p.hidden=!p.hidden;b.setAttribute("aria-expanded",!p.hidden);b.textContent=p.hidden?"CSKH":"Đóng"};document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!p.hidden)b.click()})})();</script>';}
function nav_links(){$cur=basename($_SERVER['SCRIPT_NAME']);$m=['index.php'=>'Trang chủ','gioi-thieu.php'=>'Giới thiệu','tim-san.php'=>'Tìm sân','dv'=>'Dịch vụ','hoat-dong.php'=>'Hoạt động','bang-gia.php'=>'Bảng giá','tin-tuc.php'=>'Tin tức','huong-dan.php'=>'Hướng dẫn','hoi-dap.php'=>'Hỏi đáp','lien-he.php'=>'Liên hệ'];
 $sv=['dich-vu.php'=>'Tổng quan dịch vụ','cua-hang.php'=>'Đồ uống & phụ kiện','cua-hang.php?kind=equipment'=>'Dụng cụ mua & thuê','hoi-vien.php'=>'Gói hội viên','tim-doi-thu.php'=>'Tìm đối thủ'];$o='<nav id="nav" aria-label="Menu chính">';
 foreach($m as $f=>$t){if($f==='dv'){$on=in_array($cur,['dich-vu.php','cua-hang.php','hoi-vien.php','tim-doi-thu.php'],true);$o.='<div class="dd"><a href="dich-vu.php"'.($on?' class="on"':'').'>Dịch vụ<i class="car" aria-hidden="true"></i></a><div class="ddm">';foreach($sv as $l=>$n)$o.='<a href="'.$l.'">'.h($n).'</a>';$o.='</div></div>';continue;}
  $o.='<a href="'.$f.'"'.($f===$cur?' class="on"':'').'>'.$t.'</a>';}
 return $o.'</nav>';}
/** Tiêu đề trang con: ph(tiêu đề, mô tả, HTML thêm) */
function ph($t,$sub='',$extra=''){$im=$GLOBALS['ph_img']??'';$ph=$im?'<section class="ph phi" style="background:'.h($GLOBALS['ph_ov']??'linear-gradient(90deg,#0b1033f2 0%,#0b1033c4 48%,#0b103366 100%)').',url(\''.h($im).'\') center/cover">':'<section class="ph">';return $ph.'<div class="c"><div class="crumb"><a href="index.php">Trang chủ</a> / '.h($t).'</div><h1>'.h($t).'</h1>'.($sub?'<p>'.h($sub).'</p>':'').$extra.facts_strip().'</div></section>';}
function search_form($q,$type,$slot,$action='tim-san.php#san'){$o='<form class="search" method="get" action="'.$action.'"><div><label>Tên sân / địa chỉ</label><input name="q" value="'.h($q).'" placeholder="VD: S5.1 Camp Nou, Sơn Dương..."></div><div><label>Loại sân</label><select name="type"><option value="0">Tất cả</option>';
 foreach([5,7,11] as $t)$o.="<option value=$t".($type==$t?' selected':'').">Sân $t người</option>";
 $o.='</select></div><div><label>Khung giờ hôm nay</label><select name="slot">';
 foreach([0=>'Tất cả khung giờ',1=>'Sáng (6h–11h)',2=>'Chiều (14h–17h)',3=>'Giờ vàng tối (17h–22h)',4=>'Đêm (22h+)'] as $k=>$v)$o.="<option value=$k".($slot==$k?' selected':'').">$v</option>";
 return $o.'</select></div><button>Tìm sân</button></form>';}
function news_card($n){$k=crc32($n['category'])%4;return '<a class="nc" href="tin-tuc.php?id='.$n['id'].'"><div class="nt n'.$k.'"><span>'.h($n['category']).'</span></div><div class="nb"><h3>'.h($n['title']).'</h3><p>'.h($n['summary']).'</p><small>'.date('d/m/Y',strtotime($n['created_at'])).'</small></div></a>';}
function logo_svg(){return '<svg viewBox="0 0 40 46" aria-hidden="true"><defs><clipPath id="lgc"><path d="M3 2h34v22c0 10-7.5 16.5-17 20C10.5 40.5 3 34 3 24z"/></clipPath></defs><g clip-path="url(#lgc)"><rect x="3" y="0" width="8.5" height="46" fill="#004d98"/><rect x="11.5" y="0" width="8.5" height="46" fill="#a50044"/><rect x="20" y="0" width="8.5" height="46" fill="#004d98"/><rect x="28.5" y="0" width="8.5" height="46" fill="#a50044"/><rect x="3" y="0" width="34" height="11" fill="#0b1033"/><rect x="3" y="11" width="34" height="1.6" fill="#edbb00"/></g><path d="M3 2h34v22c0 10-7.5 16.5-17 20C10.5 40.5 3 34 3 24z" fill="none" stroke="#edbb00" stroke-width="1.8" stroke-linejoin="round"/><circle cx="20" cy="27" r="9.5" fill="#fff" stroke="#0b1033" stroke-width="1.2"/><path d="M20 22.3l4.2 3-1.6 4.9h-5.2l-1.6-4.9z" fill="#0b1033"/><path d="M20 22.3V18M24.2 25.3l4-1.3M22.6 30.2l2.5 3.3M17.4 30.2l-2.5 3.3M15.8 25.3l-4-1.3" stroke="#0b1033" stroke-width="1.1" fill="none" stroke-linecap="round"/><g fill="#edbb00"><circle cx="12" cy="6.2" r="1.3"/><circle cx="20" cy="6.2" r="1.3"/><circle cx="28" cy="6.2" r="1.3"/></g></svg>';}
function head($title,$full=false){$u=user();$GLOBALS['full']=$full;
echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="icon" type="image/svg+xml" href="assets/img/logo.svg"><meta name="theme-color" content="#004d98"><title>'.h($title).' | '.SITE_NAME.'</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap"><link rel="stylesheet" href="assets/style.css?v='.@filemtime(__DIR__.'/assets/style.css').'"></head><body>
'.site_header().($full?'':'<main class="c">');}
function foot(){echo related_block();echo !empty($GLOBALS['rvm'])?review_modal():'';echo (!empty($GLOBALS['full'])?'':'</main>').'<footer><div class="c"><div class="g"><div><h4>'.SITE_NAME.'</h4><p>Hệ thống quản lý và cho thuê sân cỏ nhân tạo: xem lịch trống theo giờ, giá minh bạch, đặt sân nhanh chóng.</p><p>Hotline / Zalo: '.h(SITE_PHONE).'<br>Email: '.h(SITE_MAIL).'<br>Địa chỉ: '.h(SITE_ADDR).'</p></div><div><h4>Người chơi</h4><a href="tim-san.php#san">Tìm sân</a><a href="tim-san.php?type=5#san">Sân 5 người</a><a href="tim-san.php?type=7#san">Sân 7 người</a><a href="tim-san.php?type=11#san">Sân 11 người</a><a href="adidas.php">Sản phẩm adidas</a><a href="quang-cao.php">Quảng cáo cùng '.SITE_NAME.'</a></div><div><h4>Tài khoản</h4><a href="tai-khoan.php">Đăng nhập / Đăng ký</a><a href="tai-khoan.php">Lịch sử đặt sân</a><a href="hoi-vien.php">Gói hội viên</a><a href="cua-hang.php">Cửa hàng tại sân</a><a href="tim-doi-thu.php">Tìm đối thủ</a><a href="hoi-dap.php">Câu hỏi thường gặp</a><a href="ho-tro.php">Trung tâm hỗ trợ</a></div><div><h4>Hoạt động</h4><a href="hoat-dong.php#team-building">Team building</a><a href="hoat-dong.php#concert">Concert ngoài trời</a><a href="hoat-dong.php#tennis">Tennis sân cỏ</a><a href="hoat-dong.php#giai-dau">Giải đấu phong trào</a></div></div><div class="cp">© '.date('Y').' '.SITE_NAME.' – Đồ án quản lý & cho thuê sân cỏ nhân tạo</div></div></footer>'.support_widget().side_ads().'<script src="assets/fx.js?v='.@filemtime(__DIR__.'/assets/fx.js').'" defer></script></body></html>';}

/** Hoạt động và loại sân phù hợp: slug => [tên, nhóm, mô tả, nhãn sân, [loại sân phù hợp], tên ngắn] */
function activities(){return [
 'team-building'=>['Team building doanh nghiệp','Gắn kết đội nhóm','Trò chơi vận động, thi đấu bóng đá mini, kéo co và tiệc ngoài trời cho công ty, trường học. Sân 7 người đủ rộng cho nhiều đội chơi luân phiên.','Sân 7 người',[7],'Team building'],
 'concert'=>['Concert & âm nhạc ngoài trời','Sự kiện','Sân 11 người rộng nhất nên dùng làm khu biểu diễn: sân khấu, âm thanh, ánh sáng, khán giả. Cần khảo sát nguồn điện, an ninh và bảo vệ mặt cỏ trước khi chốt lịch.','Sân 11 người',[11],'Concert'],
 'tennis'=>['Tennis trên sân cỏ nhân tạo','Thể thao','Sân 7 người đủ chỗ kẻ vạch và căng lưới cho tennis giải trí, tập luyện theo nhóm. Liên hệ để được tư vấn cách bố trí và khung giờ.','Sân 7 người',[7],'Tennis cỏ'],
 'giai-dau'=>['Giải bóng đá phong trào','Giải đấu','Giải một ngày hoặc cuối tuần cho công ty, trường, khu phố: giải mini trên sân 5 người hoặc trận đủ đội hình trên sân 11 người.','Sân 5 hoặc sân 11 người',[5,11],'Giải đấu'],
 'the-duc'=>['Yoga, aerobic & thể dục nhóm','Sức khỏe','Buổi sáng sớm hoặc cuối chiều mát: lớp yoga, aerobic, cầu lông cho nhóm nhỏ trên sân 5 người, mặt cỏ phẳng và gần gũi.','Sân 5 người',[5],'Thể dục nhóm'],
 'tiec'=>['Sinh nhật, họp lớp & dã ngoại','Gia đình – bạn bè','Tiệc nướng ngoài trời, trò chơi tập thể, họp lớp quy mô nhỏ trên sân 5 người có đèn chiếu sáng buổi tối.','Sân 5 người',[5],'Tiệc & họp lớp'],
];}
function act_fields($a){global $pdo;static $all=null;if($all===null)$all=$pdo->query("SELECT id,name,type FROM fields WHERE status='active' ORDER BY type,id")->fetchAll();$o=[];foreach($all as $f)if(in_array((int)$f['type'],$a[4],true))$o[]='<a href="dat-san.php?id='.$f['id'].'">'.h($f['name']).'</a>';return $o;}
function use_chips($type){$o='';foreach(activities() as $k=>$a)if(in_array((int)$type,$a[4],true))$o.='<a href="hoat-dong.php#'.h($k).'">'.h($a[5]).'</a>';return $o?'<div class="uses"><small>Phù hợp:</small>'.$o.'</div>':'';}
function act_card($k,$a,$full=false){$t=$full?'article':'a';
 $o='<'.$t.' class="act" '.($full?'id="'.h($k).'"':'href="hoat-dong.php#'.h($k).'"').'><span class="tag">'.h($a[1]).'</span><h3>'.h($a[0]).'</h3><p>'.h($a[2]).'</p><small>Sân gợi ý: '.h($a[3]).'</small>';
 if($full){$fl=act_fields($a);$o.='<div class="uses">'.($fl?implode('',$fl):'<span>Chưa có sân phù hợp đang hoạt động</span>').'</div><div class="ac"><a class="btn" href="lien-he.php?hd='.h($k).'">Nhận tư vấn</a><a class="btn o" href="tim-san.php?type='.(int)$a[4][0].'#san">Xem sân</a></div>';}
 return $o.'</'.$t.'>';}

/** Dải thông tin nhanh ở đầu mỗi trang phụ */
function facts_strip(){global $pdo;if(isset($_GET['id']))return '';$s=basename($_SERVER['SCRIPT_NAME']);
 $n=(int)$pdo->query("SELECT COUNT(*) FROM fields WHERE status='active'")->fetchColumn();
 $min=(int)$pdo->query("SELECT MIN(price_normal) FROM fields WHERE status='active'")->fetchColumn();
 $nn=(int)$pdo->query("SELECT COUNT(*) FROM news WHERE status='published'")->fetchColumn();
 $open=OPEN_HOUR.'h–'.CLOSE_HOUR.'h';
 $F=['tim-san.php'=>[[$n.' sân','đang hoạt động'],[$open,'mở cửa mỗi ngày'],['Từ '.money($min),'mỗi giờ (giá thường)'],['Tối đa '.MAX_HOURS.' giờ','mỗi lần đặt']],
 'hoat-dong.php'=>[[count(activities()).' hoạt động','ngoài đá bóng'],['3 loại sân','5, 7 và 11 người'],[$open,'khung giờ tổ chức'],['Tư vấn riêng','báo giá theo yêu cầu']],
 'bang-gia.php'=>[['Trước '.PEAK_FROM.'h','giá giờ thường'],['Từ '.PEAK_FROM.'h','giá giờ cao điểm'],['Tối đa '.MAX_HOURS.' giờ','mỗi lần đặt'],['Xem trước','tổng tiền khi đặt']],
 'huong-dan.php'=>[['3 bước','tìm sân, chọn giờ, chờ xác nhận'],['Chờ xác nhận','trạng thái đơn mới'],['Tự hủy được','đơn đang chờ xác nhận'],['Theo dõi','trong mục Tài khoản']],
 'hoi-dap.php'=>[['Giá & giờ','cách tính tiền'],['Đặt & hủy','quy định đơn'],['Sự kiện','team building, concert'],['Liên hệ','nếu chưa có câu trả lời']],
 'lien-he.php'=>[[SITE_PHONE,'hotline / Zalo'],[$open,'giờ mở cửa'],['Sơn Dương','Tuyên Quang'],['Nhận tư vấn','hoạt động & sự kiện']],
 'tin-tuc.php'=>[[$nn.' bài viết','đang hiển thị'],['Thông báo','giờ mở cửa, giá'],['Kinh nghiệm','chọn sân, chọn giày'],['Hướng dẫn','đặt sân online']],
 'gioi-thieu.php'=>[[$n.' sân','5, 7 và 11 người'],[$open,'mỗi ngày'],[count(activities()).' hoạt động','ngoài đá bóng'],['Đặt online','xem lịch trống']]];
 if(empty($F[$s]))return '';$o='<div class="facts">';foreach($F[$s] as $x)$o.='<div><b>'.h($x[0]).'</b><span>'.h($x[1]).'</span></div>';return $o.'</div>';}
/** Gợi ý 3 trang nên xem tiếp ở cuối mỗi trang phụ */
function related_block(){$s=basename($_SERVER['SCRIPT_NAME']);if(isset($_GET['id']))return '';
 $T=['gioi-thieu.php'=>['Về chúng tôi','Giới thiệu Camp Nou','Cơ sở vật chất, loại sân và giờ mở cửa.'],'tim-san.php'=>['Đặt sân','Tìm sân trống','Lọc theo loại sân, khung giờ và bản đồ.'],'hoat-dong.php'=>['Sự kiện','Hoạt động trên sân','Team building, concert, tennis và nhiều hơn.'],'bang-gia.php'=>['Chi phí','Bảng giá','Giá giờ thường và giờ cao điểm.'],'huong-dan.php'=>['Hỗ trợ','Hướng dẫn đặt sân','Từng bước đặt, theo dõi và hủy đơn.'],'hoi-dap.php'=>['Hỗ trợ','Câu hỏi thường gặp','Giải đáp nhanh trước khi đặt.'],'lien-he.php'=>['Liên hệ','Gửi yêu cầu tư vấn','Lịch cố định, sự kiện, quảng cáo.']];
 $R=['tim-san.php'=>['bang-gia.php','huong-dan.php','hoat-dong.php'],'hoat-dong.php'=>['tim-san.php','bang-gia.php','lien-he.php'],'bang-gia.php'=>['tim-san.php','huong-dan.php','hoat-dong.php'],'tin-tuc.php'=>['hoat-dong.php','huong-dan.php','lien-he.php'],'huong-dan.php'=>['hoi-dap.php','tim-san.php','lien-he.php'],'hoi-dap.php'=>['huong-dan.php','bang-gia.php','lien-he.php'],'lien-he.php'=>['hoi-dap.php','huong-dan.php','tim-san.php'],'gioi-thieu.php'=>['tim-san.php','hoat-dong.php','bang-gia.php']];
 if(empty($R[$s]))return '';$o='<section class="s alt-bg"><div class="c"><h2>Xem tiếp</h2><p class="sub">Các trang liên quan đến nội dung bạn đang xem</p><div class="acts">';
 foreach($R[$s] as $p){$t=$T[$p];$o.='<a class="act" href="'.$p.'"><span class="tag">'.h($t[0]).'</span><h3>'.h($t[1]).'</h3><p>'.h($t[2]).'</p></a>';}
 return $o.'</div></div></section>';}

/** Thứ trong tuần bằng tiếng Việt: vn_dow('2026-12-01') -> T3, vn_dow(..., true) -> Thứ ba */
function vn_dow($d,$full=false){$a=$full?['Chủ nhật','Thứ hai','Thứ ba','Thứ tư','Thứ năm','Thứ sáu','Thứ bảy']:['CN','T2','T3','T4','T5','T6','T7'];return $a[(int)date('w',strtotime($d))];}

/** Đánh giá bấm được: mở hộp thoại xem đầy đủ. $r cần các khóa: un (tên khách), fn (tên sân), field_id, rating, comment, created_at */
function rv_json($r){$t=strtotime($r['created_at']);
 return h(json_encode(['n'=>mask_name($r['un']),'f'=>$r['fn'],'fid'=>(int)$r['field_id'],'s'=>(int)$r['rating'],'st'=>stars($r['rating']),'c'=>(string)$r['comment'],'d'=>vn_dow(date('Y-m-d',$t),true).', '.date('d/m/Y',$t).' lúc '.date('H:i',$t),'i'=>mb_strtoupper(mb_substr(trim($r['un']),0,1))],JSON_UNESCAPED_UNICODE));}
function review_card($r){$GLOBALS['rvm']=1;$t=strtotime($r['created_at']);
 return '<article class="rv rvc" tabindex="0" role="button" aria-haspopup="dialog" data-rv="'.rv_json($r).'"><div class="rvh"><span class="av sm">'.h(mb_strtoupper(mb_substr(trim($r['un']),0,1))).'</span><div><b>'.h(mask_name($r['un'])).'</b><br><small>'.h($r['fn']).'</small></div></div><div class="rvm">'.stars($r['rating']).'<small>'.date('d/m/Y · H:i',$t).'</small></div><p class="rvt">'.h($r['comment']).'</p><span class="more">Xem chi tiết →</span></article>';}
function review_row($r){$GLOBALS['rvm']=1;$t=strtotime($r['created_at']);$has=$r['comment']!==''&&$r['comment']!==null;
 return '<div class="rvi rvc" tabindex="0" role="button" aria-haspopup="dialog" data-rv="'.rv_json($r).'"><span class="av sm">'.h(mb_strtoupper(mb_substr(trim($r['un']),0,1))).'</span><div><b>'.h(mask_name($r['un'])).'</b> '.stars($r['rating']).' <small>'.date('d/m/Y · H:i',$t).'</small>'.($has?'<p class="rvt">'.h($r['comment']).'</p><span class="more">Xem chi tiết →</span>':'').'</div></div>';}
function review_modal(){return '<dialog class="rvd" id="rvd" aria-labelledby="rvdN"><div class="rvd-b"><button type="button" class="rvd-x" aria-label="Đóng">×</button>'
 .'<div class="rvd-h"><span class="av" id="rvdA"></span><div><b id="rvdN"></b><small id="rvdD"></small></div></div><div class="rvd-s" id="rvdS"></div><p class="rvd-c" id="rvdC"></p>'
 .'<div class="rvd-f"><span>Sân đã đặt: <b id="rvdF"></b></span><a class="btn" id="rvdL" href="#">Xem sân &amp; đặt</a></div></div></dialog>'
 .'<script>(function(){var d=document.getElementById("rvd");if(!d||!d.showModal)return;var g=function(i){return document.getElementById(i)};'
 .'function open(el){var v;try{v=JSON.parse(el.getAttribute("data-rv"))}catch(e){return}g("rvdA").textContent=v.i;g("rvdN").textContent=v.n;g("rvdD").textContent=v.d;g("rvdS").innerHTML=v.st+" <b>"+v.s+"/5</b>";g("rvdC").textContent=v.c||"Khách chỉ chấm sao, không để lại nhận xét.";g("rvdF").textContent=v.f;g("rvdL").href="dat-san.php?id="+v.fid;d.showModal()}'
 .'document.addEventListener("click",function(e){var c=e.target.closest&&e.target.closest(".rvc");if(c&&!e.target.closest("a"))open(c)});'
 .'document.addEventListener("keydown",function(e){if((e.key==="Enter"||e.key===" ")&&e.target.classList&&e.target.classList.contains("rvc")){e.preventDefault();open(e.target)}});'
 .'d.addEventListener("click",function(e){if(e.target===d||e.target.closest(".rvd-x"))d.close()});})();</script>';}

/** Banner quảng cáo hai bên trang (chỉ hiện khi màn hình rộng >= 1600px). Thay bằng ảnh thật: chép ảnh vào assets/ads/ với tên
 *  trai-1, trai-2, phai-1, phai-2 (.jpg/.png/.webp, khuyên dùng 400x500px) – ảnh sẽ tự thay thẻ quảng cáo mẫu cùng vị trí. Sửa nội dung mẫu ở mảng $ads bên dưới. */
function side_ads(){$s=basename($_SERVER['SCRIPT_NAME']);if(strpos($s,'admin')===0||in_array($s,['tai-khoan.php','cai-dat.php'],true))return '';
 $ic=['shoe'=>'<path d="M3 17c0-4 1.5-7 4-7l3 2.2 4 1.2c3 .4 6 1.8 6 4.6V19H3z"/><path d="M3 19h18M10 12.2l1.4-2M13 13.4l1.2-1.8"/>',
  'shirt'=>'<path d="M8 3 3 6l2 4 3-1v12h8V9l3 1 2-4-5-3a4 4 0 0 1-8 0z"/>',
  'ball'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7.5l3.6 2.6-1.4 4.2H9.8L8.4 10.1z"/><path d="M12 7.5V3M15.6 10.1l4.2-1.4M14.2 14.3l2.6 3.7M9.8 14.3L7.2 18M8.4 10.1L4.2 8.7"/>',
  'bottle'=>'<path d="M10 2h4v3l2 3v13a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V8l2-3z"/><path d="M8 13h8M8 17h8"/>'];
 $ads=['trai'=>[
  ['t1','shirt','adidas · Áo đấu','Áo đấu sân nhà','Thoáng khí, nhanh khô cho trận đá buổi tối.','Xem ngay','adidas.php'],
  ['t2','shirt','adidas · Đồ tập','Áo tập thoáng khí','Nhẹ và nhanh khô cho buổi tập nhóm.','Xem ngay','adidas.php']],
 'phai'=>[
  ['t3','shoe','Nike · Jordan','Jordan Sixty Plus Low','Dáng thấp, gọn chân cho ngày thường.','Xem thêm'],
  ['t4','shoe','Nike · Tennis','Giày tennis','Gọn nhẹ, dễ phối khi ra sân.','Xem thêm']]];
 $o='';
 foreach($ads as $side=>$list){$o.='<aside class="rail rail-'.($side==='trai'?'l':'r').'" aria-label="Quảng cáo"><button type="button" class="rail-x" aria-label="Ẩn quảng cáo">Ẩn quảng cáo ×</button>';
  foreach($list as $i=>$a){$k=$side.'-'.($i+1);$img='';foreach(['jpg','jpeg','png','webp','gif'] as $e)if(is_file(__DIR__.'/assets/ads/'.$k.'.'.$e)){$img='assets/ads/'.$k.'.'.$e;break;}
   $href=$a[6]??('lien-he.php?qc='.urlencode($a[3]));
   if($img)$o.='<a class="ad ad-img" href="'.h($href).'" rel="sponsored"><span class="ad-tag">Quảng cáo</span><div class="ad-pic"><img src="'.h($img).'" alt="'.h($a[3]).'" loading="lazy"></div><div class="ad-txt"><small>'.h($a[2]).'</small><b>'.h($a[3]).'</b><em>'.h($a[5]).' →</em></div></a>';
   else $o.='<a class="ad '.$a[0].'" href="'.h($href).'" rel="sponsored"><span class="ad-tag">Quảng cáo</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ic[$a[1]].'</svg><small>'.h($a[2]).'</small><b>'.h($a[3]).'</b><p>'.h($a[4]).'</p><em>'.h($a[5]).' →</em></a>';}
  $o.='</aside>';}
 return $o.'<script>(function(){var d=document.documentElement;try{if(sessionStorage.getItem("adOff"))d.classList.add("rails-off")}catch(e){}document.querySelectorAll(".rail-x").forEach(function(b){b.onclick=function(){d.classList.add("rails-off");try{sessionStorage.setItem("adOff","1")}catch(e){}}})})();</script>';}

/** Biểu tượng SVG nét mảnh dùng chung (viewBox 24x24). svg_ico('shoe') */
function svg_ico($k,$cls=''){static $m=[
 'shoe'=>'<path d="M3 17c0-4 1.5-7 4-7l3 2.2 4 1.2c3 .4 6 1.8 6 4.6V19H3z"/><path d="M3 19h18M10 12.2l1.4-2M13 13.4l1.2-1.8"/>',
 'shirt'=>'<path d="M8 3 3 6l2 4 3-1v12h8V9l3 1 2-4-5-3a4 4 0 0 1-8 0z"/>',
 'ball'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7.5l3.6 2.6-1.4 4.2H9.8L8.4 10.1z"/><path d="M12 7.5V3M15.6 10.1l4.2-1.4M14.2 14.3l2.6 3.7M9.8 14.3L7.2 18M8.4 10.1L4.2 8.7"/>',
 'bottle'=>'<path d="M10 2h4v3l2 3v13a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V8l2-3z"/><path d="M8 13h8M8 17h8"/>',
 'glove'=>'<path d="M8 21v-6L6 9a1.4 1.4 0 0 1 2.6-.8L10 11V4.5a1.4 1.4 0 0 1 2.8 0V10m0-3.5a1.4 1.4 0 0 1 2.8 0V10m0-2a1.4 1.4 0 0 1 2.8 0v6c0 4-2 7-6 7H8"/>',
 'shield'=>'<path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6z"/>',
 'bag'=>'<rect x="3" y="8" width="18" height="12" rx="3"/><path d="M8 8V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>',
 'users'=>'<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M16 14.2c2.9.2 5 2.5 5 5.8"/>',
 'music'=>'<path d="M9 18V5l11-2v13"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="17.5" cy="16" r="2.5"/>',
 'tennis'=>'<circle cx="12" cy="12" r="9"/><path d="M5.5 5.5c3.5 3.5 3.5 9.5 0 13M18.5 5.5c-3.5 3.5-3.5 9.5 0 13"/>',
 'trophy'=>'<path d="M8 4h8v5a4 4 0 0 1-8 0zM8 6H4v1a4 4 0 0 0 4 4M16 6h4v1a4 4 0 0 1-4 4M12 13v4M8 21h8M10 17h4"/>',
 'pulse'=>'<path d="M3 12h4l2-6 4 12 2-6h6"/>',
 'party'=>'<path d="M4 21h16M6 21v-7h12v7M6 14c2-2 4 2 6 0s4 2 6 0M12 10V6"/><path d="M12 6c-1-1.5 0-3 0-3s1 1.5 0 3z"/>'];
 return '<svg class="'.$cls.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($m[$k]??'').'</svg>';}

/** Hai banner quảng cáo sản phẩm giữa trang chủ: pb_banner('adidas') và pb_banner('nike').
 *  Mỗi sản phẩm: [tên, nhóm, kiểu hình minh họa vẽ sẵn bằng PHP, giá (tùy chọn)]. Muốn dùng ảnh thật (khi được hãng cho phép),
 *  chép assets/ads/adidas/sp-1.jpg ... sp-4.jpg hoặc assets/ads/nike/sp-1.jpg ... sp-3.jpg – ảnh tự thay hình minh họa cùng vị trí. */
function pb_banner($k){static $B=null;if($B===null)$B=[
 'adidas'=>['cls'=>'pb-a','brand'=>'adidas','dir'=>'adidas','qc'=>'Banner giữa trang chủ – adidas',
  'title'=>'Cả đội một màu áo, ra sân là thấy khác','text'=>'Áo đấu, áo tập và đồ khởi động adidas: chọn đồng bộ cho đội 5, 7 hay 11 người trước giờ bóng lăn.',
  'cta'=>['Xem áo đấu','adidas.php',0],'cta2'=>['adidas.com.vn','https://www.adidas.com.vn/vi',1],
  'items'=>[['Áo đấu sân nhà','Nam · Hiệu năng cao',['jersey',['#0b7a43','#0b7a43','#d3202f','#ffffff','tonal']]],['Áo đấu trẻ em','Trẻ em · Hiệu năng cao',['jersey',['#c8102e','#1d2f6f','#f5c400','#ffffff','pin']]],['Áo bản đặc biệt','Nam · Originals',['jersey',['#17171b','#17171b','#c4a25a','#c4a25a','lattice']]],['Áo tập & khởi động','Nam · Hiệu năng cao',['jersey',['#f4f6f9','#2c5fd3','#2c5fd3','#2c5fd3','band']]]]],
 'nike'=>['cls'=>'pb-b','brand'=>'Nike','dir'=>'nike','qc'=>'Banner giữa trang chủ – Nike',
  'title'=>'Giày Nike gọn nhẹ cho buổi tập ở Camp Nou','text'=>'Từ giày tennis đến sneaker thường ngày: chọn đôi ôm chân, êm khi đổi hướng liên tục trước và sau giờ ra sân.',
  'cta'=>['Xem giày tennis','https://www.nike.com/vn',1],'cta2'=>['Hoạt động tennis','hoat-dong.php#tennis',0],
  'items'=>[['Giày tennis','Nike · Tennis',['shoe',['#3b5a45','#d7c46a','#c9ae42','#6b5a12','#2c4434','#1b2a20']]],['Jordan Sixty Plus Low','Nike · Jordan',['shoe',['#a9c2b6','#1c1c1f','#f4f4f1','#9aa3a8','#8fae9f','#6f8f7f']]],['Giày thể thao Nike','Nike · Sneaker',['shoe',['#f2f0ea','#e4c9bb','#c98c4a','#7a4a1a','#e0ddd5','#b9a99a']]]]]];
 $b=$B[$k]??null;if(!$b)return '';
 $lk=function($a){return 'href="'.h($a[1]).'"'.($a[2]?' target="_blank" rel="noopener sponsored"':'');};
 $o='<article class="pb '.$b['cls'].'" aria-label="Quảng cáo '.h($b['brand']).'"><header class="pb-bar"><span class="pb-lab">Quảng cáo</span><b class="pb-brand">'.h($b['brand']).'</b><a class="pb-adv" href="lien-he.php?qc='.urlencode($b['qc']).'">Đặt banner tại đây</a></header><div class="pb-body">';
 $tx='<div class="pb-tx"><h2 class="pb-h">'.h($b['title']).'</h2><p>'.h($b['text']).'</p><div class="pb-ac"><a class="btn w" '.$lk($b['cta']).'>'.h($b['cta'][0]).($b['cta'][2]?' ↗':'').'</a><a class="btn o2" '.$lk($b['cta2']).'>'.h($b['cta2'][0]).($b['cta2'][2]?' ↗':'').'</a></div></div>';
 $tl='<div class="pb-tiles pb-n'.count($b['items']).'">';
 foreach($b['items'] as $i=>$it){$img='';foreach(['jpg','jpeg','png','webp'] as $e)if(is_file(__DIR__.'/assets/ads/'.$b['dir'].'/sp-'.($i+1).'.'.$e)){$img='assets/ads/'.$b['dir'].'/sp-'.($i+1).'.'.$e;break;}
  $tl.='<a class="pb-t" '.$lk($b['cta']).'><span class="pb-plate'.($img?' ph':'').'"><img src="'.h($img?:pb_art($it[2])).'" alt="" loading="lazy"></span><b>'.h($it[0]).'</b><small>'.h($it[1]).'</small>'.(!empty($it[3])?'<em>'.h($it[3]).'</em>':'').'</a>';}
 $tl.='</div>';
 $o.=($k==='nike'?$tl.$tx:$tx.$tl).'</div><p class="pb-note">Hình sản phẩm mang tính minh họa. Mẫu mã, giá và ưu đãi theo website chính thức của thương hiệu.</p></article>';
 return $o;}

/** Hình minh họa sản phẩm vẽ bằng SVG, trả về data URI để dùng trong <img> (không cần tệp ảnh đi kèm). */
function pb_art($spec){[$t,$a]=$spec;
 if($t==='jersey'){[$body,$sl,$trim,$pc,$pt]=$a;$p='';
  if($pt==='pin')for($x=66;$x<140;$x+=12)$p.='<rect x="'.$x.'" y="20" width="5" height="190" fill="'.$pc.'" opacity=".22"/>';
  elseif($pt==='lattice')for($x=-60;$x<200;$x+=16)$p.='<path d="M'.$x.' 20 L'.($x+90).' 210" stroke="'.$pc.'" stroke-width="1.6" opacity=".55"/><path d="M'.($x+90).' 20 L'.$x.' 210" stroke="'.$pc.'" stroke-width="1.6" opacity=".55"/>';
  elseif($pt==='tonal')for($x=-40;$x<200;$x+=22)$p.='<path d="M'.$x.' 20 L'.($x+60).' 210" stroke="'.$pc.'" stroke-width="7" opacity=".10"/>';
  elseif($pt==='band')$p='<rect x="40" y="104" width="120" height="16" fill="'.$pc.'" opacity=".9"/>';
  $B='M66 26 L62 90 L62 196 Q100 204 138 196 L138 90 L134 26 Q100 52 66 26 Z';$L='M66 26 L14 62 L36 104 L62 90 Z';$R='M134 26 L186 62 L164 104 L138 90 Z';
  $svg='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 220"><defs><clipPath id="c"><path d="'.$B.'"/><path d="'.$L.'"/><path d="'.$R.'"/></clipPath><linearGradient id="sh" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".14"/><stop offset="1" stop-color="#000" stop-opacity=".18"/></linearGradient></defs>'
   .'<path d="'.$B.'" fill="'.$body.'"/><path d="'.$L.'" fill="'.$sl.'"/><path d="'.$R.'" fill="'.$sl.'"/>'
   .'<g clip-path="url(#c)">'.$p.'<rect width="200" height="220" fill="url(#sh)"/><path d="M66 26 L62 90 M134 26 L138 90" stroke="#000" stroke-opacity=".14" stroke-width="2" fill="none"/></g>'
   .'<path d="M14 62 L36 104 M186 62 L164 104" stroke="'.$trim.'" stroke-width="7" stroke-linecap="round" fill="none"/><path d="M62 196 Q100 204 138 196" stroke="'.$trim.'" stroke-width="3" fill="none"/><path d="M66 26 Q100 52 134 26" stroke="'.$trim.'" stroke-width="8" stroke-linecap="round" fill="none"/></svg>';
 }else{
  $svg=str_replace(['@U@','@A@','@S@','@L@','@T@','@O@'],$a,<<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 20 240 104">
<defs><clipPath id="u"><path d="M20 97 C16 76 19 52 28 36 C38 30 54 33 66 43 L78 49 L98 45 C114 57 132 63 154 67 C188 71 214 79 226 92 L228 97 Z"/></clipPath><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".16"/><stop offset="1" stop-color="#000" stop-opacity=".16"/></linearGradient></defs>
<path d="M12 97 L14 108 Q15 117 26 118 L206 115 Q227 113 230 101 L228 94 Z" stroke="#0000002e" stroke-width="1.2" fill="@S@"/>
<path d="M14 105 L229 100" stroke="@L@" stroke-width="2" opacity=".5"/><path d="M20 112 Q120 112 222 108" stroke="@L@" stroke-width="1.5" opacity=".35" fill="none"/>
<path d="M20 97 C16 76 19 52 28 36 C38 30 54 33 66 43 L78 49 L98 45 C114 57 132 63 154 67 C188 71 214 79 226 92 L228 97 Z" fill="@U@"/>
<g clip-path="url(#u)"><path d="M20 97 C16 76 19 52 28 36 L46 38 C42 56 42 78 44 99 Z" fill="@A@"/>
<path d="M56 99 C98 84 142 76 176 77 Q182 81.5 176 86 C144 87 104 95 62 103 Z" fill="@A@"/>
<path d="M170 66 C196 70 216 80 228 92 L228 98 L170 98 Z" fill="@O@" opacity=".5"/>
<g stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".92"><path d="M104 47 L108 57"/><path d="M114 52 L118 62"/><path d="M125 57 L129 67"/><path d="M136 61 L140 71"/><path d="M147 64 L151 74"/></g>
<rect x="0" y="20" width="240" height="104" fill="url(#g)"/></g>
<path d="M66 43 C66 28 84 20 95 25 L100 46 L78 49 Z" fill="@T@"/>
<path d="M28 36 C38 30 54 33 66 43" stroke="#000" stroke-opacity=".18" stroke-width="3" fill="none"/>
</svg>
SVG
  );}
 return 'data:image/svg+xml;base64,'.base64_encode($svg);}

/** Mini map tĩnh cho thẻ sân: một ô ảnh vệ tinh Esri (zoom 17) + ghim đúng vị trí. Cần Internet; không có thì hiện nền xanh. */
function map_thumb($lat,$lng,$z=17){
 $n=2**$z;$x=($lng+180)/360*$n;$r=deg2rad($lat);$y=(1-log(tan($r)+1/cos($r))/M_PI)/2*$n;
 $tx=(int)floor($x);$ty=(int)floor($y);$fx=$x-$tx;$fy=$y-$ty;$p=max(0,min(1,($fy-0.25)/0.5));
 $u='https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/'.$z.'/'.$ty.'/'.$tx;
 return '<div class="mm" role="img" aria-label="Vị trí sân trên bản đồ" style="background-image:url(\''.$u.'\');background-position:0 '.round($p*100,1).'%"><span class="mp" style="left:'.round($fx*100,1).'%;top:'.round((2*$fy-$p)*100,1).'%"></span><em>Xem trên bản đồ</em></div>';}
