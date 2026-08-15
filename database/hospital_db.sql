CREATE DATABASE IF NOT EXISTS `hospital_db`;
USE `hospital_db`;

-- Users Table (Admin & Staff)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients Table
CREATE TABLE IF NOT EXISTS `patients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_name` VARCHAR(100) NOT NULL,
  `age` INT NOT NULL,
  `sex` ENUM('Male', 'Female', 'Other') NOT NULL,
  `address` TEXT NOT NULL,
  `contact` VARCHAR(15) NOT NULL,
  `doctor_name` VARCHAR(100) NOT NULL,
  `bed_type` ENUM('General', 'Private', 'VIP', 'VVIP') NOT NULL,
  `relative_name` VARCHAR(100) NOT NULL,
  `relative_contact` VARCHAR(15) NOT NULL,
  `admit_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `discharge_date` DATETIME NULL,
  `status` ENUM('Admitted', 'Discharged') DEFAULT 'Admitted',
  `created_by` INT,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- Seed Default Accounts (Passwords: admin123 and staff1)
INSERT INTO `users` (`username`, `password`, `full_name`, `role`) VALUES
('admin', '$2y$10$wO3l.8N8D/h6Lvh1O4TInuYjL34X/Rj3aG8Z8oPzP3oO7tT9M8wS6', 'System Administrator', 'admin'),
('staff1', '$2y$10$iM.oG9Fh5J8K3eL2Q1N4Me8X.U5g/F6zY7h8J9k0L1m2N3o4P5q6R', 'John Staff', 'staff');
