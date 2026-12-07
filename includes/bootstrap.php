<?php
// PHP 8+, MySQL, PDO. Keep this file private and never commit real credentials.
$configPath = __DIR__ . '/../config/config.php';
if (!is_file($configPath)) {
    http_response_code(503);
    exit('أكمل إعداد config/config.php حسب ملف INSTALL_AR.md ثم افتح /install.php');
}
$dbConfig = require $configPath;
if (!is_array($dbConfig)) { http_response_code(500); exit('إعداد قاعدة البيانات غير صالح.'); }

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('hassan_portfolio');
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$secure,'httponly'=>true,'samesite'=>'Lax']);
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host='.$dbConfig['db_host'].';dbname='.$dbConfig['db_name'].';charset=utf8mb4',
        $dbConfig['db_user'], $dbConfig['db_pass'],
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]
    );
} catch (Throwable $e) {
    http_response_code(503);
    exit('تعذر الاتصال بقاعدة البيانات. راجع بيانات config/config.php.');
}
require_once __DIR__ . '/functions.php';
