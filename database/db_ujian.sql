-- Platform Ujian Online
-- Database Schema

CREATE DATABASE IF NOT EXISTS db_ujian;
USE db_ujian;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dosen', 'mahasiswa') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE soal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pertanyaan TEXT NOT NULL,
    opsi_a VARCHAR(255),
    opsi_b VARCHAR(255),
    opsi_c VARCHAR(255),
    opsi_d VARCHAR(255),
    jawaban_benar ENUM('a','b','c','d') NOT NULL,
    dibuat_oleh INT,
    FOREIGN KEY (dibuat_oleh) REFERENCES users(id)
);

CREATE TABLE jawaban (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    soal_id INT,
    jawaban VARCHAR(1),
    waktu_submit TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (soal_id) REFERENCES soal(id)
);

-- Default users (password: 'password')
INSERT INTO users (username, password, role, nama) VALUES
('admin01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Administrator'),
('dosen01', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen', 'Dr. Budi Santoso'),
('mhs001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', 'Andi Pratama');