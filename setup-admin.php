<?php
/* Run once after importing install.sql, then DELETE THIS FILE immediately. */
require_once __DIR__.'/functions.php';
$count=(int)db()->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$msg='';
if($count>0){exit('Admin account already exists. Delete setup-admin.php now.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();$u=trim((string)($_POST['username']??''));$p=(string)($_POST['password']??'');
 if(strlen($u)<4 || strlen($p)<12 || !preg_match('/[A-Z]/',$p) || !preg_match('/[a-z]/',$p) || !preg_match('/[0-9]/',$p))$msg='Username কমপক্ষে ৪ অক্ষর এবং Password কমপক্ষে ১২ অক্ষর (বড়/ছোট হাতের অক্ষর ও সংখ্যা) দিন।';
 else{ $q=db()->prepare("INSERT INTO admins(username,password_hash) VALUES(?,?)");$q->execute([$u,password_hash($p,PASSWORD_DEFAULT)]);exit('Admin তৈরি হয়েছে। এখনই setup-admin.php ফাইলটি Delete করুন এবং admin/login.php থেকে Login করুন।');}
}
?><!doctype html><html lang="bn"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>AXZ Setup</title><body><h2>AXZ প্রথম Admin তৈরি</h2><p><?=htmlspecialchars($msg)?></p><form method="post"><input type="hidden" name="csrf" value="<?=htmlspecialchars(csrf_token())?>">Username <input name="username" required><br><br>Password <input type="password" name="password" required><br><br><button>Create Admin</button></form></body></html>
