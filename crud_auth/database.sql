CREATE DATABASE IF NOT EXISTS crud_auth CHARACTER SET utf8mb4;
USE crud_auth;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','viewer') NOT NULL DEFAULT 'viewer'
);

-- Tabel CRUD contoh. Ganti dengan tabel CRUD Tugas 1 kamu.
CREATE TABLE IF NOT EXISTS items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  keterangan VARCHAR(255) DEFAULT ''
);
