<?php require_once 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){check_csrf();$n=trim($_POST['name']??'');$ph=trim($_POST['phone']??'');
 if($n===''||strlen($ph)<7)flash('Sorry, please enter your name and a valid phone number.');
 else{q('INSERT INTO callbacks(name,phone,topic,message) VALUES(?,?,?,?)',[$n,$ph,$_POST['topic']??'Other',trim($_POST['message']??'')]);flash('Thanks! Our team will call you back soon.');}}
$back=$_POST['back']??'index.php'; if(!preg_match('~^/[^/]|^[\w.?=&%-]+$~',$back))$back='index.php'; go($back);
