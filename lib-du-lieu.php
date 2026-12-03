<?php
// Hàm sao lưu và nạp lại dữ liệu – dùng cho admin/du-lieu.php
const BACKUP_TABLES=['users','fields','bookings','booking_logs','news','promos','contacts','reviews','tickets'];
const TABLE_LABELS=['users'=>'Tài khoản (khách + admin)','fields'=>'Sân','bookings'=>'Đơn đặt sân','booking_logs'=>'Lịch sử xác nhận đơn','news'=>'Tin tức','promos'=>'Quảng cáo / ưu đãi','contacts'=>'Tin nhắn liên hệ','reviews'=>'Đánh giá của khách','tickets'=>'Phiếu hỗ trợ'];

/** Xuất toàn bộ dữ liệu thành văn bản SQL (DROP + CREATE + INSERT) để nhập lại bằng phpMyAdmin. */
function backup_sql(PDO $pdo):string{
 $o="-- Sao lưu Camp Nou lúc ".date('Y-m-d H:i:s')."\n-- Khôi phục: phpMyAdmin -> chọn CSDL sancovn -> Import\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";
 foreach(BACKUP_TABLES as $t){
  $o.="DROP TABLE IF EXISTS `$t`;\n";
  $c=$pdo->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM);
  $o.=$c[1].";\n\n";
  foreach($pdo->query("SELECT * FROM `$t`") as $r){
   $vals=[];
   foreach($r as $v)$vals[]=($v===null)?'NULL':$pdo->quote((string)$v);
   $o.="INSERT INTO `$t` VALUES(".implode(',',$vals).");\n";
  }
  $o.="\n";
 }
 return $o."SET FOREIGN_KEY_CHECKS=1;\n";
}

/** Chạy file .sql: mỗi câu lệnh kết thúc bằng dấu ; ở cuối dòng, dòng bắt đầu bằng -- là chú thích. Trả về số câu lệnh đã chạy. */
function run_sql_file(PDO $pdo,string $file):int{
 if(!is_file($file))throw new RuntimeException('Không tìm thấy file '.basename($file));
 $n=0;$buf='';
 foreach(file($file,FILE_IGNORE_NEW_LINES) as $line){
  $t=trim($line);
  if($t===''||strpos($t,'--')===0)continue;
  $buf.=$line."\n";
  if(substr($t,-1)===';'){
   $sql=trim($buf);$buf='';
   if(preg_match('/^(USE|CREATE\s+DATABASE)\b/i',$sql))continue; // đã kết nối đúng CSDL trong config.php
   $pdo->exec($sql);$n++;
  }
 }
 return $n;
}
