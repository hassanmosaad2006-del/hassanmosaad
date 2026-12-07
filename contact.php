<?php
require_once __DIR__.'/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/#contact');
csrf_check();
$name = trim((string)($_POST['name'] ?? '')); $phone = trim((string)($_POST['phone'] ?? '')); $type = trim((string)($_POST['site_type'] ?? '')); $details = trim((string)($_POST['details'] ?? ''));
if ($name==='' || mb_strlen($name)>100 || $phone==='' || mb_strlen($phone)>30 || $type==='' || $details==='' || mb_strlen($details)>3000) { http_response_code(422); exit('تحقق من البيانات المدخلة ثم حاول مرة أخرى.'); }
if (!preg_match('/^[\pL\pN\s+().-]+$/u', $phone)) { http_response_code(422); exit('رقم الهاتف غير صالح.'); }
$stmt=$pdo->prepare('INSERT INTO messages (name, phone, site_type, details, created_at) VALUES (?,?,?,?,NOW())');
$stmt->execute([$name,$phone,$type,$details]);
$number=preg_replace('/\D+/', '', setting('whatsapp','201035599112'));
$text="مرحباً حسن، أرسلت طلباً من موقعك.\nالاسم: {$name}\nالهاتف: {$phone}\nنوع الموقع: {$type}\nالتفاصيل: {$details}";
header('Location: https://wa.me/'.$number.'?text='.rawurlencode($text), true, 303); exit;
