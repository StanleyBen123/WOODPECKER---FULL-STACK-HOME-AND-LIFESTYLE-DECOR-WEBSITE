<?php
$title='Order placed'; require 'inc/header.php'; need_login();
$o=q('SELECT * FROM orders WHERE id=? AND user_id=?',[(int)($_GET['id']??0),user()['id']])->fetch(); if(!$o)go('orders.php');
$items=q('SELECT * FROM order_items WHERE order_id=?',[$o['id']])->fetchAll(); $eta=date('D, d M Y',strtotime($o['created_at'].' +5 days')); ?>
<div class="card p-8 max-w-2xl mx-auto text-center">
 <div class="text-6xl">🎉</div><h1 class="font-serif text-3xl font-bold mt-2">Thank you, <?=e(explode(' ',user()['name'])[0])?>!</h1>
 <p class="text-stone-500 mt-1">Your order <b>#<?=$o['id']?></b> has been placed successfully.</p>
 <div class="grid sm:grid-cols-2 gap-3 my-6 text-left text-sm">
  <div class="bg-wood-50 rounded-xl p-3"><div class="text-stone-500">Expected delivery</div><div class="font-semibold"><?=$eta?></div></div>
  <div class="bg-wood-50 rounded-xl p-3"><div class="text-stone-500">Payment</div><div class="font-semibold"><?=e($o['payment'])?></div></div>
  <div class="bg-wood-50 rounded-xl p-3 sm:col-span-2"><div class="text-stone-500">Delivering to</div><div class="font-semibold"><?=e($o['name'])?>, <?=e($o['phone'])?></div><div><?=nl2br(e($o['address']))?></div></div></div>
 <div class="text-left text-sm space-y-1"><?php foreach($items as $i)echo '<div class="flex justify-between"><span>'.e($i['name']).' × '.$i['qty'].'</span><span>'.money($i['price']*$i['qty']).'</span></div>'; ?>
  <?php if($o['discount']>0)echo '<div class="flex justify-between text-green-700"><span>Discount ('.e($o['coupon']).')</span><span>− '.money($o['discount']).'</span></div>'; ?>
  <div class="border-t pt-2 font-bold flex justify-between"><span>Total paid / payable</span><span><?=money($o['total'])?></span></div></div>
 <div class="flex gap-3 justify-center flex-wrap mt-6"><a class="btn" href="invoice.php?id=<?=$o['id']?>" target="_blank">🧾 View invoice</a><a class="btn2" href="orders.php">Track order</a><a class="btn2" href="index.php">Continue shopping</a></div></div>
<?php require 'inc/footer.php';
