<?php
require_once __DIR__.'/functions.php'; expire_pages();
$id=(int)($_GET['id']??0); $mode=($_GET['mode']??'view');
$q=db()->prepare("SELECT f.* FROM page_files f JOIN pages p ON p.id=f.page_id WHERE f.id=? AND p.status='published' LIMIT 1"); $q->execute([$id]); $f=$q->fetch();
if(!$f){http_response_code(404);exit('ফাইল পাওয়া যায়নি।');}
$path=UPLOAD_DIR.'/'.$f['stored_name']; if(!is_file($path)){http_response_code(404);exit('ফাইলটি সার্ভারে নেই।');}
header('X-Content-Type-Options: nosniff');
header('Content-Type: '.$f['mime_type']);
header('Content-Length: '.filesize($path));
$disposition=($mode==='download')?'attachment':'inline';
header('Content-Disposition: '.$disposition.'; filename="'.rawurlencode($f['original_name']).'"');
readfile($path); exit;
