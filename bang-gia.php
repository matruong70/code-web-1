<?php require 'config.php'; head('Bảng giá',true);
$all=$pdo->query("SELECT * FROM fields WHERE status='active' ORDER BY type,price_normal")->fetchAll();
// Sắp xếp: loại sân → giá giờ thường → tên (S5.2 trước S5.10)
usort($all,fn($a,$b)=>[(int)$a['type'],(int)$a['price_normal']]<=>[(int)$b['type'],(int)$b['price_normal']]?:strnatcasecmp($a['name'],$b['name']));
$by=[];foreach($all as $f)$by[(int)$f['type']][]=$f;
$nO=PEAK_FROM-OPEN_HOUR;$nP=CLOSE_HOUR-PEAK_FROM;
echo ph('Bảng giá','Giá niêm yết theo giờ – tổng tiền hiển thị trước khi bạn xác nhận đặt.');?>
<section class="s"><div class="c pt">
<p class="lead">Mỗi giờ được tính riêng theo khung giờ. Cùng loại sân vẫn có thể chênh giá do mặt cỏ, hệ thống đèn và tiện ích đi kèm.</p>

<div class="pt-tl" role="img" aria-label="Giờ thường từ <?=OPEN_HOUR?>h đến <?=PEAK_FROM?>h, giờ cao điểm từ <?=PEAK_FROM?>h đến <?=CLOSE_HOUR?>h">
 <div class="pt-bar"><span class="n" style="flex:<?=$nO?>">Giờ thường</span><span class="p" style="flex:<?=$nP?>">Giờ cao điểm</span></div>
 <div class="pt-ticks"><span style="flex:<?=$nO?>"><?=OPEN_HOUR?>h</span><span style="flex:<?=$nP?>"><?=PEAK_FROM?>h</span><span class="e"><?=CLOSE_HOUR?>h</span></div>
</div>

<?php if($by):?><div class="toolbar pt-jump" aria-label="Chuyển nhanh đến loại sân"><?php foreach($by as $t=>$rows)echo '<a class="chip" href="#san'.$t.'">Sân '.$t.' người</a>';?></div><?php endif;?>

<div class="wrap"><table class="pt-t">
<thead><tr><th scope="col">Sân</th><th scope="col" class="r n">Giờ thường<small><?=OPEN_HOUR?>h–<?=PEAK_FROM?>h</small></th><th scope="col" class="r p">Giờ cao điểm<small><?=PEAK_FROM?>h–<?=CLOSE_HOUR?>h</small></th><th scope="col"><span class="sr">Đặt sân</span></th></tr></thead>
<?php foreach($by as $t=>$rows):$min=min(array_column($rows,'price_normal'));?>
<tbody>
<tr class="pt-g" id="san<?=$t?>"><th colspan="4" scope="colgroup"><span class="pt-gt">Sân <?=$t?> người</span><span class="pt-gm"><?=count($rows)?> sân, giá từ <?=money($min)?>/giờ</span></th></tr>
<?php foreach($rows as $f):$d=(int)$f['price_peak']-(int)$f['price_normal'];?>
<tr><td class="nm"><b><?=h($f['name'])?></b><small><?=h($f['description'])?></small></td>
<td class="r n" data-l="Giờ thường (<?=OPEN_HOUR?>h–<?=PEAK_FROM?>h)"><b><?=money($f['price_normal'])?></b><small>/giờ</small></td>
<td class="r p" data-l="Giờ cao điểm (từ <?=PEAK_FROM?>h)"><b><?=money($f['price_peak'])?></b><small>/giờ</small><?php if($d>0)echo '<em>+'.money($d).'</em>';?></td>
<td class="ac"><a class="btn o" href="dat-san.php?id=<?=(int)$f['id']?>" aria-label="Đặt <?=h($f['name'])?>">Đặt sân</a></td></tr>
<?php endforeach;?>
</tbody>
<?php endforeach;
if(!$all)echo '<tbody><tr><td colspan="4" class="pt-empty">Chưa có sân nào đang mở. Vui lòng quay lại sau hoặc <a href="lien-he.php">liên hệ để được tư vấn</a>.</td></tr></tbody>';?>
</table></div>

<div class="pt-n">
 <div><h3>Cách tính tiền</h3><p>Giờ trước <?=PEAK_FROM?>h tính giá thường, từ <?=PEAK_FROM?>h tính giá cao điểm.</p></div>
 <div><h3>Thời gian đặt</h3><p>Mở cửa <?=OPEN_HOUR?>h–<?=CLOSE_HOUR?>h, mỗi lần đặt tối đa <?=MAX_HOURS?> giờ liên tục.</p></div>
 <div><h3>Ví dụ</h3><p>Đặt <?=PEAK_FROM-1?>h–<?=PEAK_FROM+1?>h: 1 giờ giá thường (<?=PEAK_FROM-1?>h–<?=PEAK_FROM?>h) cộng 1 giờ giá cao điểm (<?=PEAK_FROM?>h–<?=PEAK_FROM+1?>h).</p></div>
</div>
<p class="pt-ev"><b>Sự kiện & hoạt động:</b> team building, concert, tennis… được báo giá riêng theo quy mô. Xem <a href="hoat-dong.php">các hoạt động</a> hoặc <a href="lien-he.php">liên hệ tư vấn</a>.</p>
</div></section>
<?php foot();
