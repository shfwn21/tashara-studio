-- =====================================================================
-- Tashara Studio - Database Schema & Seed Data (MySQL / MariaDB)
-- =====================================================================
-- Cara pakai di phpMyAdmin / HeidiSQL (Laragon):
--   1. Buat database baru, misalnya `tashara_studio` (utf8mb4_unicode_ci)
--   2. Pilih database tersebut
--   3. Import / jalankan file SQL ini
--
-- Jika ingin dibuat otomatis lewat script, hapus tanda `-- ` di 2 baris ini:
-- CREATE DATABASE IF NOT EXISTS `tashara_studio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `tashara_studio`;
--
-- Login Admin bawaan:
--   Email    : admin@tasharastudio.test
--   Password : admin12345  (segera ganti setelah login pertama!)
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Hapus tabel lama jika ada (urutan aman untuk re-import)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `portofolios`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `crews`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- 1. Tabel Bawaan Laravel
-- =====================================================================

-- Tabel: migrations
CREATE TABLE `migrations` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: users (termasuk kolom phone & role dari migration studio)
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL DEFAULT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'customer',
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: password_reset_tokens
CREATE TABLE `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: sessions
CREATE TABLE `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: cache
CREATE TABLE `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: cache_locks
CREATE TABLE `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` BIGINT NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: jobs
CREATE TABLE `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` SMALLINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: job_batches
CREATE TABLE `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL DEFAULT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: failed_jobs
CREATE TABLE `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` VARCHAR(255) NOT NULL,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
    KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 2. Tabel Aplikasi Tashara Studio
-- =====================================================================

-- Tabel: crews (fotografer & videografer)
CREATE TABLE `crews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL COMMENT 'fotografer | videografer',
    `specialty` VARCHAR(255) NULL DEFAULT NULL,
    `bio` TEXT NULL,
    `instagram` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: packages (paket layanan foto / video / combo)
CREATE TABLE `packages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `type` VARCHAR(20) NOT NULL COMMENT 'foto | video | foto_video',
    `description` TEXT NULL,
    `features` TEXT NULL COMMENT 'satu fitur per baris',
    `price` INT UNSIGNED NOT NULL,
    `duration_hours` SMALLINT UNSIGNED NOT NULL DEFAULT 2,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: portofolios (karya studio)
CREATE TABLE `portofolios` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `category` VARCHAR(50) NOT NULL,
    `description` TEXT NULL,
    `image_path` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: bookings (pesanan pelanggan)
CREATE TABLE `bookings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(20) NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `package_id` BIGINT UNSIGNED NOT NULL,
    `photographer_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `videographer_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `event_date` DATE NOT NULL,
    `start_time` VARCHAR(5) NOT NULL,
    `location` VARCHAR(255) NOT NULL,
    `notes` TEXT NULL,
    `total_price` INT UNSIGNED NOT NULL,
    `dp_amount` INT UNSIGNED NOT NULL,
    `status` VARCHAR(30) NOT NULL DEFAULT 'menunggu_dp' COMMENT 'menunggu_dp | terkonfirmasi | lunas | selesai | dibatalkan',
    `dp_due_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `bookings_code_unique` (`code`),
    KEY `bookings_user_id_foreign` (`user_id`),
    KEY `bookings_package_id_foreign` (`package_id`),
    KEY `bookings_photographer_id_foreign` (`photographer_id`),
    KEY `bookings_videographer_id_foreign` (`videographer_id`),
    CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `bookings_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `bookings_photographer_id_foreign` FOREIGN KEY (`photographer_id`) REFERENCES `crews` (`id`) ON DELETE SET NULL,
    CONSTRAINT `bookings_videographer_id_foreign` FOREIGN KEY (`videographer_id`) REFERENCES `crews` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel: payments (pembayaran DP & pelunasan)
