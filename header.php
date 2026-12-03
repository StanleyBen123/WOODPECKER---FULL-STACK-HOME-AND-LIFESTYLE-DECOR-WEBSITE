<?php
require_once __DIR__.'/../config.php';
set_exception_handler(function($e){error_log($e);while(ob_get_level())ob_end_clean();http_response_code(500);
 echo '<!doctype html><meta charset="utf-8"><body style="font-family:Arial,sans-serif;text-align:center;padding:4rem;color:#1f1b16;background:#faf8f5"><h1>Oops! Something went wrong</h1><p>Please make sure Apache and MySQL are running and all .sql files are imported.</p><p><a href="index.php">Back to home</a></p></body>';});
$base=$base??''; $cnt=0; $wc=0; $wish=[];
if(user()){$u=user()['id'];$r=q('SELECT (SELECT COALESCE(SUM(qty),0) FROM cart WHERE user_id=?) c,(SELECT COUNT(*) FROM wishlist WHERE user_id=?) w',[$u,$u])->fetch();$cnt=$r['c'];$wc=$r['w'];$wish=array_column(q('SELECT product_id FROM wishlist WHERE user_id=?',[$u])->fetchAll(),'product_id');}
if(empty($_SESSION['mm'])||$_SESSION['mm'][0]<time()-300){
 $mc=q('SELECT id,name FROM categories ORDER BY name')->fetchAll(); $mp=q('SELECT category_id,id,name FROM products WHERE category_id IS NOT NULL ORDER BY id DESC LIMIT 300')->fetchAll(); $by=[];
 foreach($mp as $r){if(count($by[$r['category_id']]??[])<5)$by[$r['category_id']][]=$r;}
 $_SESSION['mm']=[time(),$mc,$by];}
[, $mmCats, $mmBy]=$_SESSION['mm'];
function pimg($p,$cls='h-48'){
 $fb='<div class="w-full '.$cls.' flex items-center justify-center text-7xl bg-wood-100" style="display:none">'.e($p['emoji']).'</div>'; $src='';
 if($p['image']&&is_file(__DIR__.'/../uploads/'.$p['image']))$src=$GLOBALS['base'].'uploads/'.rawurlencode($p['image']);
 elseif(!empty($p['image_url']))$src=$p['image_url'];
 elseif(!empty($p['keyword']))$src='https://loremflickr.com/600/750/'.rawurlencode($p['keyword']).'?lock='.(int)$p['id'];
 if(!$src)return str_replace(' style="display:none"','',$fb);
 return '<img loading="lazy" decoding="async" src="'.e($src).'" alt="'.e($p['name']).'" class="w-full '.$cls.' object-cover bg-wood-100" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'flex\'">'.$fb;}
function stars($r){$r=(int)round($r);return str_repeat('★',$r).str_repeat('☆',5-$r);}
function prods($w,$o,$n,$a=[]){return q("SELECT p.*,(SELECT ROUND(AVG(rating),1) FROM reviews WHERE product_id=p.id) rating,(SELECT COUNT(*) FROM reviews WHERE product_id=p.id) rc FROM products p WHERE $w ORDER BY $o LIMIT $n",$a)->fetchAll();}
function recent($ex=0){$ids=array_slice(array_values(array_diff(array_map('intval',$_SESSION['rv']??[]),[$ex])),0,4);if(!$ids)return[];$l=implode(',',$ids);return prods("p.id IN ($l)","FIELD(p.id,$l)",4);}
function find_coupon($code,$sum){$c=q('SELECT * FROM coupons WHERE code=? AND active=1 AND (expires IS NULL OR expires>=CURDATE())',[strtoupper(trim($code))])->fetch();
 if(!$c)return[null,0,'Invalid or expired coupon code.'];if($sum<$c['min_amount'])return[null,0,'Minimum order of '.money($c['min_amount']).' needed for this code.'];
 return[$c,round($sum*$c['percent']/100,2),$c['code'].' applied: '.$c['percent'].'% off'];}
