<?php
ob_start(); session_start(); date_default_timezone_set("Asia/Kolkata");
const DB_HOST='localhost', DB_NAME='woodpecker', DB_USER='root', DB_PASS='';
function db(){static $p;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);return $p;}
function q($sql,$a=[]){$s=db()->prepare($sql);$s->execute($a);return $s;}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function user(){return $_SESSION['user']??null;}
function go($u){header("Location: $u");exit;}
function need_login(){if(!user())go('login.php');}
function need_admin(){if(!user()||user()['role']!=='admin')go('../login.php');}
function csrf(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function check_csrf(){if(!hash_equals($_SESSION['t']??'',$_POST['t']??''))die('Invalid request token');}
function flash($m=null){if($m!==null){$_SESSION['f']=$m;return;}$f=$_SESSION['f']??null;unset($_SESSION['f']);return $f;}
function money($n){return '₹'.number_format((float)$n,2);}
function field($n,$v=''){return '<input type="hidden" name="'.$n.'" value="'.e($v).'">';}
function tok(){return field('t',csrf());}