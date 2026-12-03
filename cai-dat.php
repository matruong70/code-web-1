<?php // Chạy MỘT LẦN để tạo tài khoản admin, sau đó XÓA file này.
require 'config.php';
if($pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()>0)exit('Đã có admin. Hãy xóa file cai-dat.php.');
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$p=trim($_POST['phone']);
 if(!preg_match('/^0\d{9}$/',$p)||strlen($_POST['pass'])<8||!trim($_POST['name']))$msg='SĐT 10 số, mật khẩu ≥ 8 ký tự, cần họ tên';
 else{$pdo->prepare("INSERT INTO users(name,phone,password,role) VALUES(?,?,?,'admin')")->execute([trim($_POST['name']),$p,password_hash($_POST['pass'],PASSWORD_DEFAULT)]);
  flash('Đã tạo tài khoản admin. Hãy XÓA file cai-dat.php rồi đăng nhập.');header('Location: admin/dang-nhap.php');exit;}}
head('Cài đặt');if($msg)echo '<p class="err">'.h($msg).'</p>';?>
<form method="post" class="card"><h3>Tạo tài khoản quản trị</h3><input type="hidden" name="t" value="<?=csrf()?>">
<input name="name" placeholder="Họ tên"><br><input name="phone" placeholder="Số điện thoại"><br><input name="pass" type="password" placeholder="Mật khẩu (≥ 8 ký tự)"><br><button>Tạo</button></form><?php foot();
