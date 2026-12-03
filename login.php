<?php
$title='Login'; require 'inc/header.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf(); $em=strtolower(trim($_POST['email']));
  $fails=q('SELECT COUNT(*) FROM login_attempts WHERE email=? AND created_at>NOW()-INTERVAL 15 MINUTE',[$em])->fetchColumn();
  if($fails>=5)$err='Too many failed attempts. Please try again in 15 minutes.';
  else{
    $u=q('SELECT * FROM users WHERE email=?',[$em])->fetch();
    if($u&&password_verify($_POST['password'],$u['password'])){
      q('DELETE FROM login_attempts WHERE email=?',[$em]);
      session_regenerate_id(true); unset($u['password'],$u['reset_token'],$u['reset_expires']); $_SESSION['user']=$u;
      go($u['role']==='admin'?'admin/index.php':'index.php');
    }
    q('INSERT INTO login_attempts(email,ip) VALUES(?,?)',[$em,$_SERVER['REMOTE_ADDR']??'']);
    $err='Invalid email or password.';
  }
} ?>
<form method="post" class="card p-6 max-w-sm mx-auto space-y-3"><h1 class="font-serif text-2xl font-bold">Welcome back</h1>
<?php if($err)echo '<p class="text-red-600 text-sm">'.e($err).'</p>'; ?><?=tok()?>
<input type="email" name="email" class="inp" placeholder="Email" required><input type="password" name="password" class="inp" placeholder="Password" required>
<p class="text-right text-sm"><a class="underline" href="forgot.php">Forgot password?</a></p>
<button class="btn w-full">Login</button><p class="text-sm">New here? <a class="underline" href="register.php">Create an account</a></p></form>
<?php require 'inc/footer.php';
