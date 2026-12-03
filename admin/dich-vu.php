<?php require __DIR__.'/inc.php';need_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$i=(int)($_POST['id']??0);
 if(isset($_POST['ost'])&&in_array($_POST['ost'],['ready','done'],true))$pdo->prepare("UPDATE orders SET status=? WHERE id=? AND status IN('pending','ready')")->execute([$_POST['ost'],$i]);
 if(isset($_POST['ocancel']))cancel_order($i);
 if(isset($_POST['oreturn']))restock($i,true);
 if(isset($_POST['pos'])){$l=parse_lines($_POST['q']??[],$_POST['m']??[]);$uid=null;$nm=trim($_POST['cust']??'')?:'Khách lẻ';$w='';
  $ph=preg_replace('/\D/','',(string)($_POST['phone']??''));
  if($ph!==''){$s=$pdo->prepare("SELECT id,name FROM users WHERE phone=? AND role='customer'");$s->execute([$ph]);if($u=$s->fetch()){$uid=(int)$u['id'];$nm=$u['name'];}else $w=' (không thấy hội viên với SĐT này nên bán như khách lẻ)';}
  [$ok,$m]=$l?create_order($l,$uid,null,'counter',$nm,''):[false,'Chưa chọn sản phẩm',0];flash($m.$w,$ok);}
 if(isset($_POST['additem'])){$n=trim($_POST['name']);$p=$_POST['price']===''?null:(int)$_POST['price'];$r=$_POST['rent']===''?null:(int)$_POST['rent'];$k=$_POST['kind'];
  if($n===''||!in_array($k,['drink','accessory','equipment'],true)||($p===null&&$r===null)||($p!==null&&$p<=0)||($r!==null&&$r<=0))flash('Dữ liệu sản phẩm không hợp lệ (cần ít nhất giá mua hoặc giá thuê)',false);
  else $pdo->prepare("INSERT INTO items(name,kind,icon,price,rent_price,stock,note) VALUES(?,?,?,?,?,?,?)")->execute([$n,$k,in_array($_POST['icon'],['bottle','glove','shirt','ball','shoe'],true)?$_POST['icon']:'ball',$p,$r,max(0,(int)$_POST['stock']),mb_substr(trim($_POST['note']),0,160)]);}
 if(isset($_POST['setstock']))$pdo->prepare("UPDATE items SET stock=? WHERE id=?")->execute([max(0,(int)$_POST['stock']),$i]);
 if(isset($_POST['hideitem']))$pdo->prepare("UPDATE items SET status=IF(status='active','hidden','active') WHERE id=?")->execute([$i]);
 header('Location: dich-vu.php');exit;}
admin_head('Dịch vụ & quầy');echo admin_menu().flash();
$np=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status IN('pending','ready')")->fetchColumn();
$rv=(int)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='done' AND DATE(created_at)=CURDATE()")->fetchColumn();
$low=(int)$pdo->query("SELECT COUNT(*) FROM items WHERE status='active' AND stock<=3")->fetchColumn();
$items=$pdo->query("SELECT * FROM items ORDER BY kind,id")->fetchAll();?>
<div class="stats" style="margin-top:0;grid-template-columns:repeat(3,1fr)"><div class="stat"><b><?=$np?></b><span>Đơn chờ xử lý</span></div><div class="stat"><b><?=money($rv)?></b><span>Doanh thu dịch vụ hôm nay</span></div><div class="stat"><b><?=$low?></b><span>Sản phẩm sắp hết (≤ 3)</span></div></div>
<h2>Đơn dịch vụ</h2><p class="hint">Đặt trước online: Chờ chuẩn bị → Sẵn sàng nhận → Hoàn tất. Hủy đơn hoàn lại kho; đồ thuê đã giao cần bấm “Đã trả đồ” khi khách trả.</p>
<div class="wrap"><table><tr><th>Mã</th><th>Khách</th><th>Sản phẩm</th><th>Tổng</th><th>Trạng thái</th><th></th></tr>
<?php foreach($pdo->query("SELECT o.*,u.phone,(SELECT COUNT(*) FROM order_items x WHERE x.order_id=o.id AND x.mode='rent' AND x.returned=0) pr,GROUP_CONCAT(CONCAT(i.name,' ×',oi.qty,IF(oi.mode='rent',' (thuê)','')) SEPARATOR ', ') ls FROM orders o JOIN order_items oi ON oi.order_id=o.id JOIN items i ON i.id=oi.item_id LEFT JOIN users u ON u.id=o.user_id GROUP BY o.id ORDER BY o.id DESC LIMIT 40") as $r){
 echo '<tr><td>DV'.str_pad((string)$r['id'],4,'0',STR_PAD_LEFT).'<br><small>'.($r['source']==='counter'?'Tại quầy':'Online').'</small></td><td>'.h($r['customer']).($r['phone']?'<br>'.h($r['phone']):'').'</td><td>'.h($r['ls']).($r['note']?'<br><small>'.h($r['note']).'</small>':'').'</td><td>'.money($r['total']).'</td><td>'.h(order_status_label($r['status'])).'</td><td>';
 if($r['status']==='pending')echo fbtn('ost',$r['id'],'Sẵn sàng','ready');
 if(in_array($r['status'],['pending','ready'],true))echo fbtn('ost',$r['id'],'Hoàn tất','done').fbtn('ocancel',$r['id'],'Hủy');
 if($r['status']==='done'&&$r['pr'])echo fbtn('oreturn',$r['id'],'Đã trả đồ thuê');
 echo '</td></tr>';}?></table></div>
