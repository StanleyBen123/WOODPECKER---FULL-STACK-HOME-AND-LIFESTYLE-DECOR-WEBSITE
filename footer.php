</main>
<?php if($base!=='../'): ?>
<section class="bg-wood-100 border-t border-wood-200 mt-8"><div class="max-w-3xl mx-auto px-4 py-14 text-center">
 <h3 class="font-serif text-3xl">Newsletter</h3><p class="text-sm text-stone-500 mt-2">Sign up to get information on our latest products and collections.</p>
 <form method="post" action="<?=$base?>subscribe.php" class="mt-6 flex gap-2 max-w-md mx-auto"><?=tok().field('back',$_SERVER['REQUEST_URI'])?><input type="email" name="email" class="inp" placeholder="Your email address" required><button class="btn">Subscribe</button></form></div></section>
<?php endif; ?>
<footer class="bg-wood-900 text-wood-200"><div class="max-w-7xl mx-auto px-4 py-12 grid sm:grid-cols-3 gap-8 text-sm">
 <div><div class="font-serif text-2xl tracking-[.3em] text-white">WOODPECKER</div><p class="mt-3 text-wood-300">Furniture, lighting and decor to make your house a home.</p>
  <div class="mt-5 text-xs uppercase tracking-[.2em] text-white">Follow us</div><div class="mt-2 flex gap-4"><a href="#" class="hover:text-white">Instagram</a><a href="#" class="hover:text-white">Facebook</a><a href="#" class="hover:text-white">Pinterest</a><a href="#" class="hover:text-white">YouTube</a></div></div>
 <div><div class="text-xs uppercase tracking-[.2em] text-white mb-3">Shop</div><?php foreach($mmCats as $c)echo '<a class="block py-0.5 hover:text-white" href="'.$base.'index.php?cat='.$c['id'].'">'.e($c['name']).'</a>'; ?><a class="block py-0.5 hover:text-white" href="<?=$base?>index.php?sale=1">Sale</a></div>
 <div><div class="text-xs uppercase tracking-[.2em] text-white mb-3">Help</div><a class="block py-0.5 hover:text-white" href="<?=$base?>page.php?p=contact">Help Center</a><button type="button" data-cb class="block py-0.5 hover:text-white">Request a callback</button><a class="block py-0.5 hover:text-white" href="<?=$base?>orders.php">Track your order</a><a class="block py-0.5 hover:text-white" href="<?=$base?>page.php?p=about">Our Story</a><a class="block py-0.5 hover:text-white" href="<?=$base?>page.php?p=privacy">Privacy Policy</a><a class="block py-0.5 hover:text-white" href="<?=$base?>page.php?p=terms">Terms &amp; Conditions</a></div></div>
 <div class="border-t border-wood-800 text-center text-xs py-4 text-wood-400">© <?=date('Y')?> Woodpecker. College project.</div></footer>

<div class="fixed bottom-5 right-5 z-40 flex flex-col gap-2 items-center">
 <button id="up" type="button" title="Back to top" class="hidden btn rounded-full w-11 h-11 shadow-lg" style="padding:0" onclick="scrollTo({top:0,behavior:'smooth'})">↑</button>
 <button type="button" data-cb title="Request a callback" class="bg-black text-white rounded-full w-12 h-12 shadow-lg text-lg">📞</button></div>
<div id="cbm" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4"><form method="post" action="<?=$base?>callback.php" class="bg-white max-w-md w-full p-6 space-y-3 relative"><?=tok().field('back',$_SERVER['REQUEST_URI'])?>
 <button type="button" id="cbx" class="absolute right-4 top-3 text-2xl" aria-label="Close">×</button>
 <h3 class="font-serif text-2xl">Request a callback</h3><p class="text-sm text-stone-500">Our specialist will reach out to you shortly.</p>
 <select name="topic" class="inp"><?php foreach(['Product Enquiry','Order / Delivery','Service Request','Suggestion / Feedback','Other'] as $t)echo "<option>$t</option>"; ?></select>
 <input name="name" class="inp" placeholder="Your name" value="<?=e(user()['name']??'')?>" required><input name="phone" class="inp" placeholder="Phone number" value="<?=e(user()['phone']??'')?>" required>
 <textarea name="message" rows="3" class="inp" placeholder="How can we help?"></textarea><button class="btn w-full">Send request</button></form></div>
<script>
const EYE='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
OFF='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
document.querySelectorAll('input[type=password]').forEach(i=>{
 const w=document.createElement('div');w.className='relative';i.parentNode.insertBefore(w,i);w.appendChild(i);i.style.paddingRight='2.75rem';
 const b=document.createElement('button');b.type='button';b.title='Show / hide password';b.setAttribute('aria-label','Show or hide password');
 b.style.cssText='position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#78716c;background:none;border:0;cursor:pointer';
 b.innerHTML=EYE;b.onclick=()=>{const s=i.type==='password';i.type=s?'text':'password';b.innerHTML=s?OFF:EYE};w.appendChild(b);});
const dm=document.getElementById('dm'),R=document.documentElement;
function sync(){dm.textContent=R.classList.contains('dark')?'☀️':'🌙'}sync();
dm.onclick=()=>{R.classList.toggle('dark');try{localStorage.dm=R.classList.contains('dark')?'1':'0'}catch(e){}sync()};
const BASE='<?=$base?>',qs=document.getElementById('qs'),sg=document.getElementById('sg'),sp=document.getElementById('sp'),up=document.getElementById('up'),cbm=document.getElementById('cbm');let tm;
document.getElementById('sb').onclick=()=>{sp.classList.toggle('hidden');if(!sp.classList.contains('hidden'))qs.focus()};
document.getElementById('mb').onclick=()=>document.getElementById('mm').classList.toggle('hidden');
document.querySelectorAll('[data-cb]').forEach(b=>b.onclick=()=>cbm.classList.remove('hidden'));
document.getElementById('cbx').onclick=()=>cbm.classList.add('hidden');cbm.onclick=e=>{if(e.target===cbm)cbm.classList.add('hidden')};
const esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
qs.addEventListener('input',()=>{clearTimeout(tm);const v=qs.value.trim();if(v.length<2){sg.classList.add('hidden');return}
 tm=setTimeout(()=>fetch(BASE+'suggest.php?q='+encodeURIComponent(v)).then(r=>r.json()).then(d=>{
  sg.innerHTML=d.map(p=>'<a class="block px-3 py-2 hover:bg-gray-100" href="'+BASE+'product.php?id='+p.id+'">'+esc(p.name)+' <span class="text-stone-400 text-xs">₹'+p.price+'</span></a>').join('');
  sg.classList.toggle('hidden',!d.length)}).catch(()=>{}),200)});
document.addEventListener('click',e=>{if(e.target!==qs)sg.classList.add('hidden')});
addEventListener('scroll',()=>up.classList.toggle('hidden',scrollY<400));
</script></body></html>
