<?php
require_once __DIR__.'/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$base=rtrim($dbConfig['base_url'] ?? '', '/');
if(!$base){$scheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http';$base=$scheme.'://'.($_SERVER['HTTP_HOST']??'localhost');}
echo '<?xml version="1.0" encoding="UTF-8"?>';
?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc><?=htmlspecialchars($base.'/',ENT_XML1)?></loc><changefreq>weekly</changefreq><priority>1.0</priority></url></urlset>
