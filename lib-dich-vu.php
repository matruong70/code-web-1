<?php
// Dịch vụ mở rộng: đồ uống/phụ kiện, dụng cụ mua-thuê, hội viên, tìm đối thủ. Tự tạo bảng + dữ liệu mẫu ở lần chạy đầu.
try{$pdo->query("SELECT 1 FROM items LIMIT 0");$pdo->query("SELECT 1 FROM matches LIMIT 0");}
catch(PDOException $e){
 foreach([
 "CREATE TABLE IF NOT EXISTS items(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,kind ENUM('drink','accessory','equipment') NOT NULL,icon VARCHAR(20) DEFAULT 'ball',price INT NULL,rent_price INT NULL,stock INT NOT NULL DEFAULT 0,note VARCHAR(160) DEFAULT '',status ENUM('active','hidden') DEFAULT 'active')",
 "CREATE TABLE IF NOT EXISTS orders(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,booking_id INT NULL,source ENUM('online','counter') DEFAULT 'online',customer VARCHAR(100),subtotal INT NOT NULL,discount INT NOT NULL DEFAULT 0,total INT NOT NULL,status ENUM('pending','ready','done','cancelled') DEFAULT 'pending',note VARCHAR(200) DEFAULT '',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(user_id),INDEX(status))",
 "CREATE TABLE IF NOT EXISTS order_items(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,item_id INT NOT NULL,qty INT NOT NULL,mode ENUM('buy','rent') DEFAULT 'buy',unit_price INT NOT NULL,returned TINYINT NOT NULL DEFAULT 0,INDEX(order_id))",
 "CREATE TABLE IF NOT EXISTS membership_plans(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) NOT NULL,price INT NOT NULL,months INT NOT NULL,discount_pct INT NOT NULL DEFAULT 0,perks VARCHAR(255) DEFAULT '',status ENUM('active','hidden') DEFAULT 'active')",
 "CREATE TABLE IF NOT EXISTS user_memberships(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,plan_id INT NOT NULL,start_date DATE NULL,end_date DATE NULL,status ENUM('pending','active','cancelled') DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(user_id))",
 "CREATE TABLE IF NOT EXISTS matches(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,team VARCHAR(80) NOT NULL,type TINYINT NOT NULL,play_date DATE NOT NULL,hour TINYINT NOT NULL,level ENUM('vui','kha','manh') DEFAULT 'vui',note VARCHAR(200) DEFAULT '',status ENUM('open','closed') DEFAULT 'open',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(play_date))",
 "CREATE TABLE IF NOT EXISTS match_requests(id INT AUTO_INCREMENT PRIMARY KEY,match_id INT NOT NULL,user_id INT NOT NULL,message VARCHAR(200) DEFAULT '',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE(match_id,user_id))"] as $q)$pdo->exec($q);
 if(!(int)$pdo->query("SELECT COUNT(*) FROM items")->fetchColumn()){ // giá & số lượng là dữ liệu MẪU – sửa trong Quản trị > Dịch vụ & quầy
  $i=$pdo->prepare("INSERT INTO items(name,kind,icon,price,rent_price,stock,note) VALUES(?,?,?,?,?,?,?)");
  foreach([['Nước suối 500ml','drink','bottle',10000,null,200,'Lạnh, bán theo chai'],['Nước bù điện giải','drink','bottle',15000,null,120,'Bù khoáng sau trận'],['Nước tăng lực','drink','bottle',20000,null,80,''],['Thùng nước suối (24 chai)','drink','bottle',200000,null,20,'Đặt theo thùng cho cả đội'],
   ['Bọc ống đồng','accessory','shoe',80000,null,30,'Nhiều cỡ'],['Tất bóng đá','accessory','shoe',45000,null,50,''],['Băng đội trưởng','accessory','shirt',30000,null,25,''],['Túi đựng giày','accessory','shirt',60000,null,15,''],
   ['Bóng sân 5 (size 4)','equipment','ball',250000,20000,12,'Mua hoặc thuê theo trận'],['Bóng sân 7/11 (size 5)','equipment','ball',320000,25000,10,'Mua hoặc thuê theo trận'],['Áo bib (bộ 10 áo)','equipment','shirt',350000,30000,6,'Thuê theo bộ'],['Giày TF','equipment','shoe',null,40000,8,'Chỉ cho thuê, theo đôi'],['Găng thủ môn','equipment','glove',180000,20000,8,'Mua hoặc thuê theo trận']] as $r)$i->execute($r);}
 if(!(int)$pdo->query("SELECT COUNT(*) FROM membership_plans")->fetchColumn()){
  $p=$pdo->prepare("INSERT INTO membership_plans(name,price,months,discount_pct,perks) VALUES(?,?,?,?,?)");
  foreach([['Hội viên Bạc',199000,1,5,'Dành cho đội mới thử'],['Hội viên Vàng',499000,3,10,'Phù hợp đội đá cố định hằng tuần'],['Hội viên Kim cương',1690000,12,15,'Tiết kiệm nhất cho đội và doanh nghiệp']] as $r)$p->execute($r);}
}
function member_discount($uid){global $pdo;if(!$uid)return 0;$s=$pdo->prepare("SELECT COALESCE(MAX(p.discount_pct),0) FROM user_memberships m JOIN membership_plans p ON p.id=m.plan_id WHERE m.user_id=? AND m.status='active' AND m.end_date>=CURDATE()");$s->execute([$uid]);return (int)$s->fetchColumn();}
function order_status_label($s){return ['pending'=>'Chờ chuẩn bị','ready'=>'Sẵn sàng nhận','done'=>'Hoàn tất','cancelled'=>'Đã hủy'][$s]??$s;}
function parse_lines($q,$m){$l=[];foreach((array)$q as $id=>$n){$n=(int)$n;if($n>0)$l[(int)$id]=[min($n,20),((((array)$m)[$id]??'buy')==='rent')?'rent':'buy'];}return $l;}
/** Tạo đơn trong một giao dịch: kiểm tra tồn kho, tính giảm giá hội viên, trừ kho. Trả về [ok, thông báo, mã đơn]. */
function create_order(array $lines,$uid,$bid,$source,$cust,$note){global $pdo;
 try{$pdo->beginTransaction();$sub=0;$rows=[];$g=$pdo->prepare("SELECT * FROM items WHERE id=? AND status='active' FOR UPDATE");
  foreach($lines as $id=>[$q,$m]){$g->execute([$id]);$it=$g->fetch();$p=$it?($m==='rent'?$it['rent_price']:$it['price']):null;
   if(!$it||$p===null)throw new Exception('Sản phẩm không hợp lệ hoặc không có hình thức '.($m==='rent'?'thuê':'mua'));
   if($it['stock']<$q)throw new Exception('«'.$it['name'].'» chỉ còn '.$it['stock']);
   $sub+=$p*$q;$rows[]=[$id,$q,$m,$p];}
  if(!$rows)throw new Exception('Chưa chọn sản phẩm');
  if($bid){$b=$pdo->prepare("SELECT 1 FROM bookings WHERE id=? AND user_id=? AND status<>'cancelled' AND play_date>=CURDATE()");$b->execute([$bid,$uid]);if(!$b->fetchColumn())$bid=null;}
  $d=intdiv($sub*member_discount($uid),100);
  $pdo->prepare("INSERT INTO orders(user_id,booking_id,source,customer,subtotal,discount,total,status,note) VALUES(?,?,?,?,?,?,?,?,?)")->execute([$uid?:null,$bid?:null,$source,$cust,$sub,$d,$sub-$d,$source==='counter'?'done':'pending',$note]);
  $oid=(int)$pdo->lastInsertId();$ii=$pdo->prepare("INSERT INTO order_items(order_id,item_id,qty,mode,unit_price) VALUES(?,?,?,?,?)");$st=$pdo->prepare("UPDATE items SET stock=stock-? WHERE id=?");
  foreach($rows as $r){$ii->execute([$oid,$r[0],$r[1],$r[2],$r[3]]);$st->execute([$r[1],$r[0]]);}
  $pdo->commit();return [true,'Đã tạo đơn DV'.str_pad((string)$oid,4,'0',STR_PAD_LEFT).' – tổng '.money($sub-$d).($d?' (đã giảm hội viên '.money($d).')':'').'.',$oid];
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();return [false,$e->getMessage(),0];}}
/** Trả hàng về kho (hủy đơn hoặc khách trả đồ thuê); mỗi dòng chỉ hoàn kho một lần nhờ cờ returned. */
function restock($oid,$rentOnly=false){global $pdo;$w=$rentOnly?" AND oi.mode='rent'":'';
 $pdo->prepare("UPDATE items i JOIN order_items oi ON oi.item_id=i.id SET i.stock=i.stock+oi.qty WHERE oi.order_id=? AND oi.returned=0".$w)->execute([$oid]);
 $pdo->prepare("UPDATE order_items oi SET oi.returned=1 WHERE oi.order_id=? AND oi.returned=0".$w)->execute([$oid]);}