<h2>Bán &amp; cho thuê tại quầy</h2><p class="hint">Nhập số lượng, chọn Mua/Thuê. Nhập SĐT hội viên để tự áp dụng giảm giá. Đơn tại quầy được ghi là Hoàn tất và trừ kho ngay.</p>
<form method="post" class="card"><input type="hidden" name="t" value="<?=csrf()?>"><div class="wrap"><table><tr><th>Sản phẩm</th><th>Mua</th><th>Thuê</th><th>Kho</th><th>Hình thức</th><th>SL</th></tr>
<?php foreach($items as $r)if($r['status']==='active'&&$r['stock']>0){$id=(int)$r['id'];echo '<tr><td>'.h($r['name']).'</td><td>'.($r['price']!==null?money($r['price']):'–').'</td><td>'.($r['rent_price']!==null?money($r['rent_price']):'–').'</td><td>'.(int)$r['stock'].'</td><td>'.($r['price']!==null&&$r['rent_price']!==null?'<select name="m['.$id.']"><option value="buy">Mua</option><option value="rent">Thuê</option></select>':($r['price']===null?'Thuê<input type="hidden" name="m['.$id.']" value="rent">':'Mua')).'</td><td><input type="number" name="q['.$id.']" min="0" max="'.min(20,(int)$r['stock']).'" value="0" style="width:70px"></td></tr>';}?></table></div>
<input name="cust" placeholder="Tên khách (tùy chọn)"> <input name="phone" placeholder="SĐT hội viên (tùy chọn)"> <button name="pos">Ghi nhận bán/thuê</button></form>
<h2>Sản phẩm &amp; tồn kho</h2><div class="wrap"><table><tr><th>Sản phẩm</th><th>Nhóm</th><th>Giá mua</th><th>Giá thuê</th><th>Tồn kho</th><th></th></tr>
<?php foreach($items as $r)echo '<tr><td>'.h($r['name']).($r['status']==='hidden'?' <small>(đã ẩn)</small>':'').'</td><td>'.h(['drink'=>'Đồ uống','accessory'=>'Phụ kiện','equipment'=>'Dụng cụ'][$r['kind']]).'</td><td>'.($r['price']!==null?money($r['price']):'–').'</td><td>'.($r['rent_price']!==null?money($r['rent_price']):'–').'</td><td><form method="post" style="display:inline"><input type="hidden" name="t" value="'.csrf().'"><input type="hidden" name="id" value="'.$r['id'].'"><input type="number" name="stock" min="0" value="'.(int)$r['stock'].'" style="width:80px"> <button name="setstock">Lưu</button></form></td><td>'.fbtn('hideitem',$r['id'],$r['status']==='active'?'Ẩn':'Hiện').'</td></tr>';?></table></div>
<form method="post" class="card"><h3>Thêm sản phẩm</h3><input type="hidden" name="t" value="<?=csrf()?>"><input name="name" placeholder="Tên sản phẩm" required> <select name="kind"><option value="drink">Đồ uống</option><option value="accessory">Phụ kiện</option><option value="equipment">Dụng cụ (mua/thuê)</option></select> <select name="icon"><option value="bottle">Chai</option><option value="ball">Bóng</option><option value="shirt">Áo</option><option value="shoe">Giày</option><option value="glove">Găng</option></select><br>
<input name="price" type="number" min="1" placeholder="Giá mua (bỏ trống nếu chỉ thuê)"> <input name="rent" type="number" min="1" placeholder="Giá thuê/lượt (bỏ trống nếu chỉ bán)"> <input name="stock" type="number" min="0" value="10" style="width:90px"><br><input name="note" placeholder="Ghi chú" size="50"><br><button name="additem">Thêm</button></form>
<?php admin_foot();