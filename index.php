<?php
require_once __DIR__.'/functions.php';
expire_pages();
$term = trim((string)($_GET['q'] ?? ''));
$results = [];
if ($term !== '') {
    $like = '%'.$term.'%';
    $q = db()->prepare("SELECT id,title,roll_number,registration_number,slug,upload_date FROM pages WHERE status='published' AND (title LIKE ? OR roll_number LIKE ? OR registration_number LIKE ? OR description LIKE ?) ORDER BY created_at DESC LIMIT 100");
    $q->execute([$like,$like,$like,$like]); $results = $q->fetchAll();
}
layout_header('হোম');
?>
<section class="hero"><div class="eyebrow">DOCUMENT & INFORMATION PLATFORM</div><h1>AXZ</h1><p>প্রয়োজনীয় ডকুমেন্ট, ছবি, PDF ও তথ্য সহজে খুঁজুন</p>
<form class="search" method="get"><input name="q" value="<?=e($term)?>" placeholder="পেজের নাম, রোল নম্বর অথবা রেজিস্ট্রেশন নম্বর লিখুন" required><button>সার্চ করুন</button></form></section>
<section class="section"><h2><?= $term!=='' ? 'সার্চ রেজাল্ট' : 'সাম্প্রতিক আপলোড' ?></h2>
<?php
if ($term === '') {
 $results = db()->query("SELECT id,title,roll_number,registration_number,slug,upload_date FROM pages WHERE status='published' ORDER BY created_at DESC LIMIT 20")->fetchAll();
}
if (!$results): ?><div class="empty">কোনো পেজ পাওয়া যায়নি।</div><?php else: ?>
<div class="cards"><?php foreach($results as $p): ?><article class="card"><h3><a href="<?=e(url('page.php?slug='.rawurlencode($p['slug'])))?>"><?=e($p['title'])?></a></h3>
<p>রোল: <?=e($p['roll_number'] ?: '—')?> | রেজিস্ট্রেশন: <?=e($p['registration_number'] ?: '—')?></p><small>আপলোড: <?=e($p['upload_date'])?></small></article><?php endforeach; ?></div>
<?php endif; ?></section>
<?php layout_footer(); ?>