function priceHtml($p,$big=false){$s='<span class="font-semibold text-wood-800'.($big?' text-3xl':' text-sm').'">'.money($p['price']).'</span>';
 if(!empty($p['old_price'])&&$p['old_price']>$p['price'])$s.=' <span class="line-through text-stone-400 '.($big?'text-lg':'text-xs').'">'.money($p['old_price']).'</span>'.($big?' <span class="text-green-700 font-semibold">'.round(100-$p['price']/$p['old_price']*100).'% off</span>':'');return $s;}
function section($t,$rows,$link='',$sub=''){if(!$rows)return;echo '<div class="text-center mt-12 mb-7"><h2 class="font-serif text-3xl tracking-wide">'.$t.'</h2>'.($sub?'<p class="text-stone-500 text-sm mt-1">'.$sub.'</p>':'').($link?'<a class="inline-block mt-3 text-xs uppercase tracking-[.2em] border-b border-current pb-0.5" href="'.$link.'">View all</a>':'').'</div><div class="grid grid-cols-2 md:grid-cols-4 gap-x-5 gap-y-9 mb-10">';foreach($rows as $p)card($p);echo '</div>';}
function card($p){global $wish,$base;$w=in_array($p['id'],$wish);$sale=!empty($p['old_price'])&&$p['old_price']>$p['price'];$u=$base.'product.php?id='.$p['id'];?>
<div class="group">
 <div class="relative overflow-hidden bg-wood-100 aspect-[4/5]">
  <a href="<?=$u?>" class="absolute inset-0 block transition duration-700 group-hover:scale-105"><?=pimg($p,'h-full')?></a>
  <?php if($sale): ?><span class="absolute left-2 top-2 bg-black text-white text-[10px] tracking-widest uppercase px-2 py-1"><?=round(100-$p['price']/$p['old_price']*100)?>% off</span><?php endif; ?>
  <form method="post" action="<?=$base?>actions.php" class="absolute right-2 top-2 z-10 transition <?=$w?'':'md:opacity-0 group-hover:opacity-100'?>"><?=tok().field('a','wish').field('id',$p['id']).field('back',$_SERVER['REQUEST_URI'])?><button class="bg-white/90 rounded-full w-9 h-9 text-lg" title="Wishlist"><?=$w?'❤️':'🤍'?></button></form>
  <?php if($p['stock']>0): ?><form method="post" action="<?=$base?>actions.php" class="absolute inset-x-0 bottom-0 z-10 md:translate-y-full group-hover:translate-y-0 transition duration-300"><?=tok().field('a','cart_add').field('id',$p['id']).field('qty',1).field('back',$_SERVER['REQUEST_URI'])?><button class="w-full bg-black/85 hover:bg-black text-white text-xs uppercase tracking-[.2em] py-3">Add to cart</button></form>
  <?php else: ?><div class="absolute inset-x-0 bottom-0 bg-white/90 text-black text-center text-xs uppercase tracking-widest py-2">Sold out</div><?php endif; ?>
 </div>
 <a href="<?=$u?>" class="block text-center mt-3"><div class="text-[13px] uppercase tracking-[.12em] truncate"><?=e($p['name'])?></div>
  <?php if(!empty($p['rating'])): ?><div class="text-amber-500 text-xs"><?=stars($p['rating'])?> <span class="text-stone-400">(<?=$p['rc']?>)</span></div><?php endif; ?>
  <div class="mt-1"><?=priceHtml($p)?></div></a>
</div>
<?php }
$flash=flash();
$I=['s'=>'<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>','h'=>'<path d="M12 21s-7-4.5-9.5-9A5.5 5.5 0 0112 6a5.5 5.5 0 019.5 6c-2.5 4.5-9.5 9-9.5 9z"/>','b'=>'<path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7a3 3 0 016 0"/>','m'=>'<path d="M4 7h16M4 12h16M4 17h16"/>'];
function ic($k){global $I;return '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">'.$I[$k].'</svg>';}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Woodpecker</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{fontFamily:{serif:['"Playfair Display"','Georgia','serif'],sans:['Inter','system-ui','sans-serif']},colors:{wood:{50:'#faf8f5',100:'#f2eee7',200:'#e4ddd0',300:'#cfc3ad',400:'#b3a283',500:'#9a8260',600:'#8a6a3d',700:'#4a3f31',800:'#1f1b16',900:'#12100d'}}}}}</script>
<script>try{if(localStorage.dm==='1')document.documentElement.classList.add('dark')}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🪵</text></svg>">
<style>
body{overflow-x:clip}.bleed{width:100vw;position:relative;left:50%;margin-left:-50vw}
.card{animation:fi .45s ease backwards}@keyframes fi{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
html.dark body{background:#14110e;color:#eadfd2}
html.dark header,html.dark .bg-white,html.dark .card{background:#211b16!important;border-color:#3a3029!important}
html.dark .bg-wood-50,html.dark .bg-wood-100{background:#1b1612!important}
html.dark .bg-stone-100{background:#2e251e!important}
html.dark .text-stone-800,html.dark .text-stone-600{color:#eadfd2!important}
html.dark .text-stone-500,html.dark .text-stone-400{color:#b9a995!important}
html.dark .text-wood-800{color:#f0e2cc!important}
html.dark .inp{background:#14110e;color:#eadfd2;border-color:#4a3a2d}
html.dark .btn{background:#e8d8bd;color:#12100d}
html.dark .btn2{border-color:#4a3a2d;color:#eadfd2}html.dark .btn2:hover{background:#2e251e}
html.dark .border-t,html.dark .border-b{border-color:#3a3029!important}
</style>
<style type="text/tailwindcss">
.btn{@apply inline-block px-5 py-2.5 bg-wood-800 text-white text-sm tracking-wide hover:bg-wood-900 cursor-pointer transition}
.btn2{@apply inline-block px-5 py-2.5 border border-wood-300 text-sm hover:bg-wood-100 cursor-pointer transition}
.inp{@apply w-full border border-wood-300 bg-white px-3 py-2 text-sm focus:outline-none focus:border-wood-800}
.card{@apply bg-white border border-wood-200 transition}
</style></head>
<body class="bg-wood-50 text-stone-800 min-h-screen flex flex-col font-sans">
<div class="bg-wood-900 text-wood-200 text-[11px] tracking-[.15em] uppercase"><div class="max-w-7xl mx-auto px-4 py-2 flex justify-between gap-4 items-center">
 <span class="hidden sm:block">Free delivery · Cash on delivery</span>
 <div class="flex gap-4 items-center ml-auto flex-wrap justify-end">
  <a href="<?=$base?>page.php?p=contact" class="hover:text-white">Help Center</a><button type="button" data-cb class="hover:text-white uppercase tracking-[.15em]">Request a callback</button>
  <?php if(user()): ?><?php if(user()['role']==='admin'): ?><a href="<?=$base?>admin/index.php" class="text-white">Admin</a><?php endif; ?><a href="<?=$base?>orders.php" class="hover:text-white">Orders</a><a href="<?=$base?>profile.php" class="hover:text-white"><?=e(explode(' ',user()['name'])[0])?></a><a href="<?=$base?>logout.php" class="hover:text-white">Logout</a>
  <?php else: ?><a href="<?=$base?>login.php" class="hover:text-white">Login</a><a href="<?=$base?>register.php" class="hover:text-white">Sign up</a><?php endif; ?>
  <button id="dm" type="button" title="Dark mode" class="text-sm normal-case">🌙</button></div></div></div>
<header class="bg-white sticky top-0 z-30 border-b border-wood-200">
 <div class="max-w-7xl mx-auto px-4 h-16 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
  <div class="flex items-center h-full">
   <button id="mb" type="button" class="md:hidden" aria-label="Menu"><?=ic('m')?></button>
   <nav class="hidden md:flex gap-7 text-xs uppercase tracking-[.18em] h-full items-center">
    <div class="group h-full flex items-center"><a href="<?=$base?>index.php?all=1" class="h-full flex items-center">Collections ▾</a>
     <div class="hidden group-hover:block absolute left-0 right-0 top-full bg-white border-t border-wood-200 shadow-xl"><div class="max-w-7xl mx-auto px-6 py-8 grid grid-cols-4 gap-8 normal-case tracking-normal">
      <?php foreach($mmCats as $c): ?><div><a href="<?=$base?>index.php?cat=<?=$c['id']?>" class="block uppercase tracking-[.15em] text-xs font-semibold mb-3"><?=e($c['name'])?></a>
       <?php foreach($mmBy[$c['id']]??[] as $pr)echo '<a class="block text-sm text-stone-500 hover:text-black py-0.5 truncate" href="'.$base.'product.php?id='.$pr['id'].'">'.e($pr['name']).'</a>'; ?></div><?php endforeach; ?></div></div></div>
    <a href="<?=$base?>index.php?sort=new">New</a><a href="<?=$base?>index.php?sale=1">Sale</a><a href="<?=$base?>page.php?p=about">Our Story</a></nav></div>
  <a href="<?=$base?>index.php" class="text-center font-serif text-xl sm:text-2xl tracking-[.3em]">WOODPECKER</a>
  <div class="flex justify-end items-center gap-5">
   <button id="sb" type="button" aria-label="Search"><?=ic('s')?></button>
   <a href="<?=$base?>wishlist.php" class="relative hidden sm:block" aria-label="Wishlist"><?=ic('h')?><?php if($wc)echo '<span class="absolute -top-1.5 -right-2 bg-black text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center">'.$wc.'</span>'; ?></a>
   <a href="<?=$base?>cart.php" class="relative" aria-label="Cart"><?=ic('b')?><?php if($cnt)echo '<span class="absolute -top-1.5 -right-2 bg-black text-white text-[10px] rounded-full w-4 h-4 flex items-center justify-center">'.$cnt.'</span>'; ?></a></div></div>
 <div id="sp" class="hidden border-t border-wood-200 bg-white"><form action="<?=$base?>index.php" class="max-w-3xl mx-auto px-4 py-4 relative"><input id="qs" autocomplete="off" name="q" value="<?=e($_GET['q']??'')?>" placeholder="What are you looking for?" class="inp py-3 text-base"><div id="sg" class="hidden absolute left-4 right-4 top-full bg-white border border-wood-200 shadow-lg z-30 text-sm"></div></form></div>
 <div id="mm" class="hidden md:hidden border-t border-wood-200 bg-white px-4 py-3 text-sm uppercase tracking-widest space-y-2">
  <a class="block" href="<?=$base?>index.php?all=1">All products</a><?php foreach($mmCats as $c)echo '<a class="block pl-3 text-stone-500 normal-case tracking-normal" href="'.$base.'index.php?cat='.$c['id'].'">'.e($c['name']).'</a>'; ?>
  <a class="block" href="<?=$base?>index.php?sale=1">Sale</a><a class="block" href="<?=$base?>wishlist.php">Wishlist</a><a class="block" href="<?=$base?>page.php?p=about">Our Story</a></div>
</header>
<?php if($flash): $bad=preg_match('/sorry|wrong|invalid|cannot|already|not enough|too many/i',$flash); ?><div id="toast" class="fixed top-24 right-4 z-50 <?=$bad?'bg-red-700':'bg-wood-800'?> text-white px-4 py-3 shadow-lg max-w-xs transition-opacity duration-500"><?=$bad?'⚠️':'✓'?> <?=e($flash)?></div><script>setTimeout(function(){var t=document.getElementById('toast');if(t){t.style.opacity=0;setTimeout(function(){t.remove()},500)}},3000)</script><?php endif; ?>
<main class="max-w-7xl mx-auto w-full px-4 py-6 flex-1">
