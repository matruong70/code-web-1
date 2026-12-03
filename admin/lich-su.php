<?php require __DIR__.'/inc.php';need_admin();
/* ===== Lịch sử xác nhận đơn đặt sân (v27) =====
 * Mỗi đơn hiện kèm dòng thời gian: ai tạo, ai xác nhận/hủy/mở lại, lúc nào, lý do.
 * Từ đây quản trị viên có thể ĐỔI QUYẾT ĐỊNH bất cứ lúc nào hoặc Hoàn tác thao tác gần nhất. */
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();handle_booking_post($pdo);header('Location: lich-su.php');exit;}

/* ---------- Bộ lọc ---------- */
$st=(string)($_GET['st']??'');if(!in_array($st,['pending','confirmed','cancelled'],true))$st='';
$q=trim((string)($_GET['q']??''));
$days=(int)($_GET['d']??0);if(!in_array($days,[7,30,90],true))$days=0;
$bid=(int)($_GET['bid']??0);
$per=15;$page=max(1,(int)($_GET['p']??1));

$where=['1=1'];$args=[];
if($bid>0){$where[]='b.id=?';$args[]=$bid;}
if($st!==''){$where[]='b.status=?';$args[]=$st;}
if($q!==''){
 $idq=preg_match('/^(?:DS)?0*(\d+)$/i',$q,$m)?(int)$m[1]:0; // gõ DS0012 hoặc 12 đều tìm được đơn số 12
 $where[]='(u.name LIKE ? OR u.phone LIKE ? OR f.name LIKE ? OR b.id=?)';
 array_push($args,'%'.$q.'%','%'.$q.'%','%'.$q.'%',$idq);
}
if($days>0)$where[]='EXISTS(SELECT 1 FROM booking_logs l WHERE l.booking_id=b.id AND l.created_at>=DATE_SUB(NOW(), INTERVAL '.$days.' DAY))';
$from='FROM bookings b JOIN users u ON u.id=b.user_id JOIN fields f ON f.id=b.field_id WHERE '.implode(' AND ',$where);

$c=$pdo->prepare('SELECT COUNT(*) '.$from);$c->execute($args);$total=(int)$c->fetchColumn();
$pages=max(1,(int)ceil($total/$per));$page=min($page,$pages);
$s=$pdo->prepare('SELECT b.*,u.name un,u.phone,f.name fn,COALESCE((SELECT MAX(l.created_at) FROM booking_logs l WHERE l.booking_id=b.id),b.created_at) lastact '.$from.' ORDER BY lastact DESC,b.id DESC LIMIT '.$per.' OFFSET '.(($page-1)*$per));
$s->execute($args);$rows=$s->fetchAll();

$logs=[]; // nạp lịch sử của cả trang bằng 1 truy vấn
if($rows){
 $ids=array_map(function($r){return (int)$r['id'];},$rows);
 foreach($pdo->query('SELECT * FROM booking_logs WHERE booking_id IN ('.implode(',',$ids).') ORDER BY id DESC') as $l)$logs[(int)$l['booking_id']][]=$l;
}

$cn=['pending'=>0,'confirmed'=>0,'cancelled'=>0];
foreach($pdo->query("SELECT status,COUNT(*) n FROM bookings GROUP BY status") as $r)$cn[$r['status']]=(int)$r['n'];
$nlog=(int)$pdo->query("SELECT COUNT(*) FROM booking_logs WHERE created_at>=DATE_SUB(NOW(), INTERVAL 1 DAY)")->fetchColumn();

/** Tạo liên kết giữ nguyên các bộ lọc, chỉ thay phần $o. */
function hs_url(array $o=[]){
 global $st,$q,$days,$bid;
 $p=array_merge(['st'=>$st,'q'=>$q,'d'=>$days?:'','bid'=>$bid?:'','p'=>1],$o);
 $p=array_filter($p,function($v){return $v!==''&&$v!==null;});
 return 'lich-su.php?'.http_build_query($p);
}

