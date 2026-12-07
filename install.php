<?php
require_once __DIR__.'/includes/bootstrap.php';
$installed = false;
try { $installed = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0; } catch (Throwable $e) {}
$error=''; $done=false;
if ($installed) { http_response_code(403); exit('تم إنشاء حساب المدير بالفعل. احذف install.php من الاستضافة لأمان موقعك.'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check(); $username=trim((string)($_POST['username']??'')); $password=(string)($_POST['password']??''); $confirm=(string)($_POST['confirm']??'');
    if (!preg_match('/^[A-Za-z0-9_.-]{4,40}$/',$username)) $error='اسم المستخدم يجب أن يتكون من 4 إلى 40 حرفاً إنجليزياً أو رقماً.';
    elseif (strlen($password)<12) $error='استخدم كلمة مرور لا تقل عن 12 حرفاً.';
    elseif ($password!==$confirm) $error='تأكيد كلمة المرور غير مطابق.';
    else {
        try {
            $pdo->beginTransaction();
            $pdo->exec("CREATE TABLE IF NOT EXISTS admins (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, username VARCHAR(40) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $pdo->prepare('INSERT INTO admins (username,password_hash,created_at) VALUES (?,?,NOW())')->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
            $pdo->commit(); $done=true;
        } catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); $error='تعذر إنشاء الحساب. تأكد من استيراد database.sql ومنح صلاحيات قاعدة البيانات.'; }
    }
}
?><!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>التثبيت الأولي | Hassan Mosaad</title><link rel="stylesheet" href="/assets/css/style.css"></head><body class="admin-body"><main class="admin-login"><span class="eyebrow">الإعداد الآمن</span><h1>إنشاء حساب المدير</h1><?php if($done): ?><p class="success">تم إنشاء الحساب. احذف install.php من مجلد htdocs الآن، ثم سجل الدخول.</p><a class="button" href="/admin/">الذهاب لتسجيل الدخول</a><?php else: ?><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><p>تأكد من استيراد database.sql وإعداد config/config.php أولاً.</p><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>اسم المستخدم<input name="username" minlength="4" maxlength="40" required autocomplete="username"></label><label>كلمة المرور (12 حرفاً على الأقل)<input type="password" name="password" minlength="12" required autocomplete="new-password"></label><label>تأكيد كلمة المرور<input type="password" name="confirm" minlength="12" required autocomplete="new-password"></label><button class="button" type="submit">إنشاء الحساب</button></form><?php endif; ?></main></body></html>
