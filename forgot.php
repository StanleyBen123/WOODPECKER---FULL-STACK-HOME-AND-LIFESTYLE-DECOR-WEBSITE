<?php
$title='Forgot password'; require 'inc/header.php'; $link=''; $done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf(); $done=true;
  $u=q('SELECT id FROM users WHERE email=?',[strtolower(trim($_POST['email']))])->fetch();
  if($u){$t=bin2hex(random_bytes(32));
    q('UPDATE users SET reset_token=?,reset_expires=DATE_ADD(NOW(),INTERVAL 30 MINUTE) WHERE id=?',[hash('sha256',$t),$u['id']]);
    $link='reset.php?token='.$t;}
} ?>
<div class="card p-6 max-w-sm mx-auto space-y-3"><h1 class="text-2xl font-bold">Forgot password</h1>
<?php if($done): ?>
 <p class="text-sm">If that email is registered, a reset link has been created.</p>
 <?php if($link): ?><div class="bg-wood-100 rounded-lg p-3 text-sm"><b>Demo mode:</b> this project has no email server, so the link is shown here (valid 30 minutes):<br><a class="underline break-all" href="<?=e($link)?>">Click here to reset your password</a></div><?php endif; ?>
<?php else: ?>
 <form method="post" class="space-y-3"><?=tok()?><p class="text-sm text-stone-500">Enter your account email.</p><input type="email" name="email" class="inp" placeholder="Email" required><button class="btn w-full">Get reset link</button></form>
<?php endif; ?><a href="login.php" class="underline text-sm">Back to login</a></div>
<?php require 'inc/footer.php';
