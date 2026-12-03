<?php require_once 'config.php'; header('Content-Type: application/json');
$s=trim($_GET['q']??''); if(strlen($s)<2){echo '[]';exit;}
echo json_encode(q('SELECT id,name,price FROM products WHERE name LIKE ? ORDER BY stock>0 DESC,name LIMIT 6',["%$s%"])->fetchAll());
