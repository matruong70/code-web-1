// Lớp bản đồ dùng chung: Vệ tinh (Esri World Imagery) + tên đường/địa danh, hoặc bản đồ đường phố (OpenStreetMap).
function addBaseLayers(map,collapsed){
 const esri=u=>'https://server.arcgisonline.com/ArcGIS/rest/services/'+u+'/MapServer/tile/{z}/{y}/{x}';
 const o={maxZoom:19,maxNativeZoom:18};
 const sat=L.tileLayer(esri('World_Imagery'),Object.assign({attribution:'Ảnh vệ tinh © Esri, Maxar, Earthstar Geographics'},o));
 const lab=L.layerGroup([L.tileLayer(esri('Reference/World_Transportation'),o),L.tileLayer(esri('Reference/World_Boundaries_and_Places'),o)]);
 const osm=L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'© OpenStreetMap'});
 sat.addTo(map);lab.addTo(map);
 L.control.layers({'Vệ tinh':sat,'Bản đồ đường phố':osm},{'Tên đường & địa danh':lab},{collapsed:!!collapsed,position:'topright'}).addTo(map);
 map.on('baselayerchange',e=>{if(e.layer===osm){map.removeLayer(lab)}else if(!map.hasLayer(lab)){map.addLayer(lab)}});
 L.control.scale({imperial:false}).addTo(map);
 return {sat:sat,osm:osm,lab:lab};
}
