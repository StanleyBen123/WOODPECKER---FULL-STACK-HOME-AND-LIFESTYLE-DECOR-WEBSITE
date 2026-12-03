<?php
$title='Profile'; require 'inc/header.php'; need_login(); $uid=user()['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  check_csrf();
  if(isset($_POST['pw'])){
    $h=q('SELECT password FROM users WHERE id=?',[$uid])->fetchColumn();
    if(!password_verify($_POST['old'],$h)||strlen($_POST['new'])<6)flash('Wrong current password or new password too short.');
    else{q('UPDATE users SET password=? WHERE id=?',[password_hash($_POST['new'],PASSWORD_DEFAULT),$uid]);flash('Password changed.');}
  }else{
    q('UPDATE users SET name=?,phone=?,address=? WHERE id=?',[trim($_POST['name']),trim($_POST['phone']),trim($_POST['address']),$uid]);
    $_SESSION['user']['name']=trim($_POST['name']); flash('Profile updated.');
  } go('profile.php');
}
$me=q('SELECT * FROM users WHERE id=?',[$uid])->fetch(); ?>
<h1 class="text-2xl font-bold mb-4">My Profile</h1>
<div class="grid md:grid-cols-2 gap-6">
<form method="post" class="card p-4 space-y-3"><?=tok()?><input class="inp bg-stone-100" value="<?=e($me['email'])?>" disabled>
<input name="name" class="inp" value="<?=e($me['name'])?>" required><input name="phone" class="inp" placeholder="Phone" value="<?=e($me['phone'])?>"><textarea name="address" rows="3" class="inp" placeholder="Address"><?=e($me['address'])?></textarea><button class="btn">Save</button></form>
<form method="post" class="card p-4 space-y-3 h-fit"><?=tok().field('pw',1)?><h2 class="font-semibold">Change password</h2><input type="password" name="old" class="inp" placeholder="Current password" required><input type="password" name="new" class="inp" placeholder="New password" required><button class="btn">Update</button></form></div>
<?php require 'inc/footer.php';
