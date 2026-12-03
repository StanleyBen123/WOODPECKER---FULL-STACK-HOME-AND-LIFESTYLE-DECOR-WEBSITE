<?php
$title='Shop'; require 'inc/header.php';
$cats=q('SELECT * FROM categories ORDER BY name')->fetchAll(); $cid=array_column($cats,'id','slug');
if(!$_GET){
 $hero=function($n,$k){$f="uploads/hero$n.jpg";if(is_file(__DIR__."/$f"))return "url('$f')";if($n===1&&is_file(__DIR__.'/uploads/hero.jpg'))return "url('uploads/hero.jpg')";return "url('https://loremflickr.com/1920/900/$k?lock=".(20+$n)."')";};
 $sl=[['livingroom,sofa','New season collection','Make your house feel like home','?sort=new','Discover more'],
  ['diningroom,interior','Furniture','Crafted for the way you live','?cat='.($cid['furniture']??''),'Shop furniture'],
  ['bedroom,interior','Comfort','Rest, restore, repeat','?cat='.($cid['bedding-bath']??''),'Shop bedding & bath'],
  ['lamp,interior','Lighting','Set the mood in every room','?cat='.($cid['lighting']??''),'Shop lighting']];
 $kw=['furniture'=>'sofa,furniture','lighting'=>'lamp,lighting','decor'=>'homedecor,interior','kitchen-dining'=>'kitchen,dining','bedding-bath'=>'bedroom,bedding','storage'=>'shelf,storage','garden-outdoor'=>'garden,patio']; $em=['furniture'=>'🛋️','lighting'=>'💡','decor'=>'🏺','kitchen-dining'=>'🍽️','bedding-bath'=>'🛏️','storage'=>'🧺','garden-outdoor'=>'🪴']; ?>
<div class="bleed -mt-6 relative h-[66vh] min-h-[420px] bg-wood-900 text-white overflow-hidden">
<?php foreach($sl as $i=>$s): ?>
 <div class="hs absolute inset-0 transition-opacity duration-1000 <?=$i?'opacity-0 pointer-events-none':''?>" style="background-image:linear-gradient(90deg,rgba(0,0,0,.6),rgba(0,0,0,.05) 65%),<?=$hero($i+1,$s[0])?>,url('assets/hero.svg');background-size:cover;background-position:center">
  <div class="max-w-7xl mx-auto h-full px-6 md:px-10 flex flex-col justify-center items-start"><p class="uppercase tracking-[.3em] text-xs text-wood-200"><?=$s[1]?></p>
   <h1 class="font-serif text-4xl md:text-6xl mt-3 max-w-xl leading-tight"><?=$s[2]?></h1>
   <a href="<?=e($s[3])?>" class="mt-7 border border-white px-7 py-3 text-xs uppercase tracking-[.25em] hover:bg-white hover:text-black transition"><?=e($s[4])?></a></div></div>
<?php endforeach; ?>
 <button id="hp" class="absolute left-3 top-1/2 -translate-y-1/2 text-4xl w-10 h-10 hover:opacity-70" aria-label="Previous">‹</button><button id="hn" class="absolute right-3 top-1/2 -translate-y-1/2 text-4xl w-10 h-10 hover:opacity-70" aria-label="Next">›</button>
 <div class="absolute bottom-5 inset-x-0 flex justify-center gap-2"><?php foreach($sl as $i=>$s)echo '<button class="hd w-2.5 h-2.5 rounded-full border border-white" aria-label="Slide '.($i+1).'"></button>'; ?></div></div>
<script>(()=>{const s=document.querySelectorAll('.hs'),d=document.querySelectorAll('.hd');let i=0,t;
function go(n){i=(n+s.length)%s.length;s.forEach((e,k)=>{e.classList.toggle('opacity-0',k!==i);e.classList.toggle('pointer-events-none',k!==i)});d.forEach((e,k)=>e.classList.toggle('bg-white',k===i))}
function auto(){clearInterval(t);t=setInterval(()=>go(i+1),5500)}
document.getElementById('hp').onclick=()=>{go(i-1);auto()};document.getElementById('hn').onclick=()=>{go(i+1);auto()};d.forEach((e,k)=>e.onclick=()=>{go(k);auto()});go(0);auto()})();</script>

<div class="text-center max-w-2xl mx-auto mt-14"><p class="text-xs uppercase tracking-[.3em] text-stone-500">Woodpecker</p><h2 class="font-serif text-3xl md:text-4xl mt-2">Handpicked furniture &amp; decor for modern living</h2><p class="text-stone-500 mt-3">Natural materials, honest finishes and timeless design for every room of your home.</p></div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 my-10 text-center text-xs uppercase tracking-[.15em] border-y border-wood-200 py-5"><div>🚚 Free delivery</div><div>💵 Cash on delivery</div><div>🔒 Secure checkout</div><div>🪵 Quality checked</div></div>

<div class="text-center mb-6"><h2 class="font-serif text-3xl tracking-wide">Shop by category</h2></div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
<?php foreach($cats as $n=>$c): $k=$kw[$c['slug']]??'interior,furniture'; ?>
 <a href="?cat=<?=$c['id']?>" class="relative block aspect-[3/4] overflow-hidden bg-wood-700 group"><div class="absolute inset-0 flex items-center justify-center text-8xl opacity-40"><?=$em[$c['slug']]??'🪵'?></div>
  <?php $ci='https://loremflickr.com/600/800/'.$k.'?lock='.(40+$n); if(is_file(__DIR__.'/uploads/cat-'.$c['slug'].'.jpg'))$ci='uploads/cat-'.$c['slug'].'.jpg'; else foreach(q("SELECT image FROM products WHERE category_id=? AND image<>'' ORDER BY id DESC LIMIT 10",[$c['id']])->fetchAll() as $pr)if(is_file(__DIR__.'/uploads/'.$pr['image'])){$ci='uploads/'.rawurlencode($pr['image']);break;} ?>
  <div class="absolute inset-0 bg-cover bg-center transition duration-700 group-hover:scale-105" style="background-image:url('<?=e($ci)?>')"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div><div class="absolute bottom-0 inset-x-0 p-4 text-center text-white"><div class="uppercase tracking-[.2em] text-sm"><?=e($c['name'])?></div><div class="text-[11px] tracking-widest opacity-80 mt-1">DISCOVER MORE</div></div></a>
<?php endforeach; ?>
 <a href="?all=1" class="relative block aspect-[3/4] bg-wood-800 text-white flex items-center justify-center text-center p-4 hover:bg-black transition"><div><div class="font-serif text-2xl">Shop all</div><div class="text-[11px] tracking-[.25em] mt-2">VIEW COLLECTION →</div></div></a></div>
<?php
section('New Arrivals',prods('1','p.id DESC',4),'?sort=new','Fresh in this season');
$bs=prods("p.id IN (SELECT product_id FROM (SELECT product_id FROM order_items WHERE product_id IS NOT NULL GROUP BY product_id ORDER BY SUM(qty) DESC LIMIT 4) t)",'p.id',4); if(!$bs)$bs=prods('1','rating DESC, p.id',4);
section('Best Sellers',$bs,'','Loved by our customers');
section('On Sale',prods('p.old_price>p.price','(1-p.price/p.old_price) DESC',4),'?sale=1','Limited-time offers');
section('Recently viewed',recent()); ?>
<div class="text-center mt-12 mb-6"><h2 class="font-serif text-3xl tracking-wide">Our World</h2></div>
<div class="grid md:grid-cols-3 gap-4">
<?php foreach([['Our Story','woodworking,craft','story'],['Craftsmanship','workshop,wood','craft'],['Quality','furniture,detail','quality']] as $n=>$t): ?>
 <a href="page.php?p=about#<?=$t[2]?>" class="relative block aspect-[4/3] overflow-hidden bg-wood-700 group"><div class="absolute inset-0 flex items-center justify-center text-8xl opacity-30"><?=['🪵','🛠️','✅'][$n]?></div>
  <?php $wf='uploads/world-'.$t[2].'.jpg'; if(is_file(__DIR__.'/'.$wf)): ?><div class="absolute inset-0 bg-cover bg-center transition duration-700 group-hover:scale-105" style="background-image:url('<?=$wf?>')"></div><?php endif; ?>
  <div class="absolute inset-0 bg-black/35"></div>
  <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center"><div class="font-serif text-3xl"><?=$t[0]?></div><div class="text-[11px] tracking-[.25em] mt-2 border-b border-white pb-0.5">DISCOVER MORE</div></div></a>
<?php endforeach; ?></div>
<?php
$rvw=q("SELECT r.rating,r.comment,u.name un,p.name pn,p.id pid FROM reviews r JOIN users u ON u.id=r.user_id JOIN products p ON p.id=r.product_id WHERE r.comment<>'' ORDER BY r.id DESC LIMIT 3")->fetchAll();
if($rvw){echo '<div class="text-center mt-14 mb-6"><h2 class="font-serif text-3xl tracking-wide">What our customers say</h2></div><div class="grid md:grid-cols-3 gap-4 mb-6">';foreach($rvw as $r)echo '<div class="card p-6 text-center"><div class="text-amber-500">'.stars($r['rating']).'</div><p class="text-sm my-3">“'.e(mb_strimwidth($r['comment'],0,140,'…')).'”</p><div class="text-xs text-stone-500">— '.e($r['un']).' on <a class="underline" href="product.php?id='.$r['pid'].'">'.e($r['pn']).'</a></div></div>';echo '</div>';}
require 'inc/footer.php'; exit; }

