<?php
$title='Wishlist'; require 'inc/header.php'; need_login();
$rows=q('SELECT p.* FROM wishlist w JOIN products p ON p.id=w.product_id WHERE w.user_id=?',[user()['id']])->fetchAll(); ?>
<h1 class="text-2xl font-bold mb-4">My Wishlist</h1>
<?php if(!$rows)echo '<p class="card p-8 text-center">Nothing saved yet.</p>'; ?>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4"><?php foreach($rows as $p)card($p); ?></div>
<?php require 'inc/footer.php';
