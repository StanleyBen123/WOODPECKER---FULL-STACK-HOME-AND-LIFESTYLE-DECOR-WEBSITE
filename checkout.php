<?php
$title='Checkout'; require 'inc/header.php'; need_login();
$uid=user()['id'];
$me=q('SELECT * FROM users WHERE id=?',[$uid])->fetch();
$items=q('SELECT p.id,p.name,p.price,p.stock,c.qty FROM cart c JOIN products p ON p.id=c.product_id WHERE c.user_id=?',[$uid])->fetchAll();
if(!$items)go('cart.php');
$sum=array_sum(array_map(fn($i)=>$i['price']*$i['qty'],$items));
$err='';$cp=null;$disc=0;$cmsg='';$code=trim($_POST['coupon']??'');
if($code!==''){[$cp,$disc,$cmsg]=find_coupon($code,$sum);}
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['place'])){
  check_csrf(); $n=trim($_POST['name']);$ph=trim($_POST['phone']);$ad=trim($_POST['address']);$pay=in_array($_POST['payment'],['COD','UPI (demo)','Card (demo)'])?$_POST['payment']:'COD';
  if($code!==''&&!$cp)$err=$cmsg;
  elseif(!$n||!$ph||!$ad)$err='Please fill all delivery details.';
  else{
    $db=db();$db->beginTransaction();
    try{
      foreach($items as $i){
        if(!q('UPDATE products SET stock=stock-? WHERE id=? AND stock>=?',[$i['qty'],$i['id'],$i['qty']])->rowCount())throw new Exception("Not enough stock for {$i['name']}");
      }
      q('INSERT INTO orders(user_id,total,name,phone,address,payment,discount,coupon) VALUES(?,?,?,?,?,?,?,?)',[$uid,$sum-$disc,$n,$ph,$ad,$pay,$disc,$cp?$cp['code']:null]);
      $oid=$db->lastInsertId();
      foreach($items as $i)q('INSERT INTO order_items(order_id,product_id,name,price,qty) VALUES(?,?,?,?,?)',[$oid,$i['id'],$i['name'],$i['price'],$i['qty']]);
      q('DELETE FROM cart WHERE user_id=?',[$uid]);
      $db->commit(); go('order_success.php?id='.$oid);
    }catch(Exception $x){$db->rollBack();$err=$x->getMessage();}
  }
} ?>
<h1 class="font-serif text-3xl font-bold mb-4">Checkout</h1>
<?php if($err)echo '<div class="bg-red-100 border border-red-300 text-red-800 rounded-lg px-4 py-2 mb-4">'.e($err).'</div>'; ?>
<div class="grid md:grid-cols-3 gap-6">
<form method="post" class="card p-4 md:col-span-2 space-y-3"><?=tok()?>
 <h2 class="font-semibold">Delivery details</h2>
 <input name="name" class="inp" placeholder="Full name" value="<?=e($_POST['name']??$me['name'])?>" required>
 <input name="phone" class="inp" placeholder="Phone" value="<?=e($_POST['phone']??$me['phone'])?>" required>
 <textarea name="address" class="inp" rows="3" placeholder="Delivery address" required><?=e($_POST['address']??$me['address'])?></textarea>
 <h2 class="font-semibold pt-2">Coupon</h2>
 <div class="flex gap-2"><input name="coupon" class="inp uppercase" placeholder="Have a code? (try WELCOME10)" value="<?=e($code)?>"><button name="apply" value="1" formnovalidate class="btn2">Apply</button></div>
 <?php if($code!=='')echo '<p class="text-sm '.($cp?'text-green-700':'text-red-600').'">'.e($cmsg).'</p>'; ?>
 <h2 class="font-semibold pt-2">Payment</h2>
 <select name="payment" class="inp"><?php foreach(['COD','UPI (demo)','Card (demo)'] as $m)echo '<option '.(($_POST['payment']??'')===$m?'selected':'').'>'.$m.'</option>'; ?></select>
 <button name="place" value="1" class="btn w-full">Place order · <?=money($sum-$disc)?></button></form>
<div class="card p-4 h-fit text-sm space-y-1"><h2 class="font-semibold mb-1">Order summary</h2>
 <?php foreach($items as $i)echo '<div class="flex justify-between"><span>'.e($i['name']).' × '.$i['qty'].'</span><span>'.money($i['price']*$i['qty']).'</span></div>'; ?>
 <div class="border-t pt-2 flex justify-between"><span>Subtotal</span><span><?=money($sum)?></span></div>
 <?php if($disc)echo '<div class="flex justify-between text-green-700"><span>Discount ('.e($cp['code']).')</span><span>− '.money($disc).'</span></div>'; ?>
 <div class="flex justify-between"><span>Delivery</span><span class="text-green-700">Free</span></div>
 <div class="border-t pt-2 font-bold text-base flex justify-between"><span>Total</span><span><?=money($sum-$disc)?></span></div></div></div>
<?php require 'inc/footer.php';
