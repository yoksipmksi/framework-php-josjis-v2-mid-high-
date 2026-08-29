-- database.sql
-- Jalankan: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS `framework-josjis`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `framework-josjis`;

CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- AKUN ADMIN AWAL (untuk testing)
-- ==========================================
-- Email    : admin@example.com
-- Password : admin123
-- Hash di bawah dibuat pakai password_hash() PHP asli (PASSWORD_DEFAULT / bcrypt),
-- BUKAN string acak, jadi bisa langsung dipakai login.
--
-- PENTING: ganti password ini setelah login pertama kali lewat
-- halaman /admin/edit (edit akun sendiri).
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@example.com', '$2y$10$zQTE6KMAtr6SuK/t4WQtGuKX/dtDZS3fH4M/ZeDlDmIcn2nu3g/h2', 'admin');
