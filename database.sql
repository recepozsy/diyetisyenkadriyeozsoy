-- ============================================================
-- Diyetisyen Kadriye Özsoy - Veritabanı Kurulum Betiği
-- MySQL 8+ / MariaDB 10.3+ (utf8mb4)
-- phpMyAdmin > İçe Aktar ile veya `mysql -u KULLANICI -p VERITABANI < database.sql` ile çalıştırın.
-- ============================================================

SET NAMES utf8mb4;

-- Yönetim paneli kullanıcıları
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'editor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog kategorileri
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  `category_slug` varchar(100) DEFAULT NULL,
  `category_index` int(11) NOT NULL DEFAULT 0 COMMENT 'Menüdeki gösterim sırası (küçük önce)',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_slug` (`category_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog yazıları
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL COMMENT 'Boşsa içerikten otomatik üretilir',
  `main_image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `view_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  KEY `status_created` (`status`, `created_at`),
  CONSTRAINT `blogs_category_fk` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hizmetler (panelde "Uzmanlıklar")
CREATE TABLE IF NOT EXISTS `specialties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hizmetlere bağlı yazılar
CREATE TABLE IF NOT EXISTS `specialty_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `specialty_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published') NOT NULL DEFAULT 'draft',
  `view_count` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `specialty_id` (`specialty_id`),
  CONSTRAINT `specialty_posts_ibfk_1` FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Başlangıç blog kategorileri (panelden değiştirilebilir)
INSERT IGNORE INTO `categories` (`category_name`, `category_slug`, `category_index`, `meta_title`, `meta_description`) VALUES
('Sağlıklı Beslenme',      'saglikli-beslenme',      1, 'Sağlıklı Beslenme Yazıları',      'Dengeli ve sağlıklı beslenme üzerine güncel bilgiler ve pratik öneriler.'),
('Kilo Yönetimi',          'kilo-yonetimi',          2, 'Kilo Yönetimi Yazıları',          'Sağlıklı kilo verme, kilo alma ve kiloyu koruma üzerine öneriler.'),
('Hastalıklarda Beslenme', 'hastaliklarda-beslenme', 3, 'Hastalıklarda Beslenme Yazıları', 'İnsülin direnci, diyabet, tiroid ve diğer durumlarda beslenme önerileri.'),
('Anne ve Çocuk',          'anne-ve-cocuk',          4, 'Anne ve Çocuk Beslenmesi',        'Gebelik, emzirme ve çocuk beslenmesi hakkında bilgiler.'),
('Tarifler',               'tarifler',               5, 'Sağlıklı Tarifler',               'Pratik, lezzetli ve sağlıklı tarifler.');

-- İLK YÖNETİCİ KULLANICISI
-- 1) Şifre hash'i üretin:  php -r "echo password_hash('GUCLU_SIFRENIZ', PASSWORD_DEFAULT), PHP_EOL;"
-- 2) Aşağıdaki satırın yorumunu kaldırıp hash'i yapıştırın ve çalıştırın:
-- INSERT INTO `users` (`username`, `password`, `role`) VALUES ('kadriye', '$2y$10$BURAYA_HASH', 'admin');
