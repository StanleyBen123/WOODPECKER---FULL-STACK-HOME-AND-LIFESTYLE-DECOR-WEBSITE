<?php require_once 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$em=strtolower(trim($_POST['email']??''));
 if(!filter_var($em,FILTER_VALIDATE_EMAIL))flash('Sorry, that email address is not valid.');
 else{q('INSERT IGNORE INTO subscribers(email) VALUES(?)',[$em]);flash('You are subscribed. Thank you!');}}
$back=$_POST['back']??'index.php'; if(!preg_match('~^/[^/]|^[\w.?=&%-]+$~',$back))$back='index.php'; go($back);
