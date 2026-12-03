<?php require 'config.php'; head('Tìm sân',true);
$type=(int)($_GET['type']??0);$q=trim($_GET['q']??'');$slot=(int)($_GET['slot']??0);
$ranges=[0=>[OPEN_HOUR,CLOSE_HOUR],1=>[6,11],2=>[14,17],3=>[17,22],4=>[22,23]];[$from,$to]=$ranges[$slot]??$ranges[0];
$st=$pdo->prepare("SELECT * FROM fields WHERE status='active' AND (?=0 OR type=?) AND (?='' OR name LIKE ? OR description LIKE ? OR address LIKE ?) ORDER BY type,id");
$st->execute([$type,$type,$q,"%$q%","%$q%","%$q%"]);$fields=$st->fetchAll();
$busy=[];foreach($pdo->query("SELECT field_id,start_hour,end_hour FROM bookings WHERE play_date=CURDATE() AND status<>'cancelled'") as $r)for($h=$r['start_hour'];$h<$r['end_hour'];$h++)$busy[$r['field_id']][$h]=1;
function has_free($fid,$busy,$from,$to){for($h=max($from,OPEN_HOUR,(int)date('G')+1);$h<min($to,CLOSE_HOUR);$h++)if(empty($busy[$fid][$h]))return true;return false;}
$list=[];$pins=[];foreach($fields as $f){$free=has_free($f['id'],$busy,$from,$to);if($slot&&!$free)continue;$f['free']=$free;$list[]=$f;
 if($f['lat']!==null&&$f['lng']!==null)$pins[]=['id'=>(int)$f['id'],'name'=>$f['name'],'type'=>(int)$f['type'],'addr'=>(string)$f['address'],'lat'=>(float)$f['lat'],'lng'=>(float)$f['lng'],'price'=>(int)$f['price_normal'],'money'=>money($f['price_normal']),'free'=>$free];}
$qs=function($t)use($q,$slot){return '?'.http_build_query(array_filter(['type'=>$t,'q'=>$q,'slot'=>$slot])).'#san';};
echo ph('Tìm sân','Lọc theo loại sân, khung giờ và xem vị trí các sân trên bản đồ.',search_form($q,$type,$slot,'tim-san.php#san'));?>
<section class="s alt-bg" id="san"><div class="c"><p class="sub" style="margin-top:0"><?=count($list)?> sân phù hợp<?=$slot?' · còn giờ trống hôm nay':''?> · bấm vào sân hoặc ghim trên bản đồ để xem chi tiết</p>
 <p class="lead">Bản đồ mặc định ở lớp <b>Vệ tinh</b> để bạn nhìn thấy mặt sân thật, đường vào và khu vực xung quanh – dễ tìm đúng sân khi đến nơi. Con số trên mỗi ghim là giá giờ thường (nghìn đồng/giờ). Bấm ghim hoặc thẻ sân để xem chi tiết, chọn <b>Sân gần tôi</b> để sắp xếp theo khoảng cách, và dùng khung lớp ở góc bản đồ để đổi sang bản đồ đường phố hoặc bật/tắt tên đường.</p>
 <div class="toolbar"><a class="chip<?=$type?'':' on'?>" href="<?=h($qs(0))?>">Tất cả</a><?php foreach([5,7,11] as $t)echo '<a class="chip'.($type===$t?' on':'').'" href="'.h($qs($t)).'">Sân '.$t.'</a>';?>
  <button type="button" class="btn o" id="near">Sân gần tôi</button></div>
 <div class="finder"><div class="list" id="list">
 <?php foreach($list as $f):$has=$f['lat']!==null&&$f['lng']!==null;?>
  <article class="li" data-id="<?=$f['id']?>"><div class="th"><i>Sân <?=$f['type']?></i></div>
   <div><h3><?=h($f['name'])?></h3><div class="addr"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span><?=h($f['address']?:'Chưa cập nhật địa chỉ')?></span></div><?=$has?map_thumb((float)$f['lat'],(float)$f['lng']):''?><?=rating_badge($f['id'])?><p class="fd"><?=h($f['description'])?></p><?=use_chips($f['type'])?>
   <div class="mt"><span class="<?=$f['free']?'free':'full'?>"><?=$f['free']?'Còn giờ trống hôm nay':'Hôm nay đã kín'?></span><span class="dist" hidden></span></div>
   <div class="pr">Từ <b><?=money($f['price_normal'])?></b>/giờ · cao điểm <?=money($f['price_peak'])?></div></div>
   <div class="ac"><a class="btn" href="dat-san.php?id=<?=$f['id']?>">Xem lịch & Đặt</a><?php if($has)echo '<a class="btn o" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination='.$f['lat'].','.$f['lng'].'">Chỉ đường</a>';?></div></article>
 <?php endforeach;if(!$list)echo '<div class="card">Không có sân phù hợp. <a href="tim-san.php#san">Xóa bộ lọc</a></div>';?></div>
 <div id="map"></div></div></div></section>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/bando.js"></script>
