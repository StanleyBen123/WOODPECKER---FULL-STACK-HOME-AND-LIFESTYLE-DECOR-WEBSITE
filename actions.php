<?php
require_once 'config.php';
if($_SERVER['REQUEST_METHOD']!=='POST')go('index.php');
check_csrf(); need_login();
$u=user()['id']; $a=$_POST['a']??''; $id=(int)($_POST['id']??0);
$back=$_POST['back']??'index.php'; if(!preg_match('~^/[^/]|^[\w.?=&%-]+$~',$back))$back='index.php';
if($a==='wish'){
  if(q('DELETE FROM wishlist WHERE user_id=? AND product_id=?',[$u,$id])->rowCount()===0)q('INSERT IGNORE INTO wishlist VALUES(?,?)',[$u,$id]);
}elseif($a==='cart_add' || $a==='cart_set'){
  $p=q('SELECT stock FROM products WHERE id=?',[$id])->fetch();
  $n=max(1,(int)($_POST['qty']??1));
  if(!$p||$p['stock']<1)flash('Sorry, this item is out of stock.');
  else{
    if($a==='cart_add'){$cur=q('SELECT qty FROM cart WHERE user_id=? AND product_id=?',[$u,$id])->fetchColumn()?:0;$n+=$cur;}
    $n=min($n,$p['stock']);
    q('INSERT INTO cart VALUES(?,?,?) ON DUPLICATE KEY UPDATE qty=VALUES(qty)',[$u,$id,$n]);
    if($a==='cart_add')flash('Added to cart.');
  }
}elseif($a==='cart_del'){
  q('DELETE FROM cart WHERE user_id=? AND product_id=?',[$u,$id]);
}elseif($a==='review'){
  $r=min(5,max(1,(int)$_POST['rating']));
  q('INSERT INTO reviews(product_id,user_id,rating,comment) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating),comment=VALUES(comment)',[$id,$u,$r,trim($_POST['comment']??'')]);
  flash('Thanks for your review!');
}
if(!empty($_POST['buy'])&&$a==='cart_add')go('checkout.php');
go($back);
