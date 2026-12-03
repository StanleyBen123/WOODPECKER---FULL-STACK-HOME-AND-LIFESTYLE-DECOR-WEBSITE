<?php
$title='Forgot password'; require 'inc/header.php'; $done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf(); $done=true;
  $u=q('SELECT id FROM users WHERE email=?',[strtolower(trim($_POST['email']))])->fetch();
  if($u){$t=bin2hex(random_bytes(32));
    q('UPDATE users SET reset_token=?,reset_expires=DATE_ADD(NOW(),INTERVAL 30 MINUTE) WHERE id=?',[hash('sha256',$t),$u['id']]);
    // Never show the link in the browser. No email server yet, so write it to the server's error log.
    error_log('Password reset link path: reset.php?token='.$t);}
} ?>
<div class="card p-6 max-w-sm mx-auto space-y-3"><h1 class="text-2xl font-bold">Forgot password</h1>
<?php if($done): ?>
 <p class="text-sm">If that email is registered, a reset link has been created.</p>
<?php else: ?>
 <form method="post" class="space-y-3"><?=tok()?><p class="text-sm text-stone-500">Enter your account email.</p><input type="email" name="email" class="inp" placeholder="Email" required><button class="btn w-full">Get reset link</button></form>
<?php endif; ?><a href="login.php" class="underline text-sm">Back to login</a></div>
<?php require 'inc/footer.php';