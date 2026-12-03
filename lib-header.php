<?php
/** Thanh đầu trang v24: thanh tiện ích (liên hệ nhanh) + menu chính (logo, menu, Đặt sân, tài khoản) */
function hd_svg($p){return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg>';}
function hd_item($href,$ico,$t,$d){return '<a href="'.$href.'"><i>'.$ico.'</i><span><b>'.h($t).'</b><small>'.h($d).'</small></span></a>';}
function site_header(){
 $u=user();$cur=basename($_SERVER['SCRIPT_NAME']);
 $P=['phone'=>'<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
  'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
  'pin'=>'<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
  'cal'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
  'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
  'info'=>'<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
  'book'=>'<path d="M4 4.5A2.5 2.5 0 0 1 6.5 2H20v17H6.5A2.5 2.5 0 0 0 4 21.5z"/><path d="M8 7h8"/>',
  'help'=>'<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7M12 17h.01"/>',
  'mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>'];
 $on=function($f)use($cur){return in_array($cur,$f,true)?' on':'';};
 // Mục menu có xổ xuống: $items = [[href, icon, tiêu đề, mô tả], ...]
 $dd=function($label,$href,$act,$items,$cls='',$foot='')use($on){
  $o='<div class="hd-i"><a class="hd-l'.$on($act).'" href="'.$href.'">'.h($label).'<i class="hd-c" aria-hidden="true"></i></a><div class="hd-m'.$cls.'">';
  foreach($items as $it)$o.=hd_item($it[0],$it[1],$it[2],$it[3]);
  return $o.$foot.'</div></div>';};
 $sv=[['dich-vu.php',svg_ico('bag'),'Tổng quan dịch vụ','Mọi dịch vụ đi kèm khi thuê sân'],
  ['cua-hang.php',svg_ico('bottle'),'Đồ uống & phụ kiện','Đặt trước, nhận tại quầy khi ra sân'],
  ['cua-hang.php?kind=equipment',svg_ico('glove'),'Dụng cụ mua & thuê','Bóng, áo bib, giày TF, găng thủ môn'],
  ['hoi-vien.php',svg_ico('shirt'),'Gói hội viên','Giảm giá theo tháng, quý, năm'],
  ['tim-doi-thu.php',svg_ico('ball'),'Tìm đối thủ','Đăng kèo hoặc nhận kèo giao hữu']];
 $hd=[];foreach(activities() as $k=>$a)$hd[]=['hoat-dong.php#'.$k,svg_ico(['team-building'=>'users','concert'=>'music','tennis'=>'tennis','giai-dau'=>'trophy','the-duc'=>'pulse','tiec'=>'party'][$k]??'ball'),$a[5],$a[1]];
 $inf=[['gioi-thieu.php',hd_svg($P['info']),'Giới thiệu','Về '.SITE_NAME.' và hệ thống sân'],
  ['huong-dan.php',hd_svg($P['book']),'Hướng dẫn đặt sân','Đặt sân online từng bước'],
  ['hoi-dap.php',hd_svg($P['help']),'Hỏi đáp','Giải đáp các câu hỏi thường gặp'],
  ['lien-he.php',hd_svg($P['mail']),'Liên hệ','Hotline, Zalo, email và biểu mẫu']];
 $n='<nav class="hd-nav" id="nav" aria-label="Menu chính">'
  .'<div class="hd-i"><a class="hd-l'.$on(['index.php']).'" href="index.php">Trang chủ</a></div>'
  .'<div class="hd-i"><a class="hd-l'.$on(['tim-san.php','dat-san.php']).'" href="tim-san.php">Tìm sân</a></div>'
  .$dd('Dịch vụ','dich-vu.php',['dich-vu.php','cua-hang.php','hoi-vien.php','tim-doi-thu.php'],$sv)
  .$dd('Hoạt động','hoat-dong.php',['hoat-dong.php'],$hd,' two','<a class="all" href="hoat-dong.php">Xem tất cả hoạt động →</a>')
  .'<div class="hd-i"><a class="hd-l'.$on(['bang-gia.php']).'" href="bang-gia.php">Bảng giá</a></div>'
  .'<div class="hd-i"><a class="hd-l'.$on(['tin-tuc.php']).'" href="tin-tuc.php">Tin tức</a></div>'
  .$dd('Thông tin','gioi-thieu.php',['gioi-thieu.php','huong-dan.php','hoi-dap.php','lien-he.php','ho-tro.php'],$inf)
  .($u?'':'<div class="hd-i hd-mob"><a class="hd-l" href="tai-khoan.php">Đăng nhập / Đăng ký</a></div>')
  .'</nav>';
 $act='<div class="hd-act"><a class="hd-cta" href="tim-san.php#san">'.hd_svg($P['cal']).'<span>Đặt sân</span></a>';
 if($u){$nm=trim((string)$u['name']);$ch=mb_strtoupper(mb_substr($nm,0,1))?:'K';$ad=(($u['role']??'')==='admin');
  $act.='<div class="acct"><button type="button" class="acct-b" aria-haspopup="true" aria-expanded="false"><span class="hd-av">'.h($ch).'</span><span class="nm">'.h($nm).'</span><i class="hd-c" aria-hidden="true"></i></button>'
   .'<div class="acct-m"><div class="acct-h"><span class="hd-av">'.h($ch).'</span><div><b>'.h($nm).'</b><small>'.($ad?'Quản trị viên':'Khách hàng').'</small></div></div>'
   .'<a href="tai-khoan.php">Tài khoản &amp; lịch sử đặt sân</a>'.($ad?'<a href="admin/index.php">Trang quản trị</a>':'').'<a class="acct-out" href="tai-khoan.php?act=out">Đăng xuất</a></div></div>';
 }else $act.='<a class="hd-login" href="tai-khoan.php" title="Đăng nhập / Đăng ký">'.hd_svg($P['user']).'<span>Đăng nhập</span></a>';
 $act.='</div>';
 $hu='<div class="hu"><div class="c"><div class="hu-l"><a href="tel:'.h(SITE_ZALO).'">'.hd_svg($P['phone']).'Hotline / Zalo: <b>'.h(SITE_PHONE).'</b></a>'
  .'<span>'.hd_svg($P['clock']).'Mở cửa '.OPEN_HOUR.'h – '.CLOSE_HOUR.'h mỗi ngày</span>'
  .'<span class="hu-p">'.hd_svg($P['pin']).h(SITE_ADDR).'</span></div>'
  .'<div class="hu-r"><a href="ho-tro.php">Trung tâm hỗ trợ</a><a href="cua-hang.php">Cửa hàng tại sân</a><a href="quang-cao.php">Quảng cáo</a></div></div></div>';
 $js='<script>(function(){var h=document.getElementById("hd"),b=document.getElementById("hd-burger");if(!h)return;'
  .'function set(o){h.classList.toggle("open",o);if(b){b.setAttribute("aria-expanded",o);b.setAttribute("aria-label",o?"Đóng menu":"Mở menu")}}'
  .'if(b)b.addEventListener("click",function(e){e.stopPropagation();set(!h.classList.contains("open"))});'
  .'var a=h.querySelector(".acct"),ab=a&&a.querySelector(".acct-b");'
  .'if(ab)ab.addEventListener("click",function(e){e.stopPropagation();a.classList.toggle("open");ab.setAttribute("aria-expanded",a.classList.contains("open"))});'
  .'document.addEventListener("click",function(e){if(!h.contains(e.target))set(false);if(a&&!a.contains(e.target))a.classList.remove("open")});'
  .'document.addEventListener("keydown",function(e){if(e.key==="Escape"){set(false);if(a)a.classList.remove("open")}});'
  .'addEventListener("resize",function(){if(innerWidth>1200)set(false)});'
  .'var f=function(){h.classList.toggle("sc",scrollY>8)};f();addEventListener("scroll",f,{passive:true});})();</script>';
 return $hu.'<header class="hd" id="hd"><div class="c hd-in"><a class="logo" href="index.php">'.logo_svg().'Camp <b>Nou</b></a>'.$n.$act
  .'<button type="button" class="hd-burger" id="hd-burger" aria-label="Mở menu" aria-expanded="false" aria-controls="nav"><span></span></button></div></header>'.$js;
}
