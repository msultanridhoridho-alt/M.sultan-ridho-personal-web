-- Buat database
CREATE DATABASE IF NOT EXISTS personal_web;
USE personal_web;

-- Buat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL
);

-- Masukkan data admin default
-- Password aslinya adalah: password
-- (Disimpan dalam bentuk hash karena menggunakan password_verify di login.php)
INSERT INTO users (username, password, nama, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe Administrator', 'Admin');