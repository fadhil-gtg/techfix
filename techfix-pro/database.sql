-- ============================================================
-- TechFix Pro - Database Schema
-- Electronics Service Center Premium
-- ============================================================

CREATE DATABASE IF NOT EXISTS `techfix_pro` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `techfix_pro`;

-- ============================================================
-- TABLE: admins
-- ============================================================
CREATE TABLE `admins` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username`   VARCHAR(80)  NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `full_name`  VARCHAR(150) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `last_login` DATETIME     DEFAULT NULL,
  `created_at` TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: services
-- ============================================================
CREATE TABLE `services` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`        VARCHAR(150) NOT NULL,
  `slug`        VARCHAR(180) NOT NULL UNIQUE,
  `icon`        VARCHAR(80)  NOT NULL DEFAULT 'fa-tools',
  `short_desc`  TEXT         NOT NULL,
  `description` LONGTEXT     NOT NULL,
  `price_min`   DECIMAL(12,2) DEFAULT NULL,
  `price_max`   DECIMAL(12,2) DEFAULT NULL,
  `duration`    VARCHAR(80)  DEFAULT NULL,
  `image`       VARCHAR(255) DEFAULT NULL,
  `features`    TEXT         DEFAULT NULL COMMENT 'JSON array of features',
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: bookings
-- ============================================================
CREATE TABLE `bookings` (
  `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `booking_code`  VARCHAR(20)  NOT NULL UNIQUE,
  `service_id`    INT UNSIGNED NOT NULL,
  `customer_name` VARCHAR(150) NOT NULL,
  `customer_phone` VARCHAR(20) NOT NULL,
  `customer_email` VARCHAR(150) NOT NULL,
  `device_type`   VARCHAR(100) NOT NULL,
  `device_brand`  VARCHAR(100) NOT NULL,
  `device_model`  VARCHAR(150) NOT NULL,
  `problem_desc`  TEXT         NOT NULL,
  `preferred_date` DATE        NOT NULL,
  `preferred_time` ENUM('08:00-10:00','10:00-12:00','13:00-15:00','15:00-17:00') NOT NULL,
  `pickup_method` ENUM('datang_langsung','jemput_antar') NOT NULL DEFAULT 'datang_langsung',
  `address`       TEXT         DEFAULT NULL,
  `status`        ENUM('pending','confirmed','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `admin_notes`   TEXT         DEFAULT NULL,
  `estimated_cost` DECIMAL(12,2) DEFAULT NULL,
  `actual_cost`   DECIMAL(12,2) DEFAULT NULL,
  `created_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: testimonials
-- ============================================================
CREATE TABLE `testimonials` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(150) NOT NULL,
  `customer_city` VARCHAR(100) DEFAULT NULL,
  `customer_avatar` VARCHAR(255) DEFAULT NULL,
  `service_id`  INT UNSIGNED DEFAULT NULL,
  `rating`      TINYINT(1)   NOT NULL DEFAULT 5,
  `message`     TEXT         NOT NULL,
  `device_type` VARCHAR(100) DEFAULT NULL,
  `is_featured` TINYINT(1)   NOT NULL DEFAULT 0,
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: gallery
-- ============================================================
CREATE TABLE `gallery` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title`       VARCHAR(200) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `image`       VARCHAR(255) NOT NULL,
  `category`    ENUM('before_after','workshop','tools','completed_work','team') NOT NULL DEFAULT 'completed_work',
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: site_settings
-- ============================================================
CREATE TABLE `site_settings` (
  `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT       DEFAULT NULL,
  `updated_at`  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- SAMPLE DATA: admins
-- Password: admin123 (bcrypt)
-- ============================================================
INSERT INTO `admins` (`username`, `password`, `full_name`, `email`) VALUES
('admin', '$2y$12$LzEXKrMJNpJpVf0hLGhvKeQNpKHqp6MtD3hL3A7G9vBgfZIFvz5hy', 'Ahmad Fauzan', 'admin@techfixpro.id');

-- ============================================================
-- SAMPLE DATA: services
-- ============================================================
INSERT INTO `services` (`name`, `slug`, `icon`, `short_desc`, `description`, `price_min`, `price_max`, `duration`, `features`, `is_active`, `sort_order`) VALUES
('Servis Laptop & Notebook', 'servis-laptop', 'fa-laptop', 'Perbaikan profesional semua merk laptop: hardware failure, overheating, LCD rusak, keyboard mati, hingga upgrade performa.', '<p>Tim teknisi berpengalaman kami menangani semua jenis kerusakan laptop dan notebook dari berbagai brand ternama seperti ASUS, Lenovo, HP, Acer, Dell, Apple MacBook, dan lainnya.</p><p>Setiap pekerjaan menggunakan komponen OEM atau original untuk memastikan kualitas dan keandalan jangka panjang perangkat Anda.</p><p>Diagnostik gratis di tempat — kami tidak akan memulai pekerjaan tanpa persetujuan estimasi biaya dari Anda.</p>', 150000, 1500000, '1–5 Hari Kerja', '["Diagnostik gratis","Komponen OEM/Original","Garansi servis 30 hari","Teknisi bersertifikasi","Free ongkir area kota"]', 1, 1),

('Servis Smartphone & Tablet', 'servis-smartphone', 'fa-mobile-alt', 'Ganti LCD, baterai kembung, charge port rusak, water damage, hingga recover data penting dari semua brand HP dan tablet.', '<p>Spesialis perbaikan smartphone semua merk: Samsung, iPhone, Xiaomi, OPPO, Vivo, Realme, Huawei, dan banyak lagi. Kami juga melayani perbaikan tablet dari berbagai produsen.</p><p>Dilengkapi alat khusus micro-soldering untuk perbaikan tingkat komponen, bukan sekadar ganti part.</p>', 75000, 800000, '1–3 Hari Kerja', '["Ganti LCD Original","Recover data","Water damage treatment","Micro-soldering","Garansi 30 hari"]', 1, 2),

('Servis Printer & Scanner', 'servis-printer', 'fa-print', 'Perbaikan printer inkjet, laser, dan dot matrix semua merk. Cartridge macet, paper jam kronis, hingga reset counter.', '<p>Layanan komprehensif untuk printer kantor dan rumahan. Dari perawatan rutin hingga perbaikan besar termasuk ganti head, roller, hingga mainboard printer.</p><p>Kami juga menyediakan layanan isi ulang tinta/toner berkualitas dan jasa instalasi driver untuk semua sistem operasi.</p>', 75000, 600000, '1–2 Hari Kerja', '["Reset counter","Ganti cartridge","Kuras head printer","Isi tinta/toner","Garansi 14 hari"]', 1, 3),

('Servis Komputer & PC', 'servis-komputer', 'fa-desktop', 'Perbaikan komputer desktop: tidak mau nyala, blue screen, virus/malware, upgrade RAM/SSD, hingga install ulang OS.', '<p>Solusi lengkap untuk PC desktop dan workstation Anda. Baik untuk penggunaan rumahan maupun kebutuhan bisnis dengan kapasitas hardware yang lebih tinggi.</p><p>Kami juga melayani rakitan PC custom sesuai kebutuhan dan budget Anda, dari PC gaming hingga workstation profesional.</p>', 100000, 2000000, '1–3 Hari Kerja', '["Upgrade hardware","Install ulang OS","Bersih virus/malware","Rakitan PC custom","Data backup & recovery"]', 1, 4),

('Servis TV & Monitor', 'servis-tv-monitor', 'fa-tv', 'Perbaikan TV LED/LCD dan monitor komputer: layar retak, gambar gelap, tidak ada suara, panel rusak, hingga backlight mati.', '<p>Teknisi kami terlatih khusus menangani kerusakan panel display, power supply, mainboard, hingga masalah audio-visual pada TV dan monitor modern.</p><p>Mendukung semua resolusi termasuk Full HD, 4K UHD, dan layar kurva dari brand Samsung, LG, Sony, Sharp, Panasonic, dan lainnya.</p>', 200000, 3000000, '2–7 Hari Kerja', '["Ganti panel LCD/LED","Perbaikan backlight","Servis power supply","Semua brand didukung","Garansi 30 hari"]', 1, 5),

('Servis AC & Elektronik Rumah', 'servis-ac-elektronik', 'fa-snowflake', 'Perbaikan AC, kulkas, mesin cuci, dan peralatan elektronik rumah tangga lainnya oleh teknisi berpengalaman.', '<p>Tidak hanya elektronik portabel — kami juga melayani perbaikan peralatan rumah tangga besar. Dari AC yang tidak dingin, kulkas tidak berpendingin, hingga mesin cuci yang tidak berputar.</p><p>Tersedia layanan cuci AC, isi freon, dan pemasangan unit baru dengan harga transparan.</p>', 150000, 1500000, '1–3 Hari Kerja', '["Cuci AC","Isi freon","Ganti kompresor","Servis kulkas","Mesin cuci"]', 1, 6);

-- ============================================================
-- SAMPLE DATA: testimonials
-- ============================================================
INSERT INTO `testimonials` (`customer_name`, `customer_city`, `service_id`, `rating`, `message`, `device_type`, `is_featured`, `is_active`) VALUES
('Budi Santoso', 'Surabaya', 1, 5, 'Laptop ASUS saya yang sudah 3 tahun akhirnya kembali kencang seperti baru setelah di-upgrade SSD dan dibersihkan thermal paste-nya. Teknisinya ramah, jelas menjelaskan masalah, dan harganya sangat wajar. Definitely balik lagi kalau ada masalah!', 'ASUS VivoBook 15', 1, 1),
('Sari Indrawati', 'Sidoarjo', 2, 5, 'iPhone saya kena air dan sudah mati total. Udah pasrah mau beli baru, eh ternyata di TechFix Pro bisa diperbaiki! LCD diganti juga sekalian, hasilnya mulus banget. Terima kasih tim TechFix Pro!', 'iPhone 12 Pro', 1, 1),
('Deni Kurniawan', 'Surabaya', 4, 5, 'PC kantor saya tiba-tiba blue screen terus dan file penting hampir hilang. Tim TechFix Pro berhasil recover data dan perbaiki masalah Windows dalam waktu 2 hari. Professional banget, highly recommended!', 'PC Desktop Office', 1, 1),
('Rina Fitriani', 'Gresik', 3, 4, 'Printer kantor sudah macet berbulan-bulan, sudah coba servis di tempat lain tapi tetap bermasalah. Di TechFix Pro langsung beres dalam sehari. Pelayanannya cepat dan bersih.', 'Epson L3150', 0, 1),
('Hendra Wijaya', 'Surabaya', 5, 5, 'Monitor gaming saya yang harganya mahal tiba-tiba layarnya bergaris-garis. Di sini harga servisnya jauh lebih murah daripada beli baru, dan hasilnya bagus. 10/10!', 'ASUS ROG 27"', 1, 1),
('Dewi Lestari', 'Malang', 1, 5, 'MacBook Pro saya tidak mau charge, dibawa ke sini ternyata port USB-C-nya rusak. Penggantiannya cepat, garansinya ada, dan sekarang sudah normal kembali. Worth it!', 'MacBook Pro 2020', 0, 1),
('Agus Prasetyo', 'Surabaya', 6, 4, 'AC rumah sudah 2 tahun tidak dicuci, teknisi TechFix Pro datang ke rumah, kerja rapi, bersih, dan AC kembali dingin maksimal. Harganya juga transparan tanpa biaya tersembunyi.', 'AC Daikin 1 PK', 0, 1);

-- ============================================================
-- SAMPLE DATA: gallery
-- ============================================================
INSERT INTO `gallery` (`title`, `description`, `image`, `category`, `is_active`, `sort_order`) VALUES
('Workshop Utama TechFix Pro', 'Ruang kerja utama kami yang dilengkapi peralatan canggih dan berstandar tinggi', 'workshop-main.jpg', 'workshop', 1, 1),
('Proses Servis Laptop', 'Teknisi kami sedang menangani motherboard laptop dengan teliti', 'laptop-service.jpg', 'completed_work', 1, 2),
('Peralatan Micro-Soldering', 'Alat micro-soldering profesional untuk perbaikan komponen tingkat chip', 'micro-soldering.jpg', 'tools', 1, 3),
('Before-After: Laptop Overheating', 'Hasil pembersihan thermal paste dan heatsink pada laptop gaming', 'before-after-laptop.jpg', 'before_after', 1, 4),
('Servis iPhone Water Damage', 'Penanganan iPhone yang terkena air menggunakan alat ultrasonic cleaner', 'iphone-water.jpg', 'completed_work', 1, 5),
('Tim Teknisi TechFix Pro', 'Tim profesional kami siap melayani dengan standar terbaik', 'team.jpg', 'team', 1, 6);

-- ============================================================
-- SAMPLE DATA: site_settings
-- ============================================================
INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'TechFix Pro'),
('site_tagline', 'Service Center Elektronik Premium'),
('site_address', 'Jl. Raya Darmo No. 88, Wonokromo, Surabaya 60241'),
('site_phone', '+62 812-3456-7890'),
('site_whatsapp', '6281234567890'),
('site_email', 'hello@techfixpro.id'),
('site_hours', 'Senin – Sabtu: 08.00 – 17.00 | Minggu: 09.00 – 14.00'),
('site_instagram', 'techfixpro.id'),
('site_facebook', 'techfixpro'),
('total_customers', '2500'),
('years_experience', '8'),
('success_rate', '98'),
('total_technicians', '12');
