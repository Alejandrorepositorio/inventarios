<?php
$host='localhost';
$db='db_inventarios';
$user='root';
$pass='';
try{$pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}catch(PDOException $e){die(json_encode(['success'=>false,'error'=>$e->getMessage()]));}
?>