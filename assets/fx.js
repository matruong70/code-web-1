(()=>{
 const rm=matchMedia('(prefers-reduced-motion: reduce)').matches;
 // Hiện dần khi cuộn tới
 if(!rm&&'IntersectionObserver'in window){
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){const t=e.target;t.classList.add('in');io.unobserve(t);setTimeout(()=>{t.classList.remove('fxr','in');t.style.transitionDelay='';},1100);}}),{threshold:.1});
  document.querySelectorAll('.s h2,.s .sub,.ft,.step,.card,.sv,.it,.plan,.mt,.cta,.axb,.pb,.tl li,.stat').forEach((el,i)=>{el.classList.add('fxr');el.style.transitionDelay=(i%4)*70+'ms';io.observe(el);});}
 // Đổ bóng thanh menu khi cuộn
 const top=document.querySelector('.hd,.top'),f=()=>top&&top.classList.toggle('sc',scrollY>8);f();addEventListener('scroll',f,{passive:true});
 // Giỏ hàng: nút +/- và tạm tính theo thời gian thực
 document.querySelectorAll('form[data-cart]').forEach(fm=>{
  const ct=fm.querySelector('#ct'),cd=fm.querySelector('#cd'),disc=+fm.dataset.disc||0,vnd=n=>n.toLocaleString('vi-VN')+'đ';
  const calc=()=>{let s=0;fm.querySelectorAll('.it').forEach(it=>{const q=+(it.querySelector('input[type=number]')||{}).value||0,m=it.querySelector('[name^="m["]'),rent=m&&m.value==='rent';s+=q*(rent?+it.dataset.rent:+it.dataset.price);});
   const d=Math.floor(s*disc/100);ct.textContent=vnd(s-d);cd.textContent=d?'đã giảm hội viên '+vnd(d):'';ct.classList.add('pop');setTimeout(()=>ct.classList.remove('pop'),180);};
  fm.addEventListener('input',calc);fm.addEventListener('change',calc);
  fm.addEventListener('click',e=>{const b=e.target.closest('[data-d]');if(!b)return;const i=b.parentNode.querySelector('input'),v=(+i.value||0)+(+b.dataset.d);i.value=Math.max(+i.min||0,Math.min(+i.max||20,v));calc();});});
})();
// Đèn rọi theo con trỏ ở thẻ lý do chọn sân và các banner quảng cáo
(()=>{if(matchMedia('(prefers-reduced-motion: reduce)').matches||!matchMedia('(hover:hover)').matches)return;
 document.querySelectorAll('.ft,.cta,.axb').forEach(el=>el.addEventListener('pointermove',e=>{const r=el.getBoundingClientRect();el.style.setProperty('--mx',(e.clientX-r.left)+'px');el.style.setProperty('--my',(e.clientY-r.top)+'px');},{passive:true}));})();