function cancel_order($oid,$uid=null){global $pdo;$pdo->beginTransaction();
 $s=$pdo->prepare("UPDATE orders SET status='cancelled' WHERE id=? AND status IN('pending','ready')".($uid?' AND user_id=?':''));$s->execute($uid?[$oid,$uid]:[$oid]);
 if($s->rowCount())restock($oid);$pdo->commit();}
function sv_img($slug){$d=__DIR__.'/assets/img/';$names=[$slug];if($slug==='tim-doi-thu')$names[]='tìm đối thủ';
 foreach($names as $n)foreach(['jpg','jpeg','png','webp'] as $e)if(is_file($d.$n.'.'.$e))return 'assets/img/'.rawurlencode($n).'.'.$e;
 return 'assets/img/'.$slug.'.svg';}
function sv_cover($slug){$i=sv_img($slug);return substr($i,-4)==='.svg'&&is_file(__DIR__.'/assets/img/'.$slug.'-banner.svg')?'assets/img/'.$slug.'-banner.svg':$i;}
function sv_cards(){$o='<div class="sv-grid">';
 foreach([['bottle','Đồ uống & phụ kiện','Đặt trước nước uống, tất, bọc ống đồng – nhận tại quầy khi ra sân.','cua-hang.php','do-uong'],['glove','Dụng cụ mua & thuê','Bóng, áo bib, giày TF, găng thủ môn: mua hoặc thuê theo trận.','cua-hang.php?kind=equipment','dung-cu'],['shirt','Gói hội viên','Đăng ký gói tháng, quý, năm để được giảm giá dịch vụ.','hoi-vien.php','hoi-vien'],['ball','Tìm đối thủ','Đăng kèo giao hữu hoặc nhận kèo của đội khác ngay trên website.','tim-doi-thu.php','tim-doi-thu']] as $x)
  $o.='<a class="sv" href="'.$x[3].'"><div class="svi"><div class="svp"><img src="'.sv_img($x[4]).'" alt="'.h($x[1]).'" loading="lazy"></div><i>'.svg_ico($x[0]).'</i></div><div class="svb"><h3>'.h($x[1]).'</h3><p>'.h($x[2]).'</p><em>Xem ngay →</em></div></a>';
 return $o.'</div>';}
