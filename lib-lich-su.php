<?php
/* ===== Lịch sử xác nhận đơn đặt sân (v27) =====
 * - Mọi lần đổi trạng thái đơn (tạo đơn, xác nhận, chuyển về chờ, hủy, mở lại, hoàn tác) đều được ghi
 *   vào bảng booking_logs: ai làm, lúc nào, từ trạng thái nào sang trạng thái nào, lý do.
 * - Quản trị viên được đổi quyết định bất cứ lúc nào: chờ ⇄ đã xác nhận ⇄ đã hủy.
 * - Mở lại đơn đã hủy => kiểm tra lại khung giờ còn trống không (khóa dòng sân trong transaction,
 *   cùng cách làm với trang đặt sân) để không bao giờ có hai đơn trùng giờ.
 */

/** Mã đơn hiển thị cho người dùng, ví dụ DS0012 (cùng quy ước với trang đặt sân). */
function bk_code($id){return 'DS'.str_pad((string)(int)$id,4,'0',STR_PAD_LEFT);}

/** Tạo bảng lịch sử nếu chưa có (an toàn khi gọi nhiều lần). */
function ensure_booking_logs(PDO $pdo){
 $pdo->exec("CREATE TABLE IF NOT EXISTS booking_logs(
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  actor_id INT NULL,
  actor_name VARCHAR(100) NOT NULL,
  actor_role VARCHAR(10) NOT NULL DEFAULT 'admin',
  old_status ENUM('pending','confirmed','cancelled') NULL,
  new_status ENUM('pending','confirmed','cancelled') NOT NULL,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(booking_id,id),
  INDEX(created_at),
  FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE CASCADE)");
}

/** Ghi một dòng lịch sử. $actor = ['id'=>?, 'name'=>?, 'role'=>'admin'|'customer'|'system']. */
function booking_log_add(PDO $pdo,int $bid,?string $old,string $new,array $actor,string $note=''){
 $pdo->prepare("INSERT INTO booking_logs(booking_id,actor_id,actor_name,actor_role,old_status,new_status,note) VALUES(?,?,?,?,?,?,?)")
  ->execute([$bid,$actor['id']??null,mb_substr((string)($actor['name']??'Hệ thống'),0,100),(string)($actor['role']??'system'),$old,$new,$note===''?null:mb_substr($note,0,255)]);
}

/**
 * Đổi trạng thái đơn sang $to (pending | confirmed | cancelled) và ghi lịch sử.
 * Trả về [true|false, thông báo].
 */
function booking_set_status(PDO $pdo,int $bid,string $to,array $actor,string $note=''):array{
 if(!in_array($to,['pending','confirmed','cancelled'],true))return [false,'Trạng thái không hợp lệ.'];
 try{
  $s=$pdo->prepare("SELECT field_id FROM bookings WHERE id=?");$s->execute([$bid]);$fid=(int)$s->fetchColumn();
  if($fid<=0)return [false,'Không tìm thấy đơn đặt sân này (có thể đã bị xóa).'];
  $pdo->beginTransaction();
  // Khóa dòng sân trước (giống dat-san.php) rồi mới đọc đơn -> mọi thay đổi trên cùng một sân chạy tuần tự.
  $pdo->prepare("SELECT id FROM fields WHERE id=? FOR UPDATE")->execute([$fid]);
  $s=$pdo->prepare("SELECT * FROM bookings WHERE id=? FOR UPDATE");$s->execute([$bid]);$b=$s->fetch();
  if(!$b){$pdo->rollBack();return [false,'Không tìm thấy đơn đặt sân này.'];}
  $from=(string)$b['status'];
  if($from===$to){$pdo->rollBack();return [false,'Đơn '.bk_code($bid).' đang ở trạng thái “'.status_label($to).'” rồi.'];}
  if($from==='cancelled'){ // mở lại đơn đã hủy => giờ đó phải còn trống
   $c=$pdo->prepare("SELECT id,start_hour,end_hour FROM bookings WHERE field_id=? AND play_date=? AND status<>'cancelled' AND id<>? AND start_hour<? AND end_hour>? LIMIT 1");
   $c->execute([$fid,$b['play_date'],$bid,(int)$b['end_hour'],(int)$b['start_hour']]);
   if($x=$c->fetch()){$pdo->rollBack();
    return [false,'Chưa mở lại được đơn '.bk_code($bid).': khung giờ này đã có đơn '.bk_code($x['id']).' ('.(int)$x['start_hour'].'h–'.(int)$x['end_hour'].'h) đặt trước. Hãy xử lý đơn kia trước hoặc báo khách đổi giờ.'];}
  }
  $pdo->prepare("UPDATE bookings SET status=? WHERE id=?")->execute([$to,$bid]);
  booking_log_add($pdo,$bid,$from,$to,$actor,$note);
  $pdo->commit();
  return [true,'Đơn '.bk_code($bid).': '.status_label($from).' → '.status_label($to).'.'];
 }catch(Throwable $e){
  if($pdo->inTransaction())$pdo->rollBack();
  return [false,'Lỗi khi đổi trạng thái: '.$e->getMessage()];
 }
}

/** Hoàn tác thao tác gần nhất: đưa đơn về trạng thái trước đó (cũng được ghi vào lịch sử). */
function booking_undo(PDO $pdo,int $bid,array $actor):array{
 $s=$pdo->prepare("SELECT * FROM booking_logs WHERE booking_id=? ORDER BY id DESC LIMIT 1");$s->execute([$bid]);$l=$s->fetch();
 if(!$l||$l['old_status']===null)return [false,'Chưa có thao tác nào để hoàn tác (đơn mới chỉ có dòng “Tạo đơn”).'];
 return booking_set_status($pdo,$bid,(string)$l['old_status'],$actor,'Hoàn tác thao tác lúc '.date('H:i d/m/Y',strtotime((string)$l['created_at'])));
}

/** Lịch sử của một đơn, mới nhất trước. */
function booking_history(PDO $pdo,int $bid):array{
 $s=$pdo->prepare("SELECT * FROM booking_logs WHERE booking_id=? ORDER BY id DESC");$s->execute([$bid]);return $s->fetchAll();
}
