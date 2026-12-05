CREATE DATABASE IF NOT EXISTS web_maker_studio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE web_maker_studio;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  category VARCHAR(60) NOT NULL,
  price_estimate VARCHAR(60) NOT NULL,
  summary TEXT NOT NULL,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sender_name VARCHAR(100) NOT NULL,
  sender_email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Data: akun demo (password aslinya: admin123)
INSERT INTO users (name, email, password_hash) VALUES
('Admin Studio', 'admin@webmaker.studio', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Seed Data: layanan awal
INSERT INTO services (title, category, price_estimate, summary, status) VALUES
('Landing Page Bisnis', 'Web Profile', 'Mulai Rp1.500.000', 'Halaman promosi ringkas, cepat dibuka, dan responsif untuk usaha kecil.', 'active'),
('Company Profile Multi-Halaman', 'Web Profile', 'Mulai Rp3.000.000', 'Profil perusahaan lengkap dengan halaman layanan, tim, dan formulir kontak.', 'active'),
('Sistem Pendataan Internal', 'Web App', 'Mulai Rp4.500.000', 'Aplikasi web sederhana dengan login dan CRUD untuk mengelola data internal.', 'active');