admin_head('Lịch sử xác nhận');echo flash();?>
<p class="hint">Mọi lần <b>xác nhận, chuyển về chờ, hủy hoặc mở lại</b> đơn đều được ghi lại ở đây (ai làm, lúc nào, lý do). Bạn có thể <b>đổi quyết định bất cứ lúc nào</b>; nút <b>↶ Hoàn tác</b> đưa đơn về trạng thái ngay trước thao tác gần nhất. Mở lại đơn đã hủy sẽ được kiểm tra trùng giờ trước.</p>

<div class="htabs">
 <a href="<?=h(hs_url(['st'=>'','p'=>1]))?>"<?=$st===''?' class="on"':''?>>Tất cả <em><?=array_sum($cn)?></em></a>
 <a href="<?=h(hs_url(['st'=>'pending','p'=>1]))?>"<?=$st==='pending'?' class="on"':''?>>Chờ xác nhận <em><?=$cn['pending']?></em></a>
 <a href="<?=h(hs_url(['st'=>'confirmed','p'=>1]))?>"<?=$st==='confirmed'?' class="on"':''?>>Đã xác nhận <em><?=$cn['confirmed']?></em></a>
 <a href="<?=h(hs_url(['st'=>'cancelled','p'=>1]))?>"<?=$st==='cancelled'?' class="on"':''?>>Đã hủy <em><?=$cn['cancelled']?></em></a>
 <span class="htabs-n"><?=$nlog?> thao tác trong 24 giờ qua</span>
</div>

<form method="get" class="card hfil">
 <?php if($st!==''):?><input type="hidden" name="st" value="<?=h($st)?>"><?php endif;?>
 <label>Tìm đơn<input name="q" value="<?=h($q)?>" placeholder="Tên, SĐT, sân hoặc DS0012"></label>
 <label>Có thao tác trong
  <select name="d">
   <option value="0">Toàn bộ thời gian</option>
   <option value="7"<?=$days===7?' selected':''?>>7 ngày qua</option>
   <option value="30"<?=$days===30?' selected':''?>>30 ngày qua</option>
   <option value="90"<?=$days===90?' selected':''?>>90 ngày qua</option>
  </select></label>
 <button>Lọc</button>
 <?php if($q!==''||$days>0||$st!==''||$bid>0)echo '<a class="btn o" href="lich-su.php">Xóa bộ lọc</a>';?>
</form>
<?php if($bid>0)echo '<p class="hint">Đang xem riêng đơn <b>'.h(bk_code($bid)).'</b>. <a href="lich-su.php">Xem tất cả đơn</a></p>';?>

<?php if(!$rows)echo '<div class="card"><p style="margin:0">Không có đơn nào phù hợp bộ lọc.</p></div>';
foreach($rows as $r){
 $id=(int)$r['id'];$lg=$logs[$id]??[];
 echo '<section class="hcard" id="b'.$id.'">'
  .'<div class="hc-top"><div><span class="hc-id">'.h(bk_code($id)).'</span> · <b>'.h($r['un']).'</b> <span class="hc-ph">'.h($r['phone']).'</span>'
  .'<div class="hc-sub">'.h($r['fn']).' · '.h(date('d/m/Y',strtotime($r['play_date']))).' · '.(int)$r['start_hour'].'h–'.(int)$r['end_hour'].'h · '.money($r['total']).'</div></div>'
  .'<span class="bdg b-'.h($r['status']).'">'.h(status_label($r['status'])).'</span></div>'
  .booking_actions($r,true,$lg&&$lg[0]['old_status']!==null)
  .'<div class="hc-h">Lịch sử xác nhận ('.count($lg).')</div>'.booking_timeline($lg)
  .'</section>';
}
if($pages>1){
 echo '<div class="pg">';
 for($i=1;$i<=$pages;$i++)echo $i===$page?'<span class="on">'.$i.'</span>':'<a href="'.h(hs_url(['p'=>$i])).'">'.$i.'</a>';
 echo '</div>';
}
admin_foot();
