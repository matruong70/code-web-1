<?php require __DIR__.'/inc.php';require dirname(__DIR__).'/lib-du-lieu.php';need_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();
 if(isset($_POST['backup'])){ // tải file sao lưu .sql
  $sql=backup_sql($pdo);
  header('Content-Type: application/sql; charset=utf-8');
  header('Content-Disposition: attachment; filename="sancovn-'.date('Ymd-His').'.sql"');
  header('Content-Length: '.strlen($sql));
  echo $sql;exit;}
 if(isset($_POST['reseed'])){ // nạp lại dữ liệu mẫu từ du-lieu-mau.sql
  if(strtoupper(trim((string)($_POST['confirm']??'')))!=='NAP LAI')flash('Chưa gõ đúng chữ xác nhận NAP LAI – dữ liệu không bị thay đổi.',false);
  else try{$n=run_sql_file($pdo,dirname(__DIR__).'/du-lieu-mau.sql');flash('Đã nạp lại dữ liệu mẫu ('.$n.' câu lệnh SQL). Tài khoản admin được giữ nguyên.');}
  catch(Throwable $e){flash('Lỗi khi nạp dữ liệu: '.$e->getMessage(),false);}}
 if(isset($_POST['addfields'])){try{run_sql_file($pdo,dirname(__DIR__).'/them-san-mau.sql');flash('Đã thêm sân mẫu (sân trùng tên được bỏ qua). Dữ liệu hiện có được giữ nguyên.');}catch(Throwable $e){flash('Lỗi khi thêm sân mẫu: '.$e->getMessage(),false);}}
 header('Location: du-lieu.php');exit;}
admin_head('Sao lưu & nạp dữ liệu');echo admin_menu().flash();
$cnt=[];foreach(BACKUP_TABLES as $t)$cnt[$t]=(int)$pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();?>
<h2>Dữ liệu hiện có</h2>
<table><tr><th>Bảng</th><th>Nội dung</th><th>Số dòng</th></tr>
<?php foreach(BACKUP_TABLES as $t)echo '<tr><td><code>'.h($t).'</code></td><td>'.h(TABLE_LABELS[$t]).'</td><td>'.$cnt[$t].'</td></tr>';?></table>

<div class="card"><h3 style="margin-top:0">1. Sao lưu dữ liệu</h3>
<p>Tải về một file <code>.sql</code> chứa toàn bộ bảng và dữ liệu hiện tại. Khôi phục bằng phpMyAdmin → chọn CSDL <code>sancovn</code> → <b>Import</b>.</p>
<p><small>Lưu ý: file có chứa số điện thoại khách và mật khẩu đã mã hóa – hãy cất giữ cẩn thận, không gửi công khai.</small></p>
<form method="post"><input type="hidden" name="t" value="<?=csrf()?>"><button name="backup">Tải file sao lưu (.sql)</button></form></div>

<div class="card"><h3 style="margin-top:0">2. Nạp lại dữ liệu mẫu</h3>
<p>Xóa <b>sân, đơn đặt sân (kèm lịch sử xác nhận), khách hàng, tin tức, quảng cáo, liên hệ, đánh giá, phiếu hỗ trợ</b> hiện có rồi nạp lại bộ dữ liệu mẫu trong file <code>du-lieu-mau.sql</code> (15 sân, 5 khách, 15 đơn, 4 tin, 3 quảng cáo, 6 đánh giá, 2 phiếu hỗ trợ). <b>Tài khoản admin được giữ nguyên.</b></p>
<p><small>Thao tác này không hoàn tác được. Hãy bấm “Tải file sao lưu” ở mục 1 trước nếu có dữ liệu thật.</small></p>
<form method="post" onsubmit="return confirm('Xóa dữ liệu hiện tại và nạp lại dữ liệu mẫu?')"><input type="hidden" name="t" value="<?=csrf()?>">
<input name="confirm" placeholder="Gõ NAP LAI để xác nhận" autocomplete="off" required> <button name="reseed">Nạp lại dữ liệu mẫu</button></form></div>

<div class="card"><h3 style="margin-top:0">3. Thêm 9 sân mẫu (giữ nguyên dữ liệu hiện có)</h3>
<p>Thêm 9 sân (3 sân mỗi loại: A3–A5 sân 5 người, B3–B5 sân 7 người, C3–C5 sân 11 người) để khách có nhiều lựa chọn. Không xóa gì; chạy nhiều lần vẫn an toàn vì sân trùng tên được bỏ qua. Mô tả của 5 sân gốc cũng được làm chi tiết hơn nếu bạn chưa tự sửa.</p>
<p><small>Địa chỉ và toạ độ là dữ liệu mẫu quanh Sơn Dương: hãy mở trang Tìm sân ở lớp Vệ tinh rồi chỉnh toạ độ cho trúng vị trí sân thật ở Quản trị → Quản lý sân.</small></p>
<form method="post"><input type="hidden" name="t" value="<?=csrf()?>"><button name="addfields">Thêm 9 sân mẫu</button></form></div>

<h2>Hướng dẫn nạp lại dữ liệu bằng phpMyAdmin</h2>
<details open><summary>Cài mới hoàn toàn</summary><p>Mở <code>http://localhost/phpmyadmin</code> → tab <b>Import</b> → chọn <code>database.sql</code> → <b>Go</b>. Mở <code>cai-dat.php</code> để tạo admin rồi xóa file đó. Muốn có dữ liệu minh họa, import tiếp <code>du-lieu-mau.sql</code>.</p></details>
<details><summary>Nạp lại dữ liệu mẫu (khi dữ liệu bị xóa nhầm hoặc muốn làm sạch)</summary><p>Cách 1: bấm nút ở mục 2 phía trên. Cách 2: phpMyAdmin → chọn CSDL <code>sancovn</code> ở cột trái → tab <b>Import</b> → chọn <code>du-lieu-mau.sql</code> → <b>Go</b>.</p></details>
<details><summary>Khôi phục từ file sao lưu</summary><p>phpMyAdmin → chọn CSDL <code>sancovn</code> → tab <b>Import</b> → chọn file <code>sancovn-….sql</code> đã tải ở mục 1 → <b>Go</b>. File sao lưu tự xóa bảng cũ rồi tạo lại nên sẽ trả dữ liệu về đúng thời điểm sao lưu (kể cả tài khoản admin).</p></details>
<details><summary>Dùng dòng lệnh (XAMPP trên Windows)</summary><p>Sao lưu: <code>C:\xampp\mysql\bin\mysqldump -u root sancovn &gt; sancovn-backup.sql</code><br>Khôi phục: <code>C:\xampp\mysql\bin\mysql -u root sancovn &lt; sancovn-backup.sql</code></p></details>
<details><summary>Gặp lỗi khi import?</summary><p><b>Unknown database:</b> import <code>database.sql</code> trước (file tự tạo CSDL). <b>Table doesn't exist:</b> tương tự, chưa có cấu trúc bảng. <b>Access denied:</b> sửa user/mật khẩu trong <code>config.php</code>. <b>File quá lớn:</b> tăng <code>upload_max_filesize</code> và <code>post_max_size</code> trong <code>php.ini</code> rồi khởi động lại Apache. <b>Chữ bị lỗi font:</b> chọn bảng mã <code>utf-8</code> khi Import. Chi tiết xem file <code>HUONG-DAN-NAP-DU-LIEU.md</code>.</p></details>
<?php admin_foot();
