CREATE DATABASE IF NOT EXISTS vize_panel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vize_panel;

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    client_name VARCHAR(160) NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    method ENUM('havale', 'nakit', 'kart') NOT NULL DEFAULT 'havale',
    note VARCHAR(255) NULL,
    created_by VARCHAR(100) NULL,
    paid_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    username VARCHAR(100) NULL,
    action VARCHAR(60) NOT NULL,
    target_table VARCHAR(60) NOT NULL,
    target_id INT NULL,
    details TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bot_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NULL,
    client_name VARCHAR(160) NULL,
    provider VARCHAR(80) NOT NULL,
    country VARCHAR(80) NOT NULL,
    city_center VARCHAR(100) NOT NULL,
    visa_category VARCHAR(100) NOT NULL,
    date_from DATE NULL,
    date_to DATE NULL,
    assigned_proxy VARCHAR(255) NULL,
    status ENUM('aktif', 'duraklatildi', 'slot_bulundu', 'tamamlandi', 'hata') NOT NULL DEFAULT 'aktif',
    last_checked_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bot_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NULL,
    http_code INT NULL,
    level ENUM('info', 'warning', 'error', 'success') NOT NULL DEFAULT 'info',
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
