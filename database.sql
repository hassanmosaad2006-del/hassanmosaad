CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  icon VARCHAR(20) NOT NULL DEFAULT '✦',
  description TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  preview_url VARCHAR(500) NULL,
  image_path VARCHAR(500) NULL,
  created_at DATETIME NOT NULL,
  INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  site_type VARCHAR(100) NOT NULL,
  details TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(120) NOT NULL,
  client_title VARCHAR(160) NOT NULL DEFAULT '',
  content TEXT NOT NULL,
  rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
  is_published TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS visits (
  visit_date DATE PRIMARY KEY,
  views INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO settings (setting_key,setting_value) VALUES
('name','Hassan Mosaad'),('job_title','Web Designer & Developer'),
('hero_title','أصمم لك موقعاً إلكترونياً يحول فكرتك إلى مشروع احترافي.'),
('hero_text','أصمم وأبرمج مواقع إلكترونية احترافية تساعد نشاطك التجاري على الظهور بشكل مميز وجذب المزيد من العملاء.'),
('whatsapp','201035599112'),('whatsapp_link','https://wa.me/201035599112'),
('facebook','https://www.facebook.com/hassan20061'),('profile_image','/assets/img/profile-placeholder.svg'),
('seo_title','Hassan Mosaad | تصميم وبرمجة المواقع'),
('seo_description','أصمم وأبرمج مواقع إلكترونية احترافية تساعد نشاطك التجاري على النمو.');
INSERT INTO services (title,icon,description,sort_order,is_active) VALUES
('تصميم مواقع الشركات','▣','موقع احترافي يعكس هوية شركتك ويعرض خدماتك بوضوح.',1,1),
('المتاجر الإلكترونية','▤','واجهة متجر منظمة تساعد عملاءك على استكشاف منتجاتك.',2,1),
('مواقع العقارات','⌂','عرض واضح للعقارات والتفاصيل لتسهيل تواصل العملاء.',3,1),
('المطاعم والكافيهات','☕','قائمة رقمية وتجربة أنيقة تناسب علامتك.',4,1),
('المواقع الشخصية والبورتفوليو','✦','حضور رقمي يبرز خبرتك وأعمالك بطريقة مميزة.',5,1),
('مواقع التعليم والكورسات','▧','تنظيم محتوى تعليمي وصفحات الدورات بوضوح.',6,1),
('برمجة لوحات التحكم','⚙','لوحات إدارة مخصصة لتحديث محتوى موقعك بسهولة.',7,1),
('تطوير المواقع وتحسين سرعتها','↗','تحسين الأداء وتجربة الاستخدام حسب احتياج المشروع.',8,1);
