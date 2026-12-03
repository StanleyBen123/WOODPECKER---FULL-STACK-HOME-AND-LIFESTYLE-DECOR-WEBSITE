<?php
$title='Product'; require 'inc/header.php';
$id=(int)($_GET['id']??0);
$p=q('SELECT p.*,c.name cat,(SELECT ROUND(AVG(rating),1) FROM reviews WHERE product_id=p.id) rating,(SELECT COUNT(*) FROM reviews WHERE product_id=p.id) rc FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?',[$id])->fetch();
if(!$p){echo '<p>Product not found.</p>';require 'inc/footer.php';exit;}
$revs=q('SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE product_id=? ORDER BY r.id DESC',[$id])->fetchAll();
$w=in_array($id,$wish);
$_SESSION['rv']=array_slice(array_unique(array_merge([$id],$_SESSION['rv']??[])),0,8);
$rel=$p['category_id']?prods('p.category_id=? AND p.id<>?','RAND()',4,[$p['category_id'],$id]):[]; $rv=recent($id);
?>
<nav class="text-sm text-stone-500 mb-4"><a href="index.php" class="underline">Home</a> › <a href="index.php?cat=<?=(int)$p['category_id']?>" class="underline"><?=e($p['cat'])?></a> › <?=e($p['name'])?></nav>
<div class="grid md:grid-cols-2 gap-8">
 <div class="card overflow-hidden"><?=pimg($p,'h-96')?></div>
 <div class="space-y-3">
  <div class="text-sm text-stone-500"><?=e($p['cat'])?></div><h1 class="text-3xl font-bold"><?=e($p['name'])?></h1>
  <div class="text-amber-500"><?=$p['rating']?stars($p['rating']).' <span class="text-stone-500 text-sm">'.$p['rating'].' ('.$p['rc'].' reviews)</span>':'<span class="text-stone-400 text-sm">No reviews yet</span>'?></div>
  <div><?=priceHtml($p,true)?></div>
  <p class="text-stone-600"><?=e(mb_strimwidth($p['description'],0,130,'…'))?></p>
  <p class="<?=$p['stock']>0?'text-green-700':'text-red-600'?> font-medium"><?=$p['stock']>0?($p['stock']<=5?"Only {$p['stock']} left!":'In stock'):'Out of stock'?></p>
  <div class="flex gap-3 items-center">
  <?php if($p['stock']>0): ?><form method="post" action="actions.php" class="flex gap-2"><?=tok().field('a','cart_add').field('id',$id).field('back',"product.php?id=$id")?><input type="number" name="qty" value="1" min="1" max="<?=$p['stock']?>" class="inp w-20"><button class="btn">Add to cart</button><button name="buy" value="1" class="btn2">Buy now</button></form><?php endif; ?>
  <form method="post" action="actions.php"><?=tok().field('a','wish').field('id',$id).field('back',"product.php?id=$id")?><button class="btn2"><?=$w?'❤️ Saved':'🤍 Wishlist'?></button></form></div>
 </div>
</div>
<div class="mt-10 flex gap-2 border-b border-wood-100 mb-4"><button type="button" data-t="d" class="tabb px-4 py-2 font-semibold border-b-2 border-wood-800">Description</button><button type="button" data-t="r" class="tabb px-4 py-2 text-stone-500">Reviews (<?=(int)$p['rc']?>)</button></div>
<div id="t-d" class="card p-5"><?=nl2br(e($p['description']))?><ul class="mt-3 text-sm text-stone-600 list-disc ml-5"><li>Free delivery</li><li>Cash on delivery available</li><li>Category: <?=e($p['cat'])?></li></ul></div>
<div id="t-r" class="hidden"><div class="grid md:grid-cols-2 gap-6">
 <div class="space-y-3"><?php foreach($revs as $r): ?><div class="card p-3"><div class="text-amber-500"><?=stars($r['rating'])?> <span class="text-stone-800 font-medium"><?=e($r['name'])?></span></div><p class="text-sm"><?=e($r['comment'])?></p></div><?php endforeach; if(!$revs)echo '<p class="text-stone-500">Be the first to review.</p>'; ?></div>
 <?php if(user()): ?><form method="post" action="actions.php" class="card p-4 space-y-2 h-fit"><?=tok().field('a','review').field('id',$id).field('back',"product.php?id=$id")?>
  <label class="font-semibold">Your rating</label><select name="rating" class="inp"><?php for($i=5;$i>=1;$i--)echo "<option value='$i'>".str_repeat('★',$i)."</option>"; ?></select>
  <textarea name="comment" rows="3" class="inp" placeholder="Share your experience"></textarea><button class="btn">Submit review</button></form>
 <?php else: ?><p class="text-stone-500"><a class="underline" href="login.php">Log in</a> to write a review.</p><?php endif; ?>
</div></div>
<div class="mt-10"><?php section('You may also like',$rel); section('Recently viewed',$rv); ?></div>
<script>document.querySelectorAll('.tabb').forEach(b=>b.onclick=()=>{document.querySelectorAll('.tabb').forEach(x=>x.className='tabb px-4 py-2 text-stone-500');b.className='tabb px-4 py-2 font-semibold border-b-2 border-wood-800';['d','r'].forEach(k=>document.getElementById('t-'+k).classList.toggle('hidden',k!==b.dataset.t))});</script>
<?php require 'inc/footer.php';