<?php require 'config.php';$id=(int)($_GET['id']??0);
if($id){$s=$pdo->prepare("SELECT * FROM news WHERE id=? AND status='published'");$s->execute([$id]);$a=$s->fetch();if(!$a){http_response_code(404);exit('Không tìm thấy bài viết');}
 head($a['title'],true);echo ph('Tin tức',$a['category']);
 $rel=$pdo->prepare("SELECT * FROM news WHERE status='published' AND id<>? ORDER BY id DESC LIMIT 3");$rel->execute([$id]);?>
<section class="s"><div class="c"><article class="art"><div class="meta"><?=h($a['category'])?> · <?=date('d/m/Y',strtotime($a['created_at']))?></div><h2><?=h($a['title'])?></h2>
<?php foreach(preg_split('/\R{2,}/',(string)$a['content']) as $p)if(trim($p)!=='')echo '<p>'.nl2br(h(trim($p))).'</p>';?>
<p><a class="btn o" href="tin-tuc.php">← Tất cả tin tức</a></p></article></div></section>
<section class="s alt-bg"><div class="c"><h2>Bài viết khác</h2><br><div class="news"><?php foreach($rel as $x)echo news_card($x);?></div></div></section>
<?php foot();exit;}
$cat=trim($_GET['cat']??'');$cats=$pdo->query("SELECT DISTINCT category FROM news WHERE status='published' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$st=$pdo->prepare("SELECT * FROM news WHERE status='published' AND (?='' OR category=?) ORDER BY id DESC");$st->execute([$cat,$cat]);$rows=$st->fetchAll();
head('Tin tức',true);echo ph('Tin tức','Thông báo, kinh nghiệm chơi bóng và hướng dẫn đặt sân.');?>
<section class="s"><div class="c"><p class="lead">Thông báo vận hành, kinh nghiệm chọn sân – chọn giày – tổ chức đội và hướng dẫn đặt sân. Chọn một mục bên dưới để lọc bài viết theo chủ đề.</p><div class="toolbar"><a class="chip<?=$cat===''?' on':''?>" href="tin-tuc.php">Tất cả</a><?php foreach($cats as $k)echo '<a class="chip'.($cat===$k?' on':'').'" href="tin-tuc.php?cat='.urlencode($k).'">'.h($k).'</a>';?></div>
<div class="news"><?php foreach($rows as $x)echo news_card($x);if(!$rows)echo '<p>Chưa có bài viết.</p>';?></div></div></section>
<?php foot();
