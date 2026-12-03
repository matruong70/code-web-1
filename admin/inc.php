<?php
// Khu vực quản trị TÁCH RIÊNG khỏi website khách: phiên đăng nhập riêng ($_SESSION['adm']).
require dirname(__DIR__).'/config.php';
function admin_user(){return $_SESSION['adm']??null;}
function need_admin(){global $pdo;$a=admin_user();
 if($a&&(time()-(int)($_SESSION['adm_t']??time()))>7200){unset($_SESSION['adm'],$_SESSION['adm_t']);flash('Phiên quản trị đã hết hạn do không hoạt động. Vui lòng đăng nhập lại.',false);$a=null;}
 if($a){$s=$pdo->prepare("SELECT 1 FROM users WHERE id=? AND role='admin'");$s->execute([$a['id']]);if($s->fetchColumn()){$_SESSION['adm_t']=time();return;}unset($_SESSION['adm'],$_SESSION['adm_t']);}
 $_SESSION['anext']=basename($_SERVER['SCRIPT_NAME']);header('Location: dang-nhap.php');exit;}
function adm_ico($n){$p=['cal'=>'<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 10h18M8 2v4M16 2v4"/>','news'=>'<path d="M4 5h12a2 2 0 0 1 2 2v12H6a2 2 0 0 1-2-2z"/><path d="M18 9h2v8a2 2 0 0 1-2 2M8 9h6M8 13h6M8 16h3"/>','store'=>'<path d="M3 9l1.6-5h14.8L21 9"/><path d="M4 9v11h16V9M9 20v-6h6v6"/>','user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>','users'=>'<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-6 7-6s7 2.5 7 6M16 4.5a3.5 3.5 0 0 1 0 7M18 14c2.5.6 4 2.6 4 6"/>','help'=>'<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/><path d="M20 20c0 1.2-1.6 2-4 2h-2"/>','db'=>'<ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>','ext'=>'<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>','out'=>'<path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/>','hist'=>'<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>'];
 return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($p[$n]??'').'</svg>';}
