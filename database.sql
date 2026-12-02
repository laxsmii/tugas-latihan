CREATE DATABASE IF NOT EXISTS latihan_session CHARACTER SET utf8mb4;
USE latihan_session;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  jumlah_login INT NOT NULL DEFAULT 0
);
