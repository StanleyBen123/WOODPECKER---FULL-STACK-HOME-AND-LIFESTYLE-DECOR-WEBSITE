<?php
$title='Reset password'; require 'inc/header.php'; $err='';
$t=$_GET['token']??$_POST['token']??'';
$u=$t?q('SELECT id FROM users WHERE reset_token=? AND reset_expires>NOW()',[hash('sha256',$t)])->fetch():false;
if($u&&$_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf();
  if(strlen($_POST['password'])<6)$err='Password must be at least 6 characters.';
  elseif($_POST['password']!==$_POST['confirm'])$err='Passwords do not match.';
  else{q('UPDATE users SET password=?,reset_token=NULL,reset_expires=NULL WHERE id=?',[password_hash($_POST['password'],PASSWORD_DEFAULT),$u['id']]);flash('Password changed. Please log in.');go('login.php');}
} ?>
<?php if(!$u): ?><div class="card p-6 max-w-sm mx-auto"><p>This reset link is invalid or has expired.</p><a class="underline" href="forgot.php">Request a new link</a></div>
<?php else: ?><form method="post" class="card p-6 max-w-sm mx-auto space-y-3"><h1 class="text-2xl font-bold">Choose a new password</h1>
<?php if($err)echo '<p class="text-red-600">'.e($err).'</p>'; ?><?=tok().field('token',$t)?>
<input type="password" name="password" class="inp" placeholder="New password (min 6)" required><input type="password" name="confirm" class="inp" placeholder="Confirm new password" required><button class="btn w-full">Save password</button></form><?php endif; ?>
<?php require 'inc/footer.php';
