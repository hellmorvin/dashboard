<?php
/**
 * Вспомогательный скрипт для создания/обновления админа.
 * Удалите этот файл после использования!
 */
$config = require __DIR__ . '/config/database.php';

$dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . $e->getMessage());
}

// Пересоздаём таблицы с правильной структурой
$pdo->exec("SET FOREIGN_KEY_CHECKS=0");
$pdo->exec("DROP TABLE IF EXISTS activities");
$pdo->exec("DROP TABLE IF EXISTS users");
$pdo->exec("SET FOREIGN_KEY_CHECKS=1");

$pdo->exec("
    CREATE TABLE users (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(191) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'moderator', 'user') NOT NULL DEFAULT 'user',
        status ENUM('active', 'blocked') NOT NULL DEFAULT 'active',
        last_login DATETIME NULL,
        last_ip VARCHAR(45) NULL,
        login_count INT UNSIGNED NOT NULL DEFAULT 0,
        remember_token VARCHAR(255) NULL,
        remember_expires DATETIME NULL,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL,
        INDEX idx_email (email),
        INDEX idx_role (role),
        INDEX idx_status (status),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$pdo->exec("
    CREATE TABLE activities (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        action VARCHAR(50) NOT NULL,
        description TEXT NOT NULL,
        ip_address VARCHAR(45) NOT NULL,
        created_at DATETIME NOT NULL,
        INDEX idx_user (user_id),
        INDEX idx_created (created_at),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS settings (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `key` VARCHAR(100) NOT NULL UNIQUE,
        value TEXT NOT NULL,
        updated_at DATETIME NOT NULL,
        INDEX idx_key (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

// Создаём админа
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password, role, status, created_at, updated_at)
    VALUES (?, ?, ?, 'admin', 'active', NOW(), NOW())
");
$stmt->execute(['Администратор', 'admin@dashboard.local', $hash]);

// Настройки по умолчанию
$pdo->exec("INSERT IGNORE INTO settings (`key`, value, updated_at) VALUES
    ('site_name', 'Smart Dashboard', NOW()),
    ('registration_enabled', '1', NOW()),
    ('max_login_attempts', '5', NOW()),
    ('session_lifetime', '3600', NOW())
");

echo "<h2>✅ База данных и админ созданы!</h2>";
echo "<p><strong>Email:</strong> admin@dashboard.local</p>";
echo "<p><strong>Пароль:</strong> admin123</p>";
echo "<p style='color:red;'><strong>ВНИМАНИЕ:</strong> Удалите файл setup_admin.php!</p>";
echo "<p><a href='/auth/login'>Перейти к входу →</a></p>";
