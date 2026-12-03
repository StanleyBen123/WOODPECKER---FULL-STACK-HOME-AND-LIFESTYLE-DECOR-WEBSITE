<?php require 'config.php'; need_login(); $id=(int)($_GET['id']??0);
$sql='SELECT o.*,u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=?'.(user()['role']==='admin'?'':' AND o.user_id='.(int)user()['id']);
$o=q($sql,[$id])->fetch(); if(!$o)die('Invoice not found.');
$items=q('SELECT * FROM order_items WHERE order_id=?',[$id])->fetchAll(); $sub=$o['total']+$o['discount']; ?>
<!doctype html><html><head><meta charset="utf-8"><title>Invoice #<?=$id?> – Woodpecker</title><style>
body{font-family:Arial,sans-serif;max-width:780px;margin:30px auto;color:#222;padding:0 16px}h1{font-family:Georgia,serif;color:#553626;margin:0}
table{width:100%;border-collapse:collapse;margin-top:18px}th,td{padding:9px;border-bottom:1px solid #ddd;text-align:left}th{background:#f2e9db}.r{text-align:right}
.tot td{font-weight:bold;border-top:2px solid #553626}.top{display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap}.b{background:#553626;color:#fff;border:0;padding:10px 18px;border-radius:6px;cursor:pointer;font-size:14px}.m{color:#666;font-size:13px}@media print{.np{display:none}}</style></head><body>
<div class="np" style="text-align:right;margin-bottom:12px"><button class="b" onclick="window.print()">🖨 Print / Save as PDF</button></div>
<div class="top"><div><h1>🪵 Woodpecker</h1><div class="m">Home &amp; Lifestyle Store</div></div><div style="text-align:right"><b style="font-size:22px">INVOICE</b><div class="m">No. #<?=$id?><br>Date: <?=date('d M Y',strtotime($o['created_at']))?><br>Status: <?=e($o['status'])?></div></div></div>
<hr style="margin:18px 0"><div class="top"><div><b>Billed to</b><br><?=e($o['name'])?><br><?=e($o['email'])?><br><?=e($o['phone'])?></div><div style="max-width:300px"><b>Delivery address</b><br><?=nl2br(e($o['address']))?></div><div><b>Payment</b><br><?=e($o['payment'])?></div></div>
<table><tr><th>#</th><th>Item</th><th class="r">Price</th><th class="r">Qty</th><th class="r">Amount</th></tr>
<?php foreach($items as $k=>$i)echo '<tr><td>'.($k+1).'</td><td>'.e($i['name']).'</td><td class="r">'.money($i['price']).'</td><td class="r">'.$i['qty'].'</td><td class="r">'.money($i['price']*$i['qty']).'</td></tr>'; ?>
<tr><td colspan="4" class="r">Subtotal</td><td class="r"><?=money($sub)?></td></tr>
<?php if($o['discount']>0)echo '<tr><td colspan="4" class="r">Discount ('.e($o['coupon']).')</td><td class="r">− '.money($o['discount']).'</td></tr>'; ?>
<tr><td colspan="4" class="r">Delivery</td><td class="r">Free</td></tr><tr class="tot"><td colspan="4" class="r">Total</td><td class="r"><?=money($o['total'])?></td></tr></table>
<p class="m" style="margin-top:24px">Prices are inclusive of all taxes. This is a computer-generated invoice and needs no signature. Thank you for shopping with Woodpecker!</p></body></html>
