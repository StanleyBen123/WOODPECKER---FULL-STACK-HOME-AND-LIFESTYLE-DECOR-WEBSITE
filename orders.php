<?php
$title='My Orders'; require 'inc/header.php'; need_login(); $uid=user()['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf(); $oid=(int)$_POST['id'];
  if(q("UPDATE orders SET status='Cancelled' WHERE id=? AND user_id=? AND status='Pending'",[$oid,$uid])->rowCount()){
    q('UPDATE products p JOIN order_items i ON i.product_id=p.id SET p.stock=p.stock+i.qty WHERE i.order_id=?',[$oid]);
    flash("Order #$oid cancelled."); go('orders.php');
  }
}
$orders=q('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC',[$uid])->fetchAll();
$steps=['Pending','Processing','Shipped','Delivered']; ?>
<h1 class="text-2xl font-bold mb-4">My Orders</h1>
<?php if(!$orders)echo '<p class="card p-8 text-center">No orders yet.</p>'; ?>
<div class="space-y-4"><?php foreach($orders as $o): $items=q('SELECT * FROM order_items WHERE order_id=?',[$o['id']])->fetchAll(); $at=array_search($o['status'],$steps); ?>
<div class="card p-4"><div class="flex justify-between flex-wrap gap-2"><div><b>Order #<?=$o['id']?></b> <span class="text-stone-500 text-sm"><?=$o['created_at']?> · <?=e($o['payment'])?></span></div><b class="text-wood-800"><?=money($o['total'])?></b></div>
 <?php if($o['status']==='Cancelled'): ?><p class="text-red-600 font-medium my-2">Cancelled</p><?php else: ?>
 <div class="flex my-3 text-xs text-center"><?php foreach($steps as $k=>$s): ?><div class="flex-1"><div class="h-2 rounded <?=$k<=$at?'bg-green-600':'bg-stone-200'?> mx-0.5"></div><div class="<?=$k<=$at?'text-green-700 font-semibold':'text-stone-400'?> mt-1"><?=$s?></div></div><?php endforeach; ?></div><?php endif; ?>
 <ul class="text-sm text-stone-600"><?php foreach($items as $i)echo '<li>'.e($i['name']).' × '.$i['qty'].' — '.money($i['price']*$i['qty']).'</li>'; ?></ul>
 <a href="invoice.php?id=<?=$o['id']?>" target="_blank" class="text-sm underline mr-4">🧾 Invoice</a>
 <?php if($o['status']==='Pending'): ?><form method="post" class="mt-2 inline" onsubmit="return confirm('Cancel this order?')"><?=tok().field('id',$o['id'])?><button class="text-red-600 text-sm underline">Cancel order</button></form><?php endif; ?></div>
<?php endforeach; ?></div>
<?php require 'inc/footer.php';
