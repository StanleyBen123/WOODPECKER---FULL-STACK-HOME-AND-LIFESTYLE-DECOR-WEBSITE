<?php
$title='Cart'; require 'inc/header.php'; need_login();
$items=q('SELECT p.*,c.qty FROM cart c JOIN products p ON p.id=c.product_id WHERE c.user_id=?',[user()['id']])->fetchAll();
$sum=0; ?>
<h1 class="text-2xl font-bold mb-4">Shopping Cart</h1>
<?php if(!$items): ?><p class="card p-8 text-center">Your cart is empty. <a class="underline" href="index.php">Continue shopping</a></p><?php else: ?>
<div class="grid md:grid-cols-3 gap-6"><div class="md:col-span-2 space-y-3">
<?php foreach($items as $i): $sum+=$i['price']*$i['qty']; ?>
<div class="card p-3 flex gap-4 items-center"><div class="w-24 shrink-0 rounded overflow-hidden"><?=pimg($i,'h-20')?></div>
 <div class="flex-1"><a href="product.php?id=<?=$i['id']?>" class="font-semibold"><?=e($i['name'])?></a><div class="text-wood-800"><?=money($i['price'])?></div></div>
 <form method="post" action="actions.php"><?=tok().field('a','cart_set').field('id',$i['id']).field('back','cart.php')?><input type="number" name="qty" min="1" max="<?=$i['stock']?>" value="<?=$i['qty']?>" class="inp w-20" onchange="this.form.submit()"></form>
 <form method="post" action="actions.php"><?=tok().field('a','cart_del').field('id',$i['id']).field('back','cart.php')?><button class="text-red-600 text-sm">Remove</button></form></div>
<?php endforeach; ?></div>
<div class="card p-4 h-fit space-y-3"><div class="flex justify-between font-bold text-lg"><span>Total</span><span><?=money($sum)?></span></div><a href="checkout.php" class="btn block text-center">Proceed to checkout</a></div></div>
<?php endif; require 'inc/footer.php';
