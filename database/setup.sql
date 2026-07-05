-- ============================================
-- Smart Dashboard — Setup for OpenServer
-- ============================================
-- 1. Создайте базу данных в OpenServer
-- 2. Запустите этот файл через phpMyAdmin или консоль:
--    mysql -u root -p dashboard < setup.sql

CREATE DATABASE IF NOT EXISTS `dashboard` 
    DEFAULT CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

USE `dashboard`;

-- -----------------------------------------------
-- Таблица пользователей
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(191) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'moderator', 'user') NOT NULL DEFAULT 'user',
    `status` ENUM('active', 'blocked') NOT NULL DEFAULT 'active',
    `last_login` DATETIME NULL,
    `last_ip` VARCHAR(45) NULL,
    `login_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `remember_token` VARCHAR(255) NULL,
    `remember_expires` DATETIME NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    INDEX `idx_email` (`email`),
    INDEX `idx_role` (`role`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- Таблица активности
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `activities` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `action` VARCHAR(50) NOT NULL,
    `description` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `created_at` DATETIME NOT NULL,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_created` (`created_at`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- Таблица настроек системы
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT NOT NULL,
    `updated_at` DATETIME NOT NULL,
    INDEX `idx_key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------
-- Начальные данные
-- -----------------------------------------------
-- ВНИМАНИЕ: Пароль создаётся скриптом setup_admin.php
-- Запустите в браузере http://ваш-домен/setup_admin.php
-- после импорта этого файла, затем удалите setup_admin.php

INSERT IGNORE INTO `settings` (`key`, `value`, `updated_at`) VALUES
    ('site_name', 'Smart Dashboard', NOW()),
    ('registration_enabled', '1', NOW()),
    ('max_login_attempts', '5', NOW()),
    ('session_lifetime', '3600', NOW());
