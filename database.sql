CREATE DATABASE IF NOT EXISTS db_lab9_modular
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_lab9_modular;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data contoh (opsional)
INSERT INTO users (nama, email) VALUES
('Andi Saputra', 'andi@example.com'),
('Siti Aminah', 'siti@example.com');
