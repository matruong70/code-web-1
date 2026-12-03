<?php require 'config.php';
/* Trang quảng cáo đối tác: sản phẩm adidas.
 * - Ảnh tùy chọn (không bắt buộc): assets/ads/adidas/hero.jpg (ảnh nền phần đầu trang, khuyên dùng 1200x800).
 * - Giá, ưu đãi, tình trạng hàng do adidas công bố tại website chính thức nên trang này không ghi giá. */
const ADIDAS_URL='https://www.adidas.com.vn/vi';
function ax_img($n){foreach(['jpg','jpeg','png','webp'] as $e){$p='assets/ads/adidas/'.$n.'.'.$e;if(is_file(__DIR__.'/'.$p))return $p;}return '';}
$hero=ax_img('hero');
$cnt=[5=>0,7=>0,11=>0];foreach($pdo->query("SELECT type,COUNT(*) n FROM fields WHERE status='active' GROUP BY type") as $r)$cnt[(int)$r['type']]=(int)$r['n'];
$cats=[
 ['shoe','Giày đá bóng cỏ nhân tạo','Chọn đế TF (Turf) hoặc AG (Artificial Grass): nhiều đinh thấp, bám sân tốt và giảm áp lực lên khớp gối.'],
 ['shirt','Áo đấu & đồ tập','Chất liệu thoáng, nhanh khô cho trận đá buổi tối; đồng bộ màu áo và số áo cho cả đội.'],
 ['ball','Bóng','Chọn đúng cỡ bóng theo loại sân và lứa tuổi; kiểm tra độ căng hơi trước mỗi trận.'],
 ['glove','Găng tay thủ môn','Lòng găng bám bóng tốt; chọn size vừa tay để bảo vệ ngón khi đón bóng mạnh.'],
 ['shield','Tất & bọc ống đồng','Bọc ống đồng bảo vệ khi va chạm; tất êm giúp hạn chế phồng rộp khi đá nhiều giờ liền.'],
 ['bag','Túi & phụ kiện','Túi có ngăn riêng cho giày, bình nước và đồ thay – gọn gàng khi mang tới sân.'],
];
$tips=[5=>['5v5','Sân 5 người','Nhịp độ nhanh, xoay trở liên tục: ưu tiên giày TF ôm chân, đế bám tốt và đồ tập co giãn.'],
 7=>['7v7','Sân 7 người','Chạy nhiều, thời lượng dài: chọn áo thoáng khí, tất êm và mang đủ nước cho cả đội.'],
 11=>['11v11','Sân 11 người','Trận đủ đội hình hoặc giải đấu: đồng bộ áo đấu, số áo, bọc ống đồng và găng thủ môn.']];
head('Sản phẩm adidas',true);?>
<section class="ax-hero"<?=$hero?' style="--hero:url(\''.h($hero).'\')"':''?>><div class="c ax-hg"><div class="ax-tx">
 <span class="axb-tag">Quảng cáo · Đối tác thể thao</span>
 <h1>Trang bị cho trận đấu<br>tiếp theo của bạn</h1>
 <p>Giày, áo đấu, bóng và phụ kiện adidas dành cho đội 5, 7 và 11 người chơi trên sân cỏ nhân tạo tại Camp Nou.</p>
 <div class="phb"><a class="btn w" href="<?=ADIDAS_URL?>" target="_blank" rel="noopener sponsored">Mua trên adidas.com.vn ↗</a><a class="btn o2" href="tim-san.php#san">Đặt sân ngay</a></div>
 <div class="ax-note">Giá, ưu đãi và tình trạng sản phẩm xem tại website chính thức của adidas.</div>
</div>
<div class="ax-vis<?=$hero?' has-img':''?>" aria-hidden="true"><?php if(!$hero):?>
 <svg viewBox="0 0 400 300" fill="none" stroke="#fff" stroke-opacity=".28" stroke-width="2"><rect x="10" y="10" width="380" height="280" rx="6"/><path d="M200 10v280"/><circle cx="200" cy="150" r="42"/><rect x="10" y="95" width="62" height="110"/><rect x="328" y="95" width="62" height="110"/></svg>
 <span class="ax-chip c1"><?=svg_ico('shoe')?>Giày TF / AG</span><span class="ax-chip c2"><?=svg_ico('shirt')?>Áo đấu</span><span class="ax-chip c3"><?=svg_ico('ball')?>Bóng & phụ kiện</span><?php endif;?></div></div></section>

<section class="s"><div class="c"><h2>Chọn đồ theo nhu cầu</h2><p class="sub">Sáu nhóm sản phẩm thiết yếu cho một buổi đá bóng trên sân cỏ nhân tạo</p>
<div class="ax-cats"><?php foreach($cats as $c)echo '<a class="ax-cat" href="'.ADIDAS_URL.'" target="_blank" rel="noopener sponsored"><span class="ax-ic">'.svg_ico($c[0]).'</span><h3>'.h($c[1]).'</h3><p>'.h($c[2]).'</p><em>Xem trên adidas.com.vn ↗</em></a>';?></div></div></section>

<section class="s alt-bg"><div class="c"><h2>Gợi ý theo loại sân Camp Nou</h2><p class="sub">Mỗi quy mô sân có nhịp độ khác nhau – chọn trang bị phù hợp rồi đặt sân ngay</p>
<div class="ax-sz"><?php foreach($tips as $t=>$x)echo '<div class="ax-s"><span class="ax-badge">'.h($x[0]).'</span><h3>'.h($x[1]).'</h3><p>'.h($x[2]).'</p><a class="btn o" href="tim-san.php?type='.$t.'#san">'.($cnt[$t]?'Xem '.$cnt[$t].' sân '.$t.' người':'Xem sân '.$t.' người').'</a></div>';?></div></div></section>

<section class="s"><div class="c"><div class="ax-adv"><div><small>QUẢNG CÁO</small><h2>Muốn quảng cáo thương hiệu tại Camp Nou?</h2><p>Trang đối tác riêng, banner hai bên trang và khu quảng cáo giữa trang chủ – liên hệ để nhận báo giá và vị trí còn trống.</p></div>
 <div class="phb"><a class="btn y" href="lien-he.php?qc=<?=urlencode('Trang đối tác')?>">Liên hệ quảng cáo</a><a class="btn o" href="https://zalo.me/<?=h(SITE_ZALO)?>" target="_blank" rel="noopener">Nhắn Zalo <?=h(SITE_PHONE)?></a></div></div>
<p class="ax-legal">Nội dung quảng cáo. adidas và các nhãn hiệu liên quan thuộc quyền sở hữu của chủ thương hiệu. Giá, ưu đãi và tình trạng sản phẩm do adidas công bố tại website chính thức.</p></div></section>
<?php foot();