$qs=trim($_GET['q']??''); $cat=(int)($_GET['cat']??0); $min=$_GET['min']??''; $max=$_GET['max']??''; $sort=$_GET['sort']??'new'; $stock=isset($_GET['stock']); $sale=isset($_GET['sale']);
$w=['1']; $a=[];
if($qs!==''){$w[]='(p.name LIKE ? OR p.description LIKE ?)';$a[]="%$qs%";$a[]="%$qs%";}
if($cat){$w[]='p.category_id=?';$a[]=$cat;}
if($min!==''){$w[]='p.price>=?';$a[]=(float)$min;}
if($max!==''){$w[]='p.price<=?';$a[]=(float)$max;}
if($stock)$w[]='p.stock>0'; if($sale)$w[]='p.old_price>p.price';
$W=implode(' AND ',$w); $per=12; $pg=max(1,(int)($_GET['page']??1));
$total=q("SELECT COUNT(*) FROM products p WHERE $W",$a)->fetchColumn(); $pages=max(1,ceil($total/$per));
$ord=['new'=>'p.id DESC','low'=>'p.price ASC','high'=>'p.price DESC','rating'=>'rating DESC'][$sort]??'p.id DESC';
$rows=q("SELECT p.*,(SELECT ROUND(AVG(rating),1) FROM reviews WHERE product_id=p.id) rating,(SELECT COUNT(*) FROM reviews WHERE product_id=p.id) rc FROM products p WHERE $W ORDER BY $ord LIMIT $per OFFSET ".(($pg-1)*$per),$a)->fetchAll();
$qstr=function($o=[]){return '?'.http_build_query(array_filter(array_merge($_GET,$o),fn($v)=>$v!==''));};
$cn=array_column($cats,'name','id'); $ttl=$cat?($cn[$cat]??'Products'):($qs!==''?'Search results':($sale?'Sale':'All products')); ?>
<nav class="text-xs uppercase tracking-widest text-stone-500 mb-4"><a href="index.php">Home</a> / <?=e($ttl)?></nav>
<div class="text-center mb-8"><h1 class="font-serif text-4xl tracking-wide"><?=e($ttl)?></h1><p class="text-stone-500 text-sm mt-2"><?=$qs!==''?'for “'.e($qs).'” · ':''?><?=$total?> product<?=$total==1?'':'s'?></p></div>
<form method="get" class="flex flex-wrap items-end gap-3 border-y border-wood-200 py-4 mb-8 text-sm"><input type="hidden" name="q" value="<?=e($qs)?>">
 <select name="cat" class="inp w-auto"><option value="">All categories</option><?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=$cat==$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach; ?></select>
 <input name="min" value="<?=e($min)?>" placeholder="Min ₹" class="inp w-24"><input name="max" value="<?=e($max)?>" placeholder="Max ₹" class="inp w-24">
 <select name="sort" class="inp w-auto"><?php foreach(['new'=>'Newest','low'=>'Price: low to high','high'=>'Price: high to low','rating'=>'Top rated'] as $k=>$v): ?><option value="<?=$k?>" <?=$sort==$k?'selected':''?>><?=$v?></option><?php endforeach; ?></select>
 <label class="flex gap-2 items-center"><input type="checkbox" name="stock" <?=$stock?'checked':''?>> In stock</label><label class="flex gap-2 items-center"><input type="checkbox" name="sale" <?=$sale?'checked':''?>> On sale</label>
 <button class="btn">Apply</button><a href="index.php?all=1" class="btn2">Reset</a></form>
<?php if(!$rows)echo '<p class="text-center text-stone-500 py-16">No products match your filters.</p>'; ?>
<div class="grid grid-cols-2 md:grid-cols-4 gap-x-5 gap-y-9"><?php foreach($rows as $p)card($p); ?></div>
<?php if($pages>1): ?><div class="flex gap-2 justify-center mt-10"><?php for($i=1;$i<=$pages;$i++): ?><a href="<?=$qstr(['page'=>$i])?>" class="<?=$i==$pg?'btn':'btn2'?>"><?=$i?></a><?php endfor; ?></div><?php endif; ?>
<?php require 'inc/footer.php';