CREATE TABLE `payments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `type` VARCHAR(20) NOT NULL COMMENT 'dp | pelunasan',
    `amount` INT UNSIGNED NOT NULL,
    `method` VARCHAR(50) NOT NULL,
    `sender_name` VARCHAR(255) NOT NULL,
    `proof_path` VARCHAR(255) NOT NULL,
    `status` VARCHAR(30) NOT NULL DEFAULT 'menunggu_verifikasi' COMMENT 'menunggu_verifikasi | terverifikasi | ditolak',
    `admin_note` TEXT NULL,
    `paid_at` DATETIME NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `payments_booking_id_foreign` (`booking_id`),
    CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- 3. Data Awal (sesuai database/seeders/DatabaseSeeder.php)
-- =====================================================================

-- Catatan riwayat migration agar Laravel tahu semua tabel sudah dibuat
INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_12_10_000001_add_role_phone_to_users_table', 2),
('2026_12_10_000002_create_studio_tables', 2);

-- Akun Admin (password asli: admin12345, sudah di-hash bcrypt cost 12)
INSERT INTO `users` (`name`, `email`, `phone`, `role`, `password`, `created_at`, `updated_at`) VALUES
('Admin Tashara Studio', 'admin@tasharastudio.test', '081234567890', 'admin', '$2y$12$phlyXntiatid2vhLIVaeieLJMGR0Frsun4boucnw4jEXT0iWM2Stq', NOW(), NOW());

-- Paket Layanan (harga contoh, bisa diubah lewat menu Admin > Paket)
INSERT INTO `packages` (`name`, `type`, `description`, `features`, `price`, `duration_hours`, `is_active`, `created_at`, `updated_at`) VALUES
('Foto Basic', 'foto', 'Sesi foto singkat untuk personal / produk.', '1 fotografer\n20 foto teredit\nSoftfile via Google Drive', 750000, 2, 1, NOW(), NOW()),
('Foto Event', 'foto', 'Dokumentasi foto acara.', '1 fotografer\n50 foto teredit\nSoftfile via Google Drive', 1500000, 4, 1, NOW(), NOW()),
('Video Cinematic', 'video', 'Video sinematik highlight.', '1 videografer\nVideo highlight 1-2 menit\nColor grading', 2000000, 3, 1, NOW(), NOW()),
('Combo Foto + Video', 'foto_video', 'Paket lengkap foto dan video.', '1 fotografer + 1 videografer\n50 foto teredit\nVideo highlight 2 menit\nSoftfile via Google Drive', 3200000, 4, 1, NOW(), NOW());

-- Crew Studio
INSERT INTO `crews` (`name`, `role`, `specialty`, `bio`, `instagram`, `is_active`, `created_at`, `updated_at`) VALUES
('Dhani Pratama', 'fotografer', 'Portrait & Event', 'Fotografer Tashara Studio.', NULL, 1, NOW(), NOW()),
('Shafwan Fadhiil Ilham', 'videografer', 'Cinematic & Event', 'Videografer Tashara Studio.', NULL, 1, NOW(), NOW()),
('Fotografer Contoh', 'fotografer', 'Produk & Wisuda', 'Data contoh, silakan edit/hapus.', NULL, 1, NOW(), NOW()),
('Videografer Contoh', 'videografer', 'Wedding & Dokumenter', 'Data contoh, silakan edit/hapus.', NULL, 1, NOW(), NOW());

-- Portofolio contoh (tanpa gambar; unggah foto asli dari menu Admin > Portofolio)
INSERT INTO `portofolios` (`title`, `category`, `description`, `image_path`, `created_at`, `updated_at`) VALUES
('Golden Hour Portrait', 'Portrait', 'Contoh karya.', NULL, NOW(), NOW()),
('Wisuda Kampus', 'Event', 'Contoh karya.', NULL, NOW(), NOW()),
('Produk Kopi', 'Produk', 'Contoh karya.', NULL, NOW(), NOW()),
('Cinematic Trip', 'Video', 'Contoh karya.', NULL, NOW(), NOW()),
('Prewedding Outdoor', 'Portrait', 'Contoh karya.', NULL, NOW(), NOW()),
('Konser Mini', 'Event', 'Contoh karya.', NULL, NOW(), NOW());
