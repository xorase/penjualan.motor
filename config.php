<?php
session_start();
$host='localhost'; $db='motorku'; $user='root'; $pass='';
try { $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e){ http_response_code(500); die('Koneksi database gagal. Pastikan MySQL aktif dan database motorku sudah diimpor dari database.sql. Detail: '.htmlspecialchars($e->getMessage())); }
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rupiah($n){return 'Rp '.number_format((float)$n,0,',','.');}
function redirect($url='index.php'){header("Location: $url");exit;}
function csrf(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verify_csrf(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);die('Sesi formulir tidak valid. Silakan kembali dan coba lagi.');}}
function admin_only(){if(($_SESSION['role']??'')!=='admin'){http_response_code(403);die('Akses hanya untuk admin.');}}
