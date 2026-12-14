<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']),'samesite'=>'Lax']); session_start(); }
require_once __DIR__.'/../config/database.php';
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')){ http_response_code(403); exit('Invalid form token. Please go back and try again.'); } }
function flash($message=null,$type='success'){ if($message!==null){$_SESSION['flash']=['message'=>$message,'type'=>$type];return;} $v=$_SESSION['flash']??null; unset($_SESSION['flash']); return $v; }
function go($url){header('Location: '.$url);exit;}
function require_login($role=null){ if(empty($_SESSION['user_id'])) go('/event_registration/login.php'); if($role && ($_SESSION['role']??'')!==$role){http_response_code(403);exit('You do not have permission to view this page.');} }
function current_user(){return $_SESSION['user']??[];}
function badge_class($status){return ['Pending'=>'warning','Approved'=>'success','Rejected'=>'danger','Cancelled'=>'secondary','Open'=>'success','Closed'=>'secondary'][$status]??'secondary';}
function csrf_field(){return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">';}
function date_label($date){return $date?date('M j, Y',strtotime($date)):'—';}
