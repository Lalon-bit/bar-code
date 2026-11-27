<?php
require_once __DIR__.'/functions.php'; expire_pages();
$slug = trim((string)($_GET['slug'] ?? ''));
$q = db()->prepare("SELECT * FROM pages WHERE slug=? AND status='published' LIMIT 1"); $q->execute([$slug]); $p=$q->fetch();
if (!$p) { http_response_code(404); layout_header('পেজ পাওয়া যায়নি'); echo '<div class="empty">পেজটি পাওয়া যায়নি অথবা মেয়াদ শেষ হয়েছে।</div>'; layout_footer(); exit; }
$f=db()->prepare("SELECT * FROM page_files WHERE page_id=? ORDER BY id"); $f->execute([$p['id']]); $files=$f->fetchAll();
layout_header($p['title']);
?>
<section class="section"><a href="<?=e(url('index.php'))?>">← হোমে ফিরুন</a><h1><?=e($p['title'])?></h1>
<div class="meta">রোল: <?=e($p['roll_number'] ?: '—')?> · রেজিস্ট্রেশন: <?=e($p['registration_number'] ?: '—')?> · আপলোড: <?=e($p['upload_date'])?></div>
<?php if($p['description']): ?><p><?=nl2br(e($p['description']))?></p><?php endif; ?>
<h2>সংযুক্ত ফাইল</h2><?php if(!$files): ?><p>কোনো ফাইল সংযুক্ত নেই।</p><?php else: ?>
<div class="cards"><?php foreach($files as $file): ?><article class="card"><strong><?=e($file['original_name'])?></strong><p><?=number_format($file['file_size']/1024,1)?> KB</p>
<a class="btn" target="_blank" href="<?=e(url('file.php?id='.$file['id'].'&mode=view'))?>">Preview</a>
<a class="btn secondary" href="<?=e(url('file.php?id='.$file['id'].'&mode=download'))?>">Download</a></article><?php endforeach; ?></div><?php endif; ?></section>
<?php layout_footer(); ?>
