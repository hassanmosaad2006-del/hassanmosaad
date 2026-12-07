<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function setting(string $key, string $fallback=''): string {
    global $pdo;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try { foreach ($pdo->query('SELECT setting_key, setting_value FROM settings') as $row) $cache[$row['setting_key']] = $row['setting_value']; }
        catch (Throwable $e) { return $fallback; }
    }
    return (string)($cache[$key] ?? $fallback);
}
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void {
    $token = (string)($_POST['csrf'] ?? '');
    if (!$token || !hash_equals((string)($_SESSION['csrf'] ?? ''), $token)) { http_response_code(403); exit('انتهت صلاحية النموذج. ارجع وحاول مرة أخرى.'); }
}
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) { header('Location: /admin/'); exit; } }
function redirect(string $to): never { header('Location: '.$to); exit; }
function upload_image(string $field, string $prefix='image'): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 4 * 1024 * 1024) throw new RuntimeException('الصورة يجب ألا تتجاوز 4 ميجابايت.');
    $info = @getimagesize($f['tmp_name']);
    $mime = $info['mime'] ?? '';
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!$info || !isset($allowed[$mime])) throw new RuntimeException('الملف غير صالح. ارفع JPG أو PNG أو WebP فقط.');
    $dir = dirname(__DIR__).'/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('تعذر إنشاء مجلد الصور.');
    $name = $prefix.'-'.bin2hex(random_bytes(12)).'.'.$allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir.'/'.$name)) throw new RuntimeException('تعذر حفظ الصورة.');
    return '/uploads/'.$name;
}
function remove_upload(?string $path): void {
    if ($path && str_starts_with($path, '/uploads/')) { $file = dirname(__DIR__).$path; if (is_file($file)) @unlink($file); }
}
function track_visit(): void {
    global $pdo;
    $day = date('Y-m-d');
    $stmt = $pdo->prepare('INSERT INTO visits (visit_date, views) VALUES (?,1) ON DUPLICATE KEY UPDATE views=views+1');
    $stmt->execute([$day]);
}
