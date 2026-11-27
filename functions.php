<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $pdo;
}
function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $t = $_POST['csrf'] ?? '';
        if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
            http_response_code(419); exit('নিরাপত্তা যাচাই ব্যর্থ হয়েছে। পেজ রিফ্রেশ করে আবার চেষ্টা করুন।');
        }
    }
}
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) { header('Location: ' . url('admin/login.php')); exit; }
}
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = [$message, $type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        [$m,$t] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert '.e($t).'">'.e($m).'</div>';
    }
}
function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9-]+/', '-', $s);
    $s = trim(preg_replace('/-+/', '-', $s), '-');
    return $s !== '' ? $s : bin2hex(random_bytes(5));
}
function expire_pages(): void {
    db()->exec("UPDATE pages SET status='trash', deleted_at=NOW() WHERE status='published' AND expiry_date IS NOT NULL AND expiry_date < CURDATE()");
}
function page_by_id(int $id): ?array {
    $q = db()->prepare("SELECT * FROM pages WHERE id=? AND status='published' LIMIT 1");
    $q->execute([$id]); return $q->fetch() ?: null;
}
function upload_files(int $pageId): void {
    if (empty($_FILES['files']['name'][0])) return;
    $allowed = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','pdf'=>'application/pdf'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($_FILES['files']['name'] as $i => $original) {
        if ($_FILES['files']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        if ($_FILES['files']['error'][$i] !== UPLOAD_ERR_OK) throw new RuntimeException('ফাইল আপলোডে সমস্যা হয়েছে।');
        if ($_FILES['files']['size'][$i] > MAX_UPLOAD_BYTES) throw new RuntimeException('প্রতিটি ফাইল সর্বোচ্চ ১৫ MB হতে পারবে।');
        $tmp = $_FILES['files']['tmp_name'][$i];
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $mime = $finfo->file($tmp);
        if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) throw new RuntimeException('শুধু JPG, PNG, JPEG ও PDF ফাইল গ্রহণযোগ্য।');
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        $name = bin2hex(random_bytes(18)) . '.' . $ext;
        if (!move_uploaded_file($tmp, UPLOAD_DIR . '/' . $name)) throw new RuntimeException('ফাইল সংরক্ষণ করা যায়নি।');
        $q = db()->prepare("INSERT INTO page_files (page_id, original_name, stored_name, mime_type, file_size) VALUES (?,?,?,?,?)");
        $q->execute([$pageId, basename($original), $name, $mime, filesize(UPLOAD_DIR . '/' . $name)]);
    }
}
function layout_header(string $title='AXZ'): void { ?>
<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?> | AXZ</title><link rel="stylesheet" href="<?=e(url('assets/style.css'))?>"></head><body>
<header class="site-header"><div class="wrap head"><a class="brand" href="<?=e(url('index.php'))?>"><span class="logo">AXZ</span><span>তথ্য ও ডকুমেন্ট সংরক্ষণ প্ল্যাটফর্ম</span></a><nav><a href="<?=e(url('index.php'))?>">হোম</a><a href="<?=e(url('admin/login.php'))?>">Admin Login</a></nav></div></header><main class="wrap">
<?php }
function layout_footer(): void { ?></main><footer>© <?=date('Y')?> AXZ — Document & Information Platform</footer></body></html><?php }
