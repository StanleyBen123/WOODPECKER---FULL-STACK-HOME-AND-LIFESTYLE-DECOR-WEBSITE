<?php
$title='Sign up'; require 'inc/header.php'; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf(); $n=trim($_POST['name']);$em=strtolower(trim($_POST['email']));$pw=$_POST['password'];
  if(!$n||!filter_var($em,FILTER_VALIDATE_EMAIL))$err='Enter a valid name and email.';
  elseif(strlen($pw)<6)$err='Password must be at least 6 characters.';
  elseif(q('SELECT 1 FROM users WHERE email=?',[$em])->fetch())$err='Email already registered.';
  else{q('INSERT INTO users(name,email,password) VALUES(?,?,?)',[$n,$em,password_hash($pw,PASSWORD_DEFAULT)]);flash('Account created. Please log in.');go('login.php');}
} ?>
<form method="post" class="card p-6 max-w-sm mx-auto space-y-3"><h1 class="text-2xl font-bold">Create account</h1>
<?php if($err)echo '<p class="text-red-600">'.e($err).'</p>'; ?><?=tok()?>
<input name="name" class="inp" placeholder="Full name" required><input type="email" name="email" class="inp" placeholder="Email" required><input type="password" name="password" class="inp" placeholder="Password (min 6)" required>
<button class="btn w-full">Sign up</button></form>
<?php require 'inc/footer.php';
