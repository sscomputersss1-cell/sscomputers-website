CREATE DATABASE IF NOT EXISTS sscomputers CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sscomputers;
CREATE TABLE IF NOT EXISTS bookings (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id VARCHAR(32) NOT NULL UNIQUE,
 name VARCHAR(120) NOT NULL,
 phone VARCHAR(40) NOT NULL,
 email VARCHAR(190) DEFAULT '',
 service VARCHAR(120) NOT NULL,
 preferred_date DATE NULL,
 preferred_time VARCHAR(80) DEFAULT '',
 address TEXT,
 problem TEXT NOT NULL,
 status ENUM('Pending','Confirmed','Technician Assigned','In Progress','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
 created_at DATETIME NOT NULL
);
