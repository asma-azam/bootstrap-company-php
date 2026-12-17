<?php
require __DIR__.'/config.php';
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
function db(){ global $host,$dbname,$user,$pass; static $pdo; if (!$pdo) { try { $pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]); } catch(PDOException $e){ http_response_code(503); exit('Database unavailable. Check config.php and import database.sql.'); } } return $pdo; }
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function go($s){header('Location: '.$s);exit;}
function token(){return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function check(){if(!hash_equals(token(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Invalid request. Reload the page.');}}
function field(){return '<input type="hidden" name="csrf" value="'.e(token()).'">';}
