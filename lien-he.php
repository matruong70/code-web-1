<?php require 'config.php';$msg='';$hd=activities()[(string)($_GET['hd']??'')][0]??'';$old=['name'=>'','phone'=>'','message'=>$hd?'Tôi muốn được tư vấn về hoạt động: '.$hd.'. Số người dự kiến: … Thời gian mong muốn: …':(isset($_GET['qc'])?'Tôi quan tâm đến quảng cáo/hợp tác: '.mb_substr(trim((string)$_GET['qc']),0,80).'. Thương hiệu / sản phẩm: … Vị trí banner mong muốn: …':'')];
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$old=['name'=>trim($_POST['name']??''),'phone'=>preg_replace('/[\s.\-]/','',(string)($_POST['phone']??'')),'message'=>trim($_POST['message']??'')];
 if(($_SESSION['ct']??0)>time()-30)$msg='Bạn vừa gửi tin nhắn, vui lòng thử lại sau ít giây';
 elseif($old['name']===''||mb_strlen($old['name'])>100)$msg='Vui lòng nhập họ tên';
 elseif(!preg_match('/^0\d{9}$/',$old['phone']))$msg='Số điện thoại gồm 10 chữ số, bắt đầu bằng 0';
 elseif(mb_strlen($old['message'])<10||mb_strlen($old['message'])>2000)$msg='Nội dung từ 10 đến 2000 ký tự';
 else{$pdo->prepare("INSERT INTO contacts(name,phone,message) VALUES(?,?,?)")->execute([$old['name'],$old['phone'],$old['message']]);$_SESSION['ct']=time();flash('Đã gửi tin nhắn! Chúng tôi sẽ liên hệ lại sớm.');header('Location: lien-he.php');exit;}}
head('Liên hệ',true);echo ph('Liên hệ','Gửi câu hỏi, góp ý hoặc đăng ký quảng cáo / lịch đặt cố định.');?>
<section class="s"><div class="c"><div class="contact"><div class="info">
 <div class="it"><b>Hotline / Zalo</b><?=h(SITE_PHONE)?><div class="qa"><a class="btn" href="https://zalo.me/<?=h(SITE_ZALO)?>" target="_blank" rel="noopener">Nhắn Zalo</a><a class="btn o" href="tel:<?=h(SITE_ZALO)?>">Gọi ngay</a></div></div><div class="it"><b>Email</b><?=h(SITE_MAIL)?></div><div class="it"><b>Địa chỉ</b><?=h(SITE_ADDR)?></div><div class="it"><b>Giờ mở cửa</b><?=OPEN_HOUR?>h – <?=CLOSE_HOUR?>h mỗi ngày</div><div class="it"><b>Bạn quan tâm hoạt động nào?</b><div class="uses"><?php foreach(activities() as $k=>$a)echo '<a href="lien-he.php?hd='.h($k).'">'.h($a[5]).'</a>';?></div></div></div>
 <form method="post" class="card frm" style="margin:0"><input type="hidden" name="t" value="<?=csrf()?>"><h3 style="margin-top:0">Gửi tin nhắn</h3><?=flash()?><?php if($msg)echo '<div class="alert">'.h($msg).'</div>';?>
 <label>Họ và tên</label><input name="name" value="<?=h($old['name'])?>" required><label>Số điện thoại</label><input name="phone" type="tel" value="<?=h($old['phone'])?>" required>
 <label>Nội dung</label><textarea name="message" required><?=h($old['message'])?></textarea><button class="full-btn">Gửi liên hệ</button></form></div></div></section>
<?php foot();
