-- upload_vul.sql
-- Membuat database dan tabel users untuk modul upload-vul

CREATE DATABASE IF NOT EXISTS `upload_vul`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `upload_vul`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL, -- simpan hash
  `full_name` VARCHAR(255) DEFAULT NULL,
  `demo_mode` VARCHAR(50) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