<script>
const F=<?=json_encode($pins,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;
const list=document.getElementById('list'),mapEl=document.getElementById('map');
if(typeof L==='undefined'){mapEl.innerHTML='<div class="card">Không tải được bản đồ (cần kết nối Internet).</div>';}else{
const map=L.map('map',{scrollWheelZoom:false}).setView([21.69,105.39],13);map.on('click',()=>map.scrollWheelZoom.enable());
addBaseLayers(map);
const M={},pts=[];
function el(t,txt,c){const e=document.createElement(t);if(txt)e.textContent=txt;if(c)e.className=c;return e}
function pop(f){const d=el('div','','pp');d.append(el('b',f.name),el('div','Sân '+f.type+' người'),el('div',f.addr||'Chưa cập nhật địa chỉ'),el('div','Từ '+f.money+'/giờ'));const a=el('a','Xem lịch & Đặt','btn');a.href='dat-san.php?id='+f.id;d.append(a);return d}
function hl(id,fromMap){document.querySelectorAll('.li.on,.pin.on').forEach(e=>e.classList.remove('on'));const li=list.querySelector('[data-id="'+id+'"]'),p=document.getElementById('pin'+id);
 if(li){li.classList.add('on');if(fromMap)list.scrollTo({top:li.offsetTop-8,behavior:'smooth'})}if(p)p.classList.add('on');}
F.forEach(f=>{const m=L.marker([f.lat,f.lng],{icon:L.divIcon({className:'',html:'<div class="pin" id="pin'+f.id+'">'+Math.round(f.price/1000)+'k</div>',iconSize:[0,0]})}).addTo(map);
 m.bindPopup(pop(f));m.on('click',()=>hl(f.id,true));M[f.id]=m;pts.push([f.lat,f.lng]);});
if(pts.length>1)map.fitBounds(pts,{padding:[50,50],maxZoom:15});else if(pts.length)map.setView(pts[0],15);
list.querySelectorAll('.li').forEach(li=>li.addEventListener('click',e=>{if(e.target.closest('a'))return;const id=li.dataset.id;hl(id);const m=M[id];if(m){map.flyTo(m.getLatLng(),17,{duration:.8});m.openPopup();}}));
const rad=x=>x*Math.PI/180,dist=(a,b,c,d)=>{const R=6371,dl=rad(c-a),dn=rad(d-b),k=Math.sin(dl/2)**2+Math.cos(rad(a))*Math.cos(rad(c))*Math.sin(dn/2)**2;return 2*R*Math.asin(Math.sqrt(k))};
const btn=document.getElementById('near');let me=null;
btn.onclick=()=>{if(!navigator.geolocation){alert('Trình duyệt không hỗ trợ định vị.');return}btn.textContent='Đang định vị...';
 navigator.geolocation.getCurrentPosition(p=>{const la=p.coords.latitude,ln=p.coords.longitude;btn.textContent='Sân gần tôi';
  if(me)me.remove();me=L.circleMarker([la,ln],{radius:9,color:'#fff',weight:3,fillColor:'#2563eb',fillOpacity:1}).addTo(map).bindTooltip('Vị trí của bạn');
  const D={};F.forEach(f=>D[f.id]=dist(la,ln,f.lat,f.lng));
  [...list.querySelectorAll('.li')].sort((a,b)=>(D[a.dataset.id]??1e9)-(D[b.dataset.id]??1e9)).forEach(li=>{list.appendChild(li);const d=D[li.dataset.id],s=li.querySelector('.dist');if(d!==undefined){s.textContent=d<1?Math.round(d*1000)+' m':d.toFixed(1)+' km';s.hidden=false}});
  const near=F.slice().sort((a,b)=>D[a.id]-D[b.id]).slice(0,2).map(f=>[f.lat,f.lng]);map.fitBounds([[la,ln],...near],{padding:[60,60],maxZoom:15});
  if(F.length){const id=F.slice().sort((a,b)=>D[a.id]-D[b.id])[0].id;hl(id);list.scrollTo({top:0,behavior:'smooth'})}},
 ()=>{btn.textContent='Sân gần tôi';alert('Không lấy được vị trí. Hãy cho phép trình duyệt truy cập vị trí và thử lại.')},{timeout:10000,enableHighAccuracy:true});};
}
</script>
<?php foot();