function admin_menu(){return '';} // menu đã chuyển sang thanh bên trái do admin_head() dựng; giữ hàm này để các trang cũ gọi vẫn chạy
function admin_head($title,$bare=false,$nohead=false){global $pdo;$a=admin_user();$cur=basename($_SERVER['SCRIPT_NAME']);
 echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><link rel="icon" type="image/svg+xml" href="../assets/img/logo.svg"><title>'.h($title).' | Quản trị '.SITE_NAME.'</title><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap"><link rel="stylesheet" href="../assets/style.css?v='.@filemtime(dirname(__DIR__).'/assets/style.css').'"></head><body class="adm'.(($bare||$nohead)?' adm-bare':'').'">'."\n";
 if($bare||$nohead)return;
 $np=0;$nt=0;try{$np=(int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();$nt=(int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status='open'")->fetchColumn();}catch(Throwable $e){}
 $groups=['Tổng quan'=>[['index.php','Đơn đặt & sân','cal',$np],['lich-su.php','Lịch sử xác nhận','hist',0]],
  'Nội dung'=>[['noi-dung.php','Tin tức, quảng cáo & liên hệ','news',0],['dich-vu.php','Dịch vụ & quầy','store',0]],
  'Khách hàng'=>[['khach-hang.php','Khách hàng & mật khẩu','user',0],['hoi-vien.php','Hội viên & tìm đối thủ','users',0],['ho-tro.php','Hỗ trợ & đánh giá','help',$nt]],
  'Hệ thống'=>[['du-lieu.php','Sao lưu & nạp dữ liệu','db',0]]];
 $ptitle=$title;foreach($groups as $g)foreach($g as $it)if($it[0]===$cur)$ptitle=$it[1];
 echo '<div class="adm-app"><aside class="adm-side" id="admSide"><a class="adm-brand" href="index.php">'.logo_svg().'<div><b>'.h(SITE_NAME).'</b><small>Khu quản trị</small></div></a><nav class="adm-nav" aria-label="Menu quản trị">';
 foreach($groups as $g=>$items){echo '<div class="adm-grp">'.h($g).'</div>';foreach($items as [$f,$t,$ic,$n])echo '<a href="'.$f.'"'.($f===$cur?' class="on" aria-current="page"':'').'>'.adm_ico($ic).'<span>'.h($t).'</span>'.($n>0?'<em class="nb" title="Cần xử lý">'.($n>99?'99+':$n).'</em>':'').'</a>';}
 echo '</nav><div class="adm-bot"><a href="../index.php" target="_blank" rel="noopener">'.adm_ico('ext').'Xem website</a></div></aside>'
  .'<div class="adm-main"><header class="adm-top"><button type="button" class="adm-burger" id="admBurger" aria-label="Mở menu">☰</button><h1>'.h($ptitle).'</h1><div class="adm-user"><div class="adm-chip"><span class="adm-av">'.h(mb_strtoupper(mb_substr(trim((string)($a['name']??'A')),0,1))).'</span><div><b>'.h($a['name']??'').'</b><small>Quản trị viên</small></div></div><a class="btn o adm-out" href="dang-xuat.php">'.adm_ico('out').'<span>Đăng xuất</span></a></div></header><main class="adm-body">';}
function admin_foot($bare=false){if($bare){echo '</body></html>';return;}
 echo '</main></div></div><script>(function(){var b=document.getElementById("admBurger");if(!b)return;b.onclick=function(e){e.stopPropagation();document.body.classList.toggle("adm-open")};document.addEventListener("click",function(e){if(document.body.classList.contains("adm-open")&&!e.target.closest("#admSide"))document.body.classList.remove("adm-open")});document.addEventListener("keydown",function(e){if(e.key==="Escape")document.body.classList.remove("adm-open")})})();</script></body></html>';}
function fbtn($name,$id,$label,$val='',$danger=false){return '<form method="post" style="display:inline"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.(int)$id.'"><button name="'.$name.'" value="'.h($val).'" class="btn o" style="padding:5px 10px'.($danger?';color:#b91c1c;border-color:#fca5a5':'').'"'.($danger?' onclick="return confirm(\'Xóa?\')"':'').'>'.$label.'</button></form> ';}

/* ===== v27: đổi quyết định đơn đặt sân + lịch sử xác nhận ===== */
function admin_actor(){$a=admin_user();return ['id'=>$a['id']??null,'name'=>$a['name']??'Quản trị viên','role'=>'admin'];}

/** Xử lý POST đổi trạng thái / hoàn tác. Gọi sau check_csrf(); nếu có đơn thì tự chuyển hướng về đúng trang đang mở. */
function handle_booking_post(PDO $pdo){
 if(!isset($_POST['bid']))return;
 $bid=(int)$_POST['bid'];
 $r=isset($_POST['undo'])
  ?booking_undo($pdo,$bid,admin_actor())
  :booking_set_status($pdo,$bid,(string)($_POST['st']??''),admin_actor(),trim((string)($_POST['note']??'')));
 flash($r[1],$r[0]);
 header('Location: '.$_SERVER['REQUEST_URI'].'#b'.$bid);exit;
}

/** Các nút đổi quyết định theo trạng thái hiện tại. $note: thêm ô lý do; $undo: thêm nút Hoàn tác. */
function booking_actions(array $b,bool $note=false,bool $undo=false):string{
 $opts=[
  'pending'=>[['confirmed','Xác nhận','ok'],['cancelled','Hủy đơn','no']],
  'confirmed'=>[['pending','Chuyển về chờ','mid'],['cancelled','Hủy đơn','no']],
  'cancelled'=>[['pending','Mở lại (chờ xác nhận)','mid'],['confirmed','Xác nhận lại','ok']],
 ][$b['status']]??[];
 $o='<form method="post" class="bk-act"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="bid" value="'.(int)$b['id'].'">';
 if($note)$o.='<input name="note" maxlength="255" class="bk-note" placeholder="Lý do / ghi chú (không bắt buộc)" autocomplete="off">';
 foreach($opts as [$v,$l,$c])$o.='<button name="st" value="'.$v.'" class="btn bk-'.$c.'"'.($v==='cancelled'?' onclick="return confirm(\'Hủy đơn này? Bạn có thể mở lại hoặc hoàn tác bất cứ lúc nào.\')"':'').'>'.h($l).'</button>';
 if($undo)$o.='<button name="undo" value="1" class="btn o bk-undo" title="Đưa đơn về trạng thái ngay trước thao tác gần nhất">↶ Hoàn tác</button>';
 return $o.'</form>';
}

/** Dòng thời gian lịch sử của một đơn ($logs: mới nhất trước). */
function booking_timeline(array $logs):string{
 if(!$logs)return '<p class="hint">Chưa có lịch sử cho đơn này (đơn tạo trước khi bật tính năng lịch sử). Từ lần đổi trạng thái tiếp theo, mọi thay đổi sẽ được ghi lại.</p>';
 $roles=['admin'=>'quản trị','customer'=>'khách hàng','system'=>'hệ thống'];
 $o='<ol class="hl">';
 foreach($logs as $l){
  $new=(string)$l['new_status'];$old=$l['old_status'];
  $chg=$old===null
   ?'<span class="bdg b-'.h($new).'">Tạo đơn · '.h(status_label($new)).'</span>'
   :'<span class="bdg b-'.h($old).'">'.h(status_label($old)).'</span><span class="arr">→</span><span class="bdg b-'.h($new).'">'.h(status_label($new)).'</span>';
  $o.='<li class="hl-'.h($new).'"><div class="hl-h">'.$chg.'<time>'.h(date('H:i d/m/Y',strtotime((string)$l['created_at']))).'</time></div>'
   .'<div class="hl-w">'.h($l['actor_name']).' <small>('.h($roles[$l['actor_role']]??$l['actor_role']).')</small></div>'
   .(($l['note']??'')!==''?'<div class="hl-n">“'.h($l['note']).'”</div>':'').'</li>';
 }
 return $o.'</ol>';
}